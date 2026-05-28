<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $search = $request->query('search');
        
        $users = \App\Models\User::query()
            ->whereIn('role', ['admin', 'mechanic'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('components.dashboard.layouts.app', [
            'current'       => 'commissions',
            'currentView'   => 'dashboard.admin.management.commissions.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'commissions' => ['title' => 'Manajemen Komisi', 'desc' => 'Set komisi karyawan (Admin dan Montir).']
            ]),
            'statCards'     => [],
            'users'         => $users,
            'search'        => $search,
        ]);
    }

    public function update(Request $request, \App\Models\User $user)
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $validated = $request->validate([
            'commission_type' => 'nullable|in:percentage,fixed',
            'commission_amount' => 'required|numeric|min:0',
        ]);

        $user->update([
            'commission_type' => $validated['commission_type'],
            'commission_amount' => $validated['commission_amount'] ?? 0,
        ]);

        return redirect()->route('admin.management.commissions.index')->with('success', 'Komisi untuk ' . $user->name . ' berhasil disimpan!');
    }

    public function destroy(Commission $commission)
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $commission->delete();

        return redirect()->route('admin.management.commissions.index')->with('success', 'Komisi berhasil dihapus!');
    }
}
