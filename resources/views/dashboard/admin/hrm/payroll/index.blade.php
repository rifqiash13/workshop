<div x-data="{ 
    createOpen: false,
    commissionOpen: false,
    mechanicId: '',
    period: '{{ now()->format('Y-m') }}',
    baseSalary: 0,
    commission: 0,
    bonus: 0,
    deductions: 0,
    status: 'pending',
    
    // API State
    loading: false,
    completedBookingsCount: 0,
    totalServiceRevenue: 0,
    attendanceCount: 0,
    apiCalculated: false,

    fetchPerformance() {
        if (!this.mechanicId || !this.period) {
            alert('Silakan pilih Montir dan Periode Bulan terlebih dahulu.');
            return;
        }

        this.loading = true;
        this.apiCalculated = false;

        // Fetch dynamic commission from controller API
        fetch(`{{ route('admin.hrm.payroll.index') }}?mechanic_id=${this.mechanicId}&period=${this.period}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            this.commission = parseFloat(data.commission) || 0;
            this.completedBookingsCount = data.completed_bookings_count || 0;
            this.totalServiceRevenue = data.total_service_revenue || 0;
            this.attendanceCount = data.attendance_count || 0;
            if (parseFloat(data.suggested_base_salary) > 0) {
                this.baseSalary = parseFloat(data.suggested_base_salary);
            }
            this.apiCalculated = true;
            this.loading = false;
        })
        .catch(err => {
            console.error(err);
            alert('Gagal mengambil performa montir. Coba lagi.');
            this.loading = false;
        });
    },

    getNetSalary() {
        const parseNum = (val) => parseFloat(String(val).replace(/\D/g, '')) || 0;
        const base = parseNum(this.baseSalary);
        const comm = parseNum(this.commission);
        const bon = parseNum(this.bonus);
        const ded = parseNum(this.deductions);
        return base + comm + bon - ded;
    },

    formatRupiah(val) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
    }
}" class="w-full max-w-full box-border">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Penggajian Montir: {{ $salaries->count() }}</div>
        <div class="flex items-center gap-3">
            <button @click="commissionOpen = true" class="flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-zinc-100 dark:bg-zinc-800 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all cursor-pointer border-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span>Atur Komisi</span>
            </button>
            <button @click="createOpen = true" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Input Gaji Montir</span>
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
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Montir</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Periode</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Gaji Pokok</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">Komisi Servis ({{ $commissionRate }}%)</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">Bonus / Potongan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Gaji Bersih</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($salaries as $s)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $s->mechanic->name }}</div>
                                <div class="text-xs text-zinc-505 mt-0.5">Spesialis: {{ $s->mechanic->specialization ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2.5 py-0.5 text-xs font-bold">
                                    {{ \Carbon\Carbon::parse($s->period . '-01')->format('F Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-650 dark:text-zinc-400 font-semibold">
                                Rp {{ number_format($s->base_salary, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-bold text-emerald-600 dark:text-[#4ade80]">
                                +Rp {{ number_format($s->service_commissions, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center text-xs">
                                <div class="text-emerald-500 font-semibold">+Rp {{ number_format($s->bonus, 0, ',', '.') }} (Bonus)</div>
                                <div class="text-red-500 font-semibold mt-0.5">-Rp {{ number_format($s->deductions, 0, ',', '.') }} (Potongan)</div>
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
                                    <div class="text-[10px] text-zinc-400 dark:text-zinc-550 mt-1">Lunas pada {{ $s->paid_at->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($s->status === 'pending')
                                    <form action="{{ route('admin.hrm.payroll.pay', $s->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#FF5C1A] hover:bg-[#FF7A3D] text-xs font-bold text-white transition-all cursor-pointer border-none shadow-[0_4px_12px_rgba(255,92,26,0.2)]">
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
                                    <svg class="h-8 w-8 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada riwayat pencatatan gaji montir</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View --}}
        <div class="block lg:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($salaries as $s)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-extrabold text-sm text-zinc-900 dark:text-white">{{ $s->mechanic->name }}</div>
                            <div class="text-[10px] text-zinc-505 mt-0.5">Spesialis: {{ $s->mechanic->specialization ?? '-' }}</div>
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
                            <span class="text-zinc-500 dark:text-zinc-400">Komisi Servis ({{ $commissionRate }}%):</span>
                            <span class="font-semibold text-emerald-600 dark:text-[#4ade80]">+Rp {{ number_format($s->service_commissions, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Bonus:</span>
                            <span class="font-semibold text-emerald-600 dark:text-[#4ade80]">+Rp {{ number_format($s->bonus, 0, ',', '.') }}</span>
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
                                $statusLabel = $s->status === 'paid' ? 'Paid' : 'Unpaid';
                            @endphp
                            <span class="inline-block rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                        <div>
                            @if($s->status === 'pending')
                                <form action="{{ route('admin.hrm.payroll.pay', $s->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-xl bg-[#FF5C1A] text-white hover:bg-[#FF7A3D] text-[11px] font-bold border-none">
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
                    Belum ada riwayat pencatatan gaji montir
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
        {{-- Backdrop --}}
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

        {{-- Modal Content --}}
        <div 
            x-show="createOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative z-10 w-full max-w-lg rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Pencatatan Gaji Montir (HRM)</h3>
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
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Montir / Teknisi</label>
                        <select 
                            name="mechanic_id" 
                            required
                            x-model="mechanicId"
                            @change="apiCalculated = false"
                            class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900"
                        >
                            <option value="">Pilih Montir</option>
                            @foreach($mechanics as $mechanic)
                                <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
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
                            @change="apiCalculated = false"
                            class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-2.5 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                    </div>
                </div>

                <div class="bg-zinc-50 dark:bg-white/[0.02] p-4 rounded-2xl border border-zinc-150 dark:border-white/5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-zinc-700 dark:text-zinc-350">Performa Montir & Komisi</span>
                        <button 
                            type="button" 
                            @click="fetchPerformance"
                            :disabled="loading || !mechanicId"
                            class="px-3.5 py-1.5 rounded-xl bg-[#FF5C1A]/10 hover:bg-[#FF5C1A]/20 text-[#FF5C1A] text-xs font-bold transition-all cursor-pointer border-none disabled:opacity-40 disabled:cursor-not-allowed"
                        >
                            <span x-show="!loading">Hitung Komisi Otomatis</span>
                            <span x-show="loading">Mengkalkulasi...</span>
                        </button>
                    </div>

                    <div x-show="apiCalculated" class="text-xs space-y-1.5 border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-2.5" style="display: none;">
                        <div class="flex justify-between">
                            <span class="text-zinc-550 dark:text-zinc-400">Booking Selesai:</span>
                            <span class="font-bold text-zinc-850 dark:text-zinc-200" x-text="completedBookingsCount + ' Booking'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-550 dark:text-zinc-400">Total Omzet Servis:</span>
                            <span class="font-bold text-zinc-850 dark:text-zinc-200" x-text="formatRupiah(totalServiceRevenue)"></span>
                        </div>
                        <div class="flex justify-between font-bold text-emerald-600 dark:text-[#4ade80]">
                            <span>Hasil Komisi Servis ({{ $commissionRate }}%):</span>
                            <span x-text="formatRupiah(commission)"></span>
                        </div>
                        <div class="flex justify-between border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-1.5 mt-1.5">
                            <span class="text-zinc-550 dark:text-zinc-400">Total Kehadiran:</span>
                            <span class="font-bold text-zinc-850 dark:text-zinc-200" x-text="attendanceCount + ' Hari'"></span>
                        </div>
                    </div>
                    
                    <div x-show="!apiCalculated" class="text-[11px] text-zinc-450 dark:text-zinc-550 text-center py-1">
                        Pilih Montir & Periode lalu klik tombol di atas untuk performa dinamis.
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Gaji Pokok (Rupiah)</label>
                        <input 
                            type="text" 
                            name="base_salary" 
                            required 
                            placeholder="Gaji pokok nominal"
                            x-model="baseSalary"
                            class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-550 dark:text-zinc-450 uppercase tracking-wider mb-2">Komisi Servis (Rupiah)</label>
                        <input 
                            type="text" 
                            name="service_commissions" 
                            readonly
                            required
                            x-model="commission"
                            class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-zinc-50 dark:bg-zinc-800/80 px-4 py-3 text-sm text-zinc-550 dark:text-zinc-400 outline-none cursor-not-allowed border-none font-semibold"
                        />
                        <span class="text-[10px] text-zinc-400 mt-1 block">Komisi ini terisi otomatis dari tombol performa di atas.</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Bonus Tambahan (Rupiah)</label>
                        <input 
                            type="text" 
                            name="bonus" 
                            placeholder="0"
                            x-model="bonus"
                            class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Potongan / Denda (Rupiah)</label>
                        <input 
                            type="text" 
                            name="deductions" 
                            placeholder="0"
                            x-model="deductions"
                            class="currency-input appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Status Gaji</label>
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
                        <div class="text-xs font-bold text-zinc-500 dark:text-zinc-450 uppercase tracking-wider mb-1.5 text-right">Estimasi Gaji Bersih</div>
                        <div class="text-lg font-black text-zinc-900 dark:text-white text-right" x-text="formatRupiah(getNetSalary())"></div>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-zinc-100 dark:border-white/5">
                    <button 
                        type="button" 
                        @click="createOpen = false"
                        class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent"
                    >Batal</button>
                    <button 
                        type="submit" 
                        class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Simpan Gaji</button>
                </div>
            </form>
        </div>
    </div>
    {{-- Update Commission Modal --}}
    <div 
        x-show="commissionOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
        style="display: none;"
    >
        {{-- Backdrop --}}
        <div 
            x-show="commissionOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="commissionOpen = false"
        ></div>

        {{-- Modal Content --}}
        <div 
            x-show="commissionOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative z-10 w-full max-w-sm rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Pengaturan Komisi</h3>
                <button @click="commissionOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.hrm.payroll.commission-rate') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Persentase Komisi (%)</label>
                    <div class="relative">
                        <input 
                            type="number" 
                            name="commission_rate" 
                            required 
                            min="0"
                            max="100"
                            step="0.1"
                            value="{{ $commissionRate }}"
                            class="appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                        />
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-zinc-400 font-bold">%</div>
                    </div>
                    <p class="text-[10px] text-zinc-400 mt-2">Menentukan persentase bagian montir dari total nilai layanan servis (contoh: 20%).</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button 
                        type="button" 
                        @click="commissionOpen = false"
                        class="flex-1 px-4 py-2.5 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent"
                    >Batal</button>
                    <button 
                        type="submit" 
                        class="flex-1 px-4 py-2.5 rounded-2xl bg-[#FF5C1A] text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>
