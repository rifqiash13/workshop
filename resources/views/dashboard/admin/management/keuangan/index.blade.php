<div class="space-y-8 animate-in fade-in duration-700">
    
    <!-- Financial Overview (Stats Cards) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @foreach(['daily' => 'Hari Ini', 'weekly' => 'Minggu Ini', 'monthly' => 'Bulan Ini'] as $key => $title)
            <div class="relative overflow-hidden rounded-[40px] border border-zinc-200 bg-white p-8 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">{{ $title }}</p>
                        <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-[10px] font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">{{ $financialData['stats'][$key]['count'] }} Transaksi</span>
                    </div>
                    
                    <div class="mt-6 space-y-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase text-zinc-500">Omzet / Total Pendapatan</p>
                            <h3 class="text-3xl font-black text-zinc-900 dark:text-white">
                                Rp {{ number_format($financialData['stats'][$key]['omzet'], 0, ',', '.') }}
                            </h3>
                        </div>
                        
                        <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800">
                            <p class="text-[10px] font-bold uppercase text-emerald-500">Estimasi Laba Bersih</p>
                            <h4 class="text-xl font-black text-emerald-600">
                                Rp {{ number_format($financialData['stats'][$key]['profit'], 0, ',', '.') }}
                            </h4>
                            <p class="mt-1 text-[9px] font-medium text-zinc-400 italic">Margin: {{ $financialData['stats'][$key]['omzet'] > 0 ? round(($financialData['stats'][$key]['profit'] / $financialData['stats'][$key]['omzet']) * 100, 1) : 0 }}%</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-zinc-50 dark:bg-zinc-800/30"></div>
            </div>
        @endforeach
    </div>

    <!-- Analytics Section -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        
        <!-- Top Services -->
        <div class="rounded-[40px] border border-zinc-200 bg-white p-2 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-8">
                <h3 class="text-xl font-black tracking-tight text-zinc-900 dark:text-white">Top 5 Performa Layanan</h3>
                <p class="mt-1 text-sm text-zinc-500">Berdasarkan total pendapatan jasa yang masuk.</p>
            </div>
            
            <div class="space-y-2 p-4">
                @forelse($financialData['topServices'] as $service)
                    <div class="flex items-center justify-between rounded-3xl bg-zinc-50 p-5 dark:bg-zinc-800/50">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-950/30">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            </div>
                            <div>
                                <div class="font-black text-zinc-900 dark:text-white">{{ $service->name }}</div>
                                <div class="text-[10px] font-bold text-zinc-500">{{ $service->count }} Unit Selesai</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-mono text-sm font-black text-zinc-900 dark:text-white">Rp {{ number_format($service->revenue, 0, ',', '.') }}</div>
                            <div class="mt-1 h-1.5 w-32 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                                <div class="h-full bg-orange-500" style="width: {{ $financialData['stats']['monthly']['omzet'] > 0 ? ($service->revenue / $financialData['stats']['monthly']['omzet'] * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-zinc-500">Belum ada transaksi selesai.</div>
                @endforelse
            </div>
        </div>

        <!-- Top Spareparts -->
        <div class="rounded-[40px] border border-zinc-200 bg-white p-2 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-8">
                <h3 class="text-xl font-black tracking-tight text-zinc-900 dark:text-white">Top 5 Penjualan Sparepart</h3>
                <p class="mt-1 text-sm text-zinc-500">Berdasarkan kuantitas barang yang paling laku.</p>
            </div>
            
            <div class="space-y-2 p-4">
                @forelse($financialData['topSpareparts'] as $item)
                    <div class="flex items-center justify-between rounded-3xl bg-zinc-50 p-5 dark:bg-zinc-800/50">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950/30">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            </div>
                            <div>
                                <div class="font-black text-zinc-900 dark:text-white">{{ $item->name }}</div>
                                <div class="text-[10px] font-bold text-zinc-500">Terjual {{ $item->total_qty }} pcs</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-mono text-sm font-black text-zinc-900 dark:text-white">Rp {{ number_format($item->revenue, 0, ',', '.') }}</div>
                            <div class="mt-1 flex justify-end">
                                <span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[9px] font-black text-emerald-700 dark:bg-emerald-900/30">MOST POPULAR</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-zinc-500">Belum ada sparepart terjual.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Analysis Banner -->
    <div class="relative overflow-hidden rounded-[48px] bg-zinc-900 p-12 text-white dark:bg-white dark:text-zinc-900">
        <div class="relative z-10 flex flex-col items-center justify-between gap-8 md:flex-row">
            <div class="max-w-xl">
                <h3 class="text-3xl font-black tracking-tight">Analisis Pertumbuhan Bengkel</h3>
                <p class="mt-4 text-zinc-400 dark:text-zinc-500 font-medium">
                    Data menunjukkan bahwa **{{ $financialData['topServices'][0]->name ?? 'Layanan Utama' }}** merupakan penyumbang omzet terbesar bulan ini. 
                    Pastikan stok sparepart pendukung tetap terjaga untuk memaksimalkan profit margin.
                </p>
                <div class="mt-8 flex gap-4">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur dark:border-zinc-200 dark:bg-zinc-50">
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-50">Avg per Transaksi</p>
                        <p class="mt-1 text-xl font-black">Rp {{ $financialData['stats']['monthly']['count'] > 0 ? number_format($financialData['stats']['monthly']['omzet'] / $financialData['stats']['monthly']['count'], 0, ',', '.') : 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="flex h-48 w-48 items-center justify-center rounded-full border-8 border-orange-500 bg-orange-500/10 text-orange-500 shadow-[0_0_50px_rgba(249,115,22,0.3)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </div>
        </div>
        <div class="absolute -bottom-10 -left-10 h-64 w-64 rounded-full bg-orange-600/20 blur-3xl"></div>
    </div>

</div>
