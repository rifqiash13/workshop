<!-- Contact Section -->
<section class="lp-section" style="background: #ffffff;">
    <div class="lp-container">
        <div class="section-header">
            <div class="label">Informasi</div>
            <h2>Hubungi Kami</h2>
            <p>Kami siap membantu Anda dengan layanan service terbaik. Kunjungi bengkel kami atau hubungi melalui kanal di bawah ini.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
            <div class="lp-card" style="text-align: center; padding: 48px 32px;">
                <div class="lp-icon-wrap" style="margin: 0 auto 24px;">
                    <svg width="24" height="24" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 style="font-weight: 700; margin-bottom: 12px; font-size: 18px; color: var(--text);">Alamat</h3>
                <p style="color: var(--text-soft); font-size: 15px; line-height: 1.7;">Jl. Basmol Raya No.23, RT.11/RW.6, Kembangan Utara, Kec. Kembangan, Jakarta Barat 11610</p>
            </div>
            <div class="lp-card" style="text-align: center; padding: 48px 32px;">
                <div class="lp-icon-wrap" style="margin: 0 auto 24px;">
                    <svg width="24" height="24" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <h3 style="font-weight: 700; margin-bottom: 12px; font-size: 18px; color: var(--text);">Telepon</h3>
                <p style="color: var(--text-soft); font-size: 15px;">{{ $settings['workshop_phone'] ?? '021-12345678' }}</p>
            </div>
            <div class="lp-card" style="text-align: center; padding: 48px 32px;">
                <div class="lp-icon-wrap" style="margin: 0 auto 24px;">
                    <svg width="24" height="24" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 style="font-weight: 700; margin-bottom: 12px; font-size: 18px; color: var(--text);">Jam Operasional</h3>
                <p style="color: var(--text-soft); font-size: 15px; line-height: 1.7;">Senin – Kamis: 07:00 – 17:00<br>Sabtu – Minggu: 07:00 – 17:00<br><span style="color: var(--muted);">Jumat: Tutup</span></p>
            </div>
        </div>
    </div>
</section>
