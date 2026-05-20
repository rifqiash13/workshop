<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactFormSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_submission_fails_without_turnstile(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'contact' => 'budi@domain.com',
            'message' => 'Halo Ari Motor!',
        ]);

        $response->assertSessionHas('error', 'Verifikasi keamanan (Turnstile) diperlukan.');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_submission_fails_with_invalid_turnstile(): void
    {
        // Mock the Cloudflare verification to return fail
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $response = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'contact' => 'budi@domain.com',
            'message' => 'Halo Ari Motor!',
            'cf-turnstile-response' => 'fake-invalid-token',
        ]);

        $response->assertSessionHas('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_submission_succeeds_with_valid_turnstile(): void
    {
        // Mock the Cloudflare verification to return success
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $response = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'contact' => 'budi@domain.com',
            'message' => 'Halo Ari Motor!',
            'cf-turnstile-response' => 'fake-valid-token',
        ]);

        $response->assertSessionHas('success', 'Pesan Anda telah berhasil dikirim! Kami akan segera menghubungi Anda.');
        
        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@domain.com',
            'message' => 'Halo Ari Motor!',
        ]);
    }
}
