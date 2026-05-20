<x-landingpage.layout :title="'Tracking ' . $booking->booking_code . ' - Ari Motor'">
    @push('styles')
    @include('landingpage.section.styles')
    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
    @endpush
    <section class="lp-section" style="padding-top: 80px; padding-bottom: 80px;">
        <div class="lp-container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="section-label" style="text-align: center;">Status Service</div>
                <h2 class="section-title" style="text-align: center; margin-bottom: 8px;">Detail <span style="color: var(--orange);">Booking</span></h2>
                <p style="text-align: center; margin-bottom: 16px; color: var(--text-dim);">Kode Booking: <strong style="color: var(--orange);">{{ $booking->booking_code }}</strong></p>
                <div style="text-align: center; margin-bottom: 32px;">
                    <a href="{{ route('bookings.invoice', $booking->booking_code) }}?print=true" target="_blank" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700; padding: 10px 24px; text-decoration: none; border-radius: 12px;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318-4.171a3 3 0 0 0 0-5.658L12 5.072 6.34 8.171a3 3 0 0 0 0 5.658m11.318-4.171V13.5a2.25 2.25 0 0 1-2.25 2.25h-6.75a2.25 2.25 0 0 1-2.25-2.25V9.75m11.318-4.171a10.292 10.292 0 0 0-11.318 0M12 31c.24.03.48.062.72.096" />
                        </svg>
                        Cetak Struk / Download PDF
                    </a>
                </div>

                <!-- Progress Bar -->
                <div class="dark-card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="font-size: 16px; font-weight: 700; color: var(--text);">Progress Service</h3>
                        <span style="background: {{ $booking->status_color }}; color: white; padding: 4px 14px; border-radius: 100px; font-size: 13px; font-weight: 600;">
                            {{ $booking->status_label }}
                        </span>
                    </div>
                    <div style="background: rgba(255,255,255,0.05); border-radius: 100px; height: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05);">
                        <div style="background: var(--orange); height: 100%; width: {{ $booking->status_percentage }}%; border-radius: 100px; transition: width 0.5s ease; box-shadow: 0 0 10px var(--orange-dim);"></div>
                    </div>
                    <div style="text-align: right; font-size: 13px; color: var(--text-dim); margin-top: 6px;">{{ $booking->status_percentage }}%</div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <!-- Vehicle Info -->
                    <div class="dark-card">
                        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: var(--orange);">Informasi Kendaraan</h3>
                        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Merek:</span>
                                <span style="font-weight: 600; color: var(--text);">{{ $booking->vehicle_brand }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Tipe:</span>
                                <span style="font-weight: 600; color: var(--text);">{{ $booking->vehicle_type }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Plat Nomor:</span>
                                <span style="font-weight: 600; color: var(--text);">{{ $booking->license_plate }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Tanggal:</span>
                                <span style="font-weight: 600; color: var(--text);">{{ $booking->booking_date->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="dark-card">
                        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: var(--orange);">Rincian Biaya</h3>
                        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Biaya Layanan:</span>
                                <span style="font-weight: 600; color: var(--text);">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Biaya Sparepart:</span>
                                <span style="font-weight: 600; color: var(--text);">Rp {{ number_format($booking->sparepart_total, 0, ',', '.') }}</span>
                            </div>
                            @if($booking->pickup_delivery)
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Antar Jemput ({{ $booking->pickup_distance_km }} KM):</span>
                                <span style="font-weight: 600; color: var(--text);">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 8px; display: flex; justify-content: space-between;">
                                <span style="font-weight: 700; color: var(--text);">Total:</span>
                                <span style="font-weight: 800; color: var(--orange); font-size: 18px;">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
            </div>

            <!-- Services -->
            @if($booking->services->count())
            <div class="dark-card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: var(--orange);">Layanan</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($booking->services as $service)
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px;">
                        <span style="color: var(--text);">{{ $service->name }}</span>
                        <span style="font-weight: 600; color: var(--text);">Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Spareparts -->
            @if($booking->spareparts->count())
            <div class="dark-card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: var(--orange);">Sparepart Diganti</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($booking->spareparts as $sparepart)
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px;">
                        <span style="color: var(--text);">{{ $sparepart->name }} (x{{ $sparepart->pivot->quantity }})</span>
                        <span style="font-weight: 600; color: var(--text);">Rp {{ number_format($sparepart->pivot->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Tracking History -->
            <div class="dark-card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; color: var(--orange);">Riwayat Status</h3>
                <div style="position: relative; padding-left: 28px;">
                    @foreach($booking->trackingHistory as $index => $track)
                    <div style="position: relative; padding-bottom: 24px; {{ $index === $booking->trackingHistory->count() - 1 ? '' : 'border-left: 2px solid rgba(255,255,255,0.1);' }} margin-left: 6px; padding-left: 24px;">
                        <div style="position: absolute; left: -8px; top: 2px; width: 16px; height: 16px; border-radius: 50%; {{ $index === 0 ? 'background: var(--orange); box-shadow: 0 0 10px var(--orange-dim);' : 'background: rgba(255,255,255,0.2); border: 2px solid var(--bg);' }}"></div>
                        <div style="font-weight: 600; font-size: 14px; color: var(--text);">{{ $track->status_label }}</div>
                        @if($track->description)
                            <div style="color: var(--text-dim); font-size: 13px; margin-top: 2px;">{{ $track->description }}</div>
                        @endif
                        <div style="color: var(--text-muted); font-size: 12px; margin-top: 4px;">{{ $track->created_at->format('d M Y, H:i') }} - {{ $track->updated_by }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div style="text-align: center; margin-top: 32px;">
                <a href="{{ route('booking.track.search') }}" class="btn-outline">← Cari Booking Lain</a>
            </div>
        </div>
    </section>
</x-landingpage.layout>
