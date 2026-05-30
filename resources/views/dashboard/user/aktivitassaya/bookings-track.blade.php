<div class="space-y-6" x-data="{ showCancelModal: false, actionUrl: '' }">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('user.dashboard', ['page' => 'bookings']) }}" class="text-zinc-500 dark:text-zinc-400 hover:text-orange-500 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">{{ Str::startsWith($booking->booking_code, ['INV-', 'POS-']) ? 'Lacak Status Servis' : 'Lacak Status Booking' }}</h2>
            </div>
            <p class="text-sm text-zinc-500 ml-8">{{ Str::startsWith($booking->booking_code, ['INV-', 'POS-']) ? 'Kode Invoice' : 'Kode Booking' }}: <strong class="text-orange-500">{{ $booking->booking_code }}</strong></p>
        </div>
        <div class="flex flex-wrap gap-2 mt-4 sm:mt-0">
            <a href="{{ route('bookings.invoice', $booking->booking_code) }}?print=true" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-zinc-700 bg-zinc-50 border border-zinc-200 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 rounded-xl transition-colors">
                <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318-4.171a3 3 0 0 0 0-5.658L12 5.072 6.34 8.171a3 3 0 0 0 0 5.658m11.318-4.171V13.5a2.25 2.25 0 0 1-2.25 2.25h-6.75a2.25 2.25 0 0 1-2.25-2.25V9.75m11.318-4.171a10.292 10.292 0 0 0-11.318 0M12 31c.24.03.48.062.72.096" />
                </svg>
                Cetak Struk
            </a>
            <a href="{{ route('dashboard.page', ['page' => 'messages', 'booking' => $booking->id]) }}" class="px-4 py-2 text-sm font-bold text-orange-600 border border-orange-200 bg-orange-50 hover:bg-orange-100 rounded-xl transition-colors">Pesan</a>
            @if($booking->status === 'pending')
                <button type="button" @click="actionUrl = '{{ route('user.booking.cancel', $booking->id) }}'; showCancelModal = true" class="px-4 py-2 text-sm font-bold text-zinc-900 dark:text-white bg-red-600 hover:bg-red-500 rounded-xl transition-colors border-none cursor-pointer">
                    Batalkan Booking
                </button>
            @endif
        </div>
    </div>

    <!-- Progress Card -->
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-zinc-900 dark:text-white">Progress Service</h3>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold text-zinc-900 dark:text-white shadow-sm" style="background-color: {{ $booking->status_color }}">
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
                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</span>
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
                @php
                    $servicePoints = floor(($booking->service_total ?? 0) / 1000);
                    $sparepartPoints = floor(($booking->sparepart_total ?? 0) / 2000);
                    $totalAwardedPoints = $servicePoints + $sparepartPoints;
                @endphp
                <div class="flex justify-between items-center pt-2.5 border-t border-dashed border-zinc-150 dark:border-zinc-800 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">Poin Reward yang Diperoleh</span>
                    <span class="font-bold text-[#FF5C1A] flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        @if($booking->status === 'completed')
                            +{{ number_format($totalAwardedPoints, 0, ',', '.') }} Poin (Telah Ditambahkan)
                        @else
                            +{{ number_format($totalAwardedPoints, 0, ',', '.') }} Poin (Estimasi)
                        @endif
                    </span>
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
                    <span class="text-zinc-600 dark:text-zinc-400">{{ $sparepart->name }} <span class="text-xs text-zinc-500 dark:text-zinc-400">(x{{ $sparepart->pivot->quantity }})</span></span>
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
            @php
                $filteredTracking = $booking->trackingHistory->filter(function($track) use ($booking) {
                    if (!$booking->pickup_delivery) {
                        return !in_array($track->status, [
                            'pickup_on_the_way', 
                            'vehicle_picked_up', 
                            'delivery_on_the_way', 
                            'delivered', 
                            'checking', 
                            'waiting_sparepart', 
                            'almost_done'
                        ]);
                    }
                    return true;
                });
            @endphp
            @foreach($filteredTracking->values() as $index => $track)
            <div class="relative pb-8 last:pb-0">
                @if($index !== $filteredTracking->count() - 1)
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
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 font-medium">Diperbarui oleh: {{ $track->updated_by }}</div>
                    </div>
                    <div class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800/50 px-2.5 py-1 rounded-md self-start">
                        {{ $track->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- GLASSMORPHIC CONFIRMATION MODAL -->
    <div 
        x-show="showCancelModal" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-md"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;"
    >
        <!-- Modal Content Box -->
        <div 
            @click.outside="showCancelModal = false"
            class="w-full max-w-md rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.08)] bg-white dark:bg-[#0D1018]/90 backdrop-blur-2xl p-6 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.7)] text-center transform transition-all"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        >
            <!-- Warning Icon -->
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-500/10 text-red-500 border border-red-500/20 shadow-[0_0_20px_rgba(239,68,68,0.15)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>

            <!-- Header -->
            <h3 class="text-lg font-extrabold text-zinc-900 dark:text-[#F0F2F7] tracking-tight">Batalkan Booking?</h3>
            <p class="mt-2 text-sm text-zinc-500 dark:text-[#7A8099] leading-relaxed">
                Apakah Anda yakin ingin membatalkan booking service ini? Tindakan ini tidak dapat dibatalkan kembali setelah dikonfirmasi.
            </p>

            <!-- Buttons -->
            <div class="mt-6 flex items-center gap-3">
                <button 
                    @click="showCancelModal = false" 
                    type="button" 
                    class="flex-1 rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] hover:bg-[#161a29] px-4 py-3.5 text-sm font-bold text-zinc-500 dark:text-[#7A8099] hover:text-zinc-900 dark:text-[#F0F2F7] transition-all cursor-pointer"
                >
                    Kembali
                </button>
                <form :action="actionUrl" method="POST" class="flex-1 m-0">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full rounded-xl bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 px-4 py-3.5 text-sm font-bold text-zinc-900 dark:text-white shadow-[0_4px_16px_rgba(239,68,68,0.2)] transition-all cursor-pointer border-none"
                    >
                        Ya, Batalkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
