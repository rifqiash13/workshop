<div class="grid grid-cols-2 gap-3.5 md:gap-5 xl:grid-cols-4">
    @foreach($statCards as $stat)
        <div class="rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-3.5 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-6 flex flex-col justify-between">
            <div>
                <div class="mb-2.5 sm:mb-4 flex items-start justify-between gap-1.5 md:gap-4">
                    <div class="min-w-0">
                        <h2 class="text-[10px] min-[360px]:text-xs sm:text-sm md:text-base font-bold tracking-tight text-zinc-500 dark:text-zinc-400 truncate">{{ $stat['label'] }}</h2>
                    </div>
                    <div class="flex h-7 w-7 sm:h-8 sm:w-8 md:h-10 md:w-10 shrink-0 items-center justify-center rounded-lg sm:rounded-xl md:rounded-2xl bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/></svg>
                    </div>
                </div>
                <div class="text-xl sm:text-2xl md:text-4xl font-extrabold tracking-tight text-zinc-950 dark:text-white">{{ $stat['value'] }}</div>
            </div>
            <div class="mt-2.5 sm:mt-4">
                <span class="{{ toneClass($stat['tone']) }} inline-flex items-center rounded-lg md:rounded-2xl border px-1.5 sm:px-2.5 py-0.5 sm:py-1 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold">
                    {{ $stat['sub'] }}
                </span>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 sm:mt-6 grid gap-4 sm:gap-6 xl:grid-cols-[1.65fr_1fr]">
    {{-- Chart Card --}}
    <div class="rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-6">
        <div class="mb-4 sm:mb-5 flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg md:text-xl font-bold md:font-extrabold tracking-tight text-zinc-950 dark:text-white">Grafik Booking Bulanan</h2>
                <p class="mt-0.5 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Ringkasan performa booking service 12 bulan terakhir</p>
            </div>
            <span class="{{ toneClass('zinc') }} inline-flex items-center rounded-xl border px-2 py-1 text-[10px] sm:text-xs font-bold">2026</span>
        </div>

        <div class="h-56 sm:h-72 rounded-xl sm:rounded-[24px] border border-dashed border-zinc-300 bg-gradient-to-b from-orange-50 to-white p-3 dark:border-zinc-700 dark:from-orange-500/5 dark:to-zinc-900 md:p-6">
            <div class="flex h-full items-end gap-1 sm:gap-2 md:gap-3">
                @php
                    $heights = [36, 52, 44, 60, 55, 72, 68, 78, 82, 74, 88, 96];
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                @endphp

                @foreach($heights as $i => $h)
                    <div class="flex flex-1 flex-col items-center gap-1.5 sm:gap-2">
                        <div class="w-full rounded-t-lg sm:rounded-t-2xl bg-gradient-to-t from-orange-500 to-orange-400 shadow-md" style="height: {{ $h }}%"></div>
                        <div class="text-[9px] min-[360px]:text-[10px] sm:text-[11px] font-bold text-zinc-500">{{ $months[$i] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Sidebar Cards --}}
    <div class="space-y-4 sm:space-y-6">
        {{-- Activity Card --}}
        <div class="rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-6">
            <div class="mb-4 sm:mb-5">
                <h2 class="text-base sm:text-lg md:text-xl font-bold md:font-extrabold tracking-tight text-zinc-950 dark:text-white">Aktivitas Hari Ini</h2>
                <p class="mt-0.5 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Update terbaru aktivitas admin dan operasional bengkel</p>
            </div>

            <div class="space-y-3 sm:space-y-4">
                @foreach([
                    ['Booking baru masuk', '08:15', 'orange'],
                    ['Pelanggan menunggu konfirmasi', '10:20', 'zinc'],
                    ['Sparepart ditambahkan', '12:45', 'orange'],
                    ['Pesan masuk dari kontak', '14:10', 'red'],
                ] as [$label, $time, $tone])
                    <div class="flex items-start gap-2.5 sm:gap-3">
                        <div class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $tone === 'orange' ? 'bg-orange-500' : ($tone === 'red' ? 'bg-red-500' : 'bg-zinc-400') }}"></div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-semibold text-zinc-850 dark:text-zinc-100 truncate">{{ $label }}</div>
                            <div class="text-[10px] sm:text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $time }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Actions Card --}}
        <div class="rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-6">
            <div class="mb-4 sm:mb-5">
                <h2 class="text-base sm:text-lg md:text-xl font-bold md:font-extrabold tracking-tight text-zinc-950 dark:text-white">Quick Actions</h2>
                <p class="mt-0.5 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Akses cepat untuk tugas harian admin</p>
            </div>

            <div class="grid gap-2.5 sm:gap-3">
                @foreach(['Tambah Booking', 'Tambah Layanan', 'Kelola Sparepart'] as $action)
                    <button type="button" class="w-full text-left rounded-xl sm:rounded-2xl bg-zinc-950 px-4 py-2.5 sm:py-3 text-xs sm:text-sm font-bold text-white transition hover:bg-orange-500 dark:bg-white/10 dark:hover:bg-orange-500">
                        {{ $action }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
