<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Booking;
use App\Models\FinancialExpense;
use App\Models\MechanicSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-reports') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Get filter month and year, defaults to current month
        $filterMonth = $request->input('month', now()->format('m'));
        $filterYear = $request->input('year', now()->format('Y'));

        // Start and end carbon dates for query filters
        $startDate = Carbon::create($filterYear, $filterMonth, 1)->startOfMonth();
        $endDate = Carbon::create($filterYear, $filterMonth, 1)->endOfMonth();

        // 1. Calculate Gross Revenue (Omzet Service & Sparepart) from bookings completed in this month
        $bookings = Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->get();

        $revenueService = $bookings->sum('service_total');
        $revenueSpareparts = $bookings->sum('sparepart_total');
        $grossRevenue = $revenueService + $revenueSpareparts;

        // 2. Cost of Goods Sold (COGS/HPP Spareparts)
        // Calculated based on quantity sold * cost_price of spareparts inside booking_spareparts
        $cogsSpareparts = DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$startDate, $endDate])
            ->select(DB::raw('SUM(booking_spareparts.quantity * IFNULL(spareparts.cost_price, 0)) as total_cost'))
            ->first()->total_cost ?? 0;

        // 3. Mechanic Costs (Basic Salary & Service Commissions from payroll)
        $mechanicSalaries = MechanicSalary::where('period', "{$filterYear}-{$filterMonth}")->get();
        $mechanicBasicPayroll = $mechanicSalaries->sum('base_salary');
        $mechanicCommissions = $mechanicSalaries->sum('service_commissions');
        $mechanicBonuses = $mechanicSalaries->sum('bonus');
        $mechanicDeductions = $mechanicSalaries->sum('deductions');
        
        // Total actual payout for mechanics (Net payout)
        $totalMechanicPayroll = $mechanicSalaries->sum('net_salary');

        // 4. Operational Cost entries from financial_expenses
        $customExpenses = FinancialExpense::whereYear('expense_date', $filterYear)
            ->whereMonth('expense_date', $filterMonth)
            ->get();

        $customFixedCost = $customExpenses->where('type', 'fixed')->sum('amount');
        $customVariableCost = $customExpenses->where('type', 'variable')->sum('amount');

        // 5. Total Costs calculations
        // Fixed costs = Custom Fixed Costs
        $totalFixedCost = $customFixedCost;
        // Variable costs = HPP Spareparts + Mechanic Commissions & salaries + Custom Variable Costs
        $totalVariableCost = $cogsSpareparts + $totalMechanicPayroll + $customVariableCost;
        
        $totalExpenses = $totalFixedCost + $totalVariableCost;

        // 6. Profit Calculations
        $grossProfit = $grossRevenue - $cogsSpareparts; // Revenue - COGS
        $netProfit = $grossRevenue - $totalExpenses; // Revenue - All Costs

        $statCards = [
            ['label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($grossRevenue, 0, ',', '.'), 'sub' => 'Omzet kotor bulan ini', 'tone' => 'emerald'],
            ['label' => 'Laba Bersih', 'value' => 'Rp ' . number_format($netProfit, 0, ',', '.'), 'sub' => 'Keuntungan bersih', 'tone' => $netProfit >= 0 ? 'emerald' : 'red'],
            ['label' => 'Total Biaya Tetap', 'value' => 'Rp ' . number_format($totalFixedCost, 0, ',', '.'), 'sub' => 'Biaya tetap (Fix)', 'tone' => 'red'],
            ['label' => 'Total Biaya Variabel', 'value' => 'Rp ' . number_format($totalVariableCost, 0, ',', '.'), 'sub' => 'Termasuk HPP & Gaji Montir', 'tone' => 'blue'],
        ];

        // Group custom expenses by category for a nice breakout table
        $customExpensesByCategory = $customExpenses->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'fixed' => $items->where('type', 'fixed')->sum('amount'),
                'variable' => $items->where('type', 'variable')->sum('amount'),
                'total' => $items->sum('amount'),
            ];
        })->values()->toArray();

        $commissionRate = \App\Models\Setting::get('mechanic_commission_rate', 20);

        return view('components.dashboard.layouts.admin', [
            'current'                  => 'finance-reports',
            'currentView'              => 'dashboard.admin.finance.reports.index',
            'menuConfig'               => $this->getAdminMenuConfig(),
            'pageMeta'                 => $this->getPageMeta(),
            'statCards'                => $statCards,
            'filterMonth'              => $filterMonth,
            'filterYear'               => $filterYear,
            'grossRevenue'             => $grossRevenue,
            'revenueService'           => $revenueService,
            'revenueSpareparts'        => $revenueSpareparts,
            'cogsSpareparts'           => $cogsSpareparts,
            'grossProfit'              => $grossProfit,
            'totalMechanicPayroll'     => $totalMechanicPayroll,
            'mechanicBasicPayroll'     => $mechanicBasicPayroll,
            'mechanicCommissions'      => $mechanicCommissions,
            'mechanicBonuses'          => $mechanicBonuses,
            'mechanicDeductions'       => $mechanicDeductions,
            'customFixedCost'          => $customFixedCost,
            'customVariableCost'       => $customVariableCost,
            'totalFixedCost'           => $totalFixedCost,
            'totalVariableCost'        => $totalVariableCost,
            'totalExpenses'            => $totalExpenses,
            'netProfit'                => $netProfit,
            'customExpensesByCategory' => $customExpensesByCategory,
            'completedBookingsCount'   => $bookings->count(),
            'completedBookings'        => $bookings->sortByDesc('completed_at')->take(10), // Pass the last 10 completed bookings
            'commissionRate'           => $commissionRate,
        ]);
    }
}
