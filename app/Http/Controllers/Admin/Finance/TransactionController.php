<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-transactions') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Get filter month and year, defaults to current month
        $filterMonth = $request->input('month', now()->format('m'));
        $filterYear = $request->input('year', now()->format('Y'));

        // Start and end carbon dates for query filters
        $startDate = Carbon::create($filterYear, $filterMonth, 1)->startOfMonth();
        $endDate = Carbon::create($filterYear, $filterMonth, 1)->endOfMonth();

        // Separate POS walk-in vs online booking transactions
        $baseQuery = Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate]);

        // POS Walk-In: booking_code starts with 'INV-'
        $posTransactions = (clone $baseQuery)
            ->where('booking_code', 'like', 'INV-%')
            ->orderBy('completed_at', 'desc')
            ->get();

        // Online Booking: booking_code does NOT start with 'INV-'
        $onlineBookings = (clone $baseQuery)
            ->where('booking_code', 'not like', 'INV-%')
            ->orderBy('completed_at', 'desc')
            ->get();

        $allBookings = $posTransactions->merge($onlineBookings);

        $revenueService    = $allBookings->sum('service_total');
        $revenueSpareparts = $allBookings->sum('sparepart_total');
        $grossRevenue      = $revenueService + $revenueSpareparts;

        $posRevenue     = $posTransactions->sum('grand_total');
        $onlineRevenue  = $onlineBookings->sum('grand_total');

        // Daily revenue for the chart/analysis
        $dailyRevenue = $allBookings->groupBy(function($b) {
            return Carbon::parse($b->completed_at)->format('d M');
        })->map(function($dayBookings) {
            return $dayBookings->sum('grand_total');
        });

        return view('components.dashboard.layouts.admin', [
            'current'           => 'finance-transactions',
            'currentView'       => 'dashboard.admin.finance.transactions.index',
            'menuConfig'        => $this->getAdminMenuConfig(),
            'pageMeta'          => $this->getPageMeta(),
            'filterMonth'       => $filterMonth,
            'filterYear'        => $filterYear,
            'grossRevenue'      => $grossRevenue,
            'revenueService'    => $revenueService,
            'revenueSpareparts' => $revenueSpareparts,
            'posTransactions'   => $posTransactions,
            'onlineBookings'    => $onlineBookings,
            'posRevenue'        => $posRevenue,
            'onlineRevenue'     => $onlineRevenue,
            'dailyRevenue'      => $dailyRevenue,
        ]);
    }
}
