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
            return redirect()->route('dashboard');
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

        $opHours = json_decode(Setting::get('workshop_operational_hours', '{}'), true) ?: [
            'Senin'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            'Selasa' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            'Rabu'   => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            'Kamis'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            'Jumat'  => ['is_closed' => true,  'open' => '08:00', 'close' => '17:00'],
            'Sabtu'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            'Minggu' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
        ];

        $closedDays = [];
        $daysMap = [
            'Minggu' => 0,
            'Senin'  => 1,
            'Selasa' => 2,
            'Rabu'   => 3,
            'Kamis'  => 4,
            'Jumat'  => 5,
            'Sabtu'  => 6,
        ];
        
        foreach ($opHours as $dayName => $data) {
            // is_closed could be string '1' or boolean true
            if (isset($data['is_closed']) && filter_var($data['is_closed'], FILTER_VALIDATE_BOOLEAN)) {
                if (isset($daysMap[$dayName])) {
                    $closedDays[] = $daysMap[$dayName];
                }
            }
        }

        return view('components.dashboard.layouts.app', [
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
            'closedDays'      => $closedDays,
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

        // Validate operational hours
        $opHours = json_decode(Setting::get('workshop_operational_hours', '{}'), true) ?: [];
        $dayOfWeek = date('w', strtotime($validated['booking_date'])); // 0 (Sunday) to 6 (Saturday)
        
        $daysMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        
        $selectedDayName = $daysMap[$dayOfWeek];
        if (isset($opHours[$selectedDayName]['is_closed']) && filter_var($opHours[$selectedDayName]['is_closed'], FILTER_VALIDATE_BOOLEAN)) {
            return back()->withInput()->withErrors(['booking_date' => 'Maaf, bengkel sedang tutup pada hari tersebut. Silakan pilih hari lain.']);
        }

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

        return redirect()->route('dashboard.page', 'bookings')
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

        return view('components.dashboard.layouts.app', [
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

    public function createFeedback($bookingCode)
    {
        $booking = Booking::with('mechanic')
            ->where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        if ($booking->feedback()->exists()) {
            return redirect()->route('dashboard.page', 'bookings')->with('success', 'Anda sudah memberikan ulasan untuk transaksi ini.');
        }

        // Standard dashboard variables
        $pageController = app(\App\Http\Controllers\User\DashboardController::class);
        $reflection = new \ReflectionClass($pageController);
        $methodConfig = $reflection->getMethod('getUserMenuConfig');
        $methodConfig->setAccessible(true);
        $menuConfig = $methodConfig->invoke($pageController);

        $methodMeta = $reflection->getMethod('getPageMeta');
        $methodMeta->setAccessible(true);
        $pageMeta = $methodMeta->invoke($pageController);
        
        $pageMeta['bookings-feedback'] = [
            'title' => 'Beri Ulasan Layanan',
            'desc'  => 'Bagikan pengalaman Anda dan dapatkan poin reward!'
        ];

        return view('components.dashboard.layouts.app', [
            'current'     => 'bookings',
            'currentView' => 'dashboard.user.aktivitassaya.bookings-feedback',
            'menuConfig'  => $menuConfig,
            'pageMeta'    => $pageMeta,
            'booking'     => $booking,
        ]);
    }

    public function storeFeedback(Request $request, $bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        if ($booking->feedback()->exists()) {
            return redirect()->route('dashboard.page', 'bookings')->with('success', 'Anda sudah memberikan ulasan untuk transaksi ini.');
        }

        $request->validate([
            'rating'            => 'required|integer|min:1|max:5',
            'comments'          => 'required|string',
            'mechanic_rating'   => 'nullable|integer|min:1|max:5',
            'mechanic_comments' => 'nullable|string',
            'complaint'         => 'nullable|string',
        ]);

        \App\Models\CustomerFeedback::create([
            'user_id'           => Auth::id(),
            'booking_id'        => $booking->id,
            'customer_name'     => Auth::user()->name,
            'rating'            => $request->rating,
            'comments'          => $request->comments,
            'mechanic_rating'   => $request->mechanic_rating,
            'mechanic_comments' => $request->mechanic_comments,
            'complaint'         => $request->complaint,
            'status'            => 'pending',
        ]);

        // Award points now that feedback is given!
        if (!$booking->is_points_awarded) {
            $servicePoints = floor(($booking->service_total ?? 0) / 1000);
            $sparepartPoints = floor(($booking->sparepart_total ?? 0) / 2000);
            $pointsToAward = $servicePoints + $sparepartPoints;

            if ($pointsToAward > 0) {
                Auth::user()->increment('points', $pointsToAward);
            }
            $booking->update(['is_points_awarded' => true]);
        }

        return redirect()->route('dashboard.page', 'bookings')->with('success', 'Terima kasih atas ulasan Anda! Poin reward telah ditambahkan ke akun Anda.');
    }
}
