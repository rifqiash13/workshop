<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-end mb-2">
        <a href="{{ route('admin.inventory.opname.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#FF5C1A] px-5 py-2.5 text-sm font-bold text-white transition-all hover:bg-[#FF7A3D] active:scale-95 no-underline whitespace-nowrap shadow-[0_4px_16px_rgba(255,92,26,0.2)] border-none">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Lakukan Penyesuaian
        </a>
    </div>

    <div class="dashboard-card overflow-hidden md:rounded-[32px]">
        {{-- Desktop Table --}}
        <div class="hidden xl:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-sm">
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
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="font-black text-zinc-900 dark:text-white">{{ $txn->balance }}</div>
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
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400">
                            Belum ada riwayat stock opname.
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
                            @if($txn->quantity > 0)
                                <span class="inline-flex items-center rounded-lg bg-emerald-50 px-2 sm:px-2.5 py-0.5 sm:py-1 text-[10px] font-bold text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    +{{ $txn->quantity }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-lg bg-red-50 px-2 sm:px-2.5 py-0.5 sm:py-1 text-[10px] font-bold text-red-600 dark:bg-red-900/30 dark:text-red-400">
                                    {{ $txn->quantity }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-[10px] sm:text-xs bg-zinc-50 dark:bg-zinc-800/50 p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-zinc-100 dark:border-zinc-700/50">
                        <div>
                            <span class="text-zinc-500 block mb-0.5">Saldo Akhir</span>
                            <span class="font-black text-zinc-900 dark:text-white text-xs sm:text-sm">{{ $txn->balance }}</span>
                        </div>
                        <div class="text-right">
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
                    Belum ada riwayat stock opname.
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
