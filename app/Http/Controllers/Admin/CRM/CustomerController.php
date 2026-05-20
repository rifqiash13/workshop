<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        // Only super_admin, admin, or management with crm-customers permission can access
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-customers') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Fetch customers (users with role = 'user' or who have made bookings)
        $customers = User::where('role', 'user')
            ->withCount('bookings')
            ->with(['bookings' => function($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->get()
            ->map(function($user) {
                // Calculate total spent by this customer
                $user->total_spent = $user->bookings->where('status', 'completed')->sum('grand_total');
                
                // Get unique vehicles used in their bookings
                $user->vehicles = $user->bookings->map(function($b) {
                    return trim("{$b->vehicle_brand} {$b->vehicle_type} ({$b->license_plate})");
                })->unique()->filter()->values()->toArray();

                return $user;
            });

        return view('components.dashboard.layouts.admin', [
            'current'       => 'crm-customers',
            'currentView'   => 'dashboard.admin.crm.customers.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'customers'     => $customers,
        ]);
    }
}
