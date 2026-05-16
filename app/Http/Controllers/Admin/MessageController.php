<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        // Get bookings that have messages, order by latest message
        $bookings = Booking::whereHas('messages')
            ->with(['user', 'messages' => function($q) {
                $q->latest();
            }])
            ->get()
            ->sortByDesc(function($booking) {
                return $booking->messages->first()->created_at;
            })->values();

        // If a specific booking is selected
        $activeBooking = null;
        if ($request->has('booking')) {
            $activeBooking = Booking::with(['user', 'messages.sender'])->find($request->booking);
        } elseif ($bookings->isNotEmpty()) {
            $activeBooking = Booking::with(['user', 'messages.sender'])->find($bookings->first()->id);
        }

        // Mark active booking messages as read by admin
        if ($activeBooking) {
            $activeBooking->messages()->where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);
        }

        $dashController = app(\App\Http\Controllers\Admin\DashboardController::class);
        $reflection     = new \ReflectionClass($dashController);

        $menuMethod = $reflection->getMethod('getAdminMenuConfig');
        $menuMethod->setAccessible(true);

        $metaMethod = $reflection->getMethod('getPageMeta');
        $metaMethod->setAccessible(true);

        return view('dashboard.admin.layout', [
            'current'       => 'messages',
            'currentView'   => 'dashboard.admin.pages.messages',
            'menuConfig'    => $menuMethod->invoke($dashController),
            'pageMeta'      => $metaMethod->invoke($dashController),
            'statCards'     => [],
            'bookings'      => $bookings,
            'activeBooking' => $activeBooking,
        ]);
    }

    public function reply(Request $request, Booking $booking)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = \App\Models\BookingMessage::create([
            'booking_id'  => $booking->id,
            'sender_type' => 'admin',
            'sender_id'   => Auth::id(),
            'message'     => $request->message,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->message,
                'time'    => $message->created_at->format('H:i')
            ]);
        }

        return redirect()->route('admin.messages', ['booking' => $booking->id]);
    }
}
