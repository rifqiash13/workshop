<?php

namespace App\Http\Controllers\Admin;

use App\Models\OwnerNote;
use Illuminate\Http\Request;

class OwnerNoteController extends DashboardController
{
    /**
     * Enforce super_admin check on initialization or methods.
     */
    protected function checkSuperAdmin()
    {
        if (!in_array(auth()->user()->role, ['super_admin', 'owner'])) {
            abort(403, 'Akses ditolak. Fitur ini khusus untuk Owner dan Super Admin.');
        }
    }

    public function index(Request $request, $page = 'dashboard')
    {
        $this->checkSuperAdmin();

        $search = $request->input('search');
        $color = $request->input('color');

        $query = OwnerNote::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($color) {
            $query->where('color', $color);
        }

        // Split into pinned and unpinned for easier rendering
        $allNotes = $query->ordered()->get();
        $pinnedNotes = $allNotes->where('is_pinned', true);
        $unpinnedNotes = $allNotes->where('is_pinned', false);

        $colorLabels = [
            'zinc'    => 'Default',
            'orange'  => 'Oranye',
            'rose'    => 'Merah Muda',
            'emerald' => 'Hijau',
            'sky'     => 'Biru',
            'violet'  => 'Ungu',
        ];

        return view('components.dashboard.layouts.app', [
            'current'       => 'owner-notes',
            'currentView'   => 'dashboard.admin.management.ownernotes.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'pinnedNotes'   => $pinnedNotes,
            'unpinnedNotes' => $unpinnedNotes,
            'colorLabels'   => $colorLabels,
            'search'        => $search,
            'selectedColor' => $color,
        ]);
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'color'     => 'required|in:zinc,orange,rose,emerald,sky,violet',
            'is_pinned' => 'nullable|boolean',
        ]);

        $validated['is_pinned'] = $request->has('is_pinned');

        OwnerNote::create($validated);

        return redirect()->back()->with('success', 'Catatan internal berhasil disimpan.');
    }

    public function update(Request $request, OwnerNote $note)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'color'     => 'required|in:zinc,orange,rose,emerald,sky,violet',
            'is_pinned' => 'nullable|boolean',
        ]);

        $validated['is_pinned'] = $request->has('is_pinned');

        $note->update($validated);

        return redirect()->back()->with('success', 'Catatan internal berhasil diperbarui.');
    }

    public function togglePin(OwnerNote $note)
    {
        $this->checkSuperAdmin();

        $note->update([
            'is_pinned' => !$note->is_pinned,
        ]);

        $message = $note->is_pinned ? 'Catatan disematkan di atas.' : 'Sematkan catatan dilepas.';
        return redirect()->back()->with('success', $message);
    }

    public function destroy(OwnerNote $note)
    {
        $this->checkSuperAdmin();

        $note->delete();

        return redirect()->back()->with('success', 'Catatan internal berhasil dihapus.');
    }
}
