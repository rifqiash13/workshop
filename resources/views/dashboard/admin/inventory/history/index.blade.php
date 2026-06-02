<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    </div>

    {{-- Filter Bar --}}
    <div class="dashboard-card md:rounded-[40px] p-4 sm:p-6">
        <form action="{{ route('admin.inventory.history.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            
            <div class="w-full sm:w-auto flex-1 min-w-[200px]">
                <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-zinc-500">Filter Sparepart</label>
                <div class="relative">
                    <select name="sparepart_id" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
                        <option value="">Semua Barang</option>
                        @foreach($spareparts as $item)
                            <option value="{{ $item->id }}" {{ request('sparepart_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }} (SKU: {{ $item->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="w-full sm:w-auto">
                <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-zinc-500">Jenis Transaksi</label>
                <div class="relative">
                    <select name="type" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
                        <option value="">Semua Jenis</option>
                        <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk (Restock)</option>
                        <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar (Penjualan)</option>
                        <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian (Opname)</option>
                    </select>
                </div>
            </div>

            <div class="w-full sm:w-auto">
                <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-zinc-500">Mulai Tanggal</label>
                <input type="date" name="date_start" value="{{ request('date_start') }}" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
            </div>

            <div class="w-full sm:w-auto">
                <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-zinc-500">Sampai Tanggal</label>
                <input type="date" name="date_end" value="{{ request('date_end') }}" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
            </div>

            <div class="w-full sm:w-auto flex gap-2">
                <button type="submit" class="rounded-xl bg-orange-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-orange-700 active:scale-95 shadow-sm shadow-orange-600/20">
                    Terapkan
                </button>
                <a href="{{ route('admin.inventory.history.index') }}" class="flex items-center justify-center rounded-xl bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="dashboard-card overflow-hidden md:rounded-[32px]">
        {{-- Desktop Table --}}
        <div class="hidden xl:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Barang</th>
                        <th class="px-6 py-4 text-center">Tipe</th>
                        <th class="px-6 py-4 text-center">Masuk / Keluar</th>
                        <th class="px-6 py-4 text-center">Saldo Akhir</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-right">Aktor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($transactions as $txn)
                    <tr class="transition-all hover:bg-zinc-50/80 dark:hover:bg-white/[0.01] dark:bg-zinc-800/40">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $txn->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] font-medium text-zinc-500">{{ $txn->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white line-clamp-1 max-w-[200px]">{{ $txn->sparepart->name }}</div>
                            <div class="text-[10px] font-medium text-zinc-500 truncate">{{ $txn->sparepart->sku }}</div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($txn->type === 'in')
                                <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">Masuk</span>
                            @elseif($txn->type === 'out')
                                <span class="rounded bg-orange-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-orange-600 dark:bg-orange-900/30 dark:text-orange-400">Keluar</span>
                            @else
                                <span class="rounded bg-indigo-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400">Opname</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($txn->quantity > 0)
                                <div class="text-sm font-black text-emerald-500">+{{ $txn->quantity }}</div>
                            @elseif($txn->quantity < 0)
                                <div class="text-sm font-black text-red-500">{{ $txn->quantity }}</div>
                            @else
                                <div class="text-sm font-black text-zinc-500">0</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $txn->balance }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-700 dark:text-zinc-300 text-xs truncate max-w-[150px]">{{ $txn->reference_number ?? '-' }}</div>
                            <div class="text-[10px] text-zinc-500 max-w-[150px] truncate" title="{{ $txn->notes }}">{{ $txn->notes ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="font-medium text-zinc-700 dark:text-zinc-300 text-xs">{{ $txn->user ? $txn->user->name : 'Sistem' }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400">
                            Tidak ada data transaksi yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile & Tablet Cards --}}
        <div class="block xl:hidden divide-y divide-zinc-100 dark:divide-zinc-800">
            @forelse($transactions as $txn)
                <div class="p-4 sm:p-5 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-sm sm:text-base text-zinc-900 dark:text-white line-clamp-1">{{ $txn->sparepart->name }}</div>
                            <div class="text-[10px] sm:text-xs text-zinc-500 truncate">SKU: {{ $txn->sparepart->sku }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            @if($txn->type === 'in')
                                <span class="rounded bg-emerald-100 px-2 sm:px-2.5 py-0.5 sm:py-1 text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">Masuk</span>
                            @elseif($txn->type === 'out')
                                <span class="rounded bg-orange-100 px-2 sm:px-2.5 py-0.5 sm:py-1 text-[10px] font-black uppercase tracking-wider text-orange-600 dark:bg-orange-900/30 dark:text-orange-400">Keluar</span>
                            @else
                                <span class="rounded bg-indigo-100 px-2 sm:px-2.5 py-0.5 sm:py-1 text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400">Opname</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-[10px] sm:text-xs bg-zinc-50 dark:bg-zinc-800/50 p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-zinc-100 dark:border-zinc-700/50">
                        <div>
                            <span class="text-zinc-500 block mb-0.5">Perubahan</span>
                            @if($txn->quantity > 0)
                                <span class="font-black text-emerald-500 text-xs sm:text-sm">+{{ $txn->quantity }}</span>
                            @elseif($txn->quantity < 0)
                                <span class="font-black text-red-500 text-xs sm:text-sm">{{ $txn->quantity }}</span>
                            @else
                                <span class="font-black text-zinc-500 text-xs sm:text-sm">0</span>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="text-zinc-500 block mb-0.5">Saldo Akhir</span>
                            <span class="font-bold text-zinc-900 dark:text-white text-xs sm:text-sm">{{ $txn->balance }}</span>
                        </div>
                        <div class="col-span-2 text-right mt-1.5 sm:mt-2 border-t border-zinc-200 dark:border-zinc-700 pt-2">
                            <span class="text-zinc-500 block mb-0.5">Waktu</span>
                            <span class="font-bold text-zinc-900 dark:text-white text-xs sm:text-sm">{{ $txn->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        @if($txn->reference_number || $txn->notes)
                            <div class="col-span-2 pt-2 mt-2 border-t border-zinc-200 dark:border-zinc-700">
                                @if($txn->reference_number)
                                    <div class="font-bold text-zinc-700 dark:text-zinc-300">Ref: {{ $txn->reference_number }}</div>
                                @endif
                                @if($txn->notes)
                                    <div class="text-zinc-500 mt-0.5">{{ $txn->notes }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400 text-sm">
                    Tidak ada data transaksi yang ditemukan.
                </div>
            @endforelse
        </div>
        
        @if($transactions->hasPages())
        <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
