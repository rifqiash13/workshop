<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingTracking;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create()
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $services = Service::active()->orderBy('sort_order')->get();
        $pickupCostPerKm = Setting::get('pickup_cost_per_km', 5000);

        return view('booking.create', compact('services', 'pickupCostPerKm'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_brand' => 'required|string|max:255',
            'vehicle_type' => 'required|string|max:255',
            'vehicle_year' => 'nullable|string|max:10',
            'license_plate' => 'required|string|max:20',
            'complaint' => 'required|string',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'pickup_delivery' => 'boolean',
            'pickup_address' => 'nullable|required_if:pickup_delivery,1|string',
            'pickup_distance_km' => 'nullable|required_if:pickup_delivery,1|numeric|min:0',
        ]);

        $pickupCostPerKm = (float) Setting::get('pickup_cost_per_km', 5000);
        $pickupDistance = (float) ($validated['pickup_distance_km'] ?? 0);
        $pickupDelivery = $request->boolean('pickup_delivery');
        $pickupTotalCost = $pickupDelivery ? $pickupDistance * $pickupCostPerKm : 0;

        $booking = Booking::create([
            'booking_code' => Booking::generateBookingCode(),
            'user_id' => Auth::id(),
            'vehicle_brand' => $validated['vehicle_brand'],
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_year' => $validated['vehicle_year'],
            'license_plate' => $validated['license_plate'],
            'complaint' => $validated['complaint'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'pickup_delivery' => $pickupDelivery,
            'pickup_address' => $pickupDelivery ? $validated['pickup_address'] : null,
            'pickup_distance_km' => $pickupDelivery ? $pickupDistance : null,
            'pickup_cost_per_km' => $pickupDelivery ? $pickupCostPerKm : null,
            'pickup_total_cost' => $pickupTotalCost,
            'status' => 'pending',
        ]);

        // Attach selected services
        $selectedServices = Service::whereIn('id', $validated['services'])->get();
        foreach ($selectedServices as $service) {
            $booking->services()->attach($service->id, ['price' => $service->price]);
        }

        // Calculate totals
        $booking->calculateTotals();

        // Create tracking entry
        BookingTracking::create([
            'booking_id' => $booking->id,
            'status' => 'pending',
            'description' => 'Booking berhasil dibuat oleh pelanggan',
            'updated_by' => Auth::user()->name,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Booking berhasil dibuat! Kode booking Anda: ' . $booking->booking_code);
    }

    public function track($bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)->with(['services', 'spareparts', 'trackingHistory', 'user'])->firstOrFail();

        return view('booking.track', compact('booking'));
    }

    public function trackSearch(Request $request)
    {
        $request->validate(['booking_code' => 'required|string']);

        $booking = Booking::where('booking_code', $request->booking_code)
            ->with(['services', 'spareparts', 'trackingHistory', 'user'])
            ->first();

        if (!$booking) {
            return back()->with('error', 'Kode booking tidak ditemukan.');
        }

        return redirect()->route('booking.track', $booking->booking_code);
    }
}
