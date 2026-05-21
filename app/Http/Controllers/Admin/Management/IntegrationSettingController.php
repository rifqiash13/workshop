<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class IntegrationSettingController extends DashboardController
{
    /**
     * Display the integrations form.
     */
    public function index(Request $request, $page = 'dashboard')
    {
        // Fetch all integration settings
        $settings = [
            // SMTP Settings
            'smtp_host' => Setting::get('smtp_host', ''),
            'smtp_port' => Setting::get('smtp_port', '587'),
            'smtp_username' => Setting::get('smtp_username', ''),
            'smtp_password' => Setting::get('smtp_password', ''),
            'smtp_encryption' => Setting::get('smtp_encryption', 'tls'),
            'smtp_from_address' => Setting::get('smtp_from_address', ''),
            'smtp_from_name' => Setting::get('smtp_from_name', 'AriMotor'),

            // WhatsApp Settings
            'wa_provider' => Setting::get('wa_provider', 'fonnte'),
            'wa_api_url' => Setting::get('wa_api_url', ''),
            'wa_api_token' => Setting::get('wa_api_token', ''),
            'wa_sender_phone' => Setting::get('wa_sender_phone', ''),
        ];

        return view('components.dashboard.layouts.admin', [
            'current'       => 'integrations',
            'currentView'   => 'dashboard.admin.management.integrasi.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'settings'      => $settings,
        ]);
    }

    /**
     * Store integration settings.
     */
    public function store(Request $request)
    {
        $request->validate([
            // SMTP
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|string|max:10',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|string|in:none,ssl,tls',
            'smtp_from_address' => 'nullable|email|max:255',
            'smtp_from_name' => 'nullable|string|max:255',

            // WhatsApp
            'wa_provider' => 'nullable|string|in:fonnte,wablas,starsender,ruangwa,custom',
            'wa_api_url' => 'nullable|url|max:255',
            'wa_api_token' => 'nullable|string|max:255',
            'wa_sender_phone' => 'nullable|string|max:30',
        ]);

        // Save SMTP
        Setting::set('smtp_host', $request->smtp_host ?? '', 'text', 'integration');
        Setting::set('smtp_port', $request->smtp_port ?? '587', 'text', 'integration');
        Setting::set('smtp_username', $request->smtp_username ?? '', 'text', 'integration');
        Setting::set('smtp_password', $request->smtp_password ?? '', 'text', 'integration');
        Setting::set('smtp_encryption', $request->smtp_encryption ?? 'tls', 'text', 'integration');
        Setting::set('smtp_from_address', $request->smtp_from_address ?? '', 'text', 'integration');
        Setting::set('smtp_from_name', $request->smtp_from_name ?? 'AriMotor', 'text', 'integration');

        // Save WhatsApp
        Setting::set('wa_provider', $request->wa_provider ?? 'fonnte', 'text', 'integration');
        Setting::set('wa_api_url', $request->wa_api_url ?? '', 'text', 'integration');
        Setting::set('wa_api_token', $request->wa_api_token ?? '', 'text', 'integration');
        Setting::set('wa_sender_phone', $request->wa_sender_phone ?? '', 'text', 'integration');

        return back()->with('success', 'Konfigurasi integrasi berhasil disimpan!');
    }

    /**
     * Test SMTP Email integration.
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email|max:255',
        ]);

        $recipient = $request->test_email;

        // Retrieve current settings
        $host = Setting::get('smtp_host');
        $port = Setting::get('smtp_port', '587');
        $username = Setting::get('smtp_username');
        $password = Setting::get('smtp_password');
        $encryption = Setting::get('smtp_encryption', 'tls');
        $fromAddress = Setting::get('smtp_from_address');
        $fromName = Setting::get('smtp_from_name', 'AriMotor');

        if (!$host || !$username || !$password || !$fromAddress) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal uji kirim: Harap lengkapi dan simpan konfigurasi SMTP Anda terlebih dahulu.'
            ], 422);
        }

        try {
            // Backup current mail configuration
            $backupConfig = config('mail.mailers.smtp');
            $backupFrom = config('mail.from');

            // Dynamically apply settings to current request
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => (int)$port,
                'mail.mailers.smtp.encryption' => $encryption === 'none' ? null : $encryption,
                'mail.mailers.smtp.username' => $username,
                'mail.mailers.smtp.password' => $password,
                'mail.from.address' => $fromAddress,
                'mail.from.name' => $fromName,
            ]);

            // Re-resolve the mail manager to apply config changes
            app()->singleton('mail.manager', function ($app) {
                return new \Illuminate\Mail\MailManager($app);
            });
            Mail::clearResolvedInstances();

            // Send test email
            Mail::raw('Halo! Ini adalah email uji coba dari sistem dasbor AriMotor. Koneksi SMTP Anda telah berhasil terkonfigurasi dengan benar.', function ($message) use ($recipient, $fromAddress, $fromName) {
                $message->to($recipient)
                        ->from($fromAddress, $fromName)
                        ->subject('Uji Coba Koneksi SMTP - AriMotor');
            });

            // Restore mail configuration
            config([
                'mail.mailers.smtp' => $backupConfig,
                'mail.from' => $backupFrom,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email uji coba berhasil dikirim ke ' . $recipient . '! Harap periksa folder kotak masuk atau spam Anda.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kesalahan saat pengiriman SMTP: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test WhatsApp Gateway integration.
     */
    public function testWhatsApp(Request $request)
    {
        $request->validate([
            'test_phone' => 'required|string|max:30',
        ]);

        $recipient = $request->test_phone;
        $message = "Halo! Ini adalah pesan uji coba dari sistem dasbor AriMotor. Koneksi WhatsApp Gateway Anda telah berhasil terkonfigurasi dengan benar.";

        $provider = Setting::get('wa_provider', 'fonnte');
        $apiUrl = Setting::get('wa_api_url');
        $apiToken = Setting::get('wa_api_token');
        $sender = Setting::get('wa_sender_phone');

        if (!$apiToken) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal uji kirim: Harap lengkapi dan simpan API Token/Key terlebih dahulu.'
            ], 422);
        }

        try {
            $response = null;

            switch ($provider) {
                case 'fonnte':
                    $url = $apiUrl ?: 'https://api.fonnte.com/send';
                    $response = Http::withHeaders([
                        'Authorization' => $apiToken,
                    ])->post($url, [
                        'target' => $recipient,
                        'message' => $message,
                    ]);
                    break;

                case 'wablas':
                    $url = $apiUrl ?: 'https://api.wablas.com/api/send-message';
                    $response = Http::withHeaders([
                        'Authorization' => $apiToken,
                    ])->post($url, [
                        'phone' => $recipient,
                        'message' => $message,
                    ]);
                    break;

                case 'starsender':
                    $url = $apiUrl ?: 'https://api.starsender.online/api/send';
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $apiToken,
                    ])->post($url, [
                        'to' => $recipient,
                        'message' => $message,
                    ]);
                    break;

                case 'ruangwa':
                    $url = $apiUrl ?: 'https://ruangwa.com/api/send';
                    $response = Http::post($url, [
                        'token' => $apiToken,
                        'number' => $recipient,
                        'message' => $message,
                    ]);
                    break;

                case 'custom':
                    if (!$apiUrl) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Gagal uji kirim: API URL wajib diisi jika memilih Custom Provider.'
                        ], 422);
                    }
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $apiToken,
                    ])->post($apiUrl, [
                        'to' => $recipient,
                        'message' => $message,
                        'sender' => $sender
                    ]);
                    break;
            }

            if ($response && $response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pesan WhatsApp uji coba berhasil dikirim ke ' . $recipient . '! Respon API Gateway: ' . substr($response->body(), 0, 150)
                ]);
            }

            $errorMessage = $response ? $response->body() : 'Tidak ada respon dari server gateway.';
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim melalui API Gateway (' . strtoupper($provider) . '): ' . substr($errorMessage, 0, 150)
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kesalahan saat pengiriman WhatsApp: ' . $e->getMessage()
            ], 500);
        }
    }
}
