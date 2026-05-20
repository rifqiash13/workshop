<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'mechanics',
            'currentView'   => 'dashboard.admin.masterdata.mechanics.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'mechanics'     => Mechanic::withCount('bookings')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'mechanics',
            'currentView'   => 'dashboard.admin.masterdata.mechanics.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'mechanics' => ['title' => 'Tambah Montir Baru', 'desc' => 'Tambahkan data montir baru ke sistem.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(Mechanic $mechanic)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'mechanics',
            'currentView'   => 'dashboard.admin.masterdata.mechanics.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'mechanics' => ['title' => 'Edit Data Montir', 'desc' => 'Ubah data montir yang sudah terdaftar.']
            ]),
            'statCards'     => [],
            'mechanic'      => $mechanic,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        Mechanic::create(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('admin.mechanics.index')->with('success', 'Montir berhasil ditambahkan!');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $mechanic->update(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('admin.mechanics.index')->with('success', 'Data montir berhasil diperbarui!');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->update(['is_active' => false]);
        return back()->with('success', 'Montir dinonaktifkan.');
    }
}
