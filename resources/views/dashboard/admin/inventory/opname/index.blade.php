<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900 dark:text-white tracking-tight">Stock Opname</h2>
            <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 font-medium">Sesuaikan stok fisik dengan sistem jika terdapat selisih, barang rusak, atau hilang.</p>
        </div>
        <a href="{{ route('admin.inventory.opname.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-bold text-zinc-900 dark:text-white transition-all hover:bg-orange-750 active:scale-95 no-underline whitespace-nowrap shadow-sm shadow-orange-600/20">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Lakukan Penyesuaian
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-sm min-w-[800px]">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-6 py-4">Tanggal & Waktu</th>
                        <th class="px-6 py-4">Barang</th>
                        <th class="px-6 py-4 text-center">Selisih</th>
                        <th class="px-6 py-4 text-center">Stok Hasil</th>
                        <th class="px-6 py-4">Keterangan / Alasan</th>
                        <th class="px-6 py-4 text-right">Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($transactions as $txn)
                    <tr class="transition-all hover:bg-zinc-50/80 dark:hover:bg-white dark:bg-zinc-800/40">
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $txn->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] font-medium text-zinc-500">{{ $txn->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white truncate max-w-[200px]">{{ $txn->sparepart->name }}</div>
                            <div class="text-[10px] font-medium text-zinc-500 truncate">{{ $txn->sparepart->sku }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($txn->quantity > 0)
                                <span class="inline-flex items-center rounded-lg bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    +{{ $txn->quantity }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-lg bg-red-50 px-2 py-1 text-xs font-bold text-red-600 dark:bg-red-900/30 dark:text-red-400">
                                    {{ $txn->quantity }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="font-black text-zinc-900 dark:text-white">{{ $txn->balance }}</div>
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
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400">
                            Belum ada riwayat stock opname.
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
