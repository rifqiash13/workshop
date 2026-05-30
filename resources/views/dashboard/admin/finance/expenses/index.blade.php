<div class="space-y-6" x-data="{ openAddModal: false }">

    {{-- Filter & Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Pencatatan Biaya Operasional</h2>
            <p class="text-xs sm:text-sm text-zinc-500">Kelola dan klasifikasikan Fix Cost (Biaya Tetap) & Variable Cost (Biaya Variabel)</p>
        </div>
        <div class="flex items-center gap-3 self-end sm:self-auto">
            <form method="GET" action="{{ route('admin.finance.expenses.index') }}" class="flex items-center gap-2">
                <select name="month" class="rounded-xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3 py-2 text-xs font-bold text-zinc-600 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $filterMonth == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create(null, $m, 1)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="rounded-xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3 py-2 text-xs font-bold text-zinc-600 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                    @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="p-2.5 bg-zinc-50 dark:bg-zinc-850 hover:bg-white dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 rounded-xl transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>

            <button @click="openAddModal = true" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-zinc-900 dark:text-white rounded-2xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Catat Biaya
            </button>
        </div>
    </div>

    {{-- Expense List Table --}}
    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
        <div class="p-6 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-zinc-900 dark:text-white">Rincian Pengeluaran Bulan Ini</h3>
            <span class="px-3 py-1 bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 rounded-full text-xs font-bold">
                {{ $expenses->count() }} Transaksi
            </span>
        </div>

        @if($expenses->isEmpty())
            <div class="p-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-zinc-50 text-zinc-500 dark:text-zinc-400 dark:bg-zinc-850 dark:text-zinc-650">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l2-2 4 4m0-7l-3-3-3 3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                <p class="font-extrabold text-sm text-zinc-700 dark:text-zinc-300">Belum ada pengeluaran dicatat</p>
                <p class="text-xs text-zinc-450 mt-1 max-w-xs mx-auto">Gunakan tombol "Catat Biaya" di atas untuk menambahkan pengeluaran operasional Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50/50 dark:bg-zinc-850/50 border-b border-zinc-100 dark:border-zinc-800 text-[10px] sm:text-xs font-bold text-zinc-450 uppercase tracking-wider">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jenis Biaya</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Nama Pengeluaran</th>
                            <th class="px-6 py-4">Catatan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Jumlah (Nominal)</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-xs sm:text-sm text-zinc-750 dark:text-zinc-300">
                        @foreach($expenses as $expense)
                            <tr class="hover:bg-zinc-50/30 dark:hover:bg-zinc-50 dark:bg-zinc-850/20 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-zinc-500">
                                    {{ $expense->expense_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($expense->type === 'fixed')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-650 dark:bg-rose-950/40 dark:text-rose-450">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Fix Cost
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-sky-50 text-sky-650 dark:bg-sky-950/40 dark:text-sky-455">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            Variable
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-extrabold text-zinc-800 dark:text-zinc-200 bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-[11px]">{{ $expense->category }}</span>
                                </td>
                                <td class="px-6 py-4 font-bold text-zinc-900 dark:text-white">
                                    {{ $expense->name }}
                                </td>
                                <td class="px-6 py-4 text-zinc-450 max-w-xs truncate">
                                    {{ $expense->notes ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($expense->status === 'approved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-650 dark:bg-emerald-950/40 dark:text-emerald-450">Disetujui</span>
                                    @elseif($expense->status === 'rejected')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-650 dark:bg-rose-950/40 dark:text-rose-450">Ditolak</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-650 dark:bg-amber-950/40 dark:text-amber-450">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-extrabold text-right text-zinc-900 dark:text-white">
                                    Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($expense->receipt_path)
                                            <a href="{{ Storage::url($expense->receipt_path) }}" target="_blank" class="p-1.5 text-blue-500 hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/20 rounded-xl transition-all" title="Lihat Bukti">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                            </a>
                                        @endif

                                        @if(auth()->user()->role === 'super_admin' && $expense->status === 'pending')
                                            <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Setujui pengeluaran ini?', form: $el })">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="p-1.5 text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 rounded-xl transition-all" title="Setujui">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.finance.expenses.status', $expense->id) }}" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Tolak pengeluaran ini?', form: $el })">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="p-1.5 text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-950/20 rounded-xl transition-all" title="Tolak">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.finance.expenses.destroy', $expense->id) }}" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Hapus pencatatan pengeluaran ini?', form: $el })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-zinc-500 dark:text-zinc-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/20 rounded-xl transition-all">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Add Expense Modal --}}
    <div x-show="openAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-zinc-50 dark:bg-zinc-950/60 backdrop-blur-sm transition-opacity" @click="openAddModal = false"></div>

            <div class="relative w-full max-w-lg transform overflow-hidden rounded-[28px] border border-zinc-200 dark:border-zinc-850 bg-white dark:bg-[#0D1018] p-6 text-left align-middle shadow-2xl transition-all">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-800">
                    <h3 class="text-base font-black text-zinc-900 dark:text-white">Pencatatan Operasional Baru</h3>
                    <button @click="openAddModal = false" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-600 dark:text-zinc-300 p-1 bg-zinc-50 dark:bg-zinc-850 hover:bg-white dark:bg-zinc-800 rounded-full transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.finance.expenses.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    
                    {{-- Type Selection --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Tipe Biaya</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative flex items-center justify-center p-3 rounded-2xl border border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:bg-[#111520]/50 transition-all">
                                <input type="radio" name="type" value="fixed" checked class="sr-only peer">
                                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 peer-checked:text-[#FF5C1A] select-none">Biaya Tetap (Fix Cost)</span>
                                <div class="absolute inset-0 border-2 border-[#FF5C1A] rounded-2xl opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></div>
                            </label>
                            <label class="relative flex items-center justify-center p-3 rounded-2xl border border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:bg-[#111520]/50 transition-all">
                                <input type="radio" name="type" value="variable" class="sr-only peer">
                                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 peer-checked:text-[#FF5C1A] select-none">Biaya Variabel</span>
                                <div class="absolute inset-0 border-2 border-[#FF5C1A] rounded-2xl opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></div>
                            </label>
                        </div>
                    </div>

                    {{-- Category & Expense Date --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Kategori</label>
                            <select name="category" required class="w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                                <option value="Sewa Tempat">Sewa Tempat</option>
                                <option value="Gaji Karyawan">Gaji Karyawan Tetap</option>
                                <option value="Listrik & Air">Listrik & Air</option>
                                <option value="Internet & Telepon">Internet & Telepon</option>
                                <option value="Promosi & Iklan">Promosi & Iklan</option>
                                <option value="Peralatan & Aset">Peralatan & Aset</option>
                                <option value="ATK & Perlengkapan">ATK & Perlengkapan</option>
                                <option value="Konsumsi & Pantry">Konsumsi & Pantry</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Tanggal Biaya</label>
                            <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}" class="w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                        </div>
                    </div>

                    {{-- Name --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Nama Pengeluaran</label>
                        <input type="text" name="name" required placeholder="Contoh: Pembayaran Wifi Bulanan Bengkel" class="w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label class="block text-xs font-bold text-[#A1A1AA] uppercase tracking-wider mb-1.5">Nominal (Rupiah)</label>
                        <div class="relative rounded-2xl shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <span class="text-xs font-black text-zinc-500 dark:text-zinc-400">Rp</span>
                            </div>
                            <input type="text" name="amount" required placeholder="0" class="currency-input w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] pl-10 pr-4 py-2.5 text-xs font-bold text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Catatan (Opsional)</label>
                        <textarea name="notes" rows="2" placeholder="Catatan opsional mengenai transaksi pengeluaran ini..." class="w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]"></textarea>
                    </div>

                    {{-- Receipt --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Bukti Transaksi / Nota</label>
                        <input type="file" name="receipt" accept="image/*" class="w-full rounded-2xl border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A] file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#FF5C1A] file:text-zinc-900 dark:text-white hover:file:bg-[#FF7A3D]">
                    </div>

                    {{-- Footer Actions --}}
                    <div class="mt-5 pt-4 border-t border-zinc-800 flex items-center justify-end gap-2.5">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2.5 border border-zinc-800 text-zinc-500 dark:text-zinc-400 hover:bg-zinc-50 dark:bg-zinc-850 rounded-xl text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-zinc-900 dark:text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_12px_rgba(255,92,26,0.2)]">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
