<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    /**
     * Only allow users with admin or super_admin role through.
     * Unauthenticated users are redirected to the admin login (not the user login).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (! Auth::user()->isAdmin()) {
            // Authenticated but not admin — log them out and redirect
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'Anda tidak memiliki akses ke panel admin.');
        }

        $user = Auth::user();

        // Enforce route-level permission checks for non-super-admins!
        if ($user->role !== 'super_admin') {
            $route = $request->route()->getName();
            
            // Map routes to permission keys
            $permissionsMap = [
                'admin.users' => 'users',
                'admin.permissions' => 'permissions',
                'admin.workshop' => 'workshop',
                'admin.settings' => 'settings',
                'admin.services' => 'services',
                'admin.service-categories' => 'services',
                'admin.vehicle-brands' => 'vehicles',
                'admin.vehicle-types' => 'vehicles',
                'admin.vehicle-models' => 'vehicles',
                'admin.spareparts' => 'spareparts',
                'admin.racks' => 'spareparts',
                'admin.hrm.mechanics' => 'hrm-mechanics',
                'admin.hrm.payroll' => 'hrm-payroll',
                'admin.crm.customers' => 'crm-customers',
                'admin.crm.broadcasts' => 'crm-broadcasts',
                'admin.crm.feedback' => 'crm-feedback',
                'admin.integrations' => 'crm-broadcasts',
                'admin.finance.expenses' => 'finance-expenses',
                'admin.finance.reports' => 'finance-reports',
                'admin.owner-notes' => 'owner-notes',
                'admin.bookings' => 'bookings',
                'admin.messages' => 'messages',
            ];

            foreach ($permissionsMap as $routePrefix => $permKey) {
                if (str_starts_with($route, $routePrefix)) {
                    if (! $user->hasPermission($permKey)) {
                        return redirect()->route('admin.dashboard')
                            ->with('error', 'Anda tidak memiliki akses ke fitur tersebut.');
                    }
                }
            }
        }

        return $next($request);
    }
}
