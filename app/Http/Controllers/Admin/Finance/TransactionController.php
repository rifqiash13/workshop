<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\CashLedger;
use App\Models\Booking;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends DashboardController
{
    public function __construct(private FinanceService $financeService) {}

    public function index(Request $request, $page = 'finance-transactions')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-transactions') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Period filter
        $period    = $request->input('period', 'month');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        [$start, $end] = $this->financeService->getPeriodRange($period, $startDate, $endDate);

        // Query ledger with filters
        $search   = $request->input('search');
        $category = $request->input('category');
        $type     = $request->input('type'); // 'in' | 'out' | ''

        $query = CashLedger::with('recordedBy')
            ->active()
            ->forPeriod($start, $end)
            ->orderBy('transaction_date')
            ->orderBy('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('vehicle_info', 'like', "%{$search}%");
            });
        }
        if ($category) {
            $query->where('category', $category);
        }
        if ($type === 'in') {
            $query->where('debit', '>', 0);
        } elseif ($type === 'out') {
            $query->where('credit', '>', 0);
        }

        $ledger = $query->paginate(25)->withQueryString();

        // Summary cards
        $allRows = CashLedger::active()->forPeriod($start, $end);
        $totalIn  = (clone $allRows)->sum('debit');
        $totalOut = (clone $allRows)->sum('credit');
        $openingBalance = CashLedger::active()
            ->where('transaction_date', '<', $start->toDateString())
            ->orderByDesc('transaction_date')->orderByDesc('created_at')
            ->value('running_balance') ?? 0;
        $closingBalance = $openingBalance + $totalIn - $totalOut;

        // Income summary
        $income = $this->financeService->getIncomeSummary($start, $end);
        $cogs   = $this->financeService->getCogs($start, $end);
        $grossProfit = $income['total_revenue'] - $cogs['total_cogs'];

        $categories = CashLedger::active()->select('category')->distinct()->pluck('category');

        return view('components.dashboard.layouts.app', [
            'current'        => 'finance-transactions',
            'currentView'    => 'dashboard.admin.finance.transactions.index',
            'menuConfig'     => $this->getAdminMenuConfig(),
            'pageMeta'       => $this->getPageMeta(),
            'ledger'         => $ledger,
            'period'         => $period,
            'start'          => $start,
            'end'            => $end,
            'totalIn'        => $totalIn,
            'totalOut'       => $totalOut,
            'openingBalance' => $openingBalance,
            'closingBalance' => $closingBalance,
            'grossProfit'    => $grossProfit,
            'totalRevenue'   => $income['total_revenue'],
            'categories'     => $categories,
            'search'         => $search,
            'selectedCategory' => $category,
            'selectedType'   => $type,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category'         => 'required|string',
            'sub_category'     => 'nullable|string',
            'description'      => 'required|string',
            'payment_method'   => 'required|string',
            'debit'            => 'nullable|numeric|min:0',
            'credit'           => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        $prevBalance = CashLedger::active()->orderByDesc('transaction_date')
            ->orderByDesc('created_at')->value('running_balance') ?? 0;
        $debit  = floatval($request->debit ?? 0);
        $credit = floatval($request->credit ?? 0);
        $newBalance = $prevBalance + $debit - $credit;

        CashLedger::create([
            'ref_type'         => 'manual',
            'transaction_code' => CashLedger::generateCode(),
            'category'         => $request->category,
            'sub_category'     => $request->sub_category,
            'description'      => $request->description,
            'customer_name'    => $request->customer_name,
            'vehicle_info'     => $request->vehicle_info,
            'payment_method'   => $request->payment_method,
            'debit'            => $debit,
            'credit'           => $credit,
            'running_balance'  => $newBalance,
            'recorded_by_id'   => auth()->id(),
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil dicatat ke Buku Kas.');
    }

    public function void(Request $request, CashLedger $transaction)
    {
        $request->validate(['void_reason' => 'required|string|max:255']);

        $transaction->update([
            'is_void'     => true,
            'void_reason' => $request->void_reason,
            'voided_by_id' => auth()->id(),
            'voided_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil di-void.');
    }
}
