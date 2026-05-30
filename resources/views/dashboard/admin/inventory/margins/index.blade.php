<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-3.5 md:gap-5 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Total HPP Barang</p>
                <h3 class="mt-1 text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Rp {{ number_format($statCards['totalHpp'] ?? 0, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-2 text-[10px] sm:text-xs font-bold text-zinc-500">Total modal keseluruhan stok saat ini</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-emerald-500">Total Nilai Barang</p>
                <h3 class="mt-1 text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Rp {{ number_format($statCards['totalSellingValue'] ?? 0, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-2 text-[10px] sm:text-xs font-bold text-emerald-600">Estimasi nilai jual jika semua stok terjual</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-orange-500">Potensi Margin</p>
                <h3 class="mt-1 text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Rp {{ number_format($statCards['totalMargin'] ?? 0, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-2 text-[10px] sm:text-xs font-bold text-orange-600">Total keuntungan kotor (profit)</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-blue-500">Rata-rata Margin</p>
                <h3 class="mt-1 text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">{{ number_format($statCards['avgMarginPercentage'] ?? 0, 2, ',', '.') }}%</h3>
            </div>
            <div class="mt-2 text-[10px] sm:text-xs font-bold text-blue-600">Persentase profit keseluruhan</div>
        </div>
    </div>

    {{-- Top Controls --}}
    <div class="flex flex-col sm:flex-row justify-between gap-4">
        {{-- Search --}}
        <form action="{{ route('admin.inventory.margins.index') }}" method="GET" class="relative w-full sm:max-w-md shrink-0">
            <svg class="absolute left-3.5 top-1/2 h-4.5 w-4.5 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau part number..." class="w-full rounded-2xl border border-zinc-200 bg-white py-3 pl-10 pr-4 text-sm font-medium outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-orange-500" autocomplete="off">
        </form>

        {{-- Actions --}}
        <div class="flex gap-3">
            <a href="{{ route('admin.inventory.margins.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-orange-600 px-6 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 focus:outline-none focus:ring-4 focus:ring-orange-500/20 active:scale-95 no-underline">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Set Margin
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[32px] border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                <thead class="bg-zinc-50/80 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
                    <tr>
                        <th class="px-6 py-5">Barang</th>
                        <th class="px-6 py-5">Harga Modal (HPP)</th>
                        <th class="px-6 py-5 text-center">Margin (%)</th>
                        <th class="px-6 py-5 text-right">Harga Jual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse($spareparts as $sp)
                        <tr class="transition hover:bg-zinc-50 dark:hover:bg-white dark:bg-zinc-800/30">
                            <td class="px-6 py-4">
                                <p class="font-extrabold text-zinc-900 dark:text-white">{{ $sp->name }}</p>
                                <code class="mt-1 inline-block rounded-lg bg-zinc-100 px-2 py-0.5 text-[10px] font-bold text-zinc-500 dark:bg-zinc-800">{{ $sp->sku ?? $sp->part_number }}</code>
                            </td>
                            <td class="px-6 py-4 font-bold text-zinc-700 dark:text-zinc-300">
                                Rp {{ number_format($sp->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                                    {{ $sp->margin_percentage ?? 0 }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-black text-emerald-600 dark:text-emerald-400 text-lg">
                                    Rp {{ number_format($sp->price, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-sm text-zinc-500">
                                Tidak ada data sparepart.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($spareparts->hasPages())
            <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                {{ $spareparts->links() }}
            </div>
        @endif
    </div>
</div>
