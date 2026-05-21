<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Rules\Turnstile;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function index()
    {
        return view('landingpage.page.kontak');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'contact' => 'required|string|max:255',
                'message' => 'required|string',
                'cf-turnstile-response' => app()->environment('local', 'testing') ? ['nullable'] : ['required', new Turnstile],
            ], [
                'cf-turnstile-response.required' => 'Verifikasi keamanan (Turnstile) diperlukan.',
            ]);
        } catch (ValidationException $e) {
            return back()->withInput()->with('error', $e->validator->errors()->first());
        }

        $isEmail = filter_var($validated['contact'], FILTER_VALIDATE_EMAIL);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $isEmail ? $validated['contact'] : null,
            'phone' => !$isEmail ? $validated['contact'] : null,
            'subject' => 'Pesan dari Form Kontak',
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Pesan Anda telah berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}
