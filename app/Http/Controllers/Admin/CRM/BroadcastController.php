<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\CrmBroadcast;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BroadcastController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-broadcasts') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Fetch all broadcasts
        $broadcasts = CrmBroadcast::with('sender')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate targets count for UI preview
        $counts = [
            'all' => User::where('role', 'user')->count(),
            'active_customers' => User::where('role', 'user')
                ->whereHas('bookings', function($q) {
                    $q->where('status', 'completed')
                      ->where('completed_at', '>=', Carbon::now()->subDays(60));
                })->count(),
            'inactive_customers' => User::where('role', 'user')
                ->where(function($query) {
                    $query->whereDoesntHave('bookings')
                          ->orWhereHas('bookings', function($q) {
                              $q->where('status', 'completed')
                                ->where('completed_at', '<', Carbon::now()->subDays(60));
                          });
                })->count(),
        ];

        $statCards = [
            ['label' => 'Total Kampanye', 'value' => $broadcasts->count(), 'sub' => 'Broadcast promo dikirim', 'tone' => 'orange'],
            ['label' => 'Total Pesan Terkirim', 'value' => $broadcasts->sum('sent_count'), 'sub' => 'Pesan terkirim ke member', 'tone' => 'blue'],
            ['label' => 'Estimasi Audiens Aktif', 'value' => $counts['active_customers'], 'sub' => 'Service dlm 60 hari terakhir', 'tone' => 'emerald'],
            ['label' => 'Estimasi Audiens Inaktif', 'value' => $counts['inactive_customers'], 'sub' => 'Belum servis kembali', 'tone' => 'red'],
        ];

        return view('components.dashboard.layouts.app', [
            'current'       => 'crm-broadcasts',
            'currentView'   => 'dashboard.admin.crm.broadcasts.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => $statCards,
            'broadcasts'    => $broadcasts,
            'counts'        => $counts,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-broadcasts') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'message'        => 'required|string',
            'target_type'    => 'required|in:all,active_customers,inactive_customers,new_customers,vip_customers,custom',
            'custom_numbers' => 'nullable|string'
        ]);

        // Calculate and fetch target users based on target type
        $users = collect();
        $sentCount = 0;

        if ($validated['target_type'] === 'custom') {
            if (!empty($validated['custom_numbers'])) {
                $numbers = array_filter(array_map('trim', explode(',', $validated['custom_numbers'])));
                foreach ($numbers as $num) {
                    $isEmail = filter_var($num, FILTER_VALIDATE_EMAIL);
                    $users->push((object)[
                        'email' => $isEmail ? $num : null,
                        'phone' => !$isEmail ? $num : null,
                    ]);
                }
            }
            $sentCount = $users->count();
        } else {
            $query = User::where('role', 'user');
            
            if ($validated['target_type'] === 'active_customers') {
                $query->whereHas('bookings', function($q) {
                    $q->where('status', 'completed')
                      ->where('completed_at', '>=', Carbon::now()->subDays(60));
                });
            } elseif ($validated['target_type'] === 'inactive_customers') {
                $query->where(function($query) {
                    $query->whereDoesntHave('bookings')
                          ->orWhereHas('bookings', function($q) {
                              $q->where('status', 'completed')
                                ->where('completed_at', '<', Carbon::now()->subDays(60));
                          });
                });
            } elseif ($validated['target_type'] === 'new_customers') {
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(30));
            } elseif ($validated['target_type'] === 'vip_customers') {
                $query->has('bookings', '>=', 3);
            }

            $users = $query->get();
            $sentCount = $users->count();
        }


        // Create broadcast campaign record
        CrmBroadcast::create([
            'title'       => $validated['title'],
            'message'     => $validated['message'],
            'target_type' => $validated['target_type'],
            'sent_by'     => $currentUser->id,
            'sent_count'  => $sentCount,
        ]);

        // Dispatch actual broadcast via configured Email and WhatsApp integrations
        $this->dispatchBroadcast($users, $validated['title'], $validated['message']);

        return redirect()->route('admin.crm.broadcasts.index')->with('success', "Kampanye promo '{$validated['title']}' berhasil disiarkan ke {$sentCount} pelanggan.");
    }

    /**
     * Dispatch broadcast messages to targeted users via Email (SMTP) and/or WhatsApp Gateway.
     */
    private function dispatchBroadcast($users, $title, $messageContent)
    {
        // ── 1. Configure and send via SMTP Email if configured ──
        $smtpHost = \App\Models\Setting::get('smtp_host');
        $smtpPort = \App\Models\Setting::get('smtp_port', '587');
        $smtpUsername = \App\Models\Setting::get('smtp_username');
        $smtpPassword = \App\Models\Setting::get('smtp_password');
        $smtpEncryption = \App\Models\Setting::get('smtp_encryption', 'tls');
        $smtpFromAddress = \App\Models\Setting::get('smtp_from_address');
        $smtpFromName = \App\Models\Setting::get('smtp_from_name', 'AriMotor');

        $emailEnabled = $smtpHost && $smtpUsername && $smtpPassword && $smtpFromAddress;

        if ($emailEnabled) {
            try {
                // Backup current mail configuration
                $backupConfig = config('mail.mailers.smtp');
                $backupFrom = config('mail.from');

                // Dynamically apply settings to current request
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => $smtpHost,
                    'mail.mailers.smtp.port' => (int)$smtpPort,
                    'mail.mailers.smtp.encryption' => $smtpEncryption === 'none' ? null : $smtpEncryption,
                    'mail.mailers.smtp.username' => $smtpUsername,
                    'mail.mailers.smtp.password' => $smtpPassword,
                    'mail.from.address' => $smtpFromAddress,
                    'mail.from.name' => $smtpFromName,
                ]);

                // Re-resolve the mail manager to apply config changes
                app()->singleton('mail.manager', function ($app) {
                    return new \Illuminate\Mail\MailManager($app);
                });
                \Illuminate\Support\Facades\Mail::clearResolvedInstances();

                // Send email to all target users
                foreach ($users as $user) {
                    if (!empty($user->email)) {
                        try {
                            \Illuminate\Support\Facades\Mail::raw($messageContent, function ($message) use ($user, $smtpFromAddress, $smtpFromName, $title) {
                                $message->to($user->email)
                                        ->from($smtpFromAddress, $smtpFromName)
                                        ->subject($title);
                            });
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::error("Broadcast Email Error for {$user->email}: " . $e->getMessage());
                        }
                    }
                }

                // Restore original configuration
                config([
                    'mail.mailers.smtp' => $backupConfig,
                    'mail.from' => $backupFrom,
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Broadcast Email Setup Error: " . $e->getMessage());
            }
        }

        // ── 2. Send via WhatsApp Gateway if configured ──
        $waProvider = \App\Models\Setting::get('wa_provider', 'fonnte');
        $waApiUrl = \App\Models\Setting::get('wa_api_url');
        $waApiToken = \App\Models\Setting::get('wa_api_token');
        $waSenderPhone = \App\Models\Setting::get('wa_sender_phone');

        $whatsappEnabled = !empty($waApiToken);

        if ($whatsappEnabled) {
            foreach ($users as $user) {
                $phone = $user->phone ?? null;
                if (!empty($phone)) {
                    try {
                        switch ($waProvider) {
                            case 'fonnte':
                                $url = $waApiUrl ?: 'https://api.fonnte.com/send';
                                \Illuminate\Support\Facades\Http::withHeaders([
                                    'Authorization' => $waApiToken,
                                ])->post($url, [
                                    'target' => $phone,
                                    'message' => $messageContent,
                                ]);
                                break;

                            case 'wablas':
                                $url = $waApiUrl ?: 'https://api.wablas.com/api/send-message';
                                \Illuminate\Support\Facades\Http::withHeaders([
                                    'Authorization' => $waApiToken,
                                ])->post($url, [
                                    'phone' => $phone,
                                    'message' => $messageContent,
                                ]);
                                break;

                            case 'starsender':
                                $url = $waApiUrl ?: 'https://api.starsender.online/api/send';
                                \Illuminate\Support\Facades\Http::withHeaders([
                                    'Authorization' => 'Bearer ' . $waApiToken,
                                ])->post($url, [
                                    'to' => $phone,
                                    'message' => $messageContent,
                                ]);
                                break;

                            case 'ruangwa':
                                $url = $waApiUrl ?: 'https://ruangwa.com/api/send';
                                \Illuminate\Support\Facades\Http::post($url, [
                                    'token' => $waApiToken,
                                    'number' => $phone,
                                    'message' => $messageContent,
                                ]);
                                break;

                            case 'custom':
                                if ($waApiUrl) {
                                    \Illuminate\Support\Facades\Http::withHeaders([
                                        'Authorization' => 'Bearer ' . $waApiToken,
                                    ])->post($waApiUrl, [
                                        'to' => $phone,
                                        'message' => $messageContent,
                                        'sender' => $waSenderPhone
                                    ]);
                                }
                                break;
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Broadcast WhatsApp Error for {$phone}: " . $e->getMessage());
                    }
                }
            }
        }
    }
}
