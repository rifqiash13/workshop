<div x-data="{ 
    createOpen: false,
    userId: '',
    period: '{{ now()->format('Y-m') }}',
    baseSalary: 0,
    kpiBonus: 0,
    commission: 0,
    teamBonus: 0,
    deductions: 0,
    status: 'pending',

    getNetSalary() {
        const parseNum = (val) => parseFloat(String(val).replace(/\D/g, '')) || 0;
        const base = parseNum(this.baseSalary);
        const kpi = parseNum(this.kpiBonus);
        const comm = parseNum(this.commission);
        const team = parseNum(this.teamBonus);
        const ded = parseNum(this.deductions);
        return base + kpi + comm + team - ded;
    },

    formatRupiah(val) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
    }
}" class="w-full max-w-full box-border">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Penggajian Karyawan: {{ $salaries->count() }}</div>
        <div class="flex items-center gap-3">
            <button @click="createOpen = true" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-zinc-900 dark:text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Input Gaji Karyawan</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-[#4ade80] text-sm font-semibold flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-2xl bg-red-500/10 border border-red-500/25 text-[#ef4444] text-sm font-semibold flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Karyawan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Periode</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Gaji Pokok (Fixed)</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">Gaji Variable (KPI, Komisi, Tim)</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Gaji Bersih</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($salaries as $s)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $s->user->name }}</div>
                                <div class="text-xs text-zinc-505 mt-0.5 uppercase">{{ $s->user->role }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2.5 py-0.5 text-xs font-bold">
                                    {{ \Carbon\Carbon::parse($s->period . '-01')->format('F Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-650 dark:text-zinc-400 font-semibold">
                                Rp {{ number_format($s->base_salary, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center text-xs">
                                @if($s->kpi_bonus > 0)
                                    <div class="text-emerald-500 font-semibold">+Rp {{ number_format($s->kpi_bonus, 0, ',', '.') }} (KPI)</div>
                                @endif
                                @if($s->commission > 0)
                                    <div class="text-blue-500 font-semibold">+Rp {{ number_format($s->commission, 0, ',', '.') }} (Komisi)</div>
                                @endif
                                @if($s->team_bonus > 0)
                                    <div class="text-indigo-500 font-semibold">+Rp {{ number_format($s->team_bonus, 0, ',', '.') }} (Tim)</div>
                                @endif
                                @if($s->deductions > 0)
                                    <div class="text-red-500 font-semibold mt-1 border-t border-dashed border-red-500/20 pt-1">-Rp {{ number_format($s->deductions, 0, ',', '.') }} (Potongan)</div>
                                @endif
                                @if($s->kpi_bonus == 0 && $s->commission == 0 && $s->team_bonus == 0 && $s->deductions == 0)
                                    <span class="text-zinc-500 dark:text-zinc-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-zinc-900 dark:text-white">
                                Rp {{ number_format($s->net_salary, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClass = $s->status === 'paid' 
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400' 
                                        : 'border-yellow-200 bg-yellow-50 text-yellow-750 dark:border-yellow-500/20 dark:bg-yellow-500/10 dark:text-yellow-400';
                                    $statusLabel = $s->status === 'paid' ? 'Lunas / Dibayar' : 'Belum Dibayar';
                                @endphp
                                <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                                @if($s->paid_at)
                                    <div class="text-[10px] text-zinc-500 dark:text-zinc-400 dark:text-zinc-550 mt-1">Lunas pada {{ $s->paid_at->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($s->status === 'pending')
                                    <form action="{{ route('admin.hrm.payroll.pay', $s->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#FF5C1A] hover:bg-[#FF7A3D] text-xs font-bold text-zinc-900 dark:text-white transition-all cursor-pointer border-none shadow-[0_4px_12px_rgba(255,92,26,0.2)]">
                                            Bayar Gaji
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 flex items-center justify-end gap-1">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="h-8 w-8 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada riwayat pencatatan gaji karyawan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View (simplified) --}}
        <div class="block lg:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($salaries as $s)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-extrabold text-sm text-zinc-900 dark:text-white">{{ $s->user->name }}</div>
                            <div class="text-[10px] text-zinc-505 mt-0.5 uppercase">{{ $s->user->role }}</div>
                        </div>
                        <span class="rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2 py-0.5 text-[10px] font-bold">
                            {{ \Carbon\Carbon::parse($s->period . '-01')->format('F Y') }}
                        </span>
                    </div>

                    <div class="space-y-1.5 bg-zinc-50 dark:bg-white/[0.02] p-3 rounded-xl border border-zinc-100 dark:border-white/5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Gaji Pokok:</span>
                            <span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($s->base_salary, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Variable (KPI, Komisi, Tim):</span>
                            <span class="font-semibold text-emerald-600 dark:text-[#4ade80]">+Rp {{ number_format($s->kpi_bonus + $s->commission + $s->team_bonus, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Potongan:</span>
                            <span class="font-semibold text-red-500">-Rp {{ number_format($s->deductions, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-1.5 mt-1.5 flex justify-between font-bold text-sm">
                            <span class="text-zinc-700 dark:text-zinc-350">Gaji Bersih:</span>
                            <span class="text-zinc-900 dark:text-white">Rp {{ number_format($s->net_salary, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        <div>
                            @php
                                $statusClass = $s->status === 'paid' 
                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400' 
                                    : 'border-yellow-200 bg-yellow-50 text-yellow-750 dark:border-yellow-500/20 dark:bg-yellow-500/10 dark:text-yellow-400';
                            @endphp
                            <span class="inline-block rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $statusClass }}">
                                {{ $s->status === 'paid' ? 'Paid' : 'Unpaid' }}
                            </span>
                        </div>
                        <div>
                            @if($s->status === 'pending')
                                <form action="{{ route('admin.hrm.payroll.pay', $s->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-[11px] font-bold border-none">
                                        Bayar Gaji
                                    </button>
                                </form>
                            @else
                                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-0.5">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Lunas
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    Belum ada riwayat pencatatan gaji karyawan
                </div>
            @endforelse
        </div>
    </div>

    {{-- Create Payroll / Salary Modal --}}
    <div 
        x-show="createOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
        style="display: none;"
    >
        <div 
            x-show="createOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="createOpen = false"
        ></div>

        <div 
            x-show="createOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative z-10 w-full max-w-xl rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Pencatatan Gaji Karyawan</h3>
                <button @click="createOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.hrm.payroll.store') }}" method="POST" class="space-y-4 max-h-[75vh] overflow-y-auto pr-1">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Pilih Karyawan</label>
                        <select 
                            name="user_id" 
                            required
                            x-model="userId"
                            class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900"
                        >
                            <option value="">-- Pilih --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ strtoupper($u->role) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Periode Bulan</label>
                        <input 
                            type="month" 
                            name="period" 
                            required 
                            x-model="period"
                            class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-2.5 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                    </div>
                </div>

                <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-4 mt-2">
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">1. Gaji Pokok (Fixed)</label>
                    <input 
                        type="text" 
                        name="base_salary" 
                        required 
                        placeholder="0"
                        x-model="baseSalary"
                        class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                    />
                </div>

                <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-4 mt-2">
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-4">2. Komponen Variable (Bonus & Komisi)</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-450 mb-2">Bonus KPI Bulanan</label>
                            <input 
                                type="text" 
                                name="kpi_bonus" 
                                placeholder="0"
                                x-model="kpiBonus"
                                class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-450 mb-2">Komisi / Insentif</label>
                            <input 
                                type="text" 
                                name="commission" 
                                placeholder="0"
                                x-model="commission"
                                class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-450 mb-2">Bonus Tim</label>
                            <input 
                                type="text" 
                                name="team_bonus" 
                                placeholder="0"
                                x-model="teamBonus"
                                class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-450 mb-2 text-red-500">Potongan / Denda (-)</label>
                            <input 
                                type="text" 
                                name="deductions" 
                                placeholder="0"
                                x-model="deductions"
                                class="currency-input appearance-none w-full rounded-2xl border border-red-200 bg-transparent px-4 py-3 text-sm text-red-900 outline-none focus:border-red-500 dark:border-red-500/20 dark:text-red-400"
                            />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-4 mt-2">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Status Pembayaran</label>
                        <select 
                            name="status" 
                            required
                            x-model="status"
                            class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900"
                        >
                            <option value="pending">Belum Dibayar (Pending)</option>
                            <option value="paid">Lunas / Dibayarkan (Paid)</option>
                        </select>
                    </div>

                    <div class="flex flex-col justify-end">
                        <div class="text-xs font-bold text-zinc-500 dark:text-zinc-450 uppercase tracking-wider mb-1.5 text-right">Total Gaji Bersih</div>
                        <div class="text-xl font-black text-emerald-600 dark:text-emerald-400 text-right" x-text="formatRupiah(getNetSalary())"></div>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-zinc-100 dark:border-white/5 mt-4">
                    <button 
                        type="button" 
                        @click="createOpen = false"
                        class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white dark:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent"
                    >Batal</button>
                    <button 
                        type="submit" 
                        class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Simpan Penggajian</button>
                </div>
            </form>
        </div>
    </div>
</div>
