<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\InventoryTransaction;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $transactions = InventoryTransaction::with(['sparepart', 'user'])
            ->where('type', 'in')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('components.dashboard.layouts.admin', [
            'current'       => 'inventory-restock',
            'currentView'   => 'dashboard.admin.inventory.restock.index',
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
            'current'       => 'inventory-restock',
            'currentView'   => 'dashboard.admin.inventory.restock.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'spareparts'    => $spareparts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart_data' => 'required|json',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $items = json_decode($request->cart_data, true);
        if (empty($items)) {
            return back()->withErrors(['cart_data' => 'Keranjang barang masuk tidak boleh kosong.']);
        }

        DB::transaction(function () use ($request, $items) {
            foreach ($items as $item) {
                if (!isset($item['id']) || !isset($item['qty']) || $item['qty'] < 1) continue;

                $sparepart = Sparepart::lockForUpdate()->find($item['id']);
                if (!$sparepart) continue;

                $quantity = (int) $item['qty'];
                $cost_price = isset($item['cost_price']) ? (float) $item['cost_price'] : null;
                
                $oldStock = $sparepart->stock;
                $newStock = $oldStock + $quantity;

                // Update sparepart stock
                $sparepart->stock = $newStock;
                
                // Optionally update cost price if provided
                if ($cost_price && $cost_price > 0) {
                    $sparepart->cost_price = $cost_price;
                    // If margin is set, optionally recalculate selling price
                    if ($sparepart->margin_percentage > 0) {
                        $sparepart->price = $sparepart->cost_price + ($sparepart->cost_price * ($sparepart->margin_percentage / 100));
                    }
                }
                
                $sparepart->save();

                // Record transaction
                InventoryTransaction::create([
                    'sparepart_id' => $sparepart->id,
                    'type' => 'in',
                    'quantity' => $quantity,
                    'balance' => $newStock,
                    'reference_number' => $request->reference_number,
                    'notes' => $request->notes,
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('admin.inventory.restock.index')->with('success', 'Berhasil mencatat barang masuk.');
    }
}
