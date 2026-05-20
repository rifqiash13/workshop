<x-landingpage.layout :title="'Lacak Status Servis - Ari Motor'">
    @push('styles')
    @include('landingpage.section.styles')
    <style>
        .page-hero {
            background:
                radial-gradient(ellipse 70% 50% at 50% 0%, var(--orange-dim), transparent 60%),
                var(--bg);
            padding: 120px 24px 80px;
            position: relative;
            overflow: hidden;
        }
        .page-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }
        .page-hero > .lp-container { position: relative; z-index: 1; }
    </style>
    @endpush
    <!-- Hero Section -->
    <section class="page-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="section-label">Tracking Service</div>
            <h1 class="section-title" style="font-size: clamp(28px, 6vw, 64px); margin-bottom: 20px;">Cek Status <span style="color: var(--orange);">Servis Motor</span> Anda</h1>
            <p class="section-desc" style="max-width: 700px; margin: 0 auto; font-size: 18px; line-height: 1.8;">
                Pantau progres pengerjaan kendaraan Anda secara real-time. Cukup masukkan kode booking Anda di bawah ini.
            </p>
        </div>
    </section>

    <!-- Tracking Form Section -->
    <section class="lp-section" style="background: var(--bg2);">
        <div class="lp-container">
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="dark-card reveal" style="padding: 48px;">
                    <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 24px; text-align: center; color: var(--text);">Masukkan Kode Booking</h2>
                    
                    <form method="POST" action="{{ route('booking.track.submit') }}">
                        @csrf
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; margin-bottom: 10px; color: var(--text-dim);">Kode Booking</label>
                            <input type="text" name="booking_code" value="{{ old('booking_code') }}" required placeholder="Contoh: ARI-2026-XXXX" 
                                class="contact-form-field" style="text-transform: uppercase;">
                            @error('booking_code')
                                <p style="color: #ef4444; font-size: 13px; margin-top: 8px; font-weight: 600;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Cloudflare Turnstile Widget -->
                        <div style="margin-bottom: 20px; display: flex; justify-content: center;">
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="dark"></div>
                        </div>
                        
                        <button type="submit" class="btn-primary-dark" style="width: 100%; justify-content: center; padding: 18px; font-size: 16px;">
                            Cari Progres Servis
                        </button>
                    </form>

                    <div style="margin-top: 32px; padding: 24px; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px dashed var(--border);">
                        <div style="display: flex; gap: 16px;">
                            <div style="width: 24px; height: 24px; color: var(--orange); flex-shrink: 0;"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin: 0;">Lupa kode booking Anda? Silakan cek nota pendaftaran fisik atau hubungi admin kami melalui WhatsApp untuk bantuan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="lp-section" style="background: var(--bg);">
        <div class="lp-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px;">
                <div class="reveal" style="text-align: center;">
                    <div class="icon-wrap" style="margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px; color: var(--text);">Update Real-time</h3>
                    <p style="color: var(--text-muted); margin: 0;">Status diperbarui langsung oleh mekanik kami di workshop.</p>
                </div>
                <div class="reveal" style="text-align: center; transition-delay: 0.1s;">
                    <div class="icon-wrap" style="margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px; color: var(--text);">Estimasi Selesai</h3>
                    <p style="color: var(--text-muted); margin: 0;">Dapatkan perkiraan waktu kapan motor Anda siap diambil.</p>
                </div>
                <div class="reveal" style="text-align: center; transition-delay: 0.2s;">
                    <div class="icon-wrap" style="margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px; color: var(--text);">Transparansi Biaya</h3>
                    <p style="color: var(--text-muted); margin: 0;">Rincian biaya servis dan spare part yang jelas dan akurat.</p>
                </div>
            </div>
        </div>
    </section>

    @include('landingpage.section.ctasection')

    @push('scripts')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endpush
</x-landingpage.layout>