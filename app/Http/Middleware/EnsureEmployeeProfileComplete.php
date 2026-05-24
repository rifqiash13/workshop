<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureEmployeeProfileComplete
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        // Super admin tidak perlu dipaksa melengkapi profil
        if ($user && in_array($user->role, ['mechanic', 'admin', 'management']) && !$user->is_profile_completed) {
            if (!$request->routeIs('employee.onboarding*') && !$request->routeIs('admin.logout')) {
                return redirect()->route('employee.onboarding');
            }
        }
        return $next($request);
    }
}
