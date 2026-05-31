<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Booking;
use App\Models\Mechanic;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceDashboardController extends DashboardController
{
    public function __construct(private FinanceService $financeService) {}

    public function index(Request $request, $page = 'finance-dashboard')
    {
        $now = \Carbon\Carbon::now();

        // Today KPIs
        $todayStart = $now->copy()->startOfDay();
        $todayEnd   = $now->copy()->endOfDay();
        $todayIncome = $this->financeService->getIncomeSummary($todayStart, $todayEnd);
        $todayOpex   = $this->financeService->getOperationalExpenses($todayStart, $todayEnd);

        $today = [
            'omzet'        => $todayIncome['total_revenue'],
            'transaksi'    => $todayIncome['booking_count'],
            'profit'       => $todayIncome['total_revenue'] - $todayOpex['total'],
            'pengeluaran'  => $todayOpex['total'],
        ];

        // This month KPIs
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd   = $now->copy()->endOfMonth();
        $monthPl    = $this->financeService->getProfitLoss($monthStart, $monthEnd);
        $monthCf    = $this->financeService->getCashFlow($monthStart, $monthEnd);

        $month = [
            'omzet'        => $monthPl['gross_revenue'],
            'profit_bersih'=> $monthPl['net_profit'],
            'cash_flow'    => $monthCf['net_flow'],
            'margin'       => $monthPl['net_margin'],
        ];

        // 12-month trend
        $trend = $this->financeService->getMonthlyTrend(12);

        // Top spareparts this month
        $topSpareparts = $this->financeService->getTopSpareparts($monthStart, $monthEnd, 5);

        // Top services (by booking count and revenue)
        $topServices = DB::table('bookings')
            ->join('booking_services', 'bookings.id', '=', 'booking_services.booking_id')
            ->join('services', 'booking_services.service_id', '=', 'services.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$monthStart, $monthEnd])
            ->select(
                'services.name',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(booking_services.price) as revenue')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // Top mechanics by productivity (booking completions)
        $topMechanics = DB::table('bookings')
            ->join('mechanics', 'bookings.mechanic_id', '=', 'mechanics.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$monthStart, $monthEnd])
            ->select(
                'mechanics.name',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(bookings.service_total) as revenue')
            )
            ->groupBy('mechanics.id', 'mechanics.name')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Year-to-date P&L
        $ytdStart = $now->copy()->startOfYear();
        $ytdPl    = $this->financeService->getProfitLoss($ytdStart, $now);

        // Cash flow status
        $cfStatus = $monthCf['net_flow'] >= 0 ? 'positif' : 'negatif';
        $cfHealth  = $monthCf['closing_balance'] > 0 ? 'sehat' : 'kritis';

        return view('components.dashboard.layouts.app', [
            'current'       => 'finance-dashboard',
            'currentView'   => 'dashboard.admin.finance.dashboard.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'today'         => $today,
            'month'         => $month,
            'monthPl'       => $monthPl,
            'monthCf'       => $monthCf,
            'ytdPl'         => $ytdPl,
            'trend'         => $trend,
            'topSpareparts' => $topSpareparts,
            'topServices'   => $topServices,
            'topMechanics'  => $topMechanics,
            'cfStatus'      => $cfStatus,
            'cfHealth'      => $cfHealth,
        ]);
    }
}
