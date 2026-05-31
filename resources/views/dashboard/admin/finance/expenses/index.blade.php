{{-- Pengeluaran Operasional --}}
<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700" x-data="{ addModal: false, editData: null, editModal: false }">

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.finance.expenses.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 sm:gap-3">
        @php $periods = ['today' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun']; @endphp
        <div class="flex items-center gap-1 bg-zinc-100 dark:bg-white/5 rounded-xl p-1 overflow-x-auto hide-scrollbar w-full sm:w-auto">
            @foreach($periods as $key => $label)
            <button type="submit" name="period" value="{{ $key }}" class="whitespace-nowrap flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === $key ? 'bg-[#FF5C1A] text-white shadow' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-200 dark:hover:bg-white/10' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <select name="type" onchange="this.form.submit()" class="flex-1 sm:flex-none rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
                <option value="">Semua Tipe</option>
                <option value="fixed" {{ $selectedType === 'fixed' ? 'selected' : '' }}>Biaya Tetap</option>
                <option value="variable" {{ $selectedType === 'variable' ? 'selected' : '' }}>Biaya Variabel</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="flex-1 sm:flex-none rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
                <option value="">Semua Status</option>
                <option value="approved" {{ $selectedStatus === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="flex gap-2 w-full sm:w-auto flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari..." class="flex-1 rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-900 dark:bg-white/10 text-xs font-bold text-white shrink-0">Filter</button>
        </div>
        <button type="button" @click="addModal = true" class="w-full sm:w-auto mt-2 sm:mt-0 sm:ml-auto inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF5C1A] text-white text-xs font-bold hover:bg-orange-600 transition-all shadow-[0_4px_14px_rgba(255,92,26,0.35)]">
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Pengeluaran
        </button>
    </form>

    {{-- Summary Dashboard --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        {{-- Fixed Cost --}}
        <div class="rounded-2xl border border-blue-100 dark:border-blue-900/30 bg-white dark:bg-[#0D1018] p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600">BIAYA TETAP (Fixed)</div>
                <div class="text-[10px] font-bold px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full">Bulanan</div>
            </div>
            <div class="space-y-1.5 mb-3">
                @foreach($fixedByCategory->take(5) as $fc)
                <div class="flex justify-between text-xs">
                    <span class="text-zinc-600 dark:text-zinc-400 truncate flex-1 mr-2">{{ $fc['category'] }}</span>
                    <span class="font-bold text-zinc-900 dark:text-white shrink-0">Rp {{ number_format($fc['total'],0,',','.') }}</span>
                </div>
                @endforeach
            </div>
            <div class="border-t border-zinc-100 dark:border-white/5 pt-3">
                <div class="flex justify-between font-black">
                    <span class="text-sm text-zinc-900 dark:text-white">Total Fixed</span>
                    <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($opex['fixed_total'],0,',','.') }}</span>
                </div>
            </div>
        </div>

        {{-- Variable Cost --}}
        <div class="rounded-2xl border border-orange-100 dark:border-orange-900/30 bg-white dark:bg-[#0D1018] p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="text-[10px] font-extrabold uppercase tracking-widest text-[#FF5C1A]">BIAYA VARIABEL</div>
                <div class="text-[10px] font-bold px-2 py-0.5 bg-orange-100 dark:bg-orange-900/30 text-[#FF5C1A] rounded-full">Fluktuatif</div>
            </div>
            <div class="space-y-1.5 mb-3">
                @foreach($variableByCategory->take(5) as $vc)
                <div class="flex justify-between text-xs">
                    <span class="text-zinc-600 dark:text-zinc-400 truncate flex-1 mr-2">{{ $vc['category'] }}</span>
                    <span class="font-bold text-zinc-900 dark:text-white shrink-0">Rp {{ number_format($vc['total'],0,',','.') }}</span>
                </div>
                @endforeach
            </div>
            <div class="border-t border-zinc-100 dark:border-white/5 pt-3">
                <div class="flex justify-between font-black">
                    <span class="text-sm text-zinc-900 dark:text-white">Total Variabel</span>
                    <span class="text-[#FF5C1A]">Rp {{ number_format($opex['variable_total'],0,',','.') }}</span>
                </div>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-gradient-to-br from-zinc-900 to-zinc-800 dark:from-[#0D1018] dark:to-[#111520] p-5">
            <div class="text-[10px] font-extrabold uppercase tracking-widest text-zinc-400 mb-4">RINGKASAN BIAYA</div>
            <div class="space-y-3">
                <div>
                    <div class="text-xs text-zinc-400">Total Biaya Operasional</div>
                    <div class="text-2xl font-black text-white">Rp {{ number_format($opex['total'],0,',','.') }}</div>
                </div>
                <div class="flex gap-4">
                    <div>
                        <div class="text-[10px] text-zinc-500">% dari Omzet</div>
                        <div class="text-base font-black {{ $opexRatio <= 50 ? 'text-emerald-400' : 'text-orange-400' }}">{{ $opexRatio }}%</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-zinc-500">vs Bulan Lalu</div>
                        <div class="text-base font-black {{ $changeVsPrev <= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $changeVsPrev >= 0 ? '+' : '' }}{{ $changeVsPrev }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-zinc-100 dark:border-white/5 flex items-center justify-between">
            <h3 class="font-black text-zinc-900 dark:text-white">Rincian Pengeluaran</h3>
            <span class="text-xs text-zinc-500">{{ $expenses->total() }} data</span>
        </div>
        
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-zinc-50 dark:bg-white/[0.02]">
                    <tr>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase text-[10px]">Tanggal</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase text-[10px]">Jenis</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase text-[10px]">Kategori</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase text-[10px]">Nama / Vendor</th>
                        <th class="px-4 py-3 text-left font-extrabold text-zinc-500 uppercase text-[10px]">Metode</th>
                        <th class="px-4 py-3 text-right font-extrabold text-zinc-500 uppercase text-[10px]">Nominal</th>
                        <th class="px-4 py-3 text-center font-extrabold text-zinc-500 uppercase text-[10px]">Status</th>
                        <th class="px-4 py-3 text-center font-extrabold text-zinc-500 uppercase text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($expenses as $expense)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-white/[0.015] transition-colors">
                        <td class="px-4 py-3 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">{{ $expense->expense_date->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $expense->type === 'fixed' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' }}">
                                {{ $expense->type === 'fixed' ? 'Tetap' : 'Variabel' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-zinc-800 dark:text-zinc-200">{{ $expense->category }}</div>
                            @if($expense->sub_category)<div class="text-[10px] text-zinc-400">{{ $expense->sub_category }}</div>@endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-zinc-700 dark:text-zinc-300">{{ $expense->name }}</div>
                            @if($expense->vendor)<div class="text-[10px] text-zinc-400">{{ $expense->vendor }}</div>@endif
                        </td>
                        <td class="px-4 py-3 capitalize text-zinc-500">{{ $expense->payment_method ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-black text-red-500">Rp {{ number_format($expense->amount,0,',','.') }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($expense->status === 'approved')
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">✓ Disetujui</span>
                            @elseif($expense->status === 'pending')
                            <div class="flex justify-center gap-1">
                                <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 hover:bg-emerald-500 hover:text-white transition">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition">Tolak</button>
                                </form>
                            </div>
                            @else
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('admin.finance.expenses.destroy', $expense->id) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="py-12 text-center text-zinc-400">
                        <div class="text-3xl mb-2"></div>
                        <div class="text-sm font-bold">Belum ada pengeluaran pada periode ini</div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden divide-y divide-zinc-100 dark:divide-white/5">
            @forelse($expenses as $expense)
            <div class="p-4">
                <div class="flex justify-between items-start mb-2 gap-2">
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] text-zinc-500 font-bold mb-1">{{ $expense->expense_date->format('d M Y') }}</div>
                        <div class="font-medium text-sm text-zinc-900 dark:text-white truncate">{{ $expense->name }}</div>
                        <div class="text-[10px] text-zinc-400 truncate mt-0.5">{{ $expense->category }}</div>
                    </div>
                    <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $expense->type === 'fixed' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' }}">
                        {{ $expense->type === 'fixed' ? 'Tetap' : 'Variabel' }}
                    </span>
                </div>
                <div class="flex justify-between items-end mt-3">
                    <div class="flex items-center">
                        @if($expense->status === 'approved')
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">✓ Disetujui</span>
                        @elseif($expense->status === 'pending')
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400">Menunggu</span>
                        @else
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">Ditolak</span>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="font-black text-red-500">
                            Rp {{ number_format($expense->amount,0,',','.') }}
                        </div>
                    </div>
                </div>
                @if($expense->status === 'pending')
                <div class="mt-3 pt-3 border-t border-zinc-100 dark:border-white/5 flex gap-2 justify-end">
                    <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="text-[10px] font-bold px-3 py-1.5 rounded-lg bg-red-50 text-red-600 dark:bg-red-900/10">Tolak</button>
                    </form>
                    <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="text-[10px] font-bold px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/10">Setujui</button>
                    </form>
                </div>
                @endif
            </div>
            @empty
            <div class="py-12 text-center text-zinc-400">
                <div class="text-sm font-bold">Belum ada pengeluaran</div>
            </div>
            @endforelse
        </div>
        @if($expenses->hasPages())
        <div class="px-4 py-4 border-t border-zinc-100 dark:border-white/5">{{ $expenses->links() }}</div>
        @endif
    </div>

    {{-- Add Expense Modal --}}
    <div x-show="addModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="addModal = false" class="w-full max-w-lg rounded-2xl bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-white/10 shadow-2xl p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Catat Pengeluaran Baru</h3>
            <form method="POST" action="{{ route('admin.finance.expenses.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Tanggal *</label>
                        <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Tipe Biaya *</label>
                        <select name="type" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                            <option value="fixed">Biaya Tetap (Fixed)</option>
                            <option value="variable">Biaya Variabel</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Kategori *</label>
                        <input type="text" name="category" placeholder="cth: Listrik, Gaji" required class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Sub Kategori</label>
                        <input type="text" name="sub_category" placeholder="cth: Tagihan PLN" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Nama Pengeluaran *</label>
                    <input type="text" name="name" required placeholder="cth: Tagihan Listrik Oktober" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div x-data="{ amountRaw: '', amountFormatted: '' }">
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Nominal *</label>
                        <input type="hidden" name="amount" x-model="amountRaw">
                        <input type="text" x-model="amountFormatted" @input="amountRaw = $event.target.value.replace(/\D/g, ''); amountFormatted = amountRaw ? new Intl.NumberFormat('id-ID').format(amountRaw) : ''" required placeholder="0" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Metode Bayar</label>
                        <select name="payment_method" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="debit">Debit</option>
                            <option value="credit">Kredit</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Vendor / Supplier</label>
                    <input type="text" name="vendor" placeholder="Nama vendor atau toko" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Keterangan</label>
                    <textarea name="notes" rows="2" placeholder="Keterangan tambahan..." class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-sm text-zinc-900 dark:text-white focus:border-[#FF5C1A] outline-none resize-none"></textarea>
                </div>
                <div>
                    <label class="text-xs font-bold text-zinc-600 dark:text-zinc-400">Lampiran Nota (PDF/JPG)</label>
                    <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/5 px-3 py-2 text-xs text-zinc-700 dark:text-zinc-300">
                </div>
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" @click="addModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
