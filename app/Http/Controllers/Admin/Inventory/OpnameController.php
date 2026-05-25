<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\InventoryTransaction;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpnameController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $transactions = InventoryTransaction::with(['sparepart', 'user'])
            ->where('type', 'adjustment')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('components.dashboard.layouts.admin', [
            'current'       => 'inventory-opname',
            'currentView'   => 'dashboard.admin.inventory.opname.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'transactions'  => $transactions,
        ]);
    }

    public function create(Request $request)
    {
        $spareparts = Sparepart::where('is_active', true)->orderBy('name')->get();
        return view('components.dashboard.layouts.admin', [
            'current'       => 'inventory-opname',
            'currentView'   => 'dashboard.admin.inventory.opname.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'spareparts'    => $spareparts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sparepart_id' => 'required|exists:spareparts,id',
            'actual_stock' => 'required|integer|min:0',
            'notes' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $sparepart = Sparepart::lockForUpdate()->findOrFail($request->sparepart_id);
            
            $oldStock = $sparepart->stock;
            $newStock = $request->actual_stock;
            $difference = $newStock - $oldStock;

            if ($difference != 0) {
                // Update sparepart stock
                $sparepart->stock = $newStock;
                $sparepart->save();

                // Record transaction
                InventoryTransaction::create([
                    'sparepart_id' => $sparepart->id,
                    'type' => 'adjustment',
                    'quantity' => $difference,
                    'balance' => $newStock,
                    'reference_number' => 'OPNAME-' . date('Ymd-His'),
                    'notes' => $request->notes,
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('admin.inventory.opname.index')->with('success', 'Berhasil melakukan penyesuaian stok.');
    }
}
