<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.app', [
            'current'       => 'users',
            'currentView'   => 'dashboard.admin.management.pengguna.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'users'         => User::where('role', '!=', 'user')->get(),
        ]);
    }

    public function store(Request $request)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin atau Owner yang dapat menambahkan pengguna baru.');
        }

        $validated = $request->validate([
            'email'    => 'required|string|email|max:255|unique:users,email',
            'role'     => 'required|in:super_admin,admin,management,mechanic,user,owner',
        ]);

        $permissions = [];
        if ($validated['role'] === 'admin') {
            $permissions = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'workshop', 'profile_bengkel', 'settings', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
        } elseif ($validated['role'] === 'management') {
            $permissions = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'profile_bengkel', 'workshop', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
        }

        $name = explode('@', $validated['email'])[0];
        $name = ucwords(str_replace(['.', '_', '-'], ' ', $name));

        User::create([
            'name'              => $name,
            'email'             => $validated['email'],
            'role'              => $validated['role'],
            'permissions'       => $permissions,
            'password'          => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16)),
            'email_verified_at' => now(),
            'is_profile_completed' => false,
        ]);

        return back()->with('success', 'Akses berhasil diberikan! Karyawan dapat langsung login menggunakan akun Google-nya.');

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updateRole(Request $request, User $user)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin atau Owner yang dapat mengubah peran pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Peran Super Admin atau Owner bersifat mutlak dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'role' => 'required|in:super_admin,admin,management,mechanic,user,owner',
        ]);

        $permissions = $user->permissions ?? [];
        if ($validated['role'] === 'admin') {
            $permissions = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'workshop', 'profile_bengkel', 'settings', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
        } elseif ($validated['role'] === 'management') {
            $permissions = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'profile_bengkel', 'workshop', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
        }

        $user->update([
            'role' => $validated['role'],
            'permissions' => $permissions
        ]);

        return back()->with('success', 'Peran pengguna berhasil diperbarui!');
    }

    public function toggleSuspend(User $user)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin atau Owner yang dapat menangguhkan pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menangguhkan akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin atau Owner tidak dapat ditangguhkan.');
        }

        $user->update([
            'is_suspended' => !$user->is_suspended
        ]);

        $status = $user->is_suspended ? 'ditangguhkan' : 'diaktifkan kembali';
        return back()->with('success', "Akun pengguna berhasil {$status}!");
    }

    public function destroy(User $user)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin atau Owner yang dapat menghapus pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin atau Owner tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus!');
    }
}
