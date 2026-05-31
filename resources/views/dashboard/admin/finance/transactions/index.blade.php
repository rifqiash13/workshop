{{-- Buku Kas & Transaksi --}}
<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700" x-data="{ addModal: false, voidModal: false, voidId: null }">

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.finance.transactions.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        @php $periods = ['today' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun', 'custom' => 'Custom']; @endphp
        <div class="flex items-center gap-1 bg-zinc-100 dark:bg-white/5 rounded-xl p-1 overflow-x-auto hide-scrollbar w-full sm:w-auto">
            @foreach($periods as $key => $label)
            <button type="submit" name="period" value="{{ $key }}" class="whitespace-nowrap flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === $key ? 'bg-[#FF5C1A] text-white shadow' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-200 dark:hover:bg-white/10' }}">{{ $label }}</button>
            @endforeach
        </div>
        @if($period === 'custom')
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#FF5C1A] text-xs font-bold text-white">Terapkan</button>
        @endif
        <div class="ml-auto flex items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari transaksi..." class="w-48 rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
            <select name="type" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
                <option value="">Semua</option>
                <option value="in" {{ $selectedType === 'in' ? 'selected' : '' }}>Uang Masuk</option>
                <option value="out" {{ $selectedType === 'out' ? 'selected' : '' }}>Uang Keluar</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-900 dark:bg-white/10 text-xs font-bold text-white">Filter</button>
        </div>
    </form>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
        $cards = [
            ['label' => 'Saldo Awal', 'value' => $openingBalance, 'color' => 'zinc', 'prefix' => 'Rp '],
            ['label' => 'Total Masuk', 'value' => $totalIn, 'color' => 'emerald', 'prefix' => 'Rp '],
            ['label' => 'Total Keluar', 'value' => $totalOut, 'color' => 'red', 'prefix' => 'Rp '],
            ['label' => 'Saldo Akhir', 'value' => $closingBalance, 'color' => $closingBalance >= 0 ? 'blue' : 'red', 'prefix' => 'Rp '],
            ['label' => 'Total Omzet', 'value' => $totalRevenue, 'color' => 'orange', 'prefix' => 'Rp '],
            ['label' => 'Est. Profit', 'value' => $grossProfit, 'color' => $grossProfit >= 0 ? 'emerald' : 'red', 'prefix' => 'Rp '],
        ];
        @endphp
        @foreach($cards as $card)
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-3 sm:p-4">
            <div class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider mb-1">{{ $card['label'] }}</div>
            <div class="text-sm sm:text-base font-black {{ $card['color'] === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' : ($card['color'] === 'red' ? 'text-red-500' : ($card['color'] === 'blue' ? 'text-blue-600 dark:text-blue-400' : ($card['color'] === 'orange' ? 'text-[#FF5C1A]' : 'text-zinc-900 dark:text-white'))) }}">
                {{ $card['prefix'] }}{{ number_format($card['value'],0,',','.') }}
            </div>
        </div>
        @endforeach
    </div>

    {{-- Action Bar --}}
    <div class="flex items-center justify-between">
        <div class="text-sm font-bold text-zinc-700 dark:text-zinc-300">
            {{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}
            <span class="text-zinc-400 font-normal ml-2">{{ $ledger->total() }} transaksi</span>
        </div>
        <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF5C1A] text-white text-xs font-bold hover:bg-orange-600 transition-all shadow-[0_4px_14px_rgba(255,92,26,0.35)]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Manual
        </button>
    </div>

    {{-- Ledger Table --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] overflow-hidden">
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50 dark:bg-white/[0.02]">
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Tanggal</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">No. Transaksi</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Kategori</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Deskripsi</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Customer</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Metode</th>
                        <th class="px-4 py-3 text-right font-extrabold text-emerald-600 uppercase tracking-wider text-[10px]">Debit (+)</th>
                        <th class="px-4 py-3 text-right font-extrabold text-red-500 uppercase tracking-wider text-[10px]">Kredit (-)</th>
                        <th class="px-4 py-3 text-right font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Saldo</th>
                        <th class="px-4 py-3 text-center font-extrabold text-zinc-500 uppercase tracking-wider text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($ledger as $row)
                    <tr class="{{ $row->is_void ? 'opacity-40 line-through' : '' }} hover:bg-zinc-50 dark:hover:bg-white/[0.015] transition-colors">
                        <td class="px-4 py-3 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                            {{ $row->transaction_date->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 font-mono text-zinc-500 whitespace-nowrap">{{ $row->transaction_code }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $row->debit > 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                                {{ $row->category }}
                            </span>
                            @if($row->sub_category)
                            <div class="text-[10px] text-zinc-400 mt-0.5">{{ $row->sub_category }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300 max-w-xs">
                            <div class="truncate font-medium">{{ $row->description }}</div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">
                            <div class="truncate">{{ $row->customer_name ?? '—' }}</div>
                            @if($row->vehicle_info)
                            <div class="text-[10px] text-zinc-400">{{ $row->vehicle_info }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="capitalize text-zinc-500">{{ $row->payment_method ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $row->debit > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-300 dark:text-zinc-700' }}">
                            {{ $row->debit > 0 ? '+ Rp ' . number_format($row->debit,0,',','.') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $row->credit > 0 ? 'text-red-500' : 'text-zinc-300 dark:text-zinc-700' }}">
                            {{ $row->credit > 0 ? '- Rp ' . number_format($row->credit,0,',','.') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $row->running_balance >= 0 ? 'text-zinc-900 dark:text-white' : 'text-red-500' }}">
                            Rp {{ number_format($row->running_balance,0,',','.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(!$row->is_void && $row->ref_type === 'manual')
                            <button @click="voidId = '{{ $row->id }}'; voidModal = true" class="text-red-400 hover:text-red-600 transition-colors" title="Void">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            </button>
                            @elseif($row->is_void)
                            <span class="text-[10px] font-bold text-red-400 bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded">VOID</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="py-16 text-center text-zinc-400">
                        <div class="text-3xl mb-2"></div>
                        <div class="text-sm font-bold">Belum ada transaksi pada periode ini</div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden divide-y divide-zinc-100 dark:divide-white/5">
            @forelse($ledger as $row)
            <div class="p-4 {{ $row->is_void ? 'opacity-40' : '' }}">
                <div class="flex justify-between items-start mb-2 gap-2">
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] text-zinc-500 font-bold mb-1">{{ $row->transaction_date->format('d M Y') }} • {{ $row->transaction_code }}</div>
                        <div class="font-medium text-sm text-zinc-900 dark:text-white truncate">{{ $row->description }}</div>
                    </div>
                    <span class="shrink-0 inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $row->debit > 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                        {{ $row->category }}
                    </span>
                </div>
                <div class="flex justify-between items-end mt-3">
                    <div>
                        <div class="text-[10px] text-zinc-500">Saldo: <span class="{{ $row->running_balance >= 0 ? 'text-zinc-900 dark:text-white' : 'text-red-500' }}">Rp {{ number_format($row->running_balance,0,',','.') }}</span></div>
                    </div>
                    <div class="text-right">
                        <div class="font-black {{ $row->debit > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">
                            {{ $row->debit > 0 ? '+ Rp '.number_format($row->debit,0,',','.') : '- Rp '.number_format($row->credit,0,',','.') }}
                        </div>
                    </div>
                </div>
                @if(!$row->is_void && $row->ref_type === 'manual')
                <div class="mt-3 pt-3 border-t border-zinc-100 dark:border-white/5 text-right">
                    <button @click="voidId = '{{ $row->id }}'; voidModal = true" class="text-[10px] font-bold text-red-500 bg-red-50 dark:bg-red-900/10 px-3 py-1.5 rounded-lg">Void Transaksi</button>
                </div>
                @elseif($row->is_void)
                <div class="mt-3 text-right">
                    <span class="text-[10px] font-bold text-red-400 bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded">VOID</span>
                </div>
                @endif
            </div>
            @empty
            <div class="py-12 text-center text-zinc-400">
                <div class="text-sm font-bold">Belum ada transaksi</div>
            </div>
            @endforelse
        </div>
        @if($ledger->hasPages())
        <div class="px-4 py-4 border-t border-zinc-100 dark:border-white/5">{{ $ledger->links() }}</div>
        @endif
    </div>

    {{-- Add Manual Transaction Modal --}}
    <div x-show="addModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="addModal = false" class="w-full max-w-lg rounded-2xl bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-white/10 shadow-2xl p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Catat Transaksi Manual</h3>
            <form method="POST" action="{{ route('admin.finance.transactions.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Metode Bayar</label>
                        <select name="payment_method" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="debit">Debit</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Kategori</label>
                        <input type="text" name="category" placeholder="cth: Pendapatan Jasa" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Sub Kategori</label>
                        <input type="text" name="sub_category" placeholder="cth: Service Ringan" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Deskripsi</label>
                    <input type="text" name="description" required placeholder="Deskripsi transaksi" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div x-data="{ amountRaw: '', amountFormatted: '' }">
                        <label class="text-xs font-bold text-emerald-600">Debit (Uang Masuk)</label>
                        <input type="hidden" name="debit" x-model="amountRaw">
                        <input type="text" x-model="amountFormatted" @input="amountRaw = $event.target.value.replace(/\D/g, ''); amountFormatted = amountRaw ? new Intl.NumberFormat('id-ID').format(amountRaw) : ''" placeholder="0" class="mt-1 w-full rounded-xl border border-emerald-200 dark:border-emerald-900/50 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-emerald-500 outline-none">
                    </div>
                    <div x-data="{ amountRaw: '', amountFormatted: '' }">
                        <label class="text-xs font-bold text-red-500">Kredit (Uang Keluar)</label>
                        <input type="hidden" name="credit" x-model="amountRaw">
                        <input type="text" x-model="amountFormatted" @input="amountRaw = $event.target.value.replace(/\D/g, ''); amountFormatted = amountRaw ? new Intl.NumberFormat('id-ID').format(amountRaw) : ''" placeholder="0" class="mt-1 w-full rounded-xl border border-red-200 dark:border-red-900/50 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-red-500 outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" @click="addModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Void Modal --}}
    <div x-show="voidModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="voidModal = false" class="w-full max-w-sm rounded-2xl bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-white/10 shadow-2xl p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-2">Void Transaksi?</h3>
            <p class="text-sm text-zinc-500 mb-4">Transaksi akan ditandai sebagai void dan tidak akan mempengaruhi laporan.</p>
            <form method="POST" :action="'{{ route('admin.finance.transactions.void', 'DUMMY_ID') }}'.replace('DUMMY_ID', voidId)" class="space-y-3">
                @csrf
                <input type="text" name="void_reason" required placeholder="Alasan void..." class="w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="voidModal = false" class="py-2.5 rounded-xl border border-zinc-200 text-sm font-bold text-zinc-700 dark:text-zinc-300">Batal</button>
                    <button type="submit" class="py-2.5 rounded-xl bg-red-500 text-sm font-bold text-white">Ya, Void</button>
                </div>
            </form>
        </div>
    </div>
</div>
