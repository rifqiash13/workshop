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

        return view('components.dashboard.layouts.admin', [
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
            'title'       => 'required|string|max:255',
            'message'     => 'required|string',
            'target_type' => 'required|in:all,active_customers,inactive_customers',
        ]);

        // Calculate sent count based on target type
        $sentCount = 0;
        if ($validated['target_type'] === 'all') {
            $sentCount = User::where('role', 'user')->count();
        } elseif ($validated['target_type'] === 'active_customers') {
            $sentCount = User::where('role', 'user')
                ->whereHas('bookings', function($q) {
                    $q->where('status', 'completed')
                      ->where('completed_at', '>=', Carbon::now()->subDays(60));
                })->count();
        } elseif ($validated['target_type'] === 'inactive_customers') {
            $sentCount = User::where('role', 'user')
                ->where(function($query) {
                    $query->whereDoesntHave('bookings')
                          ->orWhereHas('bookings', function($q) {
                              $q->where('status', 'completed')
                                ->where('completed_at', '<', Carbon::now()->subDays(60));
                          });
                })->count();
        }

        CrmBroadcast::create([
            'title'       => $validated['title'],
            'message'     => $validated['message'],
            'target_type' => $validated['target_type'],
            'sent_by'     => $currentUser->id,
            'sent_count'  => $sentCount,
        ]);

        return redirect()->route('admin.crm.broadcasts.index')->with('success', "Kampanye promo '{$validated['title']}' berhasil disiarkan ke {$sentCount} pelanggan.");
    }
}
