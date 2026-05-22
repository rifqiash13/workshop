<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Mechanic;
use App\Models\MechanicAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $date = $request->input('date', now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($date);

        $mechanics = Mechanic::active()->get();
        
        $attendances = MechanicAttendance::whereDate('date', $carbonDate->format('Y-m-d'))->get()->keyBy('mechanic_id');

        return view('components.dashboard.layouts.admin', [
            'current'       => 'hrm-attendance',
            'currentView'   => 'dashboard.admin.hrm.attendance.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'mechanics'     => $mechanics,
            'attendances'   => $attendances,
            'date'          => $carbonDate,
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('hrm-payroll') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:present,absent,leave,sick',
            'attendances.*.notes' => 'nullable|string',
        ]);

        $date = Carbon::parse($request->date)->format('Y-m-d');

        foreach ($request->attendances as $mechanicId => $data) {
            MechanicAttendance::updateOrCreate(
                ['mechanic_id' => $mechanicId, 'date' => $date],
                ['status' => $data['status'], 'notes' => $data['notes']]
            );
        }

        return redirect()->route('admin.hrm.attendance.index', ['date' => $date])->with('success', 'Data absensi montir berhasil disimpan.');
    }
}
