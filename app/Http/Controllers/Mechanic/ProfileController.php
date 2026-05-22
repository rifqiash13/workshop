<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function setup()
    {
        $mechanic = auth()->user()->mechanic;

        if ($mechanic->name && $mechanic->phone && $mechanic->ktp_number && $mechanic->address) {
            return redirect()->route('mechanic.dashboard');
        }

        return view('mechanic.profile.setup', compact('mechanic'));
    }

    public function storeSetup(Request $request)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'phone'                   => 'required|string|max:20',
            'ktp_number'              => 'required|string|max:20',
            'birth_date'              => 'required|date',
            'address'                 => 'required|string',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
        ]);

        $mechanic = auth()->user()->mechanic;
        $mechanic->update($validated);

        return redirect()->route('mechanic.dashboard')->with('success', 'Profil profesional berhasil dilengkapi.');
    }
}
