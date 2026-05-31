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

    <div class="flex justify-end mb-6 sm:mb-8 animate-in fade-in duration-500">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button @click="createOpen = true" class="w-full sm:w-auto flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] hover:shadow-[0_4px_20px_rgba(255,92,26,0.4)] text-white text-xs font-bold transition-all active:scale-95 cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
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

    <div class="rounded-[28px] border border-zinc-200 bg-white shadow-[0_4px_24px_rgba(0,0,0,0.02)] dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] overflow-hidden animate-in fade-in duration-700 delay-100">
        <div class="p-5 sm:p-6 pb-0 sm:pb-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                <div class="flex items-center gap-3.5 text-sm font-bold text-zinc-700 dark:text-zinc-300">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#FF5C1A]/10 text-[#FF5C1A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-widest text-zinc-500 mb-0.5">Riwayat Penggajian</div>
                        <div class="text-zinc-900 dark:text-white text-[14px]">Daftar Pencatatan Gaji</div>
                    </div>
                </div>
                <div class="text-[12px] font-bold text-zinc-500 bg-zinc-50 dark:bg-[#111520] px-3.5 py-1.5 rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    Total: <span class="text-[#FF5C1A]">{{ $salaries->count() }} Data</span>
                </div>
            </div>
        </div>
        {{-- Desktop Table View --}}
        <div class="hidden lg:block overflow-x-auto p-1">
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
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 shrink-0 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white flex items-center justify-center font-black text-lg shadow-[0_4px_12px_rgba(255,92,26,0.2)]">
                                        {{ substr($s->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-[13px] font-black text-zinc-900 dark:text-[#F0F2F7] leading-tight">{{ $s->user->name }}</div>
                                        <div class="text-[10px] font-bold text-zinc-500 dark:text-zinc-450 mt-0.5 uppercase tracking-wider">{{ $s->user->role }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2.5 py-1.5 text-[11px] font-bold shadow-sm">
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
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white hover:shadow-[0_4px_12px_rgba(255,92,26,0.3)] text-xs font-bold border-none transition-all cursor-pointer">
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

        {{-- Mobile View (simplified & redesigned) --}}
        <div class="block lg:hidden p-4 sm:p-5">
            <div class="space-y-4">
                @forelse($salaries as $s)
                    <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50/30 dark:bg-white/[0.01] overflow-hidden hover:shadow-md transition-all">
                        <div class="p-4 flex flex-col gap-4">
                            <!-- Header -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 shrink-0 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white flex items-center justify-center font-black text-lg shadow-[0_4px_12px_rgba(255,92,26,0.2)]">
                                        {{ substr($s->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-[14px] text-zinc-900 dark:text-white leading-tight">{{ $s->user->name }}</div>
                                        <div class="text-[10px] font-bold text-zinc-500 mt-0.5 uppercase tracking-wider">{{ $s->user->role }}</div>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-xl bg-white dark:bg-white/5 border border-zinc-200 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2.5 py-1 text-[10px] font-bold shadow-sm">
                                    {{ \Carbon\Carbon::parse($s->period . '-01')->format('F Y') }}
                                </span>
                            </div>

                            <!-- Detail Gaji -->
                            <div class="space-y-2 bg-white dark:bg-white/[0.02] p-3.5 rounded-xl border border-zinc-100 dark:border-white/5 text-[12px] shadow-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-zinc-500 dark:text-zinc-400 font-semibold">Gaji Pokok</span>
                                    <span class="font-bold text-zinc-900 dark:text-white">Rp {{ number_format($s->base_salary, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-zinc-500 dark:text-zinc-400 font-semibold">Variable (KPI, Komisi, Tim)</span>
                                    <span class="font-bold text-emerald-600 dark:text-[#4ade80]">+Rp {{ number_format($s->kpi_bonus + $s->commission + $s->team_bonus, 0, ',', '.') }}</span>
                                </div>
                                @if($s->deductions > 0)
                                <div class="flex justify-between items-center">
                                    <span class="text-zinc-500 dark:text-zinc-400 font-semibold">Potongan / Denda</span>
                                    <span class="font-bold text-red-500">-Rp {{ number_format($s->deductions, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-2.5 mt-2.5 flex justify-between items-center">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-350">Gaji Bersih</span>
                                    <span class="text-[14px] font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($s->net_salary, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Footer / Action -->
                            <div class="flex items-center justify-between mt-1">
                                <div>
                                    @php
                                        $statusClass = $s->status === 'paid' 
                                            ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400' 
                                            : 'border-yellow-200 bg-yellow-50 text-yellow-750 dark:border-yellow-500/20 dark:bg-yellow-500/10 dark:text-yellow-400';
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[10px] font-black uppercase tracking-wider {{ $statusClass }}">
                                        @if($s->status === 'paid')
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        @else
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        @endif
                                        {{ $s->status === 'paid' ? 'Lunas' : 'Pending' }}
                                    </span>
                                </div>
                                <div>
                                    @if($s->status === 'pending')
                                        <form action="{{ route('admin.hrm.payroll.pay', $s->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white hover:shadow-[0_4px_12px_rgba(255,92,26,0.3)] text-[11px] font-bold border-none transition-all cursor-pointer flex items-center gap-1.5">
                                                Bayar Gaji
                                            </button>
                                        </form>
                                    @else
                                        <div class="text-[10px] font-bold text-zinc-500 text-right">
                                            Dibayar pada<br>{{ $s->paid_at ? $s->paid_at->format('d M Y') : '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-zinc-450 dark:text-zinc-650 bg-white dark:bg-white/[0.02] rounded-2xl border border-zinc-100 dark:border-white/5">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="h-10 w-10 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs font-bold text-zinc-500">Belum ada riwayat pencatatan gaji karyawan.</span>
                        </div>
                    </div>
                @endforelse
            </div>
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
                        class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Simpan Penggajian</button>
                </div>
            </form>
        </div>
    </div>
</div>
