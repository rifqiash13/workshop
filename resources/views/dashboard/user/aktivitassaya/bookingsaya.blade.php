<div class="space-y-6" x-data="{ showCancelModal: false, actionUrl: '' }">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Daftar Booking</h2>
            <p class="text-sm text-zinc-500">Menampilkan histori booking service Anda.</p>
        </div>
        <a href="{{ route('user.booking.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600 focus:ring-4 focus:ring-orange-500/20">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Booking Baru
        </a>
    </div>



    @if($myBookings->isEmpty())
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-50 text-orange-500 dark:bg-orange-500/10">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Belum Ada Booking</p>
                <p class="mt-1 text-sm text-zinc-500">Anda belum pernah melakukan booking service.</p>
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                    <thead class="bg-zinc-50 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:bg-zinc-800/50">
                        <tr>
                            <th class="px-6 py-4">Kode Transaksi / Booking</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">Kendaraan</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @foreach($myBookings as $booking)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-white dark:bg-zinc-800/50">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-zinc-900 dark:text-white">{{ $booking->booking_code }}</div>
                                    <div class="text-xs text-zinc-500">{{ $booking->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                                    <div class="text-xs text-zinc-500">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</div>
                                    <div class="text-xs uppercase text-zinc-500">{{ $booking->license_plate }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-orange-500">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</div>
                                    @php
                                        $servicePoints = floor(($booking->service_total ?? 0) / 1000);
                                        $sparepartPoints = floor(($booking->sparepart_total ?? 0) / 2000);
                                        $totalAwardedPoints = $servicePoints + $sparepartPoints;
                                    @endphp
                                    <div class="text-[10px] font-bold text-[#FF5C1A] mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        @if($booking->status === 'completed')
                                            +{{ number_format($totalAwardedPoints, 0, ',', '.') }} Poin (Didapat)
                                        @else
                                            +{{ number_format($totalAwardedPoints, 0, ',', '.') }} Poin (Estimasi)
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold text-zinc-900 dark:text-white shadow-sm" style="background: {{ $booking->status_color }}">
                                        {{ $booking->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('user.booking.track', $booking->booking_code) }}" class="inline-flex items-center gap-1 text-xs font-bold text-orange-500 hover:text-orange-600 transition-colors">
                                            Lacak Status
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                        @if($booking->status === 'completed')
                                            <a href="{{ route('bookings.invoice', $booking->booking_code) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200 transition-colors bg-zinc-100 dark:bg-white/5 border border-zinc-200 dark:border-white/10 px-2 py-1.5 rounded-lg">
                                                Invoice Digital
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h2m2 4h6a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2zm6-12V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v4"/></svg>
                                            </a>
                                        @endif
                                        @if($booking->status === 'pending')
                                            <button type="button" @click="actionUrl = '{{ route('user.booking.cancel', $booking->id) }}'; showCancelModal = true" class="inline-flex items-center gap-1 text-xs font-bold text-red-500 hover:text-red-400 transition-colors bg-transparent border-none p-0 cursor-pointer">
                                                Batalkan
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
        </div>
    @endif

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
