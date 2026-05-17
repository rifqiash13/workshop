<!-- Google Maps Dark Theme -->
<section class="lp-section" style="background: #0a0c10; padding-top: 0;">
    <div class="lp-container">
        @php
            $lat = \App\Models\Setting::get('workshop_latitude') ?: '-6.1687';
            $lng = \App\Models\Setting::get('workshop_longitude') ?: '106.7450';
        @endphp
        <div style="border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.07); box-shadow: 0 24px 64px rgba(0,0,0,0.5);">
            <iframe
                src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=16&output=embed"
                width="100%"
                height="420"
                style="border:0; display: block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
