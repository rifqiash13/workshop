<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $search = $request->query('search');
        
        $spareparts = Sparepart::query()
            ->when($search, function ($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('part_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totalHpp = Sparepart::sum(DB::raw('stock * cost_price'));
        $totalSellingValue = Sparepart::sum(DB::raw('stock * price'));
        $totalMargin = $totalSellingValue - $totalHpp;
        $avgMarginPercentage = $totalHpp > 0 ? ($totalMargin / $totalHpp) * 100 : 0;

        return view('components.dashboard.layouts.app', [
            'current'       => 'margin-management',
            'currentView'   => 'dashboard.admin.inventory.margins.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'margin-management' => ['title' => 'Manajemen Margin', 'desc' => 'Daftar margin profit sparepart (Khusus Super Admin).']
            ]),
            'statCards'     => [
                'totalHpp'          => $totalHpp,
                'totalSellingValue' => $totalSellingValue,
                'totalMargin'       => $totalMargin,
                'avgMarginPercentage' => $avgMarginPercentage,
            ],
            'spareparts'    => $spareparts,
            'search'        => $search,
        ]);
    }

    public function create(Request $request)
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $spareparts = Sparepart::select('id', 'name', 'part_number', 'cost_price', 'margin_percentage', 'price')->get();

        return view('components.dashboard.layouts.app', [
            'current'       => 'margin-management',
            'currentView'   => 'dashboard.admin.inventory.margins.create',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'margin-management' => ['title' => 'Set Margin Sparepart', 'desc' => 'Sesuaikan margin profit beberapa sparepart sekaligus.']
            ]),
            'statCards'     => [],
            'spareparts'    => $spareparts,
        ]);
    }

    public function updateBulk(Request $request)
    {
        abort_unless(auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isOwner()), 403, 'Akses ditolak.');

        $request->validate([
            'margins' => 'required|array',
            'margins.*' => 'numeric|min:0',
        ]);

        $updatedCount = 0;

        DB::transaction(function () use ($request, &$updatedCount) {
            foreach ($request->margins as $id => $marginPercentage) {
                $sparepart = Sparepart::lockForUpdate()->find($id);
                if ($sparepart && $sparepart->margin_percentage != $marginPercentage) {
                    $sparepart->margin_percentage = $marginPercentage;
                    if ($sparepart->cost_price > 0) {
                        $sparepart->price = round($sparepart->cost_price + ($sparepart->cost_price * ($marginPercentage / 100)));
                    }
                    $sparepart->save();
                    $updatedCount++;
                }
            }
        });

        return redirect()->route('admin.inventory.margins.index')->with('success', "Berhasil memperbarui margin untuk {$updatedCount} sparepart!");
    }
}
