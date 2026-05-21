<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

use App\Rules\Turnstile;
use Illuminate\Validation\ValidationException;

class BookingTrackController extends Controller
{
    public function search()
    {
        return view('landingpage.page.tracking-search');
    }

    public function submit(Request $request)
    {
        try {
            $request->validate([
                'booking_code' => 'required|string',
                'cf-turnstile-response' => app()->environment('local', 'testing') ? ['nullable'] : ['required', new Turnstile],
            ], [
                'cf-turnstile-response.required' => 'Verifikasi keamanan (Turnstile) diperlukan.',
            ]);
        } catch (ValidationException $e) {
            return back()->withInput()->with('error', $e->validator->errors()->first());
        }

        return redirect()->route('booking.track', ['bookingCode' => $request->booking_code]);
    }

    public function show($bookingCode)
    {
        $booking = Booking::with(['services', 'trackingHistory'])->where('booking_code', $bookingCode)->firstOrFail();

        return view('landingpage.page.tracking', compact('booking'));
    }

    public function printInvoice($bookingCode)
    {
        $booking = Booking::with(['user', 'services', 'spareparts', 'mechanic'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        $profile = [
            'name' => \App\Models\Setting::get('workshop_name', 'Ari Motor'),
            'phone' => \App\Models\Setting::get('workshop_phone', '0812-3456-7890'),
            'address' => \App\Models\Setting::get('workshop_address', 'Jl. Kebon Jeruk No. 12, Jakarta Barat'),
            'email' => \App\Models\Setting::get('workshop_email', 'support@arimotor.com'),
            'logo' => \App\Models\Setting::get('workshop_logo', ''),
        ];

        return view('landingpage.page.invoice', compact('booking', 'profile'));
    }
}
