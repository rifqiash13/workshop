<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\VehicleModel;
use App\Models\VehicleBrand;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleModelController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('dashboard.admin.layout', [
            'current'       => 'vehicle-models',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-models.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'models'        => VehicleModel::with(['brand', 'type'])->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('dashboard.admin.layout', [
            'current'       => 'vehicle-models',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-models.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-models' => ['title' => 'Tambah Model Kendaraan', 'desc' => 'Tambahkan varian model motor baru.']
            ]),
            'statCards'     => [],
            'vehicleBrands' => VehicleBrand::orderBy('name')->get(),
            'vehicleTypes'  => VehicleType::orderBy('name')->get(),
        ]);
    }

    public function edit(VehicleModel $model)
    {
        return view('dashboard.admin.layout', [
            'current'       => 'vehicle-models',
            'currentView'   => 'dashboard.admin.masterdata.vehicle-models.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'vehicle-models' => ['title' => 'Edit Model Kendaraan', 'desc' => 'Ubah detail varian model motor.']
            ]),
            'statCards'     => [],
            'model'         => $model,
            'vehicleBrands' => VehicleBrand::orderBy('name')->get(),
            'vehicleTypes'  => VehicleType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name' => 'required|string|max:255',
            'vehicle_brand_id' => 'required|exists:vehicle_brands,id',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
        ]);
        VehicleModel::create($v);
        return redirect()->route('admin.vehicle-models.index')->with('success', 'Model berhasil ditambahkan!');
    }

    public function update(Request $request, VehicleModel $model)
    {
        $v = $request->validate([
            'name' => 'required|string|max:255',
            'vehicle_brand_id' => 'required|exists:vehicle_brands,id',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
        ]);
        $model->update($v);
        return redirect()->route('admin.vehicle-models.index')->with('success', 'Model berhasil diperbarui!');
    }

    public function destroy(VehicleModel $model)
    {
        $model->delete();
        return redirect()->route('admin.vehicle-models.index')->with('success', 'Model berhasil dihapus!');
    }
}
