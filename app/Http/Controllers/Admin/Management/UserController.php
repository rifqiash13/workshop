<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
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
            return back()->with('error', 'Hanya Super Admin yang dapat menambahkan pengguna baru.');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
            'role'     => 'required|in:super_admin,admin,management,user',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'] ?? null,
            'address'           => $validated['address'] ?? null,
            'role'              => $validated['role'],
            'password'          => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updateRole(Request $request, User $user)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang dapat mengubah peran pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Peran Super Admin bersifat mutlak dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'role' => 'required|in:super_admin,admin,management,user',
        ]);

        $user->update([
            'role' => $validated['role']
        ]);

        return back()->with('success', 'Peran pengguna berhasil diperbarui!');
    }

    public function toggleSuspend(User $user)
    {
        if (! auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang dapat menangguhkan pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menangguhkan akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin tidak dapat ditangguhkan.');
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
            return back()->with('error', 'Hanya Super Admin yang dapat menghapus pengguna.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus!');
    }
}
