<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Turnstile implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Bypass Turnstile validation in local or testing environments to prevent local verification issues
        if (app()->environment('local', 'testing')) {
            return;
        }

        $secret = config('services.turnstile.secret_key');

        if (empty($value)) {
            $fail('Verifikasi keamanan (Turnstile) diperlukan.');
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->withoutVerifying() // Menghindari masalah sertifikat SSL lokal
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);

            if (!$response->successful() || !$response->json('success')) {
                $fail('Verifikasi keamanan gagal. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            $fail('Gagal melakukan verifikasi keamanan. Silakan coba beberapa saat lagi.');
        }
    }
}
