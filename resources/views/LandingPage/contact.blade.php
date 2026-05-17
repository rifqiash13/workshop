<!-- Contact Info Cards (Homepage) -->
<section class="lp-section" style="background: var(--bg); border-top: 1px solid var(--border);">
    <div class="lp-container">
        <div class="section-header-centered reveal" style="margin-bottom: 48px;">
            <div class="section-label">Informasi</div>
            <h2 class="section-title">Hubungi &amp; Kunjungi Kami</h2>
            <p class="section-desc" style="margin: 0 auto;">Kami siap membantu Anda dengan layanan service terbaik. Kunjungi bengkel kami atau hubungi melalui kanal di bawah ini.</p>
        </div>

        <div class="contact-3col" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
            <div class="dark-card reveal" style="padding: 36px 28px; text-align: center;">
                <div class="icon-wrap" style="margin: 0 auto 20px;">
                    <svg width="22" height="22" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 10px;">Alamat</div>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.8; margin: 0;">{!! nl2br(e(\App\Models\Setting::get('workshop_address', "Jl. Basmol Raya No.23, RT.11/RW.6\nKembangan Utara, Jakarta Barat 11610"))) !!}</p>
            </div>

            <div class="dark-card reveal" style="padding: 36px 28px; text-align: center; transition-delay: 0.1s;">
                <div class="icon-wrap" style="margin: 0 auto 20px;">
                    <svg width="22" height="22" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 10px;">Telepon</div>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0;">{{ \App\Models\Setting::get('workshop_phone', '081293549134') }}</p>
            </div>

            <div class="dark-card reveal" style="padding: 36px 28px; text-align: center; transition-delay: 0.2s;">
                <div class="icon-wrap" style="margin: 0 auto 20px;">
                    <svg width="22" height="22" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 10px;">Jam Operasional</div>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.8; margin: 0;">
                    {{ \App\Models\Setting::get('open_days', 'Senin - Sabtu') }}: <span style="color: var(--green); font-weight: 600;">{{ \App\Models\Setting::get('open_time', '08:00') }} – {{ \App\Models\Setting::get('close_time', '17:00') }}</span><br>
                    <span style="color: #f87171; font-size: 13px; font-weight: 500;">{{ \App\Models\Setting::get('is_open_sunday', '0') == '1' ? 'Minggu Buka' : 'Minggu Tutup' }}</span>
                </p>
            </div>
        </div>
    </div>
</section>
