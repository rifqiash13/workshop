<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Rack;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends DashboardController
{
    public function index(\Illuminate\Http\Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'spareparts',
            'currentView'   => 'dashboard.admin.inventory.spareparts.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'spareparts'    => Sparepart::with('rack')->orderBy('name')->get(),
            'racks'         => Rack::active()->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'spareparts',
            'currentView'   => 'dashboard.admin.inventory.spareparts.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'spareparts' => ['title' => 'Daftarkan Sparepart Baru', 'desc' => 'Tambahkan master data barang ke inventaris.']
            ]),
            'statCards'     => [],
            'racks'         => Rack::active()->orderBy('name')->get(),
        ]);
    }

    public function edit(Sparepart $sparepart)
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'spareparts',
            'currentView'   => 'dashboard.admin.inventory.spareparts.edit',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'spareparts' => ['title' => 'Edit Data Sparepart', 'desc' => 'Ubah detail data sparepart inventaris.']
            ]),
            'statCards'     => [],
            'sparepart'     => $sparepart,
            'racks'         => Rack::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'nullable|string|max:50|unique:spareparts',
            'rack_id'       => 'nullable|exists:racks,id',
            'cost_price'    => 'required|numeric|min:0',
            'margin_percentage' => 'nullable|numeric|min:0',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'unit'          => 'required|string|max:50',
            'description'   => 'nullable|string',
            'is_active'     => 'boolean',
        ], [
            'sku.unique' => 'SKU ini sudah terdaftar pada sparepart lain!',
            'name.unique' => 'Nama sparepart ini sudah terdaftar!',
        ]);

        Sparepart::create(array_merge($validated, [
            'is_active' => $request->has('is_active'),
            'margin_percentage' => $request->input('margin_percentage') ?? 0,
        ]));

        return redirect()->route('admin.spareparts.index')->with('success', 'Sparepart berhasil ditambahkan!');
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'nullable|string|max:50|unique:spareparts,sku,' . $sparepart->id,
            'rack_id'       => 'nullable|exists:racks,id',
            'cost_price'    => 'required|numeric|min:0',
            'margin_percentage' => 'nullable|numeric|min:0',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'unit'          => 'required|string|max:50',
            'description'   => 'nullable|string',
            'is_active'     => 'boolean',
        ], [
            'sku.unique' => 'SKU ini sudah terdaftar pada sparepart lain!',
            'name.unique' => 'Nama sparepart ini sudah terdaftar!',
        ]);

        $sparepart->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
            'margin_percentage' => $request->input('margin_percentage') ?? 0,
        ]));

        return redirect()->route('admin.spareparts.index')->with('success', 'Sparepart berhasil diperbarui!');
    }

    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();
        return back()->with('success', 'Sparepart berhasil dihapus!');
    }

    public function quickStockUpdate(Request $request)
    {
        $request->validate([
            'sparepart_id' => 'required|exists:spareparts,id',
            'type'         => 'required|in:add,subtract',
            'quantity'     => 'required|integer|min:1',
            'notes'        => 'nullable|string|max:255',
        ]);

        $sparepart = Sparepart::findOrFail($request->sparepart_id);
        
        if ($request->type === 'add') {
            $sparepart->increment('stock', $request->quantity);
        } else {
            if ($sparepart->stock < $request->quantity) {
                return back()->withErrors(['quantity' => 'Stok tidak mencukupi untuk dikurangi.']);
            }
            $sparepart->decrement('stock', $request->quantity);
        }

        return back()->with('success', 'Stok sparepart berhasil diperbarui!');
    }
}
