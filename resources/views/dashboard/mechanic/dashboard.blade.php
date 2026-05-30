<div class="space-y-6">

    <!-- Estimasi Gaji -->
    <section>
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2rem] p-6 text-zinc-900 dark:text-white shadow-lg shadow-emerald-500/20">
            <p class="text-emerald-100 text-xs font-semibold uppercase tracking-widest mb-1">Estimasi Gaji Bulan Ini</p>
            <h2 class="text-3xl font-black mb-4 tracking-tight">Rp {{ number_format($estimatedTotal, 0, ',', '.') }}</h2>
            
            <div class="bg-black/20 rounded-2xl p-4 space-y-2 text-sm font-medium">
                <div class="flex justify-between items-center">
                    <span class="text-emerald-100">Kehadiran ({{ $presentCount }}x)</span>
                    <span>Rp {{ number_format($baseSalary, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-emerald-100">Komisi Servis ({{ $commissionRate }}%)</span>
                    <span>Rp {{ number_format($commission, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Grid -->
    <section class="grid grid-cols-2 gap-4">
        <div class="dash-card rounded-3xl p-5 shadow-sm flex flex-col justify-between">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-2xl font-black text-zinc-900 dark:text-[#F0F2F7]">{{ $completedCount }}</h3>
                <p class="text-[11px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider mt-1">Servis Selesai</p>
            </div>
        </div>

        <div class="dash-card rounded-3xl p-5 shadow-sm flex flex-col justify-between">
            <div class="w-10 h-10 rounded-xl bg-orange-500/10 text-orange-500 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h3 class="text-2xl font-black text-zinc-900 dark:text-[#F0F2F7]">{{ $presentCount }}</h3>
                <p class="text-[11px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider mt-1">Hari Hadir</p>
            </div>
        </div>
    </section>

</div>
