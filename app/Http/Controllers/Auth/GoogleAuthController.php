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
     * Redirect to Google OAuth consent screen for customers.
     */
    public function redirect()
    {
        session(['is_admin_login' => false]);
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google callback — find or create user.
     */
    public function callback(Request $request)
    {
        $isAdminLogin = session()->get('is_admin_login', false);

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            $fallbackRoute = $isAdminLogin ? 'admin.login' : 'login';
            return redirect()->route($fallbackRoute)
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        // Only allow users with verified Google emails
        if (! $googleUser->getEmail()) {
            $fallbackRoute = $isAdminLogin ? 'admin.login' : 'login';
            return redirect()->route($fallbackRoute)
                ->with('error', 'Email Google Anda tidak dapat diverifikasi.');
        }

        // Retrieve and clear flow type
        $isAdminLogin = session()->pull('is_admin_login', false);

        // Find user by google_id OR by email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        // ── Check if User is a Mechanic ───────────────────────────
        $mechanic = \App\Models\Mechanic::where('email', $googleUser->getEmail())->first();

        if ($mechanic) {
            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $user->avatar ?: $googleUser->getAvatar(),
                    'role'      => 'mechanic',
                ]);
            } else {
                $user = User::create([
                    'name'              => $googleUser->getName(),
                    'email'             => $googleUser->getEmail(),
                    'email_verified_at' => now(),
                    'google_id'         => $googleUser->getId(),
                    'avatar'            => $googleUser->getAvatar(),
                    'role'              => 'mechanic',
                    'password'          => null,
                ]);
            }

            if (!$mechanic->user_id) {
                $mechanic->update(['user_id' => $user->id]);
            }

            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('mechanic.dashboard'));
        }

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

        // ── Admin Login Flow ──────────────────────────────────────
        if ($isAdminLogin) {
            if (! $user->isAdmin()) {
                return redirect()->route('admin.login')
                    ->with('error', 'Akun Google Anda tidak memiliki akses administrator.');
            }

            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // ── Customer Login Flow ───────────────────────────────────
        if ($user->isAdmin()) {
            return redirect()->route('admin.login')
                ->with('error', 'Akun Anda adalah Manajemen/Admin. Silakan masuk melalui portal masuk admin.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('user.dashboard'));
    }

    /**
     * Redirect to Google OAuth consent screen for admins.
     */
    public function adminRedirect()
    {
        session(['is_admin_login' => true]);
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google callback for admins (kept for route compatibility).
     */
    public function adminCallback(Request $request)
    {
        return $this->callback($request);
    }
}
