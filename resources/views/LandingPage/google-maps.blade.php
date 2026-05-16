<!-- Google Maps -->
<section class="lp-section" style="background: #f8fafc;">
    <div class="lp-container">
        <div class="section-header">
            <div class="label">Lokasi</div>
            <h2>Temukan Bengkel Kami</h2>
            <p>Jl. Basmol Raya No.23, RT.11/RW.6, Kembangan Utara, Kec. Kembangan, Kota Jakarta Barat 11610</p>
        </div>
        <div style="border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            @php
                $lat = $settings['workshop_latitude'] ?? '-6.1687';
                $lng = $settings['workshop_longitude'] ?? '106.7450';
            @endphp
            <iframe
                src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=16&output=embed"
                width="100%"
                height="450"
                style="border:0; display: block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
