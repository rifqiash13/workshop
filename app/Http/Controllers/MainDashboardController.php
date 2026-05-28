<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainDashboardController extends Controller
{
    public function index(Request $request)
    {
        return $this->page($request, 'dashboard');
    }

    public function page(Request $request, $page)
    {
        $user = auth()->user();

        // 1. Validate if page is valid for the user's role
        if ($user->isAdmin()) {
            $allowed = ['dashboard', 'profile', 'security', 'help'];
            if (!in_array($page, $allowed)) {
                abort(404);
            }
            return app(\App\Http\Controllers\Admin\DashboardController::class)->index($request, $page);
        } elseif ($user->role === 'mechanic') {
            $allowed = ['dashboard', 'attendances', 'services', 'sops', 'settings'];
            if (!in_array($page, $allowed)) {
                abort(404);
            }
            return app(\App\Http\Controllers\Mechanic\DashboardController::class)->index($request, $page);
        } else {
            $allowed = ['dashboard', 'bookings', 'messages', 'settings', 'rewards', 'vehicles'];
            if (!in_array($page, $allowed)) {
                abort(404);
            }
            return app(\App\Http\Controllers\User\DashboardController::class)->index($request, $page);
        }
    }
}
