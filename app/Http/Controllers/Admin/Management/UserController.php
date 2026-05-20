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
            'users'         => User::all(),
        ]);
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:super_admin,management,user',
        ]);

        $user->update([
            'role' => $validated['role']
        ]);

        return back()->with('success', 'Peran pengguna berhasil diperbarui!');
    }
}
