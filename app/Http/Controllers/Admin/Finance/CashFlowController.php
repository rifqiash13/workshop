<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class CashFlowController extends DashboardController
{
    public function __construct(private FinanceService $financeService) {}

    public function index(Request $request, $page = 'finance-cashflow')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-reports') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $period    = $request->input('period', 'month');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        [$start, $end] = $this->financeService->getPeriodRange($period, $startDate, $endDate);

        $cashFlow    = $this->financeService->getCashFlow($start, $end);
        $prediction  = $this->financeService->predictCashFlow();

        // Monthly trend for chart (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m      = now()->subMonths($i);
            $mStart = $m->copy()->startOfMonth();
            $mEnd   = $m->copy()->endOfMonth();
            $cf     = $this->financeService->getCashFlow($mStart, $mEnd);
            $monthlyTrend[] = [
                'month'   => $m->format('M Y'),
                'in'      => $cf['total_in'],
                'out'     => $cf['total_out'],
                'net'     => $cf['net_flow'],
                'balance' => $cf['closing_balance'],
            ];
        }

        // Income breakdown
        $income = $this->financeService->getIncomeSummary($start, $end);
        $opex   = $this->financeService->getOperationalExpenses($start, $end);
        $payroll= $this->financeService->getPayrollExpenses($start, $end);

        return view('components.dashboard.layouts.app', [
            'current'       => 'finance-cashflow',
            'currentView'   => 'dashboard.admin.finance.cashflow.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'cashFlow'      => $cashFlow,
            'monthlyTrend'  => $monthlyTrend,
            'prediction'    => $prediction,
            'income'        => $income,
            'opex'          => $opex,
            'payroll'       => $payroll,
            'period'        => $period,
            'start'         => $start,
            'end'           => $end,
        ]);
    }
}
