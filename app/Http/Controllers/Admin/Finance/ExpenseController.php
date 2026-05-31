<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\FinancialExpense;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ExpenseController extends DashboardController
{
    public function __construct(private FinanceService $financeService) {}

    public function index(Request $request, $page = 'finance-expenses')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-expenses') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $period    = $request->input('period', 'month');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        [$start, $end] = $this->financeService->getPeriodRange($period, $startDate, $endDate);

        $search   = $request->input('search');
        $type     = $request->input('type'); // fixed | variable
        $status   = $request->input('status');
        $category = $request->input('category');

        $query = FinancialExpense::with('approvedBy')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('expense_date');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('vendor', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        if ($type) $query->where('type', $type);
        if ($status) $query->where('status', $status);
        if ($category) $query->where('category', $category);

        $expenses = $query->paginate(25)->withQueryString();

        // Summary
        $opex = $this->financeService->getOperationalExpenses($start, $end);
        $income = $this->financeService->getIncomeSummary($start, $end);
        $omzet = $income['total_revenue'];
        $opexRatio = $omzet > 0 ? round($opex['total'] / $omzet * 100, 1) : 0;

        // Previous month for comparison
        $prevStart = $start->copy()->subMonth()->startOfMonth();
        $prevEnd   = $start->copy()->subMonth()->endOfMonth();
        $prevOpex  = $this->financeService->getOperationalExpenses($prevStart, $prevEnd);
        $changeVsPrev = $prevOpex['total'] > 0
            ? round(($opex['total'] - $prevOpex['total']) / $prevOpex['total'] * 100, 1)
            : 0;

        // Chart data: last 6 months
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $m     = now()->subMonths($i);
            $mStart = $m->copy()->startOfMonth();
            $mEnd   = $m->copy()->endOfMonth();
            $mOpex  = $this->financeService->getOperationalExpenses($mStart, $mEnd);
            $monthlyData[] = [
                'month'    => $m->format('M Y'),
                'fixed'    => $mOpex['fixed_total'],
                'variable' => $mOpex['variable_total'],
                'total'    => $mOpex['total'],
            ];
        }

        // Fixed costs breakdown
        $fixedExpenses = FinancialExpense::where('type', 'fixed')
            ->where('status', 'approved')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $fixedByCategory = $fixedExpenses->groupBy('category')->map(fn($g, $k) => [
            'category' => $k, 'total' => $g->sum('amount')
        ])->values();

        $variableExpenses = FinancialExpense::where('type', 'variable')
            ->where('status', 'approved')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $variableByCategory = $variableExpenses->groupBy('category')->map(fn($g, $k) => [
            'category' => $k, 'total' => $g->sum('amount')
        ])->values();

        return view('components.dashboard.layouts.app', [
            'current'           => 'finance-expenses',
            'currentView'       => 'dashboard.admin.finance.expenses.index',
            'menuConfig'        => $this->getAdminMenuConfig(),
            'pageMeta'          => $this->getPageMeta(),
            'expenses'          => $expenses,
            'period'            => $period,
            'start'             => $start,
            'end'               => $end,
            'opex'              => $opex,
            'opexRatio'         => $opexRatio,
            'changeVsPrev'      => $changeVsPrev,
            'monthlyData'       => $monthlyData,
            'fixedByCategory'   => $fixedByCategory,
            'variableByCategory'=> $variableByCategory,
            'search'            => $search,
            'selectedType'      => $type,
            'selectedStatus'    => $status,
            'selectedCategory'  => $category,
            'categories'        => FinancialExpense::CATEGORIES,
            'paymentMethods'    => FinancialExpense::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'           => 'required|in:fixed,variable',
            'category'       => 'required|string|max:100',
            'sub_category'   => 'nullable|string|max:100',
            'name'           => 'required|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'expense_date'   => 'required|date',
            'vendor'         => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:cash,transfer,debit,credit',
            'notes'          => 'nullable|string',
            'receipt'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $currentUser = auth()->user();

        // Auto approve if owner/super_admin
        $validated['status'] = in_array($currentUser->role, ['super_admin', 'owner']) ? 'approved' : 'pending';
        if ($validated['status'] === 'approved') {
            $validated['approved_by_id'] = $currentUser->id;
            $validated['approved_at']    = now();
        }

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('expense-receipts', 'public');
        }

        FinancialExpense::create($validated);

        return redirect()->back()->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function update(Request $request, FinancialExpense $expense)
    {
        $validated = $request->validate([
            'type'           => 'required|in:fixed,variable',
            'category'       => 'required|string|max:100',
            'sub_category'   => 'nullable|string|max:100',
            'name'           => 'required|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'expense_date'   => 'required|date',
            'vendor'         => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:cash,transfer,debit,credit',
            'notes'          => 'nullable|string',
        ]);

        $currentUser = auth()->user();
        if (in_array($currentUser->role, ['super_admin', 'owner'])) {
            $validated['approved_by_id'] = $currentUser->id;
            $validated['approved_at']    = now();
        }

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }
            $validated['receipt_path'] = $request->file('receipt')->store('expense-receipts', 'public');
        }

        $expense->update($validated);

        return redirect()->back()->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function updateStatus(Request $request, FinancialExpense $expense)
    {
        $currentUser = auth()->user();
        if (!in_array($currentUser->role, ['super_admin', 'owner'])) {
            abort(403, 'Hanya Super Admin atau Owner yang dapat menyetujui pengeluaran.');
        }

        $request->validate(['status' => 'required|in:approved,rejected,pending']);

        $expense->update([
            'status'         => $request->status,
            'approved_by_id' => $request->status === 'approved' ? $currentUser->id : null,
            'approved_at'    => $request->status === 'approved' ? now() : null,
        ]);

        // Auto-record to ledger when approved
        if ($request->status === 'approved') {
            app(FinanceService::class)->recordExpenseToLedger($expense->fresh());
        }

        return redirect()->back()->with('success', 'Status pengeluaran berhasil diperbarui.');
    }

    public function destroy(FinancialExpense $expense)
    {
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $expense->delete();
        return redirect()->back()->with('success', 'Pencatatan pengeluaran berhasil dihapus.');
    }
}
