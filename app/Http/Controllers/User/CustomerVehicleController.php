<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CustomerVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerVehicleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:100',
            'license_plate' => 'required|string|max:20',
            'year' => 'nullable|string|max:4',
            'engine_number' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
        ]);

        CustomerVehicle::create([
            'user_id' => Auth::id(),
            'brand' => $request->brand,
            'model' => $request->model,
            'license_plate' => strtoupper(str_replace(' ', '', $request->license_plate)),
            'year' => $request->year,
            'engine_number' => $request->engine_number,
            'color' => $request->color,
        ]);

        return redirect()->back()->with('success', 'Kendaraan berhasil ditambahkan ke garasi virtual Anda.');
    }

    public function update(Request $request, CustomerVehicle $vehicle)
    {
        if ($vehicle->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:100',
            'license_plate' => 'required|string|max:20',
            'year' => 'nullable|string|max:4',
            'engine_number' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
        ]);

        $vehicle->update([
            'brand' => $request->brand,
            'model' => $request->model,
            'license_plate' => strtoupper(str_replace(' ', '', $request->license_plate)),
            'year' => $request->year,
            'engine_number' => $request->engine_number,
            'color' => $request->color,
        ]);

        return redirect()->back()->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(CustomerVehicle $vehicle)
    {
        if ($vehicle->user_id !== Auth::id()) {
            abort(403);
        }

        $vehicle->delete();
        return redirect()->back()->with('success', 'Kendaraan berhasil dihapus dari garasi Anda.');
    }
}
