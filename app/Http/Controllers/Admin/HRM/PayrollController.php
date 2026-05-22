<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Mechanic;
use App\Models\MechanicSalary;
use App\Models\Booking;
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
        $salaries = MechanicSalary::with('mechanic')
            ->orderBy('period', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch active mechanics for form selection
        $mechanics = Mechanic::active()->get();

        // Calculate statistics
        $totalPaid = $salaries->where('status', 'paid')->sum('net_salary');
        $totalPending = $salaries->where('status', 'pending')->sum('net_salary');

        $statCards = [
            ['label' => 'Total Gaji Dibayarkan', 'value' => 'Rp ' . number_format($totalPaid, 0, ',', '.'), 'sub' => 'Semua periode selesai', 'tone' => 'emerald'],
            ['label' => 'Total Gaji Tertunda', 'value' => 'Rp ' . number_format($totalPending, 0, ',', '.'), 'sub' => 'Perlu segera dibayarkan', 'tone' => 'red'],
            ['label' => 'Total Penggajian', 'value' => $salaries->count(), 'sub' => 'Total pencatatan gaji', 'tone' => 'blue'],
            ['label' => 'Gaji Periode Ini', 'value' => 'Rp ' . number_format($salaries->where('period', now()->format('Y-m'))->sum('net_salary'), 0, ',', '.'), 'sub' => 'Bulan: ' . now()->format('F Y'), 'tone' => 'orange'],
        ];

        // Optional AJAX/API helper to calculate dynamic commission for front-end preview
        if ($request->wantsJson() && $request->has(['mechanic_id', 'period'])) {
            $calcData = $this->calculateDynamicCommission($request->input('mechanic_id'), $request->input('period'));
            return response()->json($calcData);
        }

        $commissionRate = \App\Models\Setting::get('mechanic_commission_rate', 20);

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-payroll',
            'currentView'   => 'dashboard.admin.hrm.payroll.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => $statCards,
            'salaries'      => $salaries,
            'mechanics'     => $mechanics,
            'commissionRate'=> $commissionRate,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
            'period'      => 'required|string|regex:/^\d{4}-\d{2}$/', // YYYY-MM
            'base_salary' => 'required|numeric|min:0',
            'bonus'       => 'nullable|numeric|min:0',
            'deductions'  => 'nullable|numeric|min:0',
            'status'      => 'required|in:pending,paid',
        ]);

        $mechanicId = $validated['mechanic_id'];
        $period = $validated['period'];

        // Prevent duplicate payroll for the same mechanic and period
        $exists = MechanicSalary::where('mechanic_id', $mechanicId)
            ->where('period', $period)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Data penggajian untuk montir ini pada periode tersebut sudah terdaftar.');
        }

        // Calculate commission dynamically: 10% of service_total from completed bookings
        $calcData = $this->calculateDynamicCommission($mechanicId, $period);
        $serviceCommissions = $calcData['commission'];

        $baseSalary = $validated['base_salary'];
        $bonus = $validated['bonus'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        $netSalary = $baseSalary + $serviceCommissions + $bonus - $deductions;

        MechanicSalary::create([
            'mechanic_id'         => $mechanicId,
            'period'              => $period,
            'base_salary'         => $baseSalary,
            'service_commissions' => $serviceCommissions,
            'bonus'               => $bonus,
            'deductions'          => $deductions,
            'net_salary'          => $netSalary,
            'status'              => $validated['status'],
            'paid_at'             => $validated['status'] === 'paid' ? now() : null,
        ]);

        return redirect()->route('admin.hrm.payroll.index')->with('success', 'Data penggajian montir berhasil ditambahkan.');
    }

    public function pay(Request $request, MechanicSalary $salary)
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

        return redirect()->route('admin.hrm.payroll.index')->with('success', 'Status gaji montir berhasil diubah menjadi Telah Dibayar.');
    }

    /**
     * Calculates the dynamic commission for a mechanic during a YYYY-MM period.
     * Commission is 10% of service_total from completed/delivered bookings.
     */
    private function calculateDynamicCommission($mechanicId, $period): array
    {
        // Parse period YYYY-MM
        [$year, $month] = explode('-', $period);

        $mechanic = \App\Models\Mechanic::find($mechanicId);

        $bookings = Booking::where('mechanic_id', $mechanicId)
            ->whereIn('status', ['completed', 'delivered'])
            ->whereYear('completed_at', $year)
            ->whereMonth('completed_at', $month)
            ->get();

        $completedCount = $bookings->count();
        $totalServiceRevenue = $bookings->sum('service_total');
        
        $commissionRate = \App\Models\Setting::get('mechanic_commission_rate', 20);
        $commission = $totalServiceRevenue * ($commissionRate / 100);

        $attendanceCount = \App\Models\MechanicAttendance::where('mechanic_id', $mechanicId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('status', 'present')
            ->count();

        $suggestedBaseSalary = $attendanceCount * ($mechanic ? $mechanic->daily_wage : 0);

        return [
            'completed_bookings_count' => $completedCount,
            'total_service_revenue'    => $totalServiceRevenue,
            'commission'               => $commission,
            'attendance_count'         => $attendanceCount,
            'suggested_base_salary'    => $suggestedBaseSalary,
        ];
    }

    public function updateCommissionRate(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        \App\Models\Setting::set('mechanic_commission_rate', $request->commission_rate, 'number', 'hrm');

        return redirect()->route('admin.hrm.payroll.index')->with('success', 'Persentase komisi montir berhasil diperbarui menjadi ' . $request->commission_rate . '%.');
    }
}
