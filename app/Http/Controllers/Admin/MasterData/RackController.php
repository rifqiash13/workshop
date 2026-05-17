<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Rack;
use Illuminate\Http\Request;

class RackController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('dashboard.admin.layout', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.masterdata.racks.index',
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
        return view('dashboard.admin.layout', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.masterdata.racks.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'racks' => ['title' => 'Tambah Rak Baru', 'desc' => 'Definisikan posisi rak di gudang sparepart.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(Rack $rack)
    {
        return view('dashboard.admin.layout', [
            'current'       => 'racks',
            'currentView'   => 'dashboard.admin.masterdata.racks.edit',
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
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:racks,name',
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        Rack::create(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.racks.index')->with('success', 'Rak berhasil ditambahkan!');
    }

    public function update(Request $request, Rack $rack)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:racks,name,' . $rack->id,
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $rack->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.racks.index')->with('success', 'Rak berhasil diperbarui!');
    }

    public function show(Rack $rack)
    {
        return view('dashboard.admin.layout', [
            'current'     => 'racks',
            'currentView' => 'dashboard.admin.masterdata.racks.show',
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
