<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-types',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-types.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'types'         => VehicleType::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-types',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-types.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-types' => ['title' => 'Tambah Jenis Kendaraan', 'desc' => 'Tambahkan jenis/tipe motor baru.']
            ]),
            'statCards'     => [],
        ]);
    }

    public function edit(VehicleType $type)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'vehicle-types',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-types.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-types' => ['title' => 'Edit Jenis Kendaraan', 'desc' => 'Ubah detail jenis motor.']
            ]),
            'statCards'     => [],
            'type'          => $type,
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
                    $exists = VehicleType::where('name', $trimmed)->exists();
                    if (!$exists) {
                        VehicleType::create(['name' => $trimmed]);
                        $createdCount++;
                    }
                }
            }
            
            if ($createdCount > 0) {
                return redirect()->route('admin.vehicle-types.index')
                    ->with('success', "Berhasil menambahkan {$createdCount} jenis kendaraan baru!");
            }
            return redirect()->route('admin.vehicle-types.index')
                ->with('success', 'Tidak ada jenis baru yang ditambahkan (jenis sudah terdaftar).');
        }

        $v = $request->validate(['name' => 'required|string|max:255']);
        $exists = VehicleType::where('name', $v['name'])->exists();
        if (!$exists) {
            VehicleType::create($v);
            return redirect()->route('admin.vehicle-types.index')->with('success', 'Jenis berhasil ditambahkan!');
        }
        return redirect()->route('admin.vehicle-types.index')->with('success', 'Jenis tersebut sudah terdaftar!');
    }

    public function update(Request $request, VehicleType $type)
    {
        $v = $request->validate(['name' => 'required|string|max:255']);
        $type->update($v);
        return redirect()->route('admin.vehicle-types.index')->with('success', 'Jenis berhasil diperbarui!');
    }

    public function destroy(VehicleType $type)
    {
        $type->delete();
        return redirect()->route('admin.vehicle-types.index')->with('success', 'Jenis berhasil dihapus!');
    }
}
