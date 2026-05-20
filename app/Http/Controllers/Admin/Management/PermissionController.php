<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        // Only super_admin can manage permissions
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang dapat mengelola hak akses.');
        }

        // List all management/admin users whose permissions can be configured
        $managementUsers = User::whereIn('role', ['admin', 'management'])->get();

        // All available permissions with readable labels and groups
        $availablePermissions = [
            'Overview' => [
                'dashboard' => 'Dashboard Overview',
            ],
            'Transaksi' => [
                'bookings' => 'Kelola Booking & Service',
                'messages' => 'Kelola Pesan Masuk',
            ],
            'Master Data' => [
                'services'   => 'Layanan & Kategori Layanan',
                'vehicles'   => 'Kendaraan (Merek, Jenis & Model)',
                'spareparts' => 'Sparepart & Rak Gudang',
                'montir'     => 'Daftar Montir/Teknisi',
            ],
            'Manajemen' => [
                'financials'      => 'Laporan Keuangan',
                'users'           => 'Manajemen Pengguna (Role)',
                'permissions'     => 'Pengaturan Hak Akses (Menu)',
                'workshop'        => 'Profil Bengkel & Preferensi',
                'settings'        => 'Pengaturan Akun Pribadi',
            ],
        ];

        return view('components.dashboard.layouts.admin', [
            'current'              => 'permissions',
            'currentView'          => 'dashboard.admin.management.hakakses.index',
            'menuConfig'           => $this->getAdminMenuConfig(),
            'pageMeta'             => $this->getPageMeta(),
            'statCards'            => [],
            'managementUsers'      => $managementUsers,
            'availablePermissions' => $availablePermissions,
        ]);
    }

    public function update(Request $request, User $user)
    {
        // Only super_admin can update permissions
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Akses ditolak.');
        }

        // Validate that we are not editing a super_admin
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Hak akses Super Admin bersifat mutlak dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $user->update([
            'permissions' => $validated['permissions'] ?? []
        ]);

        return back()->with('success', "Hak akses untuk {$user->name} berhasil diperbarui!");
    }
}
