<!-- CTA Section -->
<section class="lp-section" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="lp-container">
        <div style="max-width: 640px; margin: 0 auto;">
            <h2 style="font-size: clamp(28px, 4vw, 40px); font-weight: 800; margin-bottom: 20px; letter-spacing: -0.02em; color: white;">Siap Booking Service?</h2>
            <p style="font-size: 17px; color: #94a3b8; margin-bottom: 40px; line-height: 1.8;">Nikmati layanan service motor profesional dengan teknisi berpengalaman dan spare part berkualitas tinggi.</p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('user.booking.create') }}" class="lp-btn-primary">
                    Booking Sekarang
                </a>
                <a href="https://wa.me/{{ $settings['workshop_whatsapp'] ?? '6281234567890' }}" target="_blank" class="nav-outline" style="padding: 14px 28px; border-radius: 999px;">
                    WhatsApp Kami
                </a>
            </div>
        </div>
    </div>
</section>
