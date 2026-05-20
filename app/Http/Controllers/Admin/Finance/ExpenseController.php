<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\FinancialExpense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpenseController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-expenses') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Get filter month and year, defaults to current month
        $filterMonth = $request->input('month', now()->format('m'));
        $filterYear = $request->input('year', now()->format('Y'));
        $period = "{$filterYear}-{$filterMonth}";

        // Get expenses for the chosen period
        $expenses = FinancialExpense::whereYear('expense_date', $filterYear)
            ->whereMonth('expense_date', $filterMonth)
            ->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics for the current month
        $totalFixed = $expenses->where('type', 'fixed')->sum('amount');
        $totalVariable = $expenses->where('type', 'variable')->sum('amount');
        $totalExpenses = $totalFixed + $totalVariable;

        $statCards = [
            ['label' => 'Total Pengeluaran Bulan Ini', 'value' => 'Rp ' . number_format($totalExpenses, 0, ',', '.'), 'sub' => 'Periode: ' . Carbon::create($filterYear, $filterMonth, 1)->format('F Y'), 'tone' => 'orange'],
            ['label' => 'Total Biaya Tetap (Fixed)', 'value' => 'Rp ' . number_format($totalFixed, 0, ',', '.'), 'sub' => 'Operasional rutin tetap', 'tone' => 'red'],
            ['label' => 'Total Biaya Variabel', 'value' => 'Rp ' . number_format($totalVariable, 0, ',', '.'), 'sub' => 'Fluktuatif & bahan habis pakai', 'tone' => 'blue'],
            ['label' => 'Jumlah Pencatatan', 'value' => $expenses->count() . ' Item', 'sub' => 'Pencatatan pengeluaran', 'tone' => 'emerald'],
        ];

        return view('components.dashboard.layouts.admin', [
            'current'       => 'finance-expenses',
            'currentView'   => 'dashboard.admin.finance.expenses.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => $statCards,
            'expenses'      => $expenses,
            'filterMonth'   => $filterMonth,
            'filterYear'    => $filterYear,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-expenses') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'type'         => 'required|in:fixed,variable',
            'category'     => 'required|string|max:100',
            'name'         => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        FinancialExpense::create($validated);

        return redirect()->back()->with('success', 'Biaya pengeluaran berhasil dicatat.');
    }

    public function destroy(FinancialExpense $expense)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('finance-expenses') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $expense->delete();

        return redirect()->back()->with('success', 'Pencatatan pengeluaran berhasil dihapus.');
    }
}
