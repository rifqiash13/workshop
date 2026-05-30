<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900 dark:text-white tracking-tight">Kartu Stok (Riwayat)</h2>
            <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 font-medium">Pantau seluruh pergerakan barang secara detail (masuk, keluar, penyesuaian).</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <form action="{{ route('admin.inventory.history.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            
            <div class="w-full sm:w-auto flex-1 min-w-[200px]">
                <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-zinc-500">Filter Sparepart</label>
                <div class="relative">
                    <select name="sparepart_id" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
                        <option value="">Semua Barang</option>
                        @foreach($spareparts as $item)
                            <option value="{{ $item->id }}" request('sparepart_id') == $item->id ? 'selected' : ''>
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
                        <option value="in" request('type') == 'in' ? 'selected' : ''>Masuk (Restock)</option>
                        <option value="out" request('type') == 'out' ? 'selected' : ''>Keluar (Penjualan)</option>
                        <option value="adjustment" request('type') == 'adjustment' ? 'selected' : ''>Penyesuaian (Opname)</option>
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
                <button type="submit" class="rounded-xl bg-orange-600 px-5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white transition hover:bg-orange-750 active:scale-95 shadow-sm shadow-orange-600/20">
                    Terapkan
                </button>
                <a href="{{ route('admin.inventory.history.index') }}" class="flex items-center justify-center rounded-xl bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="overflow-hidden rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-sm min-w-[900px]">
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
                    <tr class="transition-all hover:bg-zinc-50/80 dark:hover:bg-white dark:bg-zinc-800/40">
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white whitespace-nowrap">{{ $txn->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] font-medium text-zinc-500">{{ $txn->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white truncate max-w-[200px]">{{ $txn->sparepart->name }}</div>
                            <div class="text-[10px] font-medium text-zinc-500 truncate">{{ $txn->sparepart->sku }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($txn->type === 'in')
                                <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">Masuk</span>
                            @elseif($txn->type === 'out')
                                <span class="rounded bg-orange-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-orange-600 dark:bg-orange-900/30 dark:text-orange-400">Keluar</span>
                            @else
                                <span class="rounded bg-indigo-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400">Opname</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($txn->quantity > 0)
                                <div class="text-sm font-black text-emerald-500">+{{ $txn->quantity }}</div>
                            @elseif($txn->quantity < 0)
                                <div class="text-sm font-black text-red-500">{{ $txn->quantity }}</div>
                            @else
                                <div class="text-sm font-black text-zinc-500">0</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $txn->balance }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-700 dark:text-zinc-300 text-xs">{{ $txn->reference_number ?? '-' }}</div>
                            <div class="text-[10px] text-zinc-500 max-w-[200px] truncate" title="{{ $txn->notes }}">{{ $txn->notes ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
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
        
        @if($transactions->hasPages())
        <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
