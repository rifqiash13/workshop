<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingTrackController extends Controller
{
    public function search()
    {
        return view('booking.track-search');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string',
        ]);

        return redirect()->route('booking.track', ['bookingCode' => $request->booking_code]);
    }

    public function show($bookingCode)
    {
        $booking = Booking::with(['services', 'trackingHistory'])->where('booking_code', $bookingCode)->firstOrFail();

        return view('booking.track-detail', compact('booking'));
    }
}
