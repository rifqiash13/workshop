<div class="space-y-6">

    {{-- Filter Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Laba Rugi & Analisis Keuangan</h2>
            <p class="text-xs sm:text-sm text-zinc-500">Monitor performa keuangan, struktur biaya tetap/variabel, dan efisiensi bisnis bengkel Anda</p>
        </div>
        <div class="flex items-center gap-3 self-end sm:self-auto">
            <form method="GET" action="{{ route('admin.finance.reports.index') }}" class="flex items-center gap-2">
                <select name="month" class="rounded-xl border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-700 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $filterMonth == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create(null, $m, 1)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="rounded-xl border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-700 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                    @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="p-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 rounded-xl dark:bg-zinc-800 dark:hover:bg-white dark:bg-zinc-800 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
            <button onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] hover:bg-white dark:bg-zinc-800 border border-zinc-700 text-zinc-900 dark:text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Main Financial Breakout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Structured Profit & Loss Sheet --}}
        <div class="lg:col-span-2 rounded-[32px] border border-zinc-200 bg-white p-6 sm:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-6">
            <div class="flex items-center justify-between border-b border-dashed border-zinc-200 dark:border-zinc-800 pb-4">
                <div>
                    <h3 class="font-extrabold text-base text-zinc-900 dark:text-white">Laporan Laba Rugi</h3>
                    <p class="text-[11px] sm:text-xs text-zinc-500 dark:text-zinc-400">Bulan: {{ Carbon\Carbon::create($filterYear, $filterMonth, 1)->format('F Y') }} • {{ $completedBookingsCount }} Servis Selesai</p>
                </div>
                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-[#FF5C1A]/10 text-[#FF5C1A] rounded-full">
                    Sistem Bengkel
                </span>
            </div>

            <div class="space-y-4">
                
                {{-- REVENUE --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between font-black text-xs sm:text-sm text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">
                        <span>I. PENDAPATAN (OMZET)</span>
                        <span>Rp {{ number_format($grossRevenue, 0, ',', '.') }}</span>
                    </div>
                    <div class="pl-4 space-y-1.5 text-xs text-zinc-500">
                        <div class="flex justify-between">
                            <span>Pendapatan Jasa Service</span>
                            <span>Rp {{ number_format($revenueService, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Penjualan Sparepart</span>
                            <span>Rp {{ number_format($revenueSpareparts, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <hr class="border-zinc-100 dark:border-zinc-800">

                {{-- COGS --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between font-black text-xs sm:text-sm text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">
                        <span>II. HARGA POKOK PENJUALAN (HPP)</span>
                        <span class="text-rose-500">- Rp {{ number_format($cogsSpareparts, 0, ',', '.') }}</span>
                    </div>
                    <div class="pl-4 space-y-1.5 text-xs text-zinc-500">
                        <div class="flex justify-between">
                            <span>HPP / Biaya Kulakan Spareparts</span>
                            <span>Rp {{ number_format($cogsSpareparts, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- GROSS PROFIT --}}
                <div class="p-3.5 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl flex items-center justify-between font-extrabold text-xs sm:text-sm text-zinc-900 dark:text-white">
                    <span>LABA KOTOR (GROSS PROFIT)</span>
                    <span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
                </div>

                <hr class="border-zinc-100 dark:border-zinc-800">

                {{-- EXPENSES --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between font-black text-xs sm:text-sm text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">
                        <span>III. BIAYA OPERASIONAL BENGKEL</span>
                        <span class="text-rose-500">- Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
                    </div>
                    
                    {{-- Fixed Costs breakdown --}}
                    <div class="pl-4 space-y-1.5 text-xs">
                        <div class="flex justify-between font-bold text-zinc-700 dark:text-zinc-400">
                            <span>A. Total Biaya Tetap (Fixed Cost)</span>
                            <span>Rp {{ number_format($totalFixedCost, 0, ',', '.') }}</span>
                        </div>
                        <div class="pl-3 space-y-1 text-zinc-500">
                            <div class="flex justify-between">
                                <span>Pencatatan Biaya Tetap Operasional</span>
                                <span>Rp {{ number_format($customFixedCost, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Variable Costs breakdown --}}
                    <div class="pl-4 space-y-1.5 text-xs pt-1">
                        <div class="flex justify-between font-bold text-zinc-700 dark:text-zinc-400">
                            <span>B. Total Biaya Variabel (Variable Cost)</span>
                            <span>Rp {{ number_format($totalVariableCost, 0, ',', '.') }}</span>
                        </div>
                        <div class="pl-3 space-y-1 text-zinc-500">
                            <div class="flex justify-between">
                                <span>Pencatatan Biaya Variabel Operasional</span>
                                <span>Rp {{ number_format($customVariableCost, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Penggajian & Komisi Montir (HRM)</span>
                                <span>Rp {{ number_format($totalMechanicPayroll, 0, ',', '.') }}</span>
                            </div>
                            <div class="pl-3 space-y-0.5 text-[11px] text-zinc-500 dark:text-zinc-400">
                                <div class="flex justify-between">
                                    <span>- Gaji Pokok Montir</span>
                                    <span>Rp {{ number_format($mechanicBasicPayroll, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>- Komisi Servis ({{ $commissionRate }}%)</span>
                                    <span>Rp {{ number_format($mechanicCommissions, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>- Bonus & Insentif</span>
                                    <span>Rp {{ number_format($mechanicBonuses, 0, ',', '.') }}</span>
                                </div>
                                @if($mechanicDeductions > 0)
                                    <div class="flex justify-between text-emerald-600 dark:text-emerald-450">
                                        <span>- Potongan Biaya</span>
                                        <span>- Rp {{ number_format($mechanicDeductions, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-2 border-dashed border-zinc-200 dark:border-zinc-800">

                {{-- NET PROFIT --}}
                <div class="p-4 sm:p-5 rounded-[20px] flex flex-col sm:flex-row sm:items-center justify-between font-black text-sm sm:text-base {{ $netProfit >= 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400' : 'bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-400' }} shadow-sm gap-2">
                    <div class="flex flex-col">
                        <span>LABA BERSIH (NET PROFIT)</span>
                        @php
                            $profitMargin = $grossRevenue > 0 ? ($netProfit / $grossRevenue) * 100 : 0;
                        @endphp
                        <span class="text-[10px] font-bold opacity-80 mt-0.5">Net Profit Margin: {{ number_format($profitMargin, 1, ',', '.') }}%</span>
                    </div>
                    <span class="text-xl">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Right: Operasional Expenses Grouped By Category --}}
        <div class="rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-5">
            <div>
                <h3 class="font-extrabold text-sm text-zinc-900 dark:text-white">Analisis Kategori Biaya</h3>
                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">Pengeluaran operasional di luar HPP sparepart & gaji montir</p>
            </div>

            @if(empty($customExpensesByCategory))
                <div class="py-16 text-center">
                    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-50 text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800 dark:text-zinc-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"/></svg>
                    </div>
                    <p class="font-bold text-xs text-zinc-600 dark:text-zinc-400">Belum ada rincian biaya dicatat</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($customExpensesByCategory as $cat)
                        <div class="p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/20 dark:bg-zinc-800/10 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-xs text-zinc-800 dark:text-zinc-200">{{ $cat['category'] }}</span>
                                <span class="font-black text-xs text-zinc-900 dark:text-white">Rp {{ number_format($cat['total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[10px] text-zinc-500 dark:text-zinc-400">
                                <span>Fixed: Rp {{ number_format($cat['fixed'], 0, ',', '.') }}</span>
                                <span>Variable: Rp {{ number_format($cat['variable'], 0, ',', '.') }}</span>
                            </div>
                            
                            {{-- Visual progress bar --}}
                            @php
                                $percentage = $totalExpenses > 0 ? ($cat['total'] / $totalExpenses) * 100 : 0;
                            @endphp
                            <div class="w-full bg-zinc-200 dark:bg-zinc-800 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-[#FF5C1A] h-full rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
