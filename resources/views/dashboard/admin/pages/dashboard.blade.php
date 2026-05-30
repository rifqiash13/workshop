<div class="space-y-6">
    {{-- Header & Intro --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-950 dark:text-white">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Ringkasan performa bengkel, keuangan, dan operasional Anda hari ini.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bookings') }}" class="inline-flex items-center justify-center rounded-xl bg-zinc-50 dark:bg-zinc-950 px-4 py-2.5 text-sm font-bold text-zinc-900 dark:text-white transition-all hover:bg-orange-500 dark:bg-white dark:text-zinc-950 dark:hover:bg-orange-500 dark:hover:text-white shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Booking Baru
            </a>
            <a href="{{ route('admin.pos.index') }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm font-bold text-zinc-700 transition-all hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                Buka POS
            </a>
        </div>
    </div>

    {{-- Financial Overview --}}
    @if(isset($financialData['stats']))
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([
            ['label' => 'Hari Ini', 'data' => $financialData['stats']['daily']],
            ['label' => 'Minggu Ini', 'data' => $financialData['stats']['weekly']],
            ['label' => 'Bulan Ini', 'data' => $financialData['stats']['monthly']],
        ] as $period)
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-gradient-to-br from-emerald-500/10 to-transparent blur-2xl"></div>
                
                <h3 class="text-sm font-bold text-zinc-500 dark:text-zinc-400 mb-4 tracking-wider uppercase">{{ $period['label'] }}</h3>
                
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400 mb-1">
                            <span>Total Omzet</span>
                            <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $period['data']['count'] }} Transaksi</span>
                        </div>
                        <div class="text-2xl font-extrabold text-zinc-900 dark:text-white">
                            Rp {{ number_format($period['data']['omzet'], 0, ',', '.') }}
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <div class="flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400 mb-1">
                            <span>Estimasi Laba Kotor</span>
                        </div>
                        <div class="text-lg font-bold text-emerald-600 dark:text-emerald-400">
                            Rp {{ number_format($period['data']['profit'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    {{-- Operational Stats --}}
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach($statCards as $stat)
            <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between group hover:border-orange-500/30 transition-colors">
                <div>
                    <div class="mb-3 flex items-start justify-between gap-4">
                        <h2 class="text-xs sm:text-sm font-bold tracking-tight text-zinc-500 dark:text-zinc-400">{{ $stat['label'] }}</h2>
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-zinc-50 text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50 dark:text-zinc-500 group-hover:text-orange-500 group-hover:bg-orange-50 dark:group-hover:bg-orange-500/10 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-950 dark:text-white">{{ $stat['value'] }}</div>
                </div>
                <div class="mt-4">
                    <span class="{{ toneClass($stat['tone']) }} inline-flex items-center rounded-lg border px-2 py-0.5 text-[10px] sm:text-xs font-bold">
                        {{ $stat['sub'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detailed Views --}}
    <div class="grid gap-6 xl:grid-cols-2">
        {{-- Recent Bookings --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-lg font-bold text-zinc-950 dark:text-white">Booking Terbaru</h2>
                <a href="{{ route('admin.bookings') }}" class="text-sm font-bold text-orange-500 hover:text-orange-600">Lihat Semua</a>
            </div>

            @if(isset($recentBookings) && $recentBookings->count() > 0)
                <div class="space-y-3">
                    @foreach($recentBookings as $booking)
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-zinc-50 dark:hover:bg-white dark:bg-zinc-800/50 transition-colors border border-transparent hover:border-zinc-200 dark:hover:border-zinc-700">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $booking->user->name ?? 'Pelanggan Tamu' }}</div>
                                    <div class="text-xs text-zinc-500">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }} ({{ $booking->license_plate }})</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold text-zinc-900 dark:text-white">{{ $booking->booking_date->format('d M') }}, {{ substr($booking->booking_time, 0, 5) }}</div>
                                <div class="text-[10px] font-semibold text-zinc-500 mt-1 uppercase">{{ $booking->status_label }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                    Belum ada data booking terbaru.
                </div>
            @endif
        </div>

        {{-- Top Services & Spareparts --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col gap-6">
            
            {{-- Top Spareparts --}}
            <div>
                <h2 class="text-lg font-bold text-zinc-950 dark:text-white mb-4">Top 5 Sparepart (Berdasarkan Omzet)</h2>
                @if(isset($financialData['topSpareparts']) && $financialData['topSpareparts']->count() > 0)
                    <div class="space-y-3">
                        @foreach($financialData['topSpareparts'] as $sp)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600 dark:bg-orange-500/10 dark:text-orange-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $sp->name }}</div>
                                        <div class="text-[10px] text-zinc-500">Terjual: {{ $sp->total_qty }} pcs</div>
                                    </div>
                                </div>
                                <div class="text-sm font-bold text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($sp->revenue, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-4 text-center text-sm text-zinc-500 dark:text-zinc-400">Belum ada data penjualan sparepart.</div>
                @endif
            </div>

            {{-- Divider --}}
            <div class="h-px w-full bg-zinc-100 dark:bg-zinc-800"></div>

            {{-- Top Services --}}
            <div>
                <h2 class="text-lg font-bold text-zinc-950 dark:text-white mb-4">Tipe Kendaraan Paling Sering Diservis</h2>
                @if(isset($financialData['topServices']) && $financialData['topServices']->count() > 0)
                    <div class="space-y-3">
                        @foreach($financialData['topServices'] as $sv)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $sv->name ?: 'Tidak Diketahui' }}</div>
                                        <div class="text-[10px] text-zinc-500">Total Servis: {{ $sv->count }}</div>
                                    </div>
                                </div>
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">
                                    Rp {{ number_format($sv->revenue, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-4 text-center text-sm text-zinc-500 dark:text-zinc-400">Belum ada data servis terselesaikan.</div>
                @endif
            </div>

        </div>
    </div>
</div>
