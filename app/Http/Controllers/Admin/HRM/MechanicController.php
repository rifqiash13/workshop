<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-mechanics',
            'currentView'   => 'dashboard.admin.hrm.mechanics.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'mechanics'     => Mechanic::withCount('bookings')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-mechanics',
            'currentView'   => 'dashboard.admin.hrm.mechanics.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'hrm-mechanics' => ['title' => 'Tambah Montir Baru', 'desc' => 'Tambahkan data montir baru ke sistem.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(Mechanic $mechanic)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-mechanics',
            'currentView'   => 'dashboard.admin.hrm.mechanics.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'hrm-mechanics' => ['title' => 'Edit Data Montir', 'desc' => 'Ubah data montir yang sudah terdaftar.']
            ]),
            'statCards'     => [],
            'mechanic'      => $mechanic,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'email'          => 'required|email|max:255|unique:mechanics,email',
            'name'           => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'daily_wage'     => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        Mechanic::create(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('admin.hrm.mechanics.index')->with('success', 'Montir berhasil ditambahkan!');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'email'          => 'required|email|max:255|unique:mechanics,email,'.$mechanic->id,
            'name'           => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'daily_wage'     => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $mechanic->update(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('admin.hrm.mechanics.index')->with('success', 'Data montir berhasil diperbarui!');
    }

    public function destroy(Mechanic $mechanic)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        if ($mechanic->bookings()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus montir karena masih memiliki riwayat booking. Silakan nonaktifkan saja.');
        }

        $mechanic->delete();
        return back()->with('success', 'Data montir berhasil dihapus permanen.');
    }

    public function toggleActive(Mechanic $mechanic)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-mechanics') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $mechanic->update(['is_active' => !$mechanic->is_active]);
        $status = $mechanic->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Montir berhasil $status.");
    }
}
