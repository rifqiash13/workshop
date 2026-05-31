{{-- Cash Flow --}}
<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Period Filter --}}
    <form method="GET" action="{{ route('admin.finance.cashflow.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        @php $periods = ['today' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun']; @endphp
        <div class="flex items-center gap-1 bg-zinc-100 dark:bg-white/5 rounded-xl p-1 overflow-x-auto hide-scrollbar w-full sm:w-auto">
            @foreach($periods as $key => $label)
            <button type="submit" name="period" value="{{ $key }}" class="whitespace-nowrap flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === $key ? 'bg-[#FF5C1A] text-white shadow' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-200 dark:hover:bg-white/10' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="ml-auto text-xs text-zinc-500 font-medium">{{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</div>
    </form>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-4 sm:p-5">
            <div class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider mb-1">Saldo Awal</div>
            <div class="text-xl font-black text-zinc-900 dark:text-white">Rp {{ number_format($cashFlow['opening_balance'],0,',','.') }}</div>
        </div>
        <div class="rounded-2xl border border-emerald-100 dark:border-emerald-900/30 bg-emerald-50 dark:bg-emerald-900/10 p-4 sm:p-5">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-1">Total Kas Masuk</div>
            <div class="text-xl font-black text-emerald-700 dark:text-emerald-400">Rp {{ number_format($cashFlow['total_in'],0,',','.') }}</div>
        </div>
        <div class="rounded-2xl border border-red-100 dark:border-red-900/30 bg-red-50 dark:bg-red-900/10 p-4 sm:p-5">
            <div class="text-[10px] font-bold text-red-500 uppercase tracking-wider mb-1">Total Kas Keluar</div>
            <div class="text-xl font-black text-red-600 dark:text-red-400">Rp {{ number_format($cashFlow['total_out'],0,',','.') }}</div>
        </div>
        <div class="rounded-2xl border border-{{ $cashFlow['closing_balance'] >= 0 ? 'blue' : 'red' }}-100 dark:border-{{ $cashFlow['closing_balance'] >= 0 ? 'blue' : 'red' }}-900/30 bg-{{ $cashFlow['closing_balance'] >= 0 ? 'blue' : 'red' }}-50 dark:bg-{{ $cashFlow['closing_balance'] >= 0 ? 'blue' : 'red' }}-900/10 p-4 sm:p-5">
            <div class="text-[10px] font-bold text-{{ $cashFlow['closing_balance'] >= 0 ? 'blue' : 'red' }}-600 uppercase tracking-wider mb-1">Saldo Akhir</div>
            <div class="text-xl font-black text-{{ $cashFlow['closing_balance'] >= 0 ? 'blue-700 dark:text-blue-400' : 'red-600 dark:text-red-400' }}">Rp {{ number_format($cashFlow['closing_balance'],0,',','.') }}</div>
        </div>
    </div>

    {{-- Charts & Breakdown --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">

        {{-- Cash Flow Chart --}}
        <div class="xl:col-span-2 rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Tren Cash Flow (6 Bulan)</h3>
            <div class="h-64" id="cfTrendChart"></div>
        </div>

        {{-- Breakdown --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-sm">Rincian Periode Ini</h3>
            <div class="space-y-4">
                {{-- Income breakdown --}}
                <div>
                    <div class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-widest mb-2">KAS MASUK</div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs"><span class="text-zinc-600 dark:text-zinc-400">Service Motor</span><span class="font-bold text-zinc-900 dark:text-white">Rp {{ number_format($income['service_revenue'],0,',','.') }}</span></div>
                        <div class="flex justify-between text-xs"><span class="text-zinc-600 dark:text-zinc-400">Penjualan Sparepart</span><span class="font-bold text-zinc-900 dark:text-white">Rp {{ number_format($income['sparepart_revenue'],0,',','.') }}</span></div>
                        <div class="flex justify-between text-xs font-black border-t border-zinc-100 dark:border-white/5 pt-2"><span class="text-zinc-900 dark:text-white">Total Masuk</span><span class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format($cashFlow['total_in'],0,',','.') }}</span></div>
                    </div>
                </div>

                {{-- Expense breakdown --}}
                <div>
                    <div class="text-[10px] font-extrabold text-red-500 uppercase tracking-widest mb-2">KAS KELUAR</div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs"><span class="text-zinc-600 dark:text-zinc-400">Gaji & Komisi</span><span class="font-bold text-zinc-900 dark:text-white">Rp {{ number_format($payroll['total_payroll'],0,',','.') }}</span></div>
                        <div class="flex justify-between text-xs"><span class="text-zinc-600 dark:text-zinc-400">Biaya Operasional</span><span class="font-bold text-zinc-900 dark:text-white">Rp {{ number_format($opex['total'],0,',','.') }}</span></div>
                        <div class="flex justify-between text-xs font-black border-t border-zinc-100 dark:border-white/5 pt-2"><span class="text-zinc-900 dark:text-white">Total Keluar</span><span class="text-red-500">Rp {{ number_format($cashFlow['total_out'],0,',','.') }}</span></div>
                    </div>
                </div>

                {{-- Net --}}
                <div class="rounded-xl {{ $cashFlow['net_flow'] >= 0 ? 'bg-emerald-500' : 'bg-red-500' }} p-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-black text-white">Arus Kas Bersih</span>
                        <span class="text-sm font-black text-white">{{ $cashFlow['net_flow'] >= 0 ? '+' : '' }}Rp {{ number_format($cashFlow['net_flow'],0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prediksi 30 Hari --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-5 sm:p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="text-lg"></span>
            <div>
                <h3 class="font-black text-zinc-900 dark:text-white">Prediksi Cash Flow 30 Hari</h3>
                <p class="text-xs text-zinc-500">Berdasarkan rata-rata historis 3 bulan terakhir</p>
            </div>
        </div>
        <div class="h-48" id="predictionChart"></div>
    </div>

    {{-- Daily Table --}}
    @if($cashFlow['daily_data']->count() > 0)
    <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-zinc-100 dark:border-white/5">
            <h3 class="font-black text-zinc-900 dark:text-white">Rincian Harian</h3>
        </div>
        
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-zinc-50 dark:bg-white/[0.02]">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold text-zinc-500 uppercase text-[10px]">Tanggal</th>
                        <th class="px-4 py-3 text-right font-bold text-emerald-600 uppercase text-[10px]">Masuk</th>
                        <th class="px-4 py-3 text-right font-bold text-red-500 uppercase text-[10px]">Keluar</th>
                        <th class="px-4 py-3 text-right font-bold text-zinc-500 uppercase text-[10px]">Bersih</th>
                        <th class="px-4 py-3 text-center font-bold text-zinc-500 uppercase text-[10px]">Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @foreach($cashFlow['daily_data'] as $day)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-white/[0.015] transition-colors">
                        <td class="px-4 py-3 font-medium text-zinc-700 dark:text-zinc-300">{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">+ Rp {{ number_format($day['in'],0,',','.') }}</td>
                        <td class="px-4 py-3 text-right font-bold text-red-500">- Rp {{ number_format($day['out'],0,',','.') }}</td>
                        <td class="px-4 py-3 text-right font-bold {{ $day['net'] >= 0 ? 'text-zinc-900 dark:text-white' : 'text-red-500' }}">{{ $day['net'] >= 0 ? '+' : '' }}Rp {{ number_format($day['net'],0,',','.') }}</td>
                        <td class="px-4 py-3 text-center text-zinc-500">{{ $day['count'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden divide-y divide-zinc-100 dark:divide-white/5">
            @foreach($cashFlow['daily_data'] as $day)
            <div class="p-4">
                <div class="flex justify-between items-center mb-3">
                    <div class="font-bold text-sm text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</div>
                    <div class="text-[10px] text-zinc-500 bg-zinc-100 dark:bg-white/5 px-2 py-1 rounded-lg">{{ $day['count'] }} Transaksi</div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-emerald-50 dark:bg-emerald-900/10 rounded-lg p-2">
                        <div class="text-[10px] font-bold text-emerald-600 uppercase mb-1">Masuk</div>
                        <div class="text-xs font-black text-emerald-700 dark:text-emerald-400">+ Rp {{ number_format($day['in'],0,',','.') }}</div>
                    </div>
                    <div class="bg-red-50 dark:bg-red-900/10 rounded-lg p-2">
                        <div class="text-[10px] font-bold text-red-500 uppercase mb-1">Keluar</div>
                        <div class="text-xs font-black text-red-600 dark:text-red-400">- Rp {{ number_format($day['out'],0,',','.') }}</div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-zinc-100 dark:border-white/5 flex justify-between items-center">
                    <span class="text-xs font-bold text-zinc-500">Kas Bersih</span>
                    <span class="text-sm font-black {{ $day['net'] >= 0 ? 'text-zinc-900 dark:text-white' : 'text-red-500' }}">{{ $day['net'] >= 0 ? '+' : '' }}Rp {{ number_format($day['net'],0,',','.') }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthly = @json($monthlyTrend);
    const predict = @json($prediction);

    if (typeof ApexCharts !== 'undefined') {
        // Monthly trend
        new ApexCharts(document.getElementById('cfTrendChart'), {
            chart: { type: 'bar', height: 256, toolbar: { show: false }, background: 'transparent', stacked: false },
            series: [
                { name: 'Kas Masuk', data: monthly.map(m => m.in), type: 'bar' },
                { name: 'Kas Keluar', data: monthly.map(m => m.out), type: 'bar' },
                { name: 'Saldo', data: monthly.map(m => m.balance), type: 'line' },
            ],
            xaxis: { categories: monthly.map(m => m.month), labels: { style: { colors: '#9ca3af', fontSize: '11px' } } },
            yaxis: { labels: { formatter: v => (v/1000000).toFixed(1) + 'jt', style: { colors: '#9ca3af' } } },
            colors: ['#10b981', '#ef4444', '#FF5C1A'],
            stroke: { width: [0, 0, 3] },
            fill: { opacity: [0.8, 0.8, 1] },
            grid: { borderColor: 'rgba(255,255,255,0.05)' },
            legend: { labels: { colors: '#9ca3af' } },
            tooltip: { y: { formatter: v => 'Rp ' + v.toLocaleString('id-ID') } }
        }).render();

        // Prediction chart
        new ApexCharts(document.getElementById('predictionChart'), {
            chart: { type: 'area', height: 192, toolbar: { show: false }, background: 'transparent' },
            series: [{ name: 'Prediksi Saldo', data: predict.map(p => p.balance) }],
            xaxis: {
                categories: predict.map(p => {
                    const d = new Date(p.date);
                    return d.getDate() + '/' + (d.getMonth()+1);
                }),
                labels: { style: { colors: '#9ca3af', fontSize: '10px' }, rotate: 0, trim: true, maxHeight: 60, hideOverlappingLabels: true }
            },
            yaxis: { labels: { formatter: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt', style: { colors: '#9ca3af' } } },
            colors: [predict[predict.length-1]?.balance >= 0 ? '#10b981' : '#ef4444'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
            stroke: { width: 2, curve: 'smooth' },
            grid: { borderColor: 'rgba(255,255,255,0.04)' },
            annotations: { yaxis: [{ y: 0, borderColor: '#ef4444', label: { text: 'Break Even', style: { color: '#ef4444', background: 'transparent' } } }] },
            tooltip: { y: { formatter: v => 'Rp ' + v.toLocaleString('id-ID') } }
        }).render();
    }
});
</script>
