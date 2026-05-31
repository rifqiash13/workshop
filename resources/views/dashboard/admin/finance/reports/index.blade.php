{{-- Laporan Laba Rugi Profesional --}}
<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Period Filter --}}
    <form method="GET" action="{{ route('admin.finance.reports.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        @php $periods = ['today' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun', 'custom' => 'Custom']; @endphp
        <div class="flex items-center gap-1 bg-zinc-100 dark:bg-white/5 rounded-xl p-1 overflow-x-auto hide-scrollbar w-full sm:w-auto">
            @foreach($periods as $key => $label)
            <button type="submit" name="period" value="{{ $key }}" class="whitespace-nowrap flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === $key ? 'bg-[#FF5C1A] text-white shadow' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-200 dark:hover:bg-white/10' }}">{{ $label }}</button>
            @endforeach
        </div>
        @if($period === 'custom')
        <input type="date" name="start_date" value="{{ $start->toDateString() }}" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
        <span class="text-zinc-400 text-xs">s/d</span>
        <input type="date" name="end_date" value="{{ $end->toDateString() }}" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-[#111520] px-3 py-2 text-xs text-zinc-700 dark:text-zinc-300 focus:border-[#FF5C1A] outline-none">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#FF5C1A] text-xs font-bold text-white">Terapkan</button>
        @endif
        <div class="ml-auto text-xs text-zinc-500">{{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</div>
    </form>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        @foreach($kpi as $k)
        @php
        $isPct = isset($k['suffix']) && $k['suffix'] === '%';
        $displayVal = $isPct ? number_format($k['value'],1) . '%' : 'Rp ' . number_format($k['value'],0,',','.');
        $diff = $k['value'] - $k['prev'];
        $pct = $k['prev'] != 0 ? round(abs($diff) / abs($k['prev']) * 100, 1) : 0;
        $up = $diff >= 0;
        $colors = ['blue' => 'text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900/30', 'orange' => 'text-[#FF5C1A] border-orange-100 dark:border-orange-900/30', 'emerald' => 'text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900/30', 'red' => 'text-red-500 border-red-100 dark:border-red-900/30', 'zinc' => 'text-zinc-700 dark:text-zinc-300 border-zinc-200 dark:border-white/5'];
        @endphp
        <div class="rounded-2xl border bg-white dark:bg-[#0D1018] p-4 {{ $colors[$k['tone']] ?? $colors['zinc'] }}">
            <div class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 mb-2">{{ $k['label'] }}</div>
            <div class="text-base sm:text-lg font-black {{ explode(' ', $colors[$k['tone']] ?? $colors['zinc'])[0] }}">{{ $displayVal }}</div>
            @if($pct > 0)
            <div class="text-[10px] font-bold mt-1 {{ $up ? 'text-emerald-500' : 'text-red-500' }}">
                {{ $up ? '↑' : '↓' }} {{ $pct }}% vs sebelumnya
            </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Main Content: P&L + Insights --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">

        {{-- P&L Statement --}}
        <div class="xl:col-span-2 rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 dark:border-white/5 bg-zinc-50 dark:bg-white/[0.02]">
                <h3 class="font-black text-zinc-900 dark:text-white">Laporan Laba Rugi</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Periode: {{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</p>
            </div>
            <div class="p-6 space-y-0">
                {{-- PENDAPATAN --}}
                <div class="py-2 border-b-2 border-zinc-200 dark:border-white/10">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-2">I. PENDAPATAN</div>
                    <div class="space-y-1 pl-4">
                        <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Pendapatan Jasa Service</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['income']['service_revenue'],0,',','.') }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Penjualan Sparepart</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['income']['sparepart_revenue'],0,',','.') }}</span></div>
                        @if($pl['income']['total_discount'] > 0)
                        <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Diskon/Reward</span><span class="font-semibold text-red-500">- Rp {{ number_format($pl['income']['total_discount'],0,',','.') }}</span></div>
                        @endif
                    </div>
                    <div class="flex justify-between text-sm font-black mt-2 pt-2 border-t border-zinc-100 dark:border-white/5">
                        <span class="text-zinc-900 dark:text-white">TOTAL PENDAPATAN</span>
                        <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($pl['gross_revenue'],0,',','.') }}</span>
                    </div>
                </div>

                {{-- HPP --}}
                <div class="py-3 border-b-2 border-zinc-200 dark:border-white/10">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-orange-500 mb-2">II. HARGA POKOK PENJUALAN (HPP)</div>
                    <div class="space-y-1 pl-4">
                        <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">HPP Sparepart & Produk</span><span class="font-semibold text-orange-500">Rp {{ number_format($pl['total_cogs'],0,',','.') }}</span></div>
                    </div>
                    <div class="flex justify-between text-sm font-black mt-2 pt-2 border-t border-zinc-100 dark:border-white/5">
                        <span class="text-zinc-900 dark:text-white">TOTAL HPP</span>
                        <span class="text-orange-500">Rp {{ number_format($pl['total_cogs'],0,',','.') }}</span>
                    </div>
                </div>

                {{-- Laba Kotor --}}
                <div class="py-3 bg-{{ $pl['gross_profit'] >= 0 ? 'emerald' : 'red' }}-50 dark:bg-{{ $pl['gross_profit'] >= 0 ? 'emerald' : 'red' }}-900/10 rounded-xl px-4 my-2">
                    <div class="flex justify-between font-black text-base">
                        <span class="text-zinc-900 dark:text-white">LABA KOTOR (Gross Profit)</span>
                        <span class="{{ $pl['gross_profit'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">Rp {{ number_format($pl['gross_profit'],0,',','.') }}</span>
                    </div>
                    <div class="text-xs text-zinc-500 mt-0.5">Gross Margin: {{ $pl['gross_margin'] }}%</div>
                </div>

                {{-- Beban Operasional --}}
                <div class="py-3 border-b-2 border-zinc-200 dark:border-white/10">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-red-500 mb-2">III. BEBAN OPERASIONAL</div>
                    <div class="space-y-2 pl-4">
                        <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider">Beban SDM</div>
                        <div class="space-y-1 pl-3">
                            <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Gaji Pokok Montir</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['payroll']['mechanic_base'],0,',','.') }}</span></div>
                            <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Komisi Montir</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['payroll']['mechanic_commissions'],0,',','.') }}</span></div>
                            <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Bonus</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['payroll']['mechanic_bonus'],0,',','.') }}</span></div>
                            <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">Gaji Karyawan</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($pl['payroll']['employee_net'],0,',','.') }}</span></div>
                        </div>
                        @if($pl['opex']['by_category']->count() > 0)
                        <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mt-2">Beban Operasional & Administrasi</div>
                        <div class="space-y-1 pl-3">
                            @foreach($pl['opex']['by_category'] as $cat)
                            <div class="flex justify-between text-sm"><span class="text-zinc-600 dark:text-zinc-400">{{ $cat['category'] }}</span><span class="font-semibold text-zinc-900 dark:text-white">Rp {{ number_format($cat['total'],0,',','.') }}</span></div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="flex justify-between text-sm font-black mt-2 pt-2 border-t border-zinc-100 dark:border-white/5">
                        <span class="text-zinc-900 dark:text-white">TOTAL BEBAN</span>
                        <span class="text-red-500">Rp {{ number_format($pl['total_beban'],0,',','.') }}</span>
                    </div>
                </div>

                {{-- Laba Bersih --}}
                <div class="py-3 {{ $pl['net_profit'] >= 0 ? 'bg-emerald-500' : 'bg-red-500' }} rounded-xl px-4 mt-3">
                    <div class="flex justify-between font-black text-lg text-white">
                        <span>LABA BERSIH (Net Profit)</span>
                        <span>Rp {{ number_format(abs($pl['net_profit']),0,',','.') }}</span>
                    </div>
                    <div class="text-xs text-white/70 mt-0.5">Net Margin: {{ $pl['net_margin'] }}% | OpEx Ratio: {{ $pl['opex_ratio'] }}%</div>
                </div>
            </div>
        </div>

        {{-- Insights + Top Spareparts --}}
        <div class="space-y-4">
            {{-- AI Insights --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-lg"></span>
                    <h3 class="font-black text-zinc-900 dark:text-white text-sm">Analisis Otomatis</h3>
                </div>
                <div class="space-y-3">
                    @foreach($insights as $insight)
                    @php
                    $insightColors = ['positive' => 'emerald', 'negative' => 'red', 'warning' => 'orange', 'neutral' => 'blue', 'danger' => 'red'];
                    $color = $insightColors[$insight['type']] ?? 'zinc';
                    $icons = ['positive' => '[+]', 'negative' => '[-]', 'warning' => '[!]', 'neutral' => '[i]', 'danger' => '[X]'];
                    @endphp
                    <div class="rounded-xl p-3 bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 border border-{{ $color }}-100 dark:border-{{ $color }}-900/30">
                        <p class="text-xs text-{{ $color }}-700 dark:text-{{ $color }}-400 font-medium leading-relaxed">{{ $icons[$insight['type']] }} {{ $insight['text'] }}</p>
                    </div>
                    @endforeach
                    @if(count($insights) === 0)
                    <div class="text-xs text-zinc-400 text-center py-4">Belum cukup data untuk analisis</div>
                    @endif
                </div>
            </div>

            {{-- Top Spareparts --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5">
                <h3 class="font-black text-zinc-900 dark:text-white text-sm mb-4">Sparepart Terlaris</h3>
                <div class="space-y-3">
                    @foreach($topSpareparts as $i => $sp)
                    @php $margin = ($sp->revenue > 0) ? round(($sp->profit / $sp->revenue) * 100, 1) : 0; @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#FF5C1A]/10 text-[#FF5C1A] text-[9px] font-black flex items-center justify-center shrink-0">{{ $i+1 }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-bold text-zinc-900 dark:text-white truncate">{{ $sp->name }}</div>
                            <div class="w-full bg-zinc-100 dark:bg-white/5 rounded-full h-1 mt-1">
                                <div class="bg-[#FF5C1A] h-1 rounded-full" style="width: {{ min($margin, 100) }}%"></div>
                            </div>
                            <div class="text-[9px] text-zinc-500 mt-0.5">{{ $sp->qty_sold }} pcs | Margin {{ $margin }}%</div>
                        </div>
                        <div class="text-xs font-black text-emerald-600 dark:text-emerald-400 shrink-0">Rp {{ number_format($sp->revenue,0,',','.') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- 6-Month Trend Chart --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5">
                <h3 class="font-black text-zinc-900 dark:text-white text-sm mb-4">Tren 6 Bulan</h3>
                <div class="h-40" id="trendChart"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const trend = @json($trend);
    if (typeof ApexCharts !== 'undefined') {
        new ApexCharts(document.getElementById('trendChart'), {
            chart: { type: 'area', height: 160, toolbar: { show: false }, background: 'transparent', sparkline: { enabled: false } },
            series: [
                { name: 'Omzet', data: trend.map(t => t.revenue) },
                { name: 'Laba Bersih', data: trend.map(t => t.net_profit) },
            ],
            xaxis: { categories: trend.map(t => t.month), labels: { style: { colors: '#9ca3af', fontSize: '9px' } } },
            yaxis: { labels: { formatter: v => (v/1000000).toFixed(1) + 'jt', style: { colors: '#9ca3af', fontSize: '9px' } } },
            colors: ['#FF5C1A', '#10b981'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
            stroke: { width: 2, curve: 'smooth' },
            grid: { borderColor: 'rgba(255,255,255,0.04)' },
            legend: { show: false },
            tooltip: { y: { formatter: v => 'Rp ' + v.toLocaleString('id-ID') } }
        }).render();
    }
});
</script>
