<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckForUnreviewedBookings
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'user') {
            // Check if current route is related to feedback or logout to prevent loops
            $currentRoute = $request->route() ? $request->route()->getName() : '';
            $excludedRoutes = ['booking.feedback.create', 'booking.feedback.store', 'logout'];

            if (!in_array($currentRoute, $excludedRoutes)) {
                $unreviewedBooking = \App\Models\Booking::where('user_id', auth()->id())
                    ->where('status', 'completed')
                    ->whereDoesntHave('feedback')
                    ->first();

                if ($unreviewedBooking) {
                    return redirect()->route('booking.feedback.create', $unreviewedBooking->booking_code)
                        ->with('info', 'Silakan berikan ulasan Anda untuk pelayanan kami sebelum melanjutkan.');
                }
            }
        }

        return $next($request);
    }
}
