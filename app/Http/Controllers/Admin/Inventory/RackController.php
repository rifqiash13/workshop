<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Rack;
use Illuminate\Http\Request;

class RackController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.inventory.racks.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'racks'         => Rack::withCount('spareparts')
                ->with(['spareparts' => fn($q) => $q->orderBy('name')])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.inventory.racks.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'racks' => ['title' => 'Tambah Rak Baru', 'desc' => 'Definisikan posisi rak di gudang sparepart.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(Rack $rack)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.inventory.racks.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'racks' => ['title' => 'Edit Data Rak', 'desc' => 'Ubah detail data posisi rak.']
            ]),
            'statCards'     => [],
            'rack'          => $rack,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => Rack::generateCode($request->name ?? '', $request->column ?? '', intval($request->level ?? 1))
        ]);

        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:racks,name',
            'column'      => 'required|string|max:50',
            'level'       => 'required|integer|min:1|max:20',
            'code'        => 'required|string|unique:racks,code',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ], [
            'name.unique' => 'Nama rak ini sudah terdaftar, silakan gunakan nama lain!',
            'code.unique' => 'Kombinasi nama rak, kolom, dan tingkat menghasilkan kode rak yang sudah terdaftar!',
        ]);

        Rack::create(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.racks.index')->with('success', 'Rak berhasil ditambahkan!');
    }

    public function update(Request $request, Rack $rack)
    {
        $request->merge([
            'code' => Rack::generateCode($request->name ?? '', $request->column ?? '', intval($request->level ?? 1))
        ]);

        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:racks,name,' . $rack->id,
            'column'      => 'required|string|max:50',
            'level'       => 'required|integer|min:1|max:20',
            'code'        => 'required|string|unique:racks,code,' . $rack->id,
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ], [
            'name.unique' => 'Nama rak ini sudah terdaftar, silakan gunakan nama lain!',
            'code.unique' => 'Kombinasi nama rak, kolom, dan tingkat menghasilkan kode rak yang sudah terdaftar!',
        ]);

        $rack->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.racks.index')->with('success', 'Rak berhasil diperbarui!');
    }

    public function show(Rack $rack)
    {
        return view('components.dashboard.layouts.admin', [
            'current'     => 'racks',
            'currentView' => 'dashboard.admin.inventory.racks.show',
            'menuConfig'  => $this->getAdminMenuConfig(),
            'pageMeta'    => array_merge($this->getPageMeta(), [
                'racks' => ['title' => 'Detail Rak: ' . $rack->name, 'desc' => 'Daftar sparepart yang tersimpan di rak ini.']
            ]),
            'statCards'   => [],
            'rack'        => $rack->load(['spareparts' => fn($q) => $q->orderBy('name')]),
        ]);
    }

    public function destroy(Rack $rack)
    {
        if ($rack->spareparts()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus rak yang masih memiliki sparepart!');
        }

        $rack->delete();
        return back()->with('success', 'Rak berhasil dihapus!');
    }
}
