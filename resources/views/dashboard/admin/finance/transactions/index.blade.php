<div class="space-y-6">

    {{-- Filter Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Daftar Transaksi Masuk</h2>
            <p class="text-xs sm:text-sm text-zinc-500">Monitor dan analisis histori transaksi serta rincian omzet bengkel Anda</p>
        </div>
        <div class="flex items-center gap-3 self-end sm:self-auto">
            <form method="GET" action="{{ route('admin.finance.transactions.index') }}" class="flex items-center gap-2">
                <select name="month" class="rounded-xl border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-700 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $filterMonth == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create(null, $m, 1)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="rounded-xl border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-700 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                    @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="p-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 rounded-xl dark:bg-zinc-800 dark:hover:bg-zinc-800 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Overview Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-[24px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-emerald-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="font-bold text-sm text-zinc-500 dark:text-zinc-400">Total Pendapatan (Omzet)</span>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400">
                    Rp {{ number_format($grossRevenue, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-zinc-400 mt-2 font-medium">Omzet kotor bulan {{ Carbon\Carbon::create(null, $filterMonth, 1)->format('F') }} {{ $filterYear }}</p>
            </div>
        </div>

        <div class="rounded-[24px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-blue-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="font-bold text-sm text-zinc-500 dark:text-zinc-400">Pendapatan Jasa Servis</span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-blue-600 dark:text-blue-400">
                    Rp {{ number_format($revenueService, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-zinc-400 mt-2 font-medium">Dari total {{ $completedBookings->count() }} servis selesai</p>
            </div>
        </div>

        <div class="rounded-[24px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600 dark:bg-orange-500/10 dark:text-orange-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <span class="font-bold text-sm text-zinc-500 dark:text-zinc-400">Penjualan Sparepart</span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-orange-600 dark:text-orange-400">
                    Rp {{ number_format($revenueSpareparts, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-zinc-400 mt-2 font-medium">Omzet kotor dari penjualan suku cadang</p>
            </div>
        </div>
    </div>

    {{-- Main Financial Breakout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Daily Revenue Chart --}}
        <div class="lg:col-span-1 rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-5">
            <div>
                <h3 class="font-extrabold text-sm text-zinc-900 dark:text-white">Analisis Pendapatan Harian</h3>
                <p class="text-[11px] text-zinc-400 mt-0.5">Tren omzet per hari dalam bulan {{ Carbon\Carbon::create(null, $filterMonth, 1)->format('F') }}</p>
            </div>

            @if($dailyRevenue->isEmpty())
                <div class="py-16 text-center">
                    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-50 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"/></svg>
                    </div>
                    <p class="font-bold text-xs text-zinc-600 dark:text-zinc-400">Belum ada data pendapatan harian</p>
                </div>
            @else
                <div class="space-y-3 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($dailyRevenue->sortKeys() as $day => $amount)
                        <div class="p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/20 dark:bg-zinc-800/10 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-xs text-zinc-800 dark:text-zinc-200">{{ $day }}</span>
                                <span class="font-black text-xs text-zinc-900 dark:text-white">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                            </div>
                            
                            {{-- Visual progress bar --}}
                            @php
                                $maxAmount = $dailyRevenue->max();
                                $percentage = $maxAmount > 0 ? ($amount / $maxAmount) * 100 : 0;
                            @endphp
                            <div class="w-full bg-zinc-200 dark:bg-zinc-800 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right: Transactions Table --}}
        <div class="lg:col-span-2 rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-5">
            <div class="flex items-center justify-between border-b border-dashed border-zinc-200 dark:border-zinc-800 pb-4">
                <div>
                    <h3 class="font-extrabold text-base text-zinc-900 dark:text-white">Daftar Transaksi Masuk (Pendapatan)</h3>
                    <p class="text-[11px] sm:text-xs text-zinc-400">Histori transaksi servis yang sudah selesai pada bulan ini</p>
                </div>
                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-[#FF5C1A]/10 text-[#FF5C1A] rounded-full">
                    Sistem Kasir POS
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                    <thead class="bg-zinc-50 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:bg-zinc-800/50">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Tanggal & Jam</th>
                            <th class="px-4 py-3">Kode Booking</th>
                            <th class="px-4 py-3">Pelanggan / Kendaraan</th>
                            <th class="px-4 py-3 text-right">Jasa Servis</th>
                            <th class="px-4 py-3 text-right">Sparepart</th>
                            <th class="px-4 py-3 text-right rounded-r-xl">Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($completedBookings as $booking)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->completed_at)->format('d M Y') }}</div>
                                    <div class="text-xs text-zinc-500">{{ \Carbon\Carbon::parse($booking->completed_at)->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-bold text-orange-500">
                                    {{ $booking->booking_code }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->user->name ?? 'Walk-in' }}</div>
                                    <div class="text-[10px] sm:text-xs text-zinc-500 uppercase">{{ $booking->license_plate }} ({{ $booking->vehicle_brand }})</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    {{ number_format($booking->service_total, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    {{ number_format($booking->sparepart_total, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-black text-emerald-600 dark:text-emerald-400">
                                    {{ number_format($booking->grand_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-zinc-500">
                                    Belum ada transaksi masuk pada bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #d4d4d8; /* zinc-300 */
        border-radius: 20px;
    }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #3f3f46; /* zinc-700 */
    }
</style>
