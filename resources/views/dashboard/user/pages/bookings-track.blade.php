<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('user.dashboard', ['page' => 'bookings']) }}" class="text-zinc-400 hover:text-orange-500 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Lacak Status Booking</h2>
            </div>
            <p class="text-sm text-zinc-500 ml-8">Kode Booking: <strong class="text-orange-500">{{ $booking->booking_code }}</strong></p>
        </div>
        <div class="flex flex-wrap gap-2 mt-4 sm:mt-0">
            <a href="{{ route('user.page', ['page' => 'messages', 'booking' => $booking->id]) }}" class="px-4 py-2 text-sm font-bold text-orange-600 border border-orange-200 bg-orange-50 hover:bg-orange-100 rounded-xl transition-colors">💬 Pesan</a>
        </div>
    </div>

    <!-- Progress Card -->
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-zinc-900 dark:text-white">Progress Service</h3>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold text-white shadow-sm" style="background-color: {{ $booking->status_color }}">
                {{ $booking->status_label }}
            </span>
        </div>
        <div class="h-3 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
            <div class="h-full rounded-full transition-all duration-500" style="width: {{ $booking->status_percentage }}%; background-color: {{ $booking->status_color }}"></div>
        </div>
        <div class="mt-2 text-right text-xs font-semibold text-zinc-500">{{ $booking->status_percentage }}%</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Vehicle Info Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="font-bold text-orange-500 mb-4">Informasi Kendaraan</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Merek & Tipe</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Tahun</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->vehicle_year ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Plat Nomor</span>
                    <span class="font-semibold text-zinc-900 dark:text-white uppercase">{{ $booking->license_plate }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-zinc-500 dark:text-zinc-400">Jadwal</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->booking_date->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Cost Breakdown Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="font-bold text-orange-500 mb-4">Rincian Biaya Estimasi</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Biaya Layanan</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Biaya Sparepart</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($booking->sparepart_total, 0, ',', '.') }}</span>
                </div>
                @if($booking->pickup_delivery)
                <div class="flex justify-between items-center pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Antar Jemput ({{ $booking->pickup_distance_km }} KM)</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between items-center pt-1">
                    <span class="font-bold text-zinc-900 dark:text-white">Total Keseluruhan</span>
                    <span class="font-black text-lg text-orange-500">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($booking->services->count() || $booking->spareparts->count())
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if($booking->services->count())
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="font-bold text-orange-500 mb-4">Layanan</h3>
            <div class="space-y-3">
                @foreach($booking->services as $service)
                <div class="flex justify-between items-center text-sm pb-2 border-b border-zinc-50 dark:border-zinc-800/50 last:border-0 last:pb-0">
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $service->name }}</span>
                    <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($booking->spareparts->count())
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="font-bold text-orange-500 mb-4">Sparepart Diganti</h3>
            <div class="space-y-3">
                @foreach($booking->spareparts as $sparepart)
                <div class="flex justify-between items-center text-sm pb-2 border-b border-zinc-50 dark:border-zinc-800/50 last:border-0 last:pb-0">
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $sparepart->name }} <span class="text-xs text-zinc-400">(x{{ $sparepart->pivot->quantity }})</span></span>
                    <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($sparepart->pivot->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Tracking History Timeline -->
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <h3 class="font-bold text-orange-500 mb-6">Riwayat Status</h3>
        
        <div class="relative pl-3 sm:pl-4">
            @foreach($booking->trackingHistory as $index => $track)
            <div class="relative pb-8 last:pb-0">
                @if($index !== $booking->trackingHistory->count() - 1)
                    <div class="absolute left-[-11px] top-6 bottom-[-8px] w-0.5 bg-zinc-200 dark:bg-zinc-700"></div>
                @endif
                
                <div class="absolute left-[-17px] top-1.5 h-3.5 w-3.5 rounded-full border-2 border-white dark:border-zinc-900 {{ $index === 0 ? 'bg-orange-500 shadow-[0_0_0_3px_rgba(249,115,22,0.2)]' : 'bg-zinc-300 dark:bg-zinc-600' }}"></div>
                
                <div class="ml-4 flex flex-col sm:flex-row sm:justify-between sm:items-start gap-1 sm:gap-4">
                    <div>
                        <div class="font-bold text-sm text-zinc-900 dark:text-white">{{ $track->status_label }}</div>
                        @if($track->description)
                            <div class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">{{ $track->description }}</div>
                        @endif
                        @if($track->photos)
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach($track->photos as $photo)
                                    <a href="{{ Storage::url($photo) }}" target="_blank">
                                        <img src="{{ Storage::url($photo) }}" class="h-16 w-16 object-cover rounded-lg border border-zinc-200 hover:opacity-80 transition-opacity">
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        <div class="text-xs text-zinc-400 mt-2 font-medium">Diperbarui oleh: {{ $track->updated_by }}</div>
                    </div>
                    <div class="text-xs font-semibold text-zinc-400 bg-zinc-50 dark:bg-zinc-800/50 px-2.5 py-1 rounded-md self-start">
                        {{ $track->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
