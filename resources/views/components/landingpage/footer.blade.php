<footer class="footer">
    <div class="lp-container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; margin-bottom: 48px;">
            <div>
                <h3 style="color:white; font-size: 24px; font-weight: 800; margin-bottom: 24px;"><span style="color:var(--primary)">{{ explode(' ', \App\Models\Setting::get('workshop_name', 'Ari Motor'))[0] }}</span> {{ implode(' ', array_slice(explode(' ', \App\Models\Setting::get('workshop_name', 'Ari Motor')), 1)) }}</h3>
                <p style="line-height: 1.8; margin-bottom: 24px;">{{ \App\Models\Setting::get('workshop_description', 'Bengkel spesialis motor terpercaya sejak 2006. Kami berikan layanan servis terbaik untuk menjaga performa kendaraan Anda tetap prima.') }}</p>
            </div>
            <div>
                <h4 style="color:white; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase;">Navigasi</h4>
                <div style="display: grid; gap: 12px;">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('services') }}">Layanan</a>
                    <a href="{{ route('booking.track.search') }}">Tracking</a>
                    <a href="{{ route('contact') }}">Kontak</a>
                </div>
            </div>
            <div>
                <h4 style="color:white; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase;">Kontak</h4>
                <p style="margin-bottom: 12px;">{{ \App\Models\Setting::get('workshop_address', 'Jl. Basmol Raya No.23, Kembangan Utara, Jakarta Barat 11610') }}</p>
                <p style="margin-bottom: 12px;">{{ \App\Models\Setting::get('workshop_phone', '021-12345678') }}</p>
                <p>{{ \App\Models\Setting::get('workshop_email', 'info@arimotor.com') }}</p>
            </div>
        </div>
        <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.06); text-align: center; font-size: 14px;">
            &copy; {{ date('Y') }} Ari Motor Workshop. All rights reserved.
        </div>
    </div>
</footer>
