<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CashLedger;
use App\Models\FinancialExpense;
use App\Models\MechanicSalary;
use App\Models\EmployeeSalary;
use App\Models\Sparepart;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    /**
     * Get a date range based on a named period filter.
     */
    public function getPeriodRange(string $period, ?string $startDate = null, ?string $endDate = null): array
    {
        $now = \Carbon\Carbon::now();
        return match($period) {
            'today'    => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'week'     => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'month'    => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'year'     => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'custom'   => [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ],
            default    => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };
    }

    /**
     * Calculate comprehensive income summary for a period.
     */
    public function getIncomeSummary(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $bookings = Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$start, $end])
            ->get();

        $serviceTotal    = $bookings->sum('service_total');
        $sparepartTotal  = $bookings->sum('sparepart_total');
        $totalDiscount   = $bookings->sum('discount_amount');
        $grandTotal      = $bookings->sum('grand_total');

        return [
            'service_revenue'   => $serviceTotal,
            'sparepart_revenue' => $sparepartTotal,
            'total_discount'    => $totalDiscount,
            'total_revenue'     => $grandTotal,
            'booking_count'     => $bookings->count(),
            'bookings'          => $bookings,
        ];
    }

    /**
     * Calculate COGS (HPP) for a period.
     */
    public function getCogs(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $cogsSpareparts = DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$start, $end])
            ->select(DB::raw('SUM(booking_spareparts.quantity * IFNULL(spareparts.cost_price, 0)) as total_cost'))
            ->value('total_cost') ?? 0;

        return [
            'sparepart_cogs' => $cogsSpareparts,
            'total_cogs'     => $cogsSpareparts,
        ];
    }

    /**
     * Calculate payroll expenses for a period.
     */
    public function getPayrollExpenses(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        // Mechanic salaries in period
        $periods = $this->getMonthsInRange($start, $end);
        
        $mechanicSalaries = MechanicSalary::whereIn('period', $periods)->get();
        $employeeSalaries = EmployeeSalary::whereIn('period', $periods)->get();

        return [
            'mechanic_base'        => $mechanicSalaries->sum('base_salary'),
            'mechanic_commissions' => $mechanicSalaries->sum('service_commissions'),
            'mechanic_bonus'       => $mechanicSalaries->sum('bonus'),
            'mechanic_deductions'  => $mechanicSalaries->sum('deductions'),
            'mechanic_net'         => $mechanicSalaries->sum('net_salary'),
            'employee_net'         => $employeeSalaries->sum('net_salary'),
            'total_payroll'        => $mechanicSalaries->sum('net_salary') + $employeeSalaries->sum('net_salary'),
        ];
    }

    /**
     * Calculate operational expenses for a period.
     */
    public function getOperationalExpenses(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $expenses = FinancialExpense::where('status', 'approved')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $fixedTotal    = $expenses->where('type', 'fixed')->sum('amount');
        $variableTotal = $expenses->where('type', 'variable')->sum('amount');

        $byCategory = $expenses->groupBy('category')->map(function ($items, $cat) {
            return [
                'category' => $cat,
                'total'    => $items->sum('amount'),
                'fixed'    => $items->where('type', 'fixed')->sum('amount'),
                'variable' => $items->where('type', 'variable')->sum('amount'),
                'count'    => $items->count(),
            ];
        })->sortByDesc('total')->values();

        return [
            'fixed_total'    => $fixedTotal,
            'variable_total' => $variableTotal,
            'total'          => $fixedTotal + $variableTotal,
            'by_category'    => $byCategory,
            'expenses'       => $expenses,
        ];
    }

    /**
     * Calculate full P&L for a period.
     */
    public function getProfitLoss(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $income    = $this->getIncomeSummary($start, $end);
        $cogs      = $this->getCogs($start, $end);
        $payroll   = $this->getPayrollExpenses($start, $end);
        $opex      = $this->getOperationalExpenses($start, $end);

        $grossRevenue   = $income['total_revenue'];
        $totalCogs      = $cogs['total_cogs'];
        $grossProfit    = $grossRevenue - $totalCogs;

        $totalPayroll   = $payroll['total_payroll'];
        $totalOpex      = $opex['total'];
        $totalExpenses  = $totalCogs + $totalPayroll + $totalOpex;
        $totalBeban     = $totalPayroll + $totalOpex;
        $netProfit      = $grossProfit - $totalBeban;

        $grossMargin    = $grossRevenue > 0 ? round($grossProfit / $grossRevenue * 100, 2) : 0;
        $netMargin      = $grossRevenue > 0 ? round($netProfit / $grossRevenue * 100, 2) : 0;
        $opexRatio      = $grossRevenue > 0 ? round($totalBeban / $grossRevenue * 100, 2) : 0;

        return [
            'income'          => $income,
            'cogs'            => $cogs,
            'payroll'         => $payroll,
            'opex'            => $opex,
            'gross_revenue'   => $grossRevenue,
            'total_cogs'      => $totalCogs,
            'gross_profit'    => $grossProfit,
            'gross_margin'    => $grossMargin,
            'total_beban'     => $totalBeban,
            'total_payroll'   => $totalPayroll,
            'total_opex'      => $totalOpex,
            'total_expenses'  => $totalExpenses,
            'net_profit'      => $netProfit,
            'net_margin'      => $netMargin,
            'opex_ratio'      => $opexRatio,
        ];
    }

    /**
     * Calculate cash flow for a period using ledger.
     */
    public function getCashFlow(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $ledger = CashLedger::active()->forPeriod($start, $end)->orderBy('transaction_date')->get();

        $totalIn  = $ledger->sum('debit');
        $totalOut = $ledger->sum('credit');

        // Balance from last entry before start date
        $openingBalance = CashLedger::active()
            ->where('transaction_date', '<', $start->toDateString())
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->value('running_balance') ?? 0;

        $closingBalance = $openingBalance + $totalIn - $totalOut;

        // Daily breakdown
        $dailyData = $ledger->groupBy(fn($r) => $r->transaction_date->format('Y-m-d'))
            ->map(function ($rows, $date) {
                return [
                    'date'  => $date,
                    'in'    => $rows->sum('debit'),
                    'out'   => $rows->sum('credit'),
                    'net'   => $rows->sum('debit') - $rows->sum('credit'),
                    'count' => $rows->count(),
                ];
            })->values();

        return [
            'opening_balance' => $openingBalance,
            'total_in'        => $totalIn,
            'total_out'       => $totalOut,
            'closing_balance' => $closingBalance,
            'net_flow'        => $totalIn - $totalOut,
            'daily_data'      => $dailyData,
            'ledger'          => $ledger,
        ];
    }

    /**
     * Record a booking transaction into ledger.
     */
    public function recordBookingToLedger(Booking $booking): void
    {
        if ($booking->status !== 'completed') return;

        // Check if already recorded
        $exists = CashLedger::where('ref_type', 'booking')->where('ref_id', $booking->id)->exists();
        if ($exists) return;

        $prevBalance = CashLedger::active()->orderByDesc('transaction_date')
            ->orderByDesc('created_at')->value('running_balance') ?? 0;

        $newBalance = $prevBalance + $booking->grand_total;

        $customer = $booking->user?->name ?? 'Walk-in';
        $vehicle  = trim($booking->vehicle_brand . ' ' . $booking->vehicle_type . ' (' . $booking->license_plate . ')');

        CashLedger::create([
            'ref_type'         => 'booking',
            'ref_id'           => $booking->id,
            'transaction_code' => CashLedger::generateCode(),
            'category'         => 'Pendapatan Jasa',
            'sub_category'     => 'Service Motor',
            'description'      => 'Service: ' . $booking->booking_code,
            'customer_name'    => $customer,
            'vehicle_info'     => $vehicle,
            'payment_method'   => $booking->payment_method ?? 'cash',
            'debit'            => $booking->grand_total,
            'credit'           => 0,
            'running_balance'  => $newBalance,
            'recorded_by_id'   => auth()->id(),
            'transaction_date' => $booking->completed_at?->toDateString() ?? now()->toDateString(),
        ]);
    }

    /**
     * Record an expense into ledger.
     */
    public function recordExpenseToLedger(FinancialExpense $expense): void
    {
        if ($expense->status !== 'approved') return;

        $exists = CashLedger::where('ref_type', 'expense')->where('ref_id', $expense->id)->exists();
        if ($exists) return;

        $prevBalance = CashLedger::active()->orderByDesc('transaction_date')
            ->orderByDesc('created_at')->value('running_balance') ?? 0;

        $newBalance = $prevBalance - $expense->amount;

        CashLedger::create([
            'ref_type'         => 'expense',
            'ref_id'           => $expense->id,
            'transaction_code' => CashLedger::generateCode(),
            'category'         => $expense->category,
            'sub_category'     => $expense->sub_category,
            'description'      => $expense->name . ($expense->vendor ? ' — ' . $expense->vendor : ''),
            'payment_method'   => $expense->payment_method ?? 'cash',
            'debit'            => 0,
            'credit'           => $expense->amount,
            'running_balance'  => $newBalance,
            'recorded_by_id'   => auth()->id(),
            'transaction_date' => $expense->expense_date->toDateString(),
        ]);
    }

    /**
     * Auto-generate insights from P&L data.
     */
    public function generateInsights(array $pl, array $prevPl): array
    {
        $insights = [];

        // Profit trend
        if ($prevPl['net_profit'] != 0) {
            $diff = $pl['net_profit'] - $prevPl['net_profit'];
            $pct  = round(abs($diff) / abs($prevPl['net_profit']) * 100, 1);
            if ($diff > 0) {
                $insights[] = ['type' => 'positive', 'text' => "Profit bulan ini naik {$pct}% dibanding bulan lalu (+" . number_format($diff, 0, ',', '.') . ")"];
            } elseif ($diff < 0) {
                $insights[] = ['type' => 'negative', 'text' => "Profit bulan ini turun {$pct}% dibanding bulan lalu (-" . number_format(abs($diff), 0, ',', '.') . ")"];
            }
        }

        // Net margin analysis
        if ($pl['net_margin'] >= 20) {
            $insights[] = ['type' => 'positive', 'text' => "Net margin {$pl['net_margin']}% — sangat sehat. Target industri bengkel ≥15%."];
        } elseif ($pl['net_margin'] >= 10) {
            $insights[] = ['type' => 'neutral', 'text' => "Net margin {$pl['net_margin']}% — cukup baik. Masih ada ruang untuk optimasi biaya."];
        } elseif ($pl['net_margin'] > 0) {
            $insights[] = ['type' => 'warning', 'text' => "Net margin {$pl['net_margin']}% — di bawah standar. Tinjau biaya operasional Anda."];
        } else {
            $insights[] = ['type' => 'danger', 'text' => "Bisnis rugi bulan ini. Segera evaluasi pendapatan dan pengeluaran."];
        }

        // OpEx ratio
        if ($pl['gross_revenue'] > 0) {
            if ($pl['opex_ratio'] > 60) {
                $insights[] = ['type' => 'warning', 'text' => "Rasio biaya operasional {$pl['opex_ratio']}% dari omzet — terlalu tinggi. Pertimbangkan efisiensi biaya."];
            } else {
                $insights[] = ['type' => 'positive', 'text' => "Rasio biaya operasional {$pl['opex_ratio']}% dari omzet — dalam batas wajar."];
            }
        }

        // Payroll ratio
        if ($pl['gross_revenue'] > 0 && $pl['total_payroll'] > 0) {
            $payrollRatio = round($pl['total_payroll'] / $pl['gross_revenue'] * 100, 1);
            $insights[] = ['type' => 'neutral', 'text' => "Biaya SDM (gaji + komisi) menyumbang {$payrollRatio}% dari total omzet."];
        }

        // Revenue trend
        if ($prevPl['gross_revenue'] > 0) {
            $revDiff = $pl['gross_revenue'] - $prevPl['gross_revenue'];
            $revPct  = round(abs($revDiff) / $prevPl['gross_revenue'] * 100, 1);
            if ($revDiff > 0) {
                $insights[] = ['type' => 'positive', 'text' => "Omzet naik {$revPct}% dibanding periode sebelumnya."];
            }
        }

        return array_slice($insights, 0, 5);
    }

    /**
     * Get top performing spareparts.
     */
    public function getTopSpareparts(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end, int $limit = 5): array
    {
        return DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$start, $end])
            ->select(
                'spareparts.name',
                DB::raw('SUM(booking_spareparts.quantity) as qty_sold'),
                DB::raw('SUM(booking_spareparts.quantity * booking_spareparts.price) as revenue'),
                DB::raw('SUM(booking_spareparts.quantity * IFNULL(spareparts.cost_price, 0)) as cost'),
                DB::raw('SUM(booking_spareparts.quantity * booking_spareparts.price) - SUM(booking_spareparts.quantity * IFNULL(spareparts.cost_price, 0)) as profit')
            )
            ->groupBy('spareparts.id', 'spareparts.name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get monthly trend for charts (last N months).
     */
    public function getMonthlyTrend(int $months = 12): array
    {
        $result = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date  = Carbon::now()->subMonths($i);
            $start = $date->copy()->startOfMonth();
            $end   = $date->copy()->endOfMonth();

            $pl = $this->getProfitLoss($start, $end);
            $result[] = [
                'month'        => $date->format('M Y'),
                'month_key'    => $date->format('Y-m'),
                'revenue'      => $pl['gross_revenue'],
                'gross_profit' => $pl['gross_profit'],
                'net_profit'   => $pl['net_profit'],
                'expenses'     => $pl['total_expenses'],
            ];
        }
        return $result;
    }

    /**
     * Predict next 30 days cash flow based on 3-month average.
     */
    public function predictCashFlow(): array
    {
        $avgIn  = 0;
        $avgOut = 0;
        for ($i = 1; $i <= 3; $i++) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end   = Carbon::now()->subMonths($i)->endOfMonth();
            $cf    = $this->getCashFlow($start, $end);
            $avgIn  += $cf['total_in'];
            $avgOut += $cf['total_out'];
        }
        $dailyIn  = $avgIn  / 90;
        $dailyOut = $avgOut / 90;

        $prediction = [];
        $balance    = CashLedger::active()->orderByDesc('transaction_date')->value('running_balance') ?? 0;
        for ($day = 1; $day <= 30; $day++) {
            $date    = Carbon::now()->addDays($day)->toDateString();
            $balance = $balance + $dailyIn - $dailyOut;
            $prediction[] = [
                'date'    => $date,
                'balance' => round($balance, 2),
                'in'      => round($dailyIn, 2),
                'out'     => round($dailyOut, 2),
            ];
        }
        return $prediction;
    }

    /**
     * Backfill existing completed bookings to ledger.
     */
    public function backfillBookings(): int
    {
        $count = 0;
        Booking::where('status', 'completed')
            ->orderBy('completed_at')
            ->chunk(100, function ($bookings) use (&$count) {
                foreach ($bookings as $booking) {
                    $this->recordBookingToLedger($booking);
                    $count++;
                }
            });
        return $count;
    }

    /**
     * Helper: Get YYYY-MM format for months in a date range.
     */
    private function getMonthsInRange(\Carbon\CarbonInterface $start, \Carbon\CarbonInterface $end): array
    {
        $months = [];
        $cur    = $start->copy()->startOfMonth();
        while ($cur->lte($end)) {
            $months[] = $cur->format('Y-m');
            $cur->addMonth();
        }
        return $months;
    }
}
