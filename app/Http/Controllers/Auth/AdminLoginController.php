<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900; // 15 minutes lockout

    /**
     * Show the admin login form.
     */
    public function show()
    {
        // Already authenticated admins go directly to dashboard
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('authadmin.login');
    }

    /**
     * Handle admin login attempt with rate limiting.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'cf-turnstile-response' => app()->environment('local', 'testing') ? ['nullable'] : ['required', new \App\Rules\Turnstile],
        ], [
            'cf-turnstile-response.required' => 'Verifikasi keamanan (Turnstile) diperlukan.',
        ]);

        // ── Rate Limiting ──────────────────────────────────────
        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('email'))
                ->with('lockout', true)
                ->withErrors([
                    'email' => "Terlalu banyak percobaan. Coba lagi dalam " . ceil($seconds / 60) . " menit.",
                ]);
        }

        // ── Attempt Login ─────────────────────────────────────
        $user = User::where('email', $request->email)->first();

        // Verify user exists, password correct, AND has admin role
        if (
            ! $user ||
            ! Hash::check($request->password, $user->password) ||
            ! $user->isAdmin()
        ) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            // Generic error — don't reveal whether email exists
            throw ValidationException::withMessages([
                'email' => 'Kredensial tidak valid atau Anda tidak memiliki akses admin.',
            ]);
        }

        // ── Success ───────────────────────────────────────────
        RateLimiter::clear($throttleKey);

        Auth::login($user, remember: false); // No remember-me for admins
        $request->session()->regenerate();

        // Log the admin login for audit trail
        logger()->info('Admin login', [
            'user_id'    => $user->id,
            'email'      => $user->email,
            'ip'         => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Build a unique throttle key per IP + email combination.
     */
    private function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('email')) . '|' . $request->ip()
        );
    }
}
