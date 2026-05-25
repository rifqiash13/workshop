<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use App\Models\EmployeeSalary;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Fetch payroll histories
        $salaries = EmployeeSalary::with('user')
            ->orderBy('period', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch active employees (Admin & Mechanic) for form selection
        $users = User::whereIn('role', ['admin', 'mechanic'])->get();

        // Calculate statistics
        $totalPaid = $salaries->where('status', 'paid')->sum('net_salary');
        $totalPending = $salaries->where('status', 'pending')->sum('net_salary');

        $statCards = [
            ['label' => 'Total Gaji Dibayarkan', 'value' => 'Rp ' . number_format($totalPaid, 0, ',', '.'), 'sub' => 'Semua periode selesai', 'tone' => 'emerald'],
            ['label' => 'Total Gaji Tertunda', 'value' => 'Rp ' . number_format($totalPending, 0, ',', '.'), 'sub' => 'Perlu segera dibayarkan', 'tone' => 'red'],
            ['label' => 'Total Penggajian', 'value' => $salaries->count(), 'sub' => 'Total pencatatan gaji', 'tone' => 'blue'],
            ['label' => 'Gaji Periode Ini', 'value' => 'Rp ' . number_format($salaries->where('period', now()->format('Y-m'))->sum('net_salary'), 0, ',', '.'), 'sub' => 'Bulan: ' . now()->format('F Y'), 'tone' => 'orange'],
        ];

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-payroll',
            'currentView'   => 'dashboard.admin.hrm.payroll.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => array_merge($this->getPageMeta(), [
                'hrm-payroll' => ['title' => 'Gaji & Insentif Karyawan', 'desc' => 'Kelola gaji pokok, bonus KPI bulanan, komisi, dan bonus tim untuk seluruh karyawan.']
            ]),
            'statCards'     => $statCards,
            'salaries'      => $salaries,
            'users'         => $users,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'period'      => 'required|string|regex:/^\d{4}-\d{2}$/', // YYYY-MM
            'base_salary' => 'required|numeric|min:0',
            'kpi_bonus'   => 'nullable|numeric|min:0',
            'commission'  => 'nullable|numeric|min:0',
            'team_bonus'  => 'nullable|numeric|min:0',
            'deductions'  => 'nullable|numeric|min:0',
            'status'      => 'required|in:pending,paid',
        ]);

        $userId = $validated['user_id'];
        $period = $validated['period'];

        // Prevent duplicate payroll for the same user and period
        $exists = EmployeeSalary::where('user_id', $userId)
            ->where('period', $period)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Data penggajian untuk karyawan ini pada periode tersebut sudah terdaftar.');
        }

        $baseSalary = $validated['base_salary'];
        $kpiBonus   = $validated['kpi_bonus'] ?? 0;
        $commission = $validated['commission'] ?? 0;
        $teamBonus  = $validated['team_bonus'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        
        $netSalary = $baseSalary + $kpiBonus + $commission + $teamBonus - $deductions;

        EmployeeSalary::create([
            'user_id'     => $userId,
            'period'      => $period,
            'base_salary' => $baseSalary,
            'kpi_bonus'   => $kpiBonus,
            'commission'  => $commission,
            'team_bonus'  => $teamBonus,
            'deductions'  => $deductions,
            'net_salary'  => $netSalary,
            'status'      => $validated['status'],
            'paid_at'     => $validated['status'] === 'paid' ? now() : null,
        ]);

        return redirect()->route('admin.hrm.payroll.index')->with('success', 'Data penggajian karyawan berhasil ditambahkan.');
    }

    public function pay(Request $request, EmployeeSalary $salary)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        if ($salary->status === 'paid') {
            return redirect()->back()->with('info', 'Gaji sudah dibayarkan sebelumnya.');
        }

        $salary->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('admin.hrm.payroll.index')->with('success', 'Status gaji berhasil diubah menjadi Lunas / Telah Dibayar.');
    }
}
