<x-layouts.guest-layout :title="'Layanan Servis Motor Profesional — Ari Motor'">
    @push('styles')
    <style>
        /* Page-specific meta tags via structured data */
        .page-hero {
            background:
                radial-gradient(ellipse 70% 50% at 50% 0%, rgba(249,115,22,0.12), transparent 60%),
                #0a0c10;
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
        .category-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }
        .category-label {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: #f1f5f9;
            white-space: nowrap;
        }
        .category-line {
            flex-grow: 1;
            height: 1px;
            background: rgba(255,255,255,0.08);
        }
    </style>
    @endpush

    @seo(['title' => 'Layanan Servis Motor Profesional | Ari Motor Jakarta Barat', 'description' => 'Layanan servis motor lengkap di Jakarta Barat: service rutin, ganti oli, servis CVT, perbaikan mesin, dan layanan antar jemput. Harga transparan, teknisi bersertifikat.'])

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="section-label">Feature Services</div>
            <h1 class="section-title" style="font-size: clamp(40px, 6vw, 72px); margin-bottom: 20px;">Layanan Unggulan Kami</h1>
            <p class="section-desc" style="margin: 0 auto; max-width: 640px; font-size: 17px;">
                Perawatan rutin terbaik untuk menjaga performa motor Anda tetap prima setiap hari. Teknisi bersertifikat, spare part OEM, harga transparan.
            </p>
        </div>
    </section>

    <!-- Services by Category -->
    @php
        $categories = $services->groupBy('category');
    @endphp

    <section class="lp-section services-section">
        <div class="lp-container">
            @foreach($categories as $categoryKey => $items)
                @php
                    $categoryLabel = App\Models\Service::CATEGORIES[$categoryKey] ?? $categoryKey;
                @endphp
                <div style="margin-bottom: 72px;">
                    <div class="category-header">
                        <span class="category-label">{{ $categoryLabel }}</span>
                        <div class="category-line"></div>
                    </div>

                    <div class="service-grid">
                        @foreach($items as $service)
                        <div class="dark-card service-card reveal">
                            <div class="icon-wrap">
                                @if($service->icon)
                                    {!! $service->icon !!}
                                @else
                                    <svg width="20" height="20" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @endif
                            </div>

                            <h3>{{ $service->name }}</h3>
                            <p>{{ $service->description }}</p>

                            @if($service->estimated_duration)
                            <div style="margin-top: 12px; display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); font-size: 12px; color: #94a3b8; font-weight: 600;">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $service->estimated_duration }}
                            </div>
                            @endif

                            <div class="service-price-row">
                                <div>
                                    <div class="price-label">Mulai Dari</div>
                                    <div class="price-value">
                                        @if($service->price > 0)
                                            Rp {{ number_format($service->price, 0, ',', '.') }}
                                        @else
                                            Hubungi Kami
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('user.booking.create') }}" class="btn-booking">Booking</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @include('LandingPage.cta')
</x-layouts.guest-layout>