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

        // Get completed bookings
        $bookings = Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->orderBy('completed_at', 'desc')
            ->get();

        $revenueService = $bookings->sum('service_total');
        $revenueSpareparts = $bookings->sum('sparepart_total');
        $grossRevenue = $revenueService + $revenueSpareparts;

        // Daily revenue for the chart/analysis
        $dailyRevenue = $bookings->groupBy(function($b) {
            return Carbon::parse($b->completed_at)->format('d M');
        })->map(function($dayBookings) {
            return $dayBookings->sum('grand_total');
        });

        return view('components.dashboard.layouts.admin', [
            'current'                  => 'finance-transactions',
            'currentView'              => 'dashboard.admin.finance.transactions.index',
            'menuConfig'               => $this->getAdminMenuConfig(),
            'pageMeta'                 => $this->getPageMeta(),
            'filterMonth'              => $filterMonth,
            'filterYear'               => $filterYear,
            'grossRevenue'             => $grossRevenue,
            'revenueService'           => $revenueService,
            'revenueSpareparts'        => $revenueSpareparts,
            'completedBookings'        => $bookings,
            'dailyRevenue'             => $dailyRevenue,
        ]);
    }
}
