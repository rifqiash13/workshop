<x-layouts.guest-layout :title="'Layanan Servis Motor - Ari Motor'">
    <!-- Hero Section -->
    <section class="lp-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="lp-badge">Servis & Perawatan</div>
            <h1>Layanan <span style="color: var(--primary);">Bengkel</span> Profesional</h1>
            <p style="max-width: 700px; margin: 0 auto; color: #94a3b8; font-size: 18px; line-height: 1.8;">
                Kami menyediakan berbagai macam layanan perawatan dan perbaikan motor dengan standar kualitas tinggi dan teknisi berpengalaman.
            </p>
        </div>
    </section>

    <!-- Services by Category -->
    @php
        $categories = $services->groupBy('category');
    @endphp

    <section class="lp-section" style="background: var(--bg-light);">
        <div class="lp-container">
            @foreach($categories as $categoryKey => $items)
                @php
                    $categoryLabel = App\Models\Service::CATEGORIES[$categoryKey] ?? $categoryKey;
                @endphp
                <div style="margin-bottom: 80px;">
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 32px;">
                        <h2 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">{{ $categoryLabel }}</h2>
                        <div style="flex-grow: 1; height: 1px; background: var(--border);"></div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 32px;">
                        @foreach($items as $service)
                            <div class="lp-card" style="display: flex; flex-direction: column;">
                                <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
                                    <div style="width: 56px; height: 56px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                        @if($service->icon)
                                            {!! $service->icon !!}
                                        @else
                                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        @endif
                                    </div>
                                    @if($service->estimated_duration)
                                        <span style="font-size: 13px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 4px 12px; border-radius: 99px;">{{ $service->estimated_duration }}</span>
                                    @endif
                                </div>
                                <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 12px; color: var(--text-dark);">{{ $service->name }}</h3>
                                <p style="color: var(--text-body); font-size: 15px; line-height: 1.7; margin-bottom: 24px; flex-grow: 1;">{{ $service->description }}</p>
                                
                                <div style="border-top: 1px solid var(--border); padding-top: 24px; display: flex; align-items: center; justify-content: space-between;">
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Biaya Jasa</div>
                                        <div style="font-size: 20px; font-weight: 800; color: var(--primary);">
                                            @if($service->price > 0)
                                                Rp {{ number_format($service->price, 0, ',', '.') }}
                                            @else
                                                Kontak Admin
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('user.booking.create') }}" class="btn-primary" style="padding: 10px 24px; font-size: 14px;">Booking</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="lp-section" style="background: white;">
        <div class="lp-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 60px; align-items: center;">
                <div>
                    <h2 style="font-size: 36px; font-weight: 800; margin-bottom: 24px; color: var(--text-dark); letter-spacing: -0.02em;">Mengapa Servis di <span style="color: var(--primary);">Ari Motor?</span></h2>
                    <p style="color: var(--text-body); line-height: 1.8; margin-bottom: 32px;">Kami memastikan setiap motor yang masuk mendapatkan penanganan terbaik sesuai Standar Operasional Prosedur (SOP) yang ketat.</p>
                    
                    <div style="display: grid; gap: 20px;">
                        <div style="display: flex; gap: 16px;">
                            <div style="width: 24px; height: 24px; color: #22c55e; flex-shrink: 0;"><svg fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                            <p style="font-weight: 600;">Mekanik berpengalaman lebih dari 10 tahun.</p>
                        </div>
                        <div style="display: flex; gap: 16px;">
                            <div style="width: 24px; height: 24px; color: #22c55e; flex-shrink: 0;"><svg fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                            <p style="font-weight: 600;">Peralatan modern dan lengkap.</p>
                        </div>
                        <div style="display: flex; gap: 16px;">
                            <div style="width: 24px; height: 24px; color: #22c55e; flex-shrink: 0;"><svg fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                            <p style="font-weight: 600;">Garansi servis untuk setiap pengerjaan.</p>
                        </div>
                    </div>
                </div>
                <div style="background: var(--bg-light); border-radius: 32px; padding: 48px; border: 1px dashed var(--primary); text-align: center;">
                    <div style="font-size: 48px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">15+</div>
                    <div style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 24px;">Tahun Pengalaman</div>
                    <p style="color: var(--text-body); margin-bottom: 32px;">Berdiri sejak 2006, kami telah melayani ribuan pelanggan dengan berbagai merk motor (Honda, Yamaha, Suzuki, Kawasaki).</p>
                    <a href="{{ route('contact') }}" class="btn-primary" style="background: var(--text-dark); box-shadow: none;">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </section>

    @include('LandingPage.cta')
</x-layouts.guest-layout>