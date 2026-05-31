{{-- Finance Dashboard Owner --}}
<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Page Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-4">
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.finance.reports.index') }}" class="flex-1 justify-center inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-zinc-100 dark:bg-white/5 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-orange-500 hover:text-white transition-all no-underline">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laba Rugi
            </a>
            <a href="{{ route('admin.finance.cashflow.index') }}" class="flex-1 justify-center inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition-all no-underline shadow-[0_4px_14px_rgba(255,92,26,0.4)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                Cash Flow
            </a>
        </div>
    </div>

    {{-- Today KPIs --}}
    <div>
        <div class="text-xs font-extrabold uppercase tracking-widest text-zinc-500 dark:text-zinc-400 mb-3">Hari Ini — {{ now()->format('d F Y') }}</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            @php
            $todayCards = [
                ['label' => 'Omzet', 'value' => 'Rp ' . number_format($today['omzet'],0,',','.'), 'color' => 'blue'],
                ['label' => 'Transaksi', 'value' => $today['transaksi'] . ' Booking', 'color' => 'orange'],
                ['label' => 'Est. Profit', 'value' => 'Rp ' . number_format($today['profit'],0,',','.'), 'color' => $today['profit'] >= 0 ? 'emerald' : 'red'],
                ['label' => 'Pengeluaran', 'value' => 'Rp ' . number_format($today['pengeluaran'],0,',','.'), 'color' => 'zinc'],
            ];
            @endphp
            @foreach($todayCards as $card)
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-3 sm:p-5">
                <div class="text-[10px] sm:text-[11px] font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ $card['label'] }}</div>
                <div class="text-base sm:text-xl font-black text-zinc-900 dark:text-white mt-1">{{ $card['value'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Month KPIs --}}
    <div>
        <div class="text-xs font-extrabold uppercase tracking-widest text-zinc-500 dark:text-zinc-400 mb-3">Bulan Ini — {{ now()->format('F Y') }}</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-blue-100 dark:border-blue-900/30 bg-gradient-to-br from-blue-50 to-white dark:from-blue-900/20 dark:to-[#0D1018] p-3 sm:p-5">
                <div class="text-[10px] sm:text-[11px] font-bold text-blue-500 uppercase tracking-wider">Total Omzet</div>
                <div class="text-lg sm:text-2xl font-black text-blue-700 dark:text-blue-400 mt-1">Rp {{ number_format($month['omzet'],0,',','.') }}</div>
                <div class="text-[10px] sm:text-xs text-zinc-500 mt-1">{{ $monthPl['income']['booking_count'] }} transaksi selesai</div>
            </div>
            <div class="rounded-2xl border border-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-100 dark:border-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-900/30 bg-gradient-to-br from-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-50 to-white dark:from-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-900/20 dark:to-[#0D1018] p-3 sm:p-5">
                <div class="text-[10px] sm:text-[11px] font-bold text-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-500 uppercase tracking-wider">Laba Bersih</div>
                <div class="text-lg sm:text-2xl font-black text-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-700 dark:text-{{ $month['profit_bersih'] >= 0 ? 'emerald' : 'red' }}-400 mt-1">Rp {{ number_format($month['profit_bersih'],0,',','.') }}</div>
                <div class="text-[10px] sm:text-xs text-zinc-500 mt-1">Net margin {{ $monthPl['net_margin'] }}%</div>
            </div>
            <div class="rounded-2xl border border-{{ $monthCf['net_flow'] >= 0 ? 'teal' : 'red' }}-100 dark:border-white/5 bg-white dark:bg-[#0D1018] p-3 sm:p-5">
                <div class="text-[10px] sm:text-[11px] font-bold text-zinc-500 uppercase tracking-wider">Cash Flow</div>
                <div class="text-lg sm:text-2xl font-black text-zinc-900 dark:text-white mt-1">Rp {{ number_format($month['cash_flow'],0,',','.') }}</div>
                <div class="text-[10px] sm:text-xs mt-1 font-bold {{ $cfHealth === 'sehat' ? 'text-emerald-500' : 'text-red-500' }}">Kas {{ $cfHealth }}</div>
            </div>
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-3 sm:p-5">
                <div class="text-[10px] sm:text-[11px] font-bold text-zinc-500 uppercase tracking-wider">Margin</div>
                <div class="text-lg sm:text-2xl font-black text-zinc-900 dark:text-white mt-1">{{ $month['margin'] }}%</div>
                <div class="text-[10px] sm:text-xs text-zinc-500 mt-1 truncate">{{ $month['margin'] >= 15 ? 'Sehat' : ($month['margin'] > 0 ? 'Perlu ditingkatkan' : 'Rugi') }}</div>
            </div>
        </div>
    </div>

    {{-- P&L Quick Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="lg:col-span-2 rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-black text-zinc-900 dark:text-white">Laporan Laba Rugi Bulan Ini</h3>
                <a href="{{ route('admin.finance.reports.index') }}" class="text-xs font-bold text-[#FF5C1A] hover:underline no-underline">Detail →</a>
            </div>
            <div class="space-y-3">
                @php
                $plItems = [
                    ['label' => 'Pendapatan Jasa', 'value' => $monthPl['income']['service_revenue'], 'indent' => 1, 'color' => 'zinc'],
                    ['label' => 'Penjualan Sparepart', 'value' => $monthPl['income']['sparepart_revenue'], 'indent' => 1, 'color' => 'zinc'],
                    ['label' => 'Total Pendapatan', 'value' => $monthPl['gross_revenue'], 'indent' => 0, 'color' => 'blue', 'bold' => true],
                    ['label' => 'HPP (Harga Pokok)', 'value' => -$monthPl['total_cogs'], 'indent' => 1, 'color' => 'orange'],
                    ['label' => 'Laba Kotor', 'value' => $monthPl['gross_profit'], 'indent' => 0, 'color' => 'emerald', 'bold' => true],
                    ['label' => 'Beban SDM', 'value' => -$monthPl['total_payroll'], 'indent' => 1, 'color' => 'orange'],
                    ['label' => 'Beban Operasional', 'value' => -$monthPl['total_opex'], 'indent' => 1, 'color' => 'orange'],
                    ['label' => 'LABA BERSIH', 'value' => $monthPl['net_profit'], 'indent' => 0, 'color' => $monthPl['net_profit'] >= 0 ? 'emerald' : 'red', 'bold' => true, 'border' => true],
                ];
                @endphp
                @foreach($plItems as $item)
                <div class="{{ isset($item['border']) ? 'border-t-2 border-zinc-200 dark:border-white/10 pt-3 mt-1' : '' }} flex items-center justify-between {{ $item['indent'] ? 'pl-4' : '' }}">
                    <span class="text-{{ isset($item['bold']) ? 'zinc-900 dark:text-white font-black' : 'zinc-500 dark:text-zinc-400 font-medium' }} text-sm">{{ $item['label'] }}</span>
                    <span class="text-{{ $item['color'] === 'blue' ? 'blue-600 dark:text-blue-400' : ($item['color'] === 'emerald' ? 'emerald-600 dark:text-emerald-400' : ($item['color'] === 'red' ? 'red-500' : ($item['color'] === 'orange' ? 'orange-500' : 'zinc-700 dark:text-zinc-300'))) }} {{ isset($item['bold']) ? 'font-black' : 'font-semibold' }} text-sm">
                        {{ $item['value'] >= 0 ? '' : '-' }}Rp {{ number_format(abs($item['value']),0,',','.') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Cash Flow Health --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Status Kas</h3>
            <div class="space-y-4">
                <div class="rounded-xl p-4 {{ $cfHealth === 'sehat' ? 'bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-900' : 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900' }}">
                    <div class="text-2xl font-black {{ $cfHealth === 'sehat' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">{{ $cfHealth === 'sehat' ? 'Sehat' : 'Kritis' }}</div>
                    <div class="text-xs text-zinc-500 mt-1">Cash flow {{ $cfStatus }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Saldo Kas Berjalan</div>
                    <div class="text-xl font-black text-zinc-900 dark:text-white">Rp {{ number_format($monthCf['closing_balance'],0,',','.') }}</div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-900/20 p-3">
                        <div class="text-[10px] font-bold text-emerald-600 uppercase">Masuk</div>
                        <div class="text-sm font-black text-emerald-700 dark:text-emerald-400">Rp {{ number_format($monthCf['total_in'],0,',','.') }}</div>
                    </div>
                    <div class="rounded-xl bg-red-50 dark:bg-red-900/20 p-3">
                        <div class="text-[10px] font-bold text-red-500 uppercase">Keluar</div>
                        <div class="text-sm font-black text-red-600 dark:text-red-400">Rp {{ number_format($monthCf['total_out'],0,',','.') }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.finance.cashflow.index') }}" class="block w-full text-center text-xs font-bold text-[#FF5C1A] hover:underline no-underline py-2">Lihat Detail Cash Flow →</a>
            </div>
        </div>
    </div>

    {{-- 12-Month Revenue Chart --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-black text-zinc-900 dark:text-white">Tren Omzet & Profit (12 Bulan)</h3>
        </div>
        <div class="h-64" id="financeChart"></div>
    </div>

    {{-- Top Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        {{-- Top Spareparts --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-sm">Top Sparepart</h3>
            <div class="space-y-3">
                @forelse($topSpareparts as $i => $sp)
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-[#FF5C1A]/10 text-[#FF5C1A] text-[10px] font-black flex items-center justify-center shrink-0">{{ $i+1 }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-zinc-900 dark:text-white truncate">{{ $sp->name ?? $sp['name'] }}</div>
                        <div class="text-[10px] text-zinc-500">{{ $sp->qty_sold ?? $sp['qty_sold'] }} pcs</div>
                    </div>
                    <div class="text-xs font-black text-emerald-600 dark:text-emerald-400 shrink-0">Rp {{ number_format($sp->revenue ?? $sp['revenue'],0,',','.') }}</div>
                </div>
                @empty
                <div class="text-xs text-zinc-400 text-center py-4">Belum ada data</div>
                @endforelse
            </div>
        </div>

        {{-- Top Services --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-sm">Top Layanan</h3>
            <div class="space-y-3">
                @forelse($topServices as $i => $svc)
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 text-[10px] font-black flex items-center justify-center shrink-0">{{ $i+1 }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-zinc-900 dark:text-white truncate">{{ $svc->name }}</div>
                        <div class="text-[10px] text-zinc-500">{{ $svc->count }}x dikerjakan</div>
                    </div>
                    <div class="text-xs font-black text-blue-600 dark:text-blue-400 shrink-0">Rp {{ number_format($svc->revenue,0,',','.') }}</div>
                </div>
                @empty
                <div class="text-xs text-zinc-400 text-center py-4">Belum ada data</div>
                @endforelse
            </div>
        </div>

        {{-- Top Mechanics --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-sm">Top Montir</h3>
            <div class="space-y-3">
                @forelse($topMechanics as $i => $mech)
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 text-[10px] font-black flex items-center justify-center shrink-0">{{ $i+1 }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-zinc-900 dark:text-white truncate">{{ $mech->name }}</div>
                        <div class="text-[10px] text-zinc-500">{{ $mech->count }} booking selesai</div>
                    </div>
                    <div class="text-xs font-black text-purple-600 dark:text-purple-400 shrink-0">Rp {{ number_format($mech->revenue,0,',','.') }}</div>
                </div>
                @empty
                <div class="text-xs text-zinc-400 text-center py-4">Belum ada data</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- YTD Summary --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-gradient-to-r from-zinc-900 to-zinc-800 dark:from-[#0D1018] dark:to-[#111520] p-5 sm:p-6">
        <h3 class="font-black text-white mb-4">Ringkasan Year-to-Date ({{ now()->format('Y') }})</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <div class="text-[10px] sm:text-xs text-zinc-400 uppercase tracking-wider">Total Omzet YTD</div>
                <div class="text-base sm:text-lg font-black text-white mt-1">Rp {{ number_format($ytdPl['gross_revenue'],0,',','.') }}</div>
            </div>
            <div>
                <div class="text-[10px] sm:text-xs text-zinc-400 uppercase tracking-wider">Laba Kotor YTD</div>
                <div class="text-base sm:text-lg font-black text-emerald-400 mt-1">Rp {{ number_format($ytdPl['gross_profit'],0,',','.') }}</div>
            </div>
            <div>
                <div class="text-[10px] sm:text-xs text-zinc-400 uppercase tracking-wider">Laba Bersih YTD</div>
                <div class="text-base sm:text-lg font-black {{ $ytdPl['net_profit'] >= 0 ? 'text-emerald-400' : 'text-red-400' }} mt-1">Rp {{ number_format($ytdPl['net_profit'],0,',','.') }}</div>
            </div>
            <div>
                <div class="text-[10px] sm:text-xs text-zinc-400 uppercase tracking-wider">Avg Net Margin</div>
                <div class="text-base sm:text-lg font-black text-[#FF5C1A] mt-1">{{ $ytdPl['net_margin'] }}%</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const trend = @json($trend);
    const labels = trend.map(t => t.month);
    const revenue = trend.map(t => t.revenue);
    const netProfit = trend.map(t => t.net_profit);
    const expenses = trend.map(t => t.expenses);

    if (typeof ApexCharts !== 'undefined') {
        new ApexCharts(document.getElementById('financeChart'), {
            chart: { type: 'bar', height: 256, toolbar: { show: false }, background: 'transparent' },
            series: [
                { name: 'Omzet', data: revenue, type: 'bar' },
                { name: 'Laba Bersih', data: netProfit, type: 'line' },
            ],
            xaxis: { categories: labels, labels: { style: { colors: '#9ca3af', fontSize: '11px' } } },
            yaxis: { labels: { formatter: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt', style: { colors: '#9ca3af' } } },
            colors: ['#FF5C1A', '#10b981'],
            fill: { opacity: [0.85, 1] },
            stroke: { width: [0, 3], curve: 'smooth' },
            grid: { borderColor: 'rgba(255,255,255,0.05)' },
            legend: { labels: { colors: '#9ca3af' } },
            tooltip: { y: { formatter: v => 'Rp ' + v.toLocaleString('id-ID') } },
            theme: { mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light' }
        }).render();
    }
});
</script>
