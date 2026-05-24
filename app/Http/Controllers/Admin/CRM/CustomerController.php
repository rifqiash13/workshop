<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        // Only super_admin, admin, or management with crm-customers permission can access
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $sort = $request->get('sort', 'newest');

        // Fetch customers (users with role = 'user' or who have made bookings)
        $customers = User::where('role', 'user')
            ->withCount('bookings')
            ->with(['bookings' => function($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->get()
            ->map(function($user) {
                // Calculate total spent by this customer
                $user->total_spent = $user->bookings->where('status', 'completed')->sum('grand_total');
                $user->completed_transactions = $user->bookings->where('status', 'completed')->count();
                
                // Get vehicles registered by customer from their bookings
                $user->vehicles = $user->bookings->map(function($b) {
                    return [
                        'brand' => $b->vehicle_brand ?? 'Tidak diketahui',
                        'model' => $b->vehicle_type ?? '',
                        'license_plate' => $b->license_plate ?? 'Tanpa Plat',
                    ];
                })->unique('license_plate')->filter(function($v) {
                    return !empty($v['license_plate']) && $v['license_plate'] !== 'Tanpa Plat';
                })->values()->toArray();

                return $user;
            });

        // Sorting
        $customers = $customers->sortBy(function($user) use ($sort) {
            return match($sort) {
                'oldest' => $user->created_at->timestamp,
                'newest' => -$user->created_at->timestamp,
                'highest_spent' => -$user->total_spent,
                'lowest_spent' => $user->total_spent,
                'most_vehicles' => -count($user->vehicles),
                'least_vehicles' => count($user->vehicles),
                'most_bookings' => -$user->bookings_count,
                'least_bookings' => $user->bookings_count,
                default => -$user->created_at->timestamp,
            };
        })->values();

        return view('components.dashboard.layouts.admin', [
            'current'       => 'crm-customers',
            'currentView'   => 'dashboard.admin.crm.customers.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'customers'     => $customers,
            'currentSort'   => $sort,
        ]);
    }

    public function toggleSuspend(User $user)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($user->role !== 'user') {
            return back()->with('error', 'Aksi ini hanya berlaku untuk pelanggan.');
        }

        $user->update([
            'is_suspended' => !$user->is_suspended
        ]);

        $status = $user->is_suspended ? 'ditangguhkan' : 'diaktifkan kembali';
        return back()->with('success', "Akun pelanggan berhasil {$status}!");
    }

    public function destroy(User $user)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($user->role !== 'user') {
            return back()->with('error', 'Aksi ini hanya berlaku untuk pelanggan.');
        }

        $user->delete();

        return back()->with('success', 'Akun pelanggan berhasil dihapus!');
    }

    public function addPoints(Request $request, User $user)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            return back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'points' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        $user->increment('points', $request->points);

        return back()->with('success', "Berhasil menambahkan {$request->points} poin ke pelanggan {$user->name}.");
    }

    public function deductPoints(Request $request, User $user)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            return back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'points' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        if ($user->points < $request->points) {
            return back()->with('error', "Gagal mengurangi poin. Poin pelanggan ({$user->points}) lebih kecil dari jumlah yang ingin dikurangi ({$request->points}).");
        }

        $user->decrement('points', $request->points);

        return back()->with('success', "Berhasil mengurangi {$request->points} poin dari pelanggan {$user->name}.");
    }
}
