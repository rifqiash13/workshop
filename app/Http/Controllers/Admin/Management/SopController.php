<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Sop;
use Illuminate\Http\Request;

class SopController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $search = $request->query('search');
        
        $sops = Sop::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('components.dashboard.layouts.admin', [
            'current'       => 'sops',
            'currentView'   => 'dashboard.admin.management.sops.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'sops' => ['title' => 'Manajemen SOP', 'desc' => 'Kelola Standar Operasional Prosedur untuk setiap divisi.']
            ]),
            'statCards'     => [],
            'sops'          => $sops,
            'search'        => $search,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'target_role' => 'required|in:all,admin,mechanic',
            'content'     => 'required|string',
            'is_active'   => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        Sop::create($validated);

        return redirect()->route('admin.management.sops.index')->with('success', 'SOP berhasil ditambahkan!');
    }

    public function update(Request $request, Sop $sop)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'target_role' => 'required|in:all,admin,mechanic',
            'content'     => 'required|string',
            'is_active'   => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $sop->update($validated);

        return redirect()->route('admin.management.sops.index')->with('success', 'SOP berhasil diperbarui!');
    }

    public function destroy(Sop $sop)
    {
        $sop->delete();
        return redirect()->route('admin.management.sops.index')->with('success', 'SOP berhasil dihapus!');
    }
}
