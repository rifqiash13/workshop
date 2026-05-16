<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        Mechanic::create(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return back()->with('success', 'Montir berhasil ditambahkan!');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $mechanic->update(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return back()->with('success', 'Data montir berhasil diperbarui!');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->update(['is_active' => false]);
        return back()->with('success', 'Montir dinonaktifkan.');
    }
}
