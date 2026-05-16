<x-layouts.guest-layout :title="'Tracking ' . $booking->booking_code . ' - Ari Motor'">
    <section style="padding: 40px 24px 80px;">
        <div style="max-width: 900px; margin: 0 auto;">
            <div class="section-title" style="margin-bottom: 32px;">
                <h2>Status <span class="accent">Service</span></h2>
                <p>Kode Booking: <strong style="color: #f97316;">{{ $booking->booking_code }}</strong></p>
            </div>

            <!-- Progress Bar -->
            <div class="card" style="margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h3 style="font-size: 16px; font-weight: 700;">Progress Service</h3>
                    <span style="background: {{ $booking->status_color }}; color: white; padding: 4px 14px; border-radius: 100px; font-size: 13px; font-weight: 600;">
                        {{ $booking->status_label }}
                    </span>
                </div>
                <div style="background: #f0f0f0; border-radius: 100px; height: 12px; overflow: hidden;">
                    <div style="background: #f97316; height: 100%; width: {{ $booking->status_percentage }}%; border-radius: 100px; transition: width 0.5s ease;"></div>
                </div>
                <div style="text-align: right; font-size: 13px; color: #6b7280; margin-top: 6px;">{{ $booking->status_percentage }}%</div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <!-- Vehicle Info -->
                <div class="card">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #f97316;">Informasi Kendaraan</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Merek:</span>
                            <span style="font-weight: 600;">{{ $booking->vehicle_brand }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Tipe:</span>
                            <span style="font-weight: 600;">{{ $booking->vehicle_type }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Plat Nomor:</span>
                            <span style="font-weight: 600;">{{ $booking->license_plate }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Tanggal:</span>
                            <span style="font-weight: 600;">{{ $booking->booking_date->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Cost Breakdown -->
                <div class="card">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #f97316;">Rincian Biaya</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Biaya Layanan:</span>
                            <span style="font-weight: 600;">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Biaya Sparepart:</span>
                            <span style="font-weight: 600;">Rp {{ number_format($booking->sparepart_total, 0, ',', '.') }}</span>
                        </div>
                        @if($booking->pickup_delivery)
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Antar Jemput ({{ $booking->pickup_distance_km }} KM):</span>
                            <span style="font-weight: 600;">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div style="border-top: 2px solid #f97316; padding-top: 8px; display: flex; justify-content: space-between;">
                            <span style="font-weight: 700;">Total:</span>
                            <span style="font-weight: 800; color: #f97316; font-size: 18px;">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services -->
            @if($booking->services->count())
            <div class="card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #f97316;">Layanan</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($booking->services as $service)
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px;">
                        <span>{{ $service->name }}</span>
                        <span style="font-weight: 600;">Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Spareparts -->
            @if($booking->spareparts->count())
            <div class="card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #f97316;">Sparepart Diganti</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($booking->spareparts as $sparepart)
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px;">
                        <span>{{ $sparepart->name }} (x{{ $sparepart->pivot->quantity }})</span>
                        <span style="font-weight: 600;">Rp {{ number_format($sparepart->pivot->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Tracking History -->
            <div class="card" style="margin-top: 24px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #f97316;">Riwayat Status</h3>
                <div style="position: relative; padding-left: 28px;">
                    @foreach($booking->trackingHistory as $index => $track)
                    <div style="position: relative; padding-bottom: 24px; {{ $index === $booking->trackingHistory->count() - 1 ? '' : 'border-left: 2px solid #e5e7eb;' }} margin-left: 6px; padding-left: 24px;">
                        <div style="position: absolute; left: -8px; top: 2px; width: 16px; height: 16px; border-radius: 50%; {{ $index === 0 ? 'background: #f97316;' : 'background: #d1d5db;' }}"></div>
                        <div style="font-weight: 600; font-size: 14px;">{{ $track->status_label }}</div>
                        @if($track->description)
                            <div style="color: #6b7280; font-size: 13px; margin-top: 2px;">{{ $track->description }}</div>
                        @endif
                        <div style="color: #9ca3af; font-size: 12px; margin-top: 4px;">{{ $track->created_at->format('d M Y, H:i') }} - {{ $track->updated_by }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div style="text-align: center; margin-top: 32px;">
                <a href="{{ route('booking.track.search') }}" class="btn-outline">← Cari Booking Lain</a>
            </div>
        </div>
    </section>

    @push('styles')
    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
    @endpush
</x-layouts.guest-layout>
