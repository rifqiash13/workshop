<!-- Services Section (Homepage Preview) -->
<section id="layanan" class="lp-section services-section">
    <div class="lp-container">
        <div class="services-header">
            <div class="reveal">
                <div class="section-label">Feature Services</div>
                <h2 class="section-title">Layanan Unggulan Kami</h2>
                <p class="section-desc">Perawatan rutin terbaik untuk menjaga performa motor Anda tetap prima setiap hari.</p>
            </div>
            <a href="{{ route('services') }}" class="btn-ghost-dark reveal" style="flex-shrink: 0;">
                Lihat Semua Layanan &rarr;
            </a>
        </div>

        <div class="service-grid">
            @foreach($services as $service)
            <div class="dark-card service-card reveal">
                <div class="icon-wrap">
                    @if($service->icon)
                        {!! $service->icon !!}
                    @else
                        <svg width="20" height="20" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    @endif
                </div>
                <h3>{{ $service->name }}</h3>
                <p>{{ $service->short_description ?: Str::limit(strip_tags($service->description), 100) }}</p>
                <div class="service-price-row">
                    <div>
                        <div class="price-label">Mulai Dari</div>
                        <div class="price-value">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('user.booking.create') }}" class="btn-booking">Booking</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
