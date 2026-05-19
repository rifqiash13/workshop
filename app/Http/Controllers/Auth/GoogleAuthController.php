<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth consent screen.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google callback — find or create user.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        // Only allow users with verified Google emails
        if (! $googleUser->getEmail()) {
            return redirect()->route('login')
                ->with('error', 'Email Google Anda tidak dapat diverifikasi.');
        }

        // ── Find user by google_id OR by email ───────────────────
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // If user already exists (e.g. manual registration), link Google ID
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $user->avatar ?: $googleUser->getAvatar(),
            ]);
        } else {
            // Create a brand new user
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'email_verified_at' => now(),    // Google accounts are pre-verified
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'role'              => 'user',   // Always assign 'user' — never promote via OAuth
                'password'          => null,     // OAuth users don't have passwords
            ]);
        }

        // Block if somehow an admin tries to use Google OAuth
        if ($user->isAdmin()) {
            return redirect()->route('login')
                ->with('error', 'Akun admin tidak dapat menggunakan login Google. Gunakan halaman admin.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
