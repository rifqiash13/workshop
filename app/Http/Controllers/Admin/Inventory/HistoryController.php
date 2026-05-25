<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class HistoryController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $query = InventoryTransaction::with(['sparepart', 'user']);

        if ($request->filled('sparepart_id')) {
            $query->where('sparepart_id', $request->sparepart_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_start')) {
            $query->whereDate('created_at', '>=', $request->date_start);
        }

        if ($request->filled('date_end')) {
            $query->whereDate('created_at', '<=', $request->date_end);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $spareparts = \App\Models\Sparepart::orderBy('name')->get();

        return view('components.dashboard.layouts.admin', [
            'current'       => 'inventory-history',
            'currentView'   => 'dashboard.admin.inventory.history.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'transactions'  => $transactions,
            'spareparts'    => $spareparts,
        ]);
    }
}
