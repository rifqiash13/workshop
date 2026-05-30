<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    
    <!-- Financial Overview (Stats Cards) -->
    <div class="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-3">
        @foreach(['daily' => 'Hari Ini', 'weekly' => 'Minggu Ini', 'monthly' => 'Bulan Ini'] as $key => $title)
            <div class="relative overflow-hidden rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-5 sm:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ $title }}</p>
                        <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-[9px] sm:text-[10px] font-bold text-zinc-650 dark:bg-zinc-800 dark:text-zinc-400">{{ $financialData['stats'][$key]['count'] }} Transaksi</span>
                    </div>
                    
                    <div class="mt-4 sm:mt-6 space-y-4">
                        <div>
                            <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold uppercase text-zinc-450 dark:text-zinc-500">Omzet / Pendapatan</p>
                            <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white mt-0.5">
                                Rp {{ number_format($financialData['stats'][$key]['omzet'], 0, ',', '.') }}
                            </h3>
                        </div>
                        
                        <div class="pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold uppercase text-emerald-500">Estimasi Laba Bersih</p>
                                <h4 class="text-sm sm:text-base font-extrabold text-emerald-600 mt-0.5">
                                    Rp {{ number_format($financialData['stats'][$key]['profit'], 0, ',', '.') }}
                                </h4>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-[9px] sm:text-[10px] font-black bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 px-1.5 py-0.5 rounded">
                                    {{ $financialData['stats'][$key]['omzet'] > 0 ? round(($financialData['stats'][$key]['profit'] / $financialData['stats'][$key]['omzet']) * 100, 1) : 0 }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-zinc-50 dark:bg-zinc-800/30"></div>
            </div>
        @endforeach
    </div>

    <!-- Analytics Section -->
    <div class="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-2">
        
        <!-- Top Services -->
        <div class="rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-1.5 sm:p-2 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-4 sm:p-6">
                <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white">Top 5 Performa Layanan</h3>
                <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Berdasarkan total pendapatan jasa yang masuk.</p>
            </div>
            
            <div class="space-y-2 p-2 sm:p-4">
                @forelse($financialData['topServices'] as $service)
                    <div class="flex items-center justify-between rounded-2xl bg-zinc-50 p-4 sm:p-5 dark:bg-zinc-800/50 gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-950/30 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs sm:text-sm text-zinc-900 dark:text-white truncate">{{ $service->name }}</div>
                                <div class="text-[9px] font-bold text-zinc-450 mt-0.5">{{ $service->count }} Unit Selesai</div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-mono text-xs sm:text-sm font-black text-zinc-900 dark:text-white">Rp {{ number_format($service->revenue, 0, ',', '.') }}</div>
                            <div class="mt-1 h-1 w-20 min-[375px]:w-24 sm:w-32 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700 ml-auto">
                                <div class="h-full bg-orange-500" style="width: {{ $financialData['stats']['monthly']['omzet'] > 0 ? ($service->revenue / $financialData['stats']['monthly']['omzet'] * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500 dark:text-zinc-400">Belum ada transaksi selesai.</div>
                @endforelse
            </div>
        </div>

        <!-- Top Spareparts -->
        <div class="rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-1.5 sm:p-2 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-4 sm:p-6">
                <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white">Top 5 Penjualan Sparepart</h3>
                <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Berdasarkan kuantitas barang yang paling laku.</p>
            </div>
            
            <div class="space-y-2 p-2 sm:p-4">
                @forelse($financialData['topSpareparts'] as $item)
                    <div class="flex items-center justify-between rounded-2xl bg-zinc-50 p-4 sm:p-5 dark:bg-zinc-800/50 gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950/30 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs sm:text-sm text-zinc-900 dark:text-white truncate">{{ $item->name }}</div>
                                <div class="text-[9px] font-bold text-zinc-450 mt-0.5">Terjual {{ $item->total_qty }} pcs</div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-mono text-xs sm:text-sm font-black text-zinc-900 dark:text-white">Rp {{ number_format($item->revenue, 0, ',', '.') }}</div>
                            <div class="mt-1 flex justify-end">
                                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[8px] font-black text-emerald-700 dark:bg-emerald-950/30">MOST POPULAR</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500 dark:text-zinc-400">Belum ada sparepart terjual.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Analysis Banner -->
    <div class="relative overflow-hidden rounded-[32px] sm:rounded-[48px] bg-zinc-100 dark:bg-zinc-900 p-6 sm:p-10 md:p-12 text-zinc-900 dark:text-white dark:bg-white dark:text-zinc-900">
        <div class="relative z-10 flex flex-col items-center justify-between gap-6 md:flex-row">
            <div class="max-w-xl">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-black tracking-tight">Analisis Pertumbuhan Bengkel</h3>
                <p class="mt-3 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 font-medium leading-relaxed">
                    Data menunjukkan bahwa **{{ $financialData['topServices'][0]->name ?? 'Layanan Utama' }}** merupakan penyumbang omzet terbesar bulan ini. 
                    Pastikan stok sparepart pendukung tetap terjaga untuk memaksimalkan profit margin.
                </p>
                <div class="mt-6 flex gap-3.5">
                    <div class="rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 p-3.5 backdrop-blur dark:border-zinc-200 dark:bg-zinc-50">
                        <p class="text-[9px] font-black uppercase tracking-widest opacity-50">Avg per Transaksi</p>
                        <p class="mt-0.5 text-base sm:text-lg font-black">Rp {{ $financialData['stats']['monthly']['count'] > 0 ? number_format($financialData['stats']['monthly']['omzet'] / $financialData['stats']['monthly']['count'], 0, ',', '.') : 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="flex h-20 w-20 min-[400px]:h-28 min-[400px]:w-28 sm:h-36 sm:w-36 md:h-48 md:w-48 shrink-0 items-center justify-center rounded-full border-[6px] md:border-8 border-orange-500 bg-orange-500/10 text-orange-500 shadow-[0_0_50px_rgba(249,115,22,0.25)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 min-[400px]:h-12 min-[400px]:w-12 sm:h-16 sm:w-16 md:h-20 md:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </div>
        </div>
        <div class="absolute -bottom-10 -left-10 h-64 w-64 rounded-full bg-orange-600/20 blur-3xl"></div>
    </div>

</div>
