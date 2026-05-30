<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingTracking;
use App\Models\BookingMessage;
use App\Models\Mechanic;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /**
     * Display listing of all bookings.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'mechanic', 'services'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%$search%")
                  ->orWhere('vehicle_brand', 'like', "%$search%")
                  ->orWhere('vehicle_type', 'like', "%$search%")
                  ->orWhere('license_plate', 'like', "%$search%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"));
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings   = $query->paginate(15)->withQueryString();
        $mechanics  = Mechanic::active()->orderBy('name')->get();
        $statusCounts = $this->getStatusCounts();

        return $this->renderAdminPage('bookings', compact('bookings', 'mechanics', 'statusCounts'));
    }

    /**
     * Show detail of a single booking.
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'mechanic',
            'services',
            'spareparts',
            'trackingHistory',
            'messages.sender',
        ]);

        $existingServiceIds   = $booking->services->pluck('id')->toArray();
        $existingSparepartIds = $booking->spareparts->pluck('id')->toArray();

        $mechanics  = Mechanic::active()->orderBy('name')->get();
        
        $spareparts = Sparepart::where('is_active', true)
            ->where('stock', '>', 0)
            ->whereNotIn('id', $existingSparepartIds)
            ->orderBy('name')
            ->get();
            
        $services   = \App\Models\Service::active()
            ->whereNotIn('id', $existingServiceIds)
            ->orderBy('name')
            ->get();

        return $this->renderAdminPage('booking-detail', compact('booking', 'mechanics', 'spareparts', 'services'));
    }

    /**
     * Confirm a pending booking.
     */
    public function confirm(Booking $booking)
    {
        $booking->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);

        BookingTracking::create([
            'booking_id' => $booking->id,
            'status'     => 'confirmed',
            'description' => 'Booking telah dikonfirmasi oleh admin.',
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', "Booking {$booking->booking_code} telah dikonfirmasi.");
    }

    /**
     * Assign mechanic to a booking.
     */
    public function assignMechanic(Request $request, Booking $booking)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
        ]);

        $mechanic = Mechanic::findOrFail($request->mechanic_id);

        $booking->update([
            'mechanic_id'   => $mechanic->id,
            'mechanic_name' => $mechanic->name,
        ]);

        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => $booking->status,
            'description' => "Motor ditugaskan kepada montir: {$mechanic->name}.",
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', "Montir {$mechanic->name} berhasil ditugaskan.");
    }

    /**
     * Update booking status.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status'      => 'required|string',
            'description' => 'nullable|string|max:1000',
            'photos'      => 'nullable|array',
            'photos.*'    => 'image|max:5120',
        ]);

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('bookings/tracking', 'public');
            }
        }

        $statusOrder = [
            'pending' => 1,
            'confirmed' => 2,
            'pickup_on_the_way' => 3,
            'vehicle_picked_up' => 4,
            'checking' => 5,
            'waiting_sparepart' => 6,
            'in_progress' => 7,
            'almost_done' => 8,
            'completed' => 9,
            'delivery_on_the_way' => 10,
            'delivered' => 11,
            'cancelled' => 99,
        ];

        $oldStatus = $booking->status;
        $newStatus = $request->status;

        $oldStatusIdx = $statusOrder[$oldStatus] ?? 0;
        $newStatusIdx = $statusOrder[$newStatus] ?? 0;

        $data = ['status' => $newStatus];

        if ($newStatus === 'completed') {
            $data['completed_at'] = now();
        }

        $booking->update($data);

        if ($newStatus === 'completed') {
        }

        // Insert new status
        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => $newStatus,
            'description' => $request->description,
            'photos'      => count($photoPaths) ? $photoPaths : null,
            'updated_by'  => Auth::user()->name,
        ]);

        // Handle intermediate missing statuses if moving forward
        if ($newStatus !== 'cancelled' && $oldStatus !== 'cancelled') {
            if ($newStatusIdx > $oldStatusIdx) {
                foreach ($statusOrder as $stat => $idx) {
                    if ($idx > $oldStatusIdx && $idx < $newStatusIdx) {
                        if (!$booking->pickup_delivery && in_array($stat, [
                            'pickup_on_the_way', 
                            'vehicle_picked_up', 
                            'delivery_on_the_way', 
                            'delivered', 
                            'checking', 
                            'waiting_sparepart', 
                            'almost_done'
                        ])) {
                            continue;
                        }
                        if (!BookingTracking::where('booking_id', $booking->id)->where('status', $stat)->exists()) {
                            BookingTracking::create([
                                'booking_id'  => $booking->id,
                                'status'      => $stat,
                                'description' => 'Status otomatis terlewati.',
                                'updated_by'  => 'System',
                            ]);
                        }
                    }
                }
            } elseif ($newStatusIdx < $oldStatusIdx) {
                // Moving backward: delete future intermediate statuses
                foreach ($statusOrder as $stat => $idx) {
                    if ($idx > $newStatusIdx && $idx != 99) {
                        BookingTracking::where('booking_id', $booking->id)->where('status', $stat)->delete();
                    }
                }
            }
        }

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Add additional sparepart or service to a booking.
     */
    public function addSparepart(Request $request, Booking $booking)
    {
        $request->validate([
            'sparepart_id' => 'nullable|exists:spareparts,id',
            'quantity'     => 'nullable|integer|min:1',
            'service_id'   => 'nullable|exists:services,id',
            'photos'       => 'nullable|array',
            'photos.*'     => 'image|max:5120',
            'work_notes'   => 'nullable|string|max:1000',
        ]);

        if (!$request->sparepart_id && !$request->service_id) {
            return back()->with('error', 'Silakan pilih sparepart atau layanan tambahan yang ingin ditambahkan.');
        }

        $descParts = [];
        $photoPaths = [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('bookings/tracking', 'public');
            }
        }

        // 1. Handle Service Addition
        if ($request->filled('service_id')) {
            $service = \App\Models\Service::findOrFail($request->service_id);
            
            // Check if service is already attached to prevent duplicate additions
            if (!$booking->services->contains($service->id)) {
                $booking->services()->attach($service->id, [
                    'price' => $service->price,
                ]);
                $descParts[] = "Layanan ditambahkan: {$service->name} — Rp " . number_format($service->price, 0, ',', '.');
            } else {
                return back()->with('error', "Layanan {$service->name} sudah ada di dalam booking ini.");
            }
        }

        // 2. Handle Sparepart Addition
        if ($request->filled('sparepart_id')) {
            $sparepart = Sparepart::findOrFail($request->sparepart_id);
            $quantity  = $request->quantity ?? 1;
            $subtotal  = $sparepart->price * $quantity;

            // Attach to pivot
            $booking->spareparts()->attach($sparepart->id, [
                'quantity' => $quantity,
                'price'    => $sparepart->price,
                'subtotal' => $subtotal,
            ]);

            // Decrement stock
            $sparepart->decrement('stock', $quantity);
            
            $descParts[] = "Sparepart ditambahkan: {$sparepart->name} (x{$quantity}) — Rp " . number_format($subtotal, 0, ',', '.');
        }

        // Recalculate totals
        $booking->load('services', 'spareparts');
        $booking->calculateTotals();

        $desc = implode("\n", $descParts);
        if ($request->work_notes) {
            $desc .= "\nCatatan Pekerjaan: " . $request->work_notes;
        }

        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => $booking->status,
            'description' => $desc,
            'photos'      => count($photoPaths) ? $photoPaths : null,
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', 'Update pekerjaan berhasil disimpan.');
    }

    /**
     * Mark booking as completed (triggers financial record).
     */
    public function complete(Booking $booking)
    {
        $booking->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);


        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => 'completed',
            'description' => 'Service kendaraan telah selesai. Silakan ambil kendaraan Anda.',
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', "Booking {$booking->booking_code} ditandai selesai. Data otomatis masuk ke laporan keuangan.");
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Request $request, Booking $booking)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $booking->update(['status' => 'cancelled']);

        BookingTracking::create([
            'booking_id'  => $booking->id,
            'status'      => 'cancelled',
            'description' => $request->reason ?? 'Booking dibatalkan oleh admin.',
            'updated_by'  => Auth::user()->name,
        ]);

        return back()->with('success', "Booking {$booking->booking_code} telah dibatalkan.");
    }

    /**
     * Send a chat message to customer.
     */
    public function sendMessage(Request $request, Booking $booking)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        BookingMessage::create([
            'booking_id'  => $booking->id,
            'sender_type' => 'admin',
            'sender_id'   => Auth::id(),
            'message'     => $request->message,
        ]);

        // Mark all customer messages as read
        $booking->messages()->where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Pesan terkirim.');
    }

    /**
     * Polling endpoint: return latest messages as JSON.
     */
    public function getMessages(Booking $booking)
    {
        $messages = $booking->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'sender_type' => $m->sender_type,
                'sender_name' => $m->sender?->name ?? 'Admin',
                'message'     => $m->message,
                'time'        => $m->created_at->format('H:i'),
                'date'        => $m->created_at->diffForHumans(),
            ]);

        // Mark admin messages as read by user (admin is reading now)
        $booking->messages()->where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json($messages);
    }

    /**
     * Display point reward redemptions list.
     */
    public function rewardsIndex(Request $request)
    {
        $query = \DB::table('reward_claims')
            ->join('users', 'reward_claims.user_id', '=', 'users.id')
            ->select('reward_claims.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('reward_claims.created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reward_claims.claim_code', 'like', "%$search%")
                  ->orWhere('users.name', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('reward_claims.status', $request->status);
        }

        $claims         = $query->paginate(15)->withQueryString();
        $catalogRewards = \App\Models\Reward::with('linkedItems')->orderBy('points_required', 'asc')->get();
        $services       = \App\Models\Service::active()->orderBy('name', 'asc')->get();
        $spareparts     = \App\Models\Sparepart::where('is_active', true)->orderBy('name', 'asc')->get();

        return $this->renderAdminPage('rewards', compact('claims', 'catalogRewards', 'services', 'spareparts'));
    }

    public function storeRewardCatalog(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'points_required'  => 'required|integer|min:1',
            'description'      => 'nullable|string|max:1000',
            'linked_items'     => 'nullable|array',
            'linked_items.*'   => 'nullable|string',
        ]);

        $reward = \App\Models\Reward::create([
            'name'            => $request->name,
            'points_required' => $request->points_required,
            'description'     => $request->description,
            'is_active'       => $request->has('is_active') ? true : false,
        ]);

        // Save linked items
        foreach (($request->linked_items ?? []) as $item) {
            if (!empty($item) && str_contains($item, ':')) {
                [$type, $id] = explode(':', $item, 2);
                \App\Models\RewardLinkedItem::create([
                    'reward_id'   => $reward->id,
                    'linked_type' => $type,
                    'linked_id'   => (int) $id,
                ]);
            }
        }

        return back()->with('success', 'Hadiah reward baru berhasil didaftarkan ke katalog!');
    }

    public function updateRewardCatalog(Request $request, $id)
    {
        $reward = \App\Models\Reward::findOrFail($id);

        $request->validate([
            'name'             => 'required|string|max:255',
            'points_required'  => 'required|integer|min:1',
            'description'      => 'nullable|string|max:1000',
            'linked_items'     => 'nullable|array',
            'linked_items.*'   => 'nullable|string',
        ]);

        $reward->update([
            'name'            => $request->name,
            'points_required' => $request->points_required,
            'description'     => $request->description,
            'is_active'       => $request->has('is_active') ? true : false,
        ]);

        // Resync linked items
        \App\Models\RewardLinkedItem::where('reward_id', $reward->id)->delete();
        foreach (($request->linked_items ?? []) as $item) {
            if (!empty($item) && str_contains($item, ':')) {
                [$type, $itemId] = explode(':', $item, 2);
                \App\Models\RewardLinkedItem::create([
                    'reward_id'   => $reward->id,
                    'linked_type' => $type,
                    'linked_id'   => (int) $itemId,
                ]);
            }
        }

        return back()->with('success', 'Hadiah reward berhasil diperbarui!');
    }

    public function destroyRewardCatalog($id)
    {
        $reward = \App\Models\Reward::findOrFail($id);
        $reward->delete();

        return back()->with('success', 'Hadiah reward berhasil dihapus dari katalog!');
    }

    public function refundClaim($id)
    {
        $claim = \App\Models\RewardClaim::find($id);

        if (!$claim) {
            return back()->with('error', 'Klaim reward tidak ditemukan.');
        }

        if ($claim->status !== 'pending') {
            return back()->with('error', 'Hanya klaim dengan status aktif (pending) yang dapat dibatalkan.');
        }

        // Refund points
        $user = \App\Models\User::find($claim->user_id);
        if ($user) {
            $user->increment('points', $claim->points_redeemed);
        }

        // Delete the claim
        $claim->delete();

        return back()->with('success', "Klaim {$claim->claim_code} berhasil dibatalkan dan {$claim->points_redeemed} poin telah dikembalikan ke pelanggan.");
    }
    // ─────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────

    private function getStatusCounts(): array
    {
        return Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    private function renderAdminPage(string $page, array $data = [])
    {
        $dashController = app(\App\Http\Controllers\Admin\DashboardController::class);
        $reflection     = new \ReflectionClass($dashController);

        $menuMethod = $reflection->getMethod('getAdminMenuConfig');
        $menuMethod->setAccessible(true);

        $metaMethod = $reflection->getMethod('getPageMeta');
        $metaMethod->setAccessible(true);

        $viewPath = "dashboard.admin.pages.$page";
        if ($page === 'bookings') {
            $viewPath = 'dashboard.admin.transaksi.booking.index';
        } elseif ($page === 'booking-detail') {
            $viewPath = 'dashboard.admin.transaksi.booking.detail';
        } elseif ($page === 'rewards') {
            $viewPath = 'dashboard.admin.transaksi.klaimReward.index';
        }

        return view('components.dashboard.layouts.app', array_merge($data, [
            'current'     => $page === 'booking-detail' ? 'bookings' : $page,
            'currentView' => $viewPath,
            'menuConfig'  => $menuMethod->invoke($dashController),
            'pageMeta'    => $metaMethod->invoke($dashController),
            'statCards'   => [],
        ]));
    }
}
