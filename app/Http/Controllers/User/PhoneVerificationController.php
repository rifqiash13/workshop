<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhoneVerificationController extends Controller
{
    /**
     * Tampilkan formulir pengisian nomor WhatsApp.
     */
    public function show()
    {
        $user = Auth::user();

        // Jika user sudah memiliki nomor telepon, langsung arahkan ke dashboard
        if ($user->phone) {
            return redirect()->route('user.dashboard');
        }

        return view('authuser.verify-phone');
    }

    /**
     * Simpan nomor WhatsApp pelanggan ke database.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Validasi input nomor WhatsApp
        $request->validate([
            'phone' => [
                'required',
                'string',
                'regex:/^(08|628|\+628)[0-9]{7,12}$/',
                'unique:users,phone,' . $user->id,
            ]
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp harus berformat Indonesia yang valid (contoh: 0812XXXXXXXX atau 62812XXXXXXXX).',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar di sistem kami.',
        ]);

        // Bersihkan karakter non-numerik (seperti +, spasi, dash) tetapi pertahankan angka
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);

        // Standardisasi: jika dimulai dengan 08, kita bisa menyimpannya sebagai 08 atau 628.
        // Di sini kita biarkan bersih angka saja agar aman dan konsisten dengan validasi.
        $user->update([
            'phone' => $cleanPhone
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Nomor WhatsApp berhasil disimpan! Selamat datang di dashboard AriMotor.');
    }
}
