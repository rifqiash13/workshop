<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\VehicleBrand;
use Illuminate\Http\Request;

class VehicleBrandController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-brands',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-brands.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'brands'        => VehicleBrand::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-brands',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-brands.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-brands' => ['title' => 'Tambah Merek Kendaraan', 'desc' => 'Tambahkan merek motor baru.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(VehicleBrand $brand)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-brands',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-brands.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-brands' => ['title' => 'Edit Merek Kendaraan', 'desc' => 'Ubah detail merek motor.']
            ]),
            'statCards'     => [],
            'brand'         => $brand,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->filled('names_bulk')) {
            $rawNames = $request->input('names_bulk');
            // Split by newlines or commas
            $names = preg_split('/[\n,]+/', $rawNames);
            
            $createdCount = 0;
            foreach ($names as $name) {
                $trimmed = trim($name);
                if ($trimmed !== '') {
                    $exists = VehicleBrand::where('name', $trimmed)->exists();
                    if (!$exists) {
                        VehicleBrand::create(['name' => $trimmed]);
                        $createdCount++;
                    }
                }
            }
            
            if ($createdCount > 0) {
                return redirect()->route('admin.vehicle-brands.index')
                    ->with('success', "Berhasil menambahkan {$createdCount} merek kendaraan baru!");
            }
            return redirect()->route('admin.vehicle-brands.index')
                ->with('success', 'Tidak ada merek baru yang ditambahkan (merek sudah terdaftar).');
        }

        $v = $request->validate(['name' => 'required|string|max:255']);
        $exists = VehicleBrand::where('name', $v['name'])->exists();
        if (!$exists) {
            VehicleBrand::create($v);
            return redirect()->route('admin.vehicle-brands.index')->with('success', 'Merek berhasil ditambahkan!');
        }
        return redirect()->route('admin.vehicle-brands.index')->with('success', 'Merek tersebut sudah terdaftar!');
    }

    public function update(Request $request, VehicleBrand $brand)
    {
        $v = $request->validate(['name' => 'required|string|max:255']);
        $brand->update($v);
        return redirect()->route('admin.vehicle-brands.index')->with('success', 'Merek berhasil diperbarui!');
    }

    public function destroy(VehicleBrand $brand)
    {
        $brand->delete();
        return redirect()->route('admin.vehicle-brands.index')->with('success', 'Merek berhasil dihapus!');
    }
}
