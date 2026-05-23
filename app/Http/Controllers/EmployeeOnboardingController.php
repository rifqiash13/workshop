<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mechanic;

class EmployeeOnboardingController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        if ($user->is_profile_completed) {
            return redirect()->route($user->role === 'mechanic' ? 'mechanic.dashboard' : 'admin.dashboard');
        }

        return view('dashboard.onboarding.employee', compact('user'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->is_profile_completed) {
            return redirect()->route($user->role === 'mechanic' ? 'mechanic.dashboard' : 'admin.dashboard');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'nik' => 'required|string|max:20',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:500',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'emergency_contact_relation' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'bank_account_number' => 'required|string|max:255',
        ]);

        $user->update(array_merge($validated, [
            'is_profile_completed' => true
        ]));

        if ($user->role === 'mechanic') {
            Mechanic::updateOrCreate(
                ['email' => $user->email],
                [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'ktp_number' => $user->nik,
                    'address' => $user->address,
                    'emergency_contact_name' => $user->emergency_contact_name,
                    'emergency_contact_phone' => $user->emergency_contact_phone,
                    'birth_date' => $user->birth_date,
                ]
            );
        }

        return redirect()->route($user->role === 'mechanic' ? 'mechanic.dashboard' : 'admin.dashboard')->with('success', 'Profil berhasil dilengkapi!');
    }
}
