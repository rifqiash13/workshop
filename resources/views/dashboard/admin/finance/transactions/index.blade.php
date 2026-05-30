<div class="space-y-6">

    {{-- Filter Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Daftar Transaksi Masuk</h2>
            <p class="text-xs sm:text-sm text-zinc-500">Monitor dan analisis histori transaksi serta rincian omzet bengkel Anda</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <form method="GET" action="{{ route('admin.finance.transactions.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <select name="month" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-zinc-200 bg-white dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] px-3 py-2.5 text-xs font-bold text-zinc-700 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $filterMonth == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create(null, $m, 1)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-zinc-200 bg-white dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] px-3 py-2.5 text-xs font-bold text-zinc-700 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
            <button onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] hover:bg-zinc-100 dark:hover:bg-[#181d2c] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-700 dark:text-zinc-300 rounded-xl text-xs font-bold transition-all shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak
            </button>
        </div>
    </div>

    {{-- Overview Stats - 4 cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-[20px] border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-emerald-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Total Omzet</p>
                <div class="text-xl font-black text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</div>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">{{ Carbon\Carbon::create(null, $filterMonth, 1)->format('F') }} {{ $filterYear }}</p>
            </div>
        </div>
        <div class="rounded-[20px] border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-blue-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Jasa Servis</p>
                <div class="text-xl font-black text-blue-600 dark:text-blue-400 mt-1">Rp {{ number_format($revenueService, 0, ',', '.') }}</div>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">Pendapatan jasa</p>
            </div>
        </div>
        <div class="rounded-[20px] border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-orange-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Kasir POS</p>
                <div class="text-xl font-black text-orange-600 dark:text-orange-400 mt-1">Rp {{ number_format($posRevenue, 0, ',', '.') }}</div>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $posTransactions->count() }} transaksi walk-in</p>
            </div>
        </div>
        <div class="rounded-[20px] border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-purple-500/10 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Booking Online</p>
                <div class="text-xl font-black text-purple-600 dark:text-purple-400 mt-1">Rp {{ number_format($onlineRevenue, 0, ',', '.') }}</div>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $onlineBookings->count() }} booking masuk</p>
            </div>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- SECTION 1: KASIR POS / WALK-IN               --}}
    {{-- ============================================ --}}
    <div class="rounded-[28px] border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-orange-100 dark:border-orange-900/30 bg-orange-50/50 dark:bg-orange-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-sm text-zinc-900 dark:text-white">Transaksi Kasir POS (Walk-In Langsung)</h3>
                    <p class="text-[11px] text-zinc-500">Pembayaran di tempat tanpa booking online</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-black text-orange-600 dark:text-orange-400">Rp {{ number_format($posRevenue, 0, ',', '.') }}</span>
                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400 rounded-full">{{ $posTransactions->count() }} transaksi</span>
            </div>
        </div>

        @if($posTransactions->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="font-bold text-sm text-zinc-600 dark:text-zinc-400">Belum ada transaksi POS bulan ini</p>
            </div>
        @else
            <div class="overflow-x-auto -mx-0">
                <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-400 min-w-[600px]">
                    <colgroup>
                        <col style="width:14%"><col style="width:16%"><col style="width:24%">
                        <col style="width:12%"><col style="width:12%"><col style="width:12%"><col style="width:10%">
                    </colgroup>
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] font-bold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 rounded-tl-none">Tanggal & Jam</th>
                            <th class="px-4 py-3">Kode Transaksi</th>
                            <th class="px-4 py-3">Pelanggan / Kendaraan</th>
                            <th class="px-4 py-3 text-center">Metode Bayar</th>
                            <th class="px-4 py-3 text-right">Jasa</th>
                            <th class="px-4 py-3 text-right">Sparepart</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($posTransactions as $booking)
                            <tr class="transition hover:bg-orange-50/30 dark:hover:bg-orange-900/5">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->completed_at)->format('d M Y') }}</div>
                                    <div class="text-[10px] text-zinc-500">{{ \Carbon\Carbon::parse($booking->completed_at)->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-bold text-orange-500">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-900 dark:text-white truncate">{{ $booking->user->name ?? 'Walk-in' }}</div>
                                    <div class="text-[10px] text-zinc-500 uppercase">{{ $booking->license_plate }} ({{ $booking->vehicle_brand }})</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @php
                                        $pm = $booking->payment_method ?? 'cash';
                                        $pmColors = [
                                            'cash'     => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
                                            'transfer' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
                                            'qris'     => 'bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400',
                                        ];
                                        $color = $pmColors[$pm] ?? $pmColors['cash'];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider {{ $color }}">{{ $pm }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right text-zinc-700 dark:text-zinc-300">{{ number_format($booking->service_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right text-zinc-700 dark:text-zinc-300">{{ number_format($booking->sparepart_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-black text-orange-600 dark:text-orange-400">{{ number_format($booking->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        {{-- Subtotal Row --}}
                        <tr class="bg-orange-50/50 dark:bg-orange-900/10 font-black text-xs">
                            <td colspan="4" class="px-4 py-3 text-right text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Subtotal POS Walk-In</td>
                            <td class="px-4 py-3 text-right text-zinc-800 dark:text-zinc-200">{{ number_format($posTransactions->sum('service_total'), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-zinc-800 dark:text-zinc-200">{{ number_format($posTransactions->sum('sparepart_total'), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-orange-600 dark:text-orange-400">{{ number_format($posRevenue, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ============================================ --}}
    {{-- SECTION 2: BOOKING ONLINE                    --}}
    {{-- ============================================ --}}
    <div class="rounded-[28px] border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-purple-100 dark:border-purple-900/30 bg-purple-50/50 dark:bg-purple-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-sm text-zinc-900 dark:text-white">Transaksi Booking Online</h3>
                    <p class="text-[11px] text-zinc-500">Pelanggan melakukan booking terlebih dahulu melalui aplikasi</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-black text-purple-600 dark:text-purple-400">Rp {{ number_format($onlineRevenue, 0, ',', '.') }}</span>
                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400 rounded-full">{{ $onlineBookings->count() }} booking</span>
            </div>
        </div>

        @if($onlineBookings->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-bold text-sm text-zinc-600 dark:text-zinc-400">Belum ada booking online yang selesai bulan ini</p>
            </div>
        @else
            <div class="overflow-x-auto -mx-0">
                <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-400 min-w-[600px]">
                    <colgroup>
                        <col style="width:14%"><col style="width:16%"><col style="width:22%">
                        <col style="width:12%"><col style="width:12%"><col style="width:12%"><col style="width:12%">
                    </colgroup>
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] font-bold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Tanggal & Jam</th>
                            <th class="px-4 py-3">Kode Booking</th>
                            <th class="px-4 py-3">Pelanggan / Kendaraan</th>
                            <th class="px-4 py-3 text-center">Metode Bayar</th>
                            <th class="px-4 py-3 text-right">Jasa</th>
                            <th class="px-4 py-3 text-right">Sparepart</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($onlineBookings as $booking)
                            <tr class="transition hover:bg-purple-50/30 dark:hover:bg-purple-900/5">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->completed_at)->format('d M Y') }}</div>
                                    <div class="text-[10px] text-zinc-500">{{ \Carbon\Carbon::parse($booking->completed_at)->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-bold text-purple-500">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-900 dark:text-white truncate">{{ $booking->user->name ?? 'Walk-in' }}</div>
                                    <div class="text-[10px] text-zinc-500 uppercase">{{ $booking->license_plate }} ({{ $booking->vehicle_brand }})</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @php
                                        $pm = $booking->payment_method ?? 'cash';
                                        $pmColors = [
                                            'cash'     => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
                                            'transfer' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
                                            'qris'     => 'bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400',
                                        ];
                                        $color = $pmColors[$pm] ?? $pmColors['cash'];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider {{ $color }}">{{ $pm }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right text-zinc-700 dark:text-zinc-300">{{ number_format($booking->service_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right text-zinc-700 dark:text-zinc-300">{{ number_format($booking->sparepart_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-black text-purple-600 dark:text-purple-400">{{ number_format($booking->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        {{-- Subtotal Row --}}
                        <tr class="bg-purple-50/50 dark:bg-purple-900/10 font-black text-xs">
                            <td colspan="4" class="px-4 py-3 text-right text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Subtotal Booking Online</td>
                            <td class="px-4 py-3 text-right text-zinc-800 dark:text-zinc-200">{{ number_format($onlineBookings->sum('service_total'), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-zinc-800 dark:text-zinc-200">{{ number_format($onlineBookings->sum('sparepart_total'), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-purple-600 dark:text-purple-400">{{ number_format($onlineRevenue, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Grand Total Summary --}}
    <div class="rounded-[20px] bg-gradient-to-r from-emerald-600 to-emerald-500 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-[0_8px_24px_rgba(16,185,129,0.25)]">
        <div>
            <p class="text-emerald-100 text-xs font-bold uppercase tracking-wider">Grand Total Omzet Bulan {{ Carbon\Carbon::create(null, $filterMonth, 1)->format('F') }} {{ $filterYear }}</p>
            <p class="text-zinc-900 dark:text-white text-[11px] mt-0.5 opacity-80">POS Walk-In + Booking Online</p>
        </div>
        <div class="text-2xl sm:text-3xl font-black text-zinc-900 dark:text-white">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</div>
    </div>

</div>
