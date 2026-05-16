<!-- Services Section -->
<section id="layanan" class="lp-section" style="background: #f8fafc;">
    <div class="lp-container">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 48px; gap: 24px; flex-wrap: wrap;">
            <div style="max-width: 600px;">
                <div class="lp-badge">Feature Services</div>
                <h2 style="font-size: 36px; font-weight: 800; margin-bottom: 16px; color: var(--text-dark); letter-spacing: -0.02em;">Layanan Unggulan Kami</h2>
                <p style="color: var(--text-body); font-size: 17px; line-height: 1.8;">Perawatan rutin terbaik untuk menjaga performa motor Anda tetap prima setiap hari.</p>
            </div>
            <a href="{{ route('services') }}" class="btn-primary" style="background: none; border: 2px solid var(--primary); color: var(--primary); box-shadow: none; padding: 12px 28px;">
                Lihat Semua Layanan &rarr;
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 32px;">
            @foreach($services as $service)
            <div class="lp-card" style="display: flex; flex-direction: column;">
                <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="width: 56px; height: 56px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        @if($service->icon)
                            {!! $service->icon !!}
                        @else
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        @endif
                    </div>
                </div>
                <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 12px; color: var(--text-dark);">{{ $service->name }}</h3>
                <p style="color: var(--text-body); font-size: 15px; line-height: 1.7; margin-bottom: 24px; flex-grow: 1;">{{ Str::limit($service->description, 100) }}</p>
                
                <div style="border-top: 1px solid var(--border); padding-top: 24px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Mulai Dari</div>
                        <div style="font-size: 20px; font-weight: 800; color: var(--primary);">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('user.booking.create') }}" class="btn-primary" style="padding: 10px 24px; font-size: 14px;">Booking</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
