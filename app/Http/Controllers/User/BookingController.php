<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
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

        $services        = Service::active()->orderBy('sort_order')->get();
        $pickupCostPerKm = Setting::get('pickup_cost_per_km', 5000);
        $workshopLat     = Setting::get('workshop_latitude', '-6.1687');
        $workshopLng     = Setting::get('workshop_longitude', '106.7450');

        $vehicleBrands = \App\Models\VehicleBrand::orderBy('name')->get();
        $myVehicles = \App\Models\CustomerVehicle::where('user_id', Auth::id())->latest()->get();
        $vehicleTypes  = \App\Models\VehicleType::orderBy('name')->get();
        $vehicleModels = \App\Models\VehicleModel::orderBy('name')->get();

        // Standard dashboard variables
        $pageController = app(\App\Http\Controllers\User\DashboardController::class);
        $reflection = new \ReflectionClass($pageController);
        $methodConfig = $reflection->getMethod('getUserMenuConfig');
        $methodConfig->setAccessible(true);
        $menuConfig = $methodConfig->invoke($pageController);

        $methodMeta = $reflection->getMethod('getPageMeta');
        $methodMeta->setAccessible(true);
        $pageMeta = $methodMeta->invoke($pageController);
        
        $pageMeta['bookings-create'] = [
            'title' => 'Booking Service Baru',
            'desc'  => 'Isi formulir di bawah untuk menjadwalkan service motor Anda.'
        ];

        $featureServices = (bool) Setting::get('feature_services', true);
        $featurePickup   = (bool) Setting::get('feature_pickup_dropoff', true);

        return view('components.dashboard.layouts.user', [
            'current'         => 'bookings', // Keep active menu on bookings
            'currentView'     => 'dashboard.user.aktivitassaya.bookings-create',
            'menuConfig'      => $menuConfig,
            'pageMeta'        => $pageMeta,
            'services'        => $services,
            'pickupCostPerKm' => $pickupCostPerKm,
            'workshopLat'     => $workshopLat,
            'workshopLng'     => $workshopLng,
            'vehicleBrands'   => $vehicleBrands,
            'vehicleTypes'    => $vehicleTypes,
            'vehicleModels'   => $vehicleModels,
            'featureServices' => $featureServices,
            'featurePickup'   => $featurePickup,
            'myVehicles'      => $myVehicles,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'customer_vehicle_id' => 'nullable|exists:customer_vehicles,id',
            'vehicle_brand'       => 'required_without:customer_vehicle_id|string|max:255|nullable',
            'vehicle_type'        => 'required_without:customer_vehicle_id|string|max:255|nullable',
            'vehicle_year'        => 'nullable|string|max:10',
            'license_plate'       => 'required_without:customer_vehicle_id|string|max:20|nullable',
            'complaint'           => 'required|string',
            'booking_date'        => 'required|date|after_or_equal:today',
            'booking_time'        => 'required',
            'pickup_delivery'     => 'boolean',
            'pickup_type'         => 'nullable|required_if:pickup_delivery,1|in:jemput_saja,antar_saja,antar_jemput',
            'pickup_address'      => 'nullable|required_if:pickup_delivery,1|string',
            'pickup_distance_km'  => 'nullable|required_if:pickup_delivery,1|numeric|min:0',
        ];

        $isServicesEnabled = (bool) Setting::get('feature_services', true);
        if ($isServicesEnabled) {
            $rules['services']   = 'required|array|min:1';
            $rules['services.*'] = 'exists:services,id';
        } else {
            $rules['services']   = 'nullable|array';
            $rules['services.*'] = 'exists:services,id';
        }

        $validated = $request->validate($rules);

        $pickupCostPerKm = (float) Setting::get('pickup_cost_per_km', 5000);
        $pickupDistance  = (float) ($validated['pickup_distance_km'] ?? 0);
        $pickupDelivery  = $request->boolean('pickup_delivery');
        $pickupType      = $validated['pickup_type'] ?? null;
        
        // Double the cost if both pickup and delivery
        $multiplier      = $pickupType === 'antar_jemput' ? 2 : 1;
        $pickupTotalCost = $pickupDelivery ? ($pickupDistance * $pickupCostPerKm * $multiplier) : 0;


        $customerVehicleId = $validated['customer_vehicle_id'] ?? null;
        $vehicleBrand = $validated['vehicle_brand'] ?? null;
        $vehicleType = $validated['vehicle_type'] ?? null;
        $vehicleYear = $validated['vehicle_year'] ?? null;
        $licensePlate = $validated['license_plate'] ?? null;

        if ($customerVehicleId) {
            $vehicle = \App\Models\CustomerVehicle::find($customerVehicleId);
            if ($vehicle && $vehicle->user_id === Auth::id()) {
                $vehicleBrand = $vehicle->brand;
                $vehicleType = $vehicle->model;
                $vehicleYear = $vehicle->year;
                $licensePlate = $vehicle->license_plate;
            } else {
                $customerVehicleId = null;
            }
        }

        $booking = Booking::create([
            'booking_code'       => Booking::generateBookingCode(),
            'user_id'            => Auth::id(),
            'customer_vehicle_id'=> $customerVehicleId,
            'vehicle_brand'      => $vehicleBrand,
            'vehicle_type'       => $vehicleType,
            'vehicle_year'       => $vehicleYear,
            'license_plate'      => $licensePlate,
            'complaint'          => $validated['complaint'],
            'booking_date'       => $validated['booking_date'],
            'booking_time'       => $validated['booking_time'],
            'pickup_delivery'    => $pickupDelivery,
            'pickup_type'        => $pickupDelivery ? $pickupType : null,
            'pickup_address'     => $pickupDelivery ? $validated['pickup_address'] : null,
            'pickup_distance_km' => $pickupDelivery ? $pickupDistance : null,
            'pickup_cost_per_km' => $pickupDelivery ? $pickupCostPerKm : null,
            'pickup_total_cost'  => $pickupTotalCost,
            'status'             => 'pending',
        ]);

        if (isset($validated['services']) && !empty($validated['services'])) {
            $selectedServices = Service::whereIn('id', $validated['services'])->get();
            foreach ($selectedServices as $service) {
                $booking->services()->attach($service->id, ['price' => $service->price]);
            }
        }

        $booking->calculateTotals();

        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => 'pending',
            'description' => 'Booking berhasil dibuat oleh pelanggan',
            'updated_by'  => Auth::user()->name,
        ]);

        return redirect()->route('user.page', 'bookings')
                         ->with('success', 'Booking berhasil dibuat! Kode Booking Anda: ' . $booking->booking_code);
    }

    public function track($bookingCode)
    {
        $booking = Booking::with(['services', 'trackingHistory', 'messages', 'messages.sender'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Mark admin messages as read
        $booking->messages()->where('sender_type', 'admin')->whereNull('read_at')->update(['read_at' => now()]);

        // Standard dashboard variables
        $pageController = app(\App\Http\Controllers\User\DashboardController::class);
        $reflection = new \ReflectionClass($pageController);
        $methodConfig = $reflection->getMethod('getUserMenuConfig');
        $methodConfig->setAccessible(true);
        $menuConfig = $methodConfig->invoke($pageController);

        $methodMeta = $reflection->getMethod('getPageMeta');
        $methodMeta->setAccessible(true);
        $pageMeta = $methodMeta->invoke($pageController);
        
        $pageMeta['bookings-track'] = [
            'title' => 'Lacak Status Booking',
            'desc'  => 'Detail dan riwayat status kendaraan Anda.'
        ];

        return view('components.dashboard.layouts.user', [
            'current'     => 'bookings',
            'currentView' => 'dashboard.user.aktivitassaya.bookings-track',
            'menuConfig'  => $menuConfig,
            'pageMeta'    => $pageMeta,
            'booking'     => $booking,
        ]);
    }

    public function sendMessage(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);

        $request->validate([
            'message'     => 'nullable|string|max:1000',
            'attachment'  => 'nullable|file|max:20480', // up to 20MB
            'reply_to_id' => 'nullable|exists:booking_messages,id',
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;
        
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('messages/attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
            
            $mime = $file->getMimeType();
            if (str_contains($mime, 'image/')) {
                $attachmentType = 'image';
            } elseif (str_contains($mime, 'video/')) {
                $attachmentType = 'video';
            } else {
                $attachmentType = 'file';
            }
        }

        if (!$request->message && !$attachmentPath) {
            return response()->json(['error' => 'Pesan atau lampiran harus diisi.'], 422);
        }

        $message = \App\Models\BookingMessage::create([
            'booking_id'      => $booking->id,
            'reply_to_id'     => $request->reply_to_id,
            'sender_type'     => 'user',
            'sender_id'       => Auth::id(),
            'message'         => $request->message ?? '',
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
        ]);

        $message->load('replyTo');

        if ($request->wantsJson()) {
            return response()->json([
                'success'         => true,
                'message'         => $message->message,
                'attachment_path' => $message->attachment_path ? \Illuminate\Support\Facades\Storage::url($message->attachment_path) : null,
                'attachment_name' => $message->attachment_name,
                'attachment_type' => $message->attachment_type,
                'time'            => $message->created_at->format('H:i'),
                'reply_to'        => $message->replyTo ? [
                    'id'              => $message->replyTo->id,
                    'message'         => $message->replyTo->message,
                    'sender_name'     => $message->replyTo->isFromAdmin() ? 'Admin' : ($booking->user->name ?? 'Pelanggan'),
                    'attachment_type' => $message->replyTo->attachment_type,
                    'attachment_name' => $message->replyTo->attachment_name,
                ] : null,
            ]);
        }

        return back();
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking tidak dapat dibatalkan karena sudah diproses oleh admin.');
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => 'cancelled',
            'description' => 'Booking dibatalkan oleh pelanggan',
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', 'Booking Anda berhasil dibatalkan.');
    }
}
