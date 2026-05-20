<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'           => 'services',
            'currentView'       => 'dashboard.admin.masterdata.services.index',
            'menuConfig'        => $this->getAdminMenuConfig(),
            'pageMeta'          => $this->getPageMeta(),
            'statCards'         => [],
            'services'          => Service::orderBy('sort_order')->get(),
            'serviceCategories' => ServiceCategory::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'services',
            'currentView'   => 'dashboard.admin.masterdata.services.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'services' => ['title' => 'Tambah Layanan Baru', 'desc' => 'Isi detail layanan atau paket bengkel baru.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(Service $service)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'services',
            'currentView'   => 'dashboard.admin.masterdata.services.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'services' => ['title' => 'Edit Layanan', 'desc' => 'Ubah detail layanan atau paket bengkel Anda.']
            ]),
            'statCards'     => [],
            'service'       => $service
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'short_description'  => 'required|string|max:150',
            'category'           => 'required|string|in:' . implode(',', ServiceCategory::pluck('slug')->toArray()),
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description'        => 'required|string',
            'is_active'          => 'boolean',
            'show_on_homepage'   => 'boolean',
            'sort_order'         => 'integer',
        ]);

        Service::create(array_merge($validated, [
            'is_active'        => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'short_description'  => 'required|string|max:150',
            'category'           => 'required|string|in:' . implode(',', ServiceCategory::pluck('slug')->toArray()),
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description'        => 'required|string',
            'is_active'          => 'boolean',
            'show_on_homepage'   => 'boolean',
            'sort_order'         => 'integer',
        ]);

        $service->update(array_merge($validated, [
            'is_active'        => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus!');
    }
}
