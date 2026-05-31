<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends DashboardController
{
    public function __construct(private FinanceService $financeService) {}

    public function index(Request $request, $page = 'finance-reports')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-reports') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $period    = $request->input('period', 'month');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        // Handle legacy month/year params
        if ($request->has('month') && $request->has('year')) {
            $period = 'custom';
            $startDate = Carbon::create($request->year, $request->month, 1)->startOfMonth()->toDateString();
            $endDate   = Carbon::create($request->year, $request->month, 1)->endOfMonth()->toDateString();
        }

        [$start, $end] = $this->financeService->getPeriodRange($period, $startDate, $endDate);

        // Current period P&L
        $pl = $this->financeService->getProfitLoss($start, $end);

        // Previous period P&L for comparison
        $diff = $end->diffInDays($start);
        $prevEnd   = $start->copy()->subDay();
        $prevStart = $prevEnd->copy()->subDays($diff);
        $prevPl    = $this->financeService->getProfitLoss($prevStart, $prevEnd);

        // Top spareparts by revenue
        $topSpareparts = $this->financeService->getTopSpareparts($start, $end);

        // Auto-generated insights
        $insights = $this->financeService->generateInsights($pl, $prevPl);

        // 6-month trend for charts
        $trend = $this->financeService->getMonthlyTrend(6);

        // KPI Cards
        $kpi = [
            [
                'label'   => 'Total Omzet',
                'value'   => $pl['gross_revenue'],
                'prev'    => $prevPl['gross_revenue'],
                'prefix'  => 'Rp ',
                'icon'    => 'trending-up',
                'tone'    => 'blue',
            ],
            [
                'label'   => 'HPP Total',
                'value'   => $pl['total_cogs'],
                'prev'    => $prevPl['total_cogs'],
                'prefix'  => 'Rp ',
                'icon'    => 'package',
                'tone'    => 'orange',
            ],
            [
                'label'   => 'Laba Kotor',
                'value'   => $pl['gross_profit'],
                'prev'    => $prevPl['gross_profit'],
                'prefix'  => 'Rp ',
                'icon'    => 'dollar-sign',
                'tone'    => $pl['gross_profit'] >= 0 ? 'emerald' : 'red',
            ],
            [
                'label'   => 'Gross Margin',
                'value'   => $pl['gross_margin'],
                'prev'    => $prevPl['gross_margin'],
                'prefix'  => '',
                'suffix'  => '%',
                'icon'    => 'percent',
                'tone'    => $pl['gross_margin'] >= 20 ? 'emerald' : 'orange',
            ],
            [
                'label'   => 'Laba Bersih',
                'value'   => $pl['net_profit'],
                'prev'    => $prevPl['net_profit'],
                'prefix'  => 'Rp ',
                'icon'    => 'award',
                'tone'    => $pl['net_profit'] >= 0 ? 'emerald' : 'red',
            ],
            [
                'label'   => 'Net Margin',
                'value'   => $pl['net_margin'],
                'prev'    => $prevPl['net_margin'],
                'prefix'  => '',
                'suffix'  => '%',
                'icon'    => 'activity',
                'tone'    => $pl['net_margin'] >= 15 ? 'emerald' : ($pl['net_margin'] >= 5 ? 'orange' : 'red'),
            ],
            [
                'label'   => 'OpEx Ratio',
                'value'   => $pl['opex_ratio'],
                'prev'    => $prevPl['opex_ratio'],
                'prefix'  => '',
                'suffix'  => '%',
                'icon'    => 'sliders',
                'tone'    => $pl['opex_ratio'] <= 50 ? 'emerald' : 'orange',
            ],
        ];

        return view('components.dashboard.layouts.app', [
            'current'       => 'finance-reports',
            'currentView'   => 'dashboard.admin.finance.reports.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'pl'            => $pl,
            'prevPl'        => $prevPl,
            'kpi'           => $kpi,
            'insights'      => $insights,
            'topSpareparts' => $topSpareparts,
            'trend'         => $trend,
            'period'        => $period,
            'start'         => $start,
            'end'           => $end,
        ]);
    }
}
