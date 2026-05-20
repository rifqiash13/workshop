<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactFormSecurityTest extends TestCase
{
    use RefreshDatabase;

    /* ─── Contact Form Turnstile Security ────────────────────────────────────── */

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

    /* ─── Booking Tracking Turnstile Security ────────────────────────────────── */

    public function test_booking_track_fails_without_turnstile(): void
    {
        $response = $this->post(route('booking.track.submit'), [
            'booking_code' => 'ARI-2026-0001',
        ]);

        $response->assertSessionHas('error', 'Verifikasi keamanan (Turnstile) diperlukan.');
    }

    public function test_booking_track_fails_with_invalid_turnstile(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $response = $this->post(route('booking.track.submit'), [
            'booking_code' => 'ARI-2026-0001',
            'cf-turnstile-response' => 'fake-invalid-token',
        ]);

        $response->assertSessionHas('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    }

    public function test_booking_track_succeeds_with_valid_turnstile(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $response = $this->post(route('booking.track.submit'), [
            'booking_code' => 'ARI-2026-0001',
            'cf-turnstile-response' => 'fake-valid-token',
        ]);

        $response->assertRedirect(route('booking.track', ['bookingCode' => 'ARI-2026-0001']));
    }

    /* ─── Admin Login Turnstile Security ─────────────────────────────────────── */

    public function test_admin_login_fails_without_turnstile(): void
    {
        $user = User::create([
            'name' => 'Admin Ari',
            'email' => 'admin@arimotor.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@arimotor.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
        $this->assertGuest();
    }

    public function test_admin_login_fails_with_invalid_turnstile(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $user = User::create([
            'name' => 'Admin Ari',
            'email' => 'admin@arimotor.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@arimotor.com',
            'password' => 'password123',
            'cf-turnstile-response' => 'fake-invalid-token',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
        $this->assertGuest();
    }

    public function test_admin_login_succeeds_with_valid_turnstile(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $user = User::create([
            'name' => 'Admin Ari',
            'email' => 'admin@arimotor.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@arimotor.com',
            'password' => 'password123',
            'cf-turnstile-response' => 'fake-valid-token',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
