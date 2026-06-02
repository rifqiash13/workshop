<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.app', [
            'current'           => 'service-categories',
            'currentView'       => 'dashboard.admin.masterdata.categoryservices.index',
            'menuConfig'        => $this->getAdminMenuConfig(),
            'pageMeta'          => $this->getPageMeta(),
            'statCards'         => [],
            'serviceCategories' => ServiceCategory::orderBy('name')->get(),
        ]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        ServiceCategory::create($validated);
        return redirect()->route('admin.service-categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, ServiceCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $category->update($validated);
        return redirect()->route('admin.service-categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(ServiceCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.service-categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
