<x-layouts.guest-layout :title="'Lacak Status Servis - Ari Motor'">
    <!-- Hero Section -->
    <section class="lp-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="lp-badge">Tracking Service</div>
            <h1>Cek Status <span style="color: var(--primary);">Servis Motor</span> Anda</h1>
            <p style="max-width: 700px; margin: 0 auto; color: #94a3b8; font-size: 18px; line-height: 1.8;">
                Pantau progres pengerjaan kendaraan Anda secara real-time. Cukup masukkan kode booking Anda di bawah ini.
            </p>
        </div>
    </section>

    <!-- Tracking Form Section -->
    <section class="lp-section" style="background: var(--bg-light);">
        <div class="lp-container">
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="lp-card" style="padding: 48px;">
                    <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 24px; text-align: center;">Masukkan Kode Booking</h2>
                    
                    <form method="POST" action="{{ route('booking.track.submit') }}">
                        @csrf
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; margin-bottom: 10px; color: var(--text-dark);">Kode Booking</label>
                            <input type="text" name="booking_code" value="{{ old('booking_code') }}" required placeholder="Contoh: ARI-2026-XXXX" 
                                style="width: 100%; padding: 18px; border-radius: 16px; border: 1px solid var(--border); font-size: 16px; outline: none; transition: .2s; text-transform: uppercase;">
                            @error('booking_code')
                                <p style="color: #ef4444; font-size: 13px; margin-top: 8px; font-weight: 600;">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 18px; font-size: 16px;">
                            Cari Progres Servis
                        </button>
                    </form>

                    <div style="margin-top: 32px; padding: 24px; background: var(--bg-light); border-radius: 16px; border: 1px dashed var(--border);">
                        <div style="display: flex; gap: 16px;">
                            <div style="width: 24px; height: 24px; color: var(--primary); flex-shrink: 0;"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6;">Lupa kode booking Anda? Silakan cek nota pendaftaran fisik atau hubungi admin kami melalui WhatsApp untuk bantuan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="lp-section" style="background: white;">
        <div class="lp-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px;">
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: var(--primary-light); color: var(--primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px;">Update Real-time</h3>
                    <p style="color: var(--text-body);">Status diperbarui langsung oleh mekanik kami di workshop.</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: var(--primary-light); color: var(--primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px;">Estimasi Selesai</h3>
                    <p style="color: var(--text-body);">Dapatkan perkiraan waktu kapan motor Anda siap diambil.</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 64px; height: 64px; background: var(--primary-light); color: var(--primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 style="margin-bottom: 12px;">Transparansi Biaya</h3>
                    <p style="color: var(--text-body);">Rincian biaya servis dan spare part yang jelas dan akurat.</p>
                </div>
            </div>
        </div>
    </section>

    @include('LandingPage.cta')
</x-layouts.guest-layout>