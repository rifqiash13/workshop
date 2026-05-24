<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\RewardClaim;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class POSController extends DashboardController
{
    /**
     * Display the POS screen.
     */
    public function index(Request $request, $page = 'pos')
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Only show bookings that are completed (done) but not yet paid
        $activeBookings = Booking::with(['services', 'spareparts', 'user', 'mechanic'])
            ->where('status', 'completed')
            ->where('payment_status', 'unpaid')
            ->orderBy('completed_at', 'desc')
            ->get();

        $services   = Service::active()->orderBy('sort_order', 'asc')->get();
        $spareparts = Sparepart::active()->where('stock', '>', 0)->orderBy('name', 'asc')->get();

        // Today's POS stats
        $todayStats = [
            'revenue'      => Booking::where('payment_status', 'paid')
                ->whereDate('payment_at', today())
                ->sum('grand_total'),
            'transactions' => Booking::where('payment_status', 'paid')
                ->whereDate('payment_at', today())
                ->count(),
            'pending'      => $activeBookings->count(),
            'low_stock'    => Sparepart::active()->where('stock', '<=', 5)->count(),
        ];

        // Build layout data (same as DashboardController)
        $menuConfig = $this->getAdminMenuConfig();
        $pageMeta   = $this->getPageMeta();
        $statCards  = $this->getStatCards();

        return view('components.dashboard.layouts.admin', [
            'current'       => 'pos',
            'currentView'   => 'dashboard.admin.pages.pos',
            'menuConfig'    => $menuConfig,
            'pageMeta'      => $pageMeta,
            'statCards'     => $statCards,
            // Extra data passed via share so @include can access them
            'activeBookings' => $activeBookings,
            'services'       => $services,
            'spareparts'     => $spareparts,
            'todayStats'     => $todayStats,
        ]);
    }

    /**
     * Search for a customer by name or phone (AJAX).
     */
    public function searchCustomer(Request $request): JsonResponse
    {
        $query = trim($request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $customers = User::with('customerVehicles')
            ->where('role', 'user')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'phone', 'email', 'points', 'avatar')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id'       => $user->id,
                    'name'     => $user->name,
                    'phone'    => $user->phone ?? '-',
                    'email'    => $user->email,
                    'points'   => $user->points ?? 0,
                    'avatar'   => $user->avatar_url,
                    'vehicles' => $user->customerVehicles,
                ];
            });

        return response()->json($customers);
    }

    /**
     * Get active vouchers for a specific customer.
     */
    public function getCustomerVouchers($id): JsonResponse
    {
        $vouchers = \App\Models\RewardClaim::with(['reward.linkedItems'])
            ->where('user_id', $id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($claim) {
                $linkedItems = collect();

                if ($claim->reward && $claim->reward->linkedItems->isNotEmpty()) {
                    $linkedItems = $claim->reward->linkedItems->map(function ($li) {
                        $model = null;
                        $type  = null;

                        if (str_contains($li->linked_type, 'Sparepart')) {
                            $model = \App\Models\Sparepart::find($li->linked_id);
                            $type  = 'sparepart';
                        } elseif (str_contains($li->linked_type, 'Service')) {
                            $model = \App\Models\Service::find($li->linked_id);
                            $type  = 'service';
                        }

                        if (!$model) return null;

                        return [
                            'id'    => $model->id,
                            'name'  => $model->name,
                            'price' => (float) $model->price,
                            'type'  => $type,
                        ];
                    })->filter()->values();
                }

                return [
                    'id'           => $claim->id,
                    'claim_code'   => $claim->claim_code,
                    'reward_name'  => $claim->reward?->name ?? 'Reward',
                    'linked_items' => $linkedItems,
                ];
            });

        return response()->json($vouchers);
    }

    /**
     * Checkout an existing booking (completed service, collect payment).
     */
    public function checkout(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:cash,transfer,qris',
            'paid_amount'    => 'required|numeric|min:0',
            'change_amount'  => 'required|numeric|min:0',
            'admin_notes'    => 'nullable|string|max:500',
            'discount_amount' => 'nullable|numeric|min:0',
            'reward_claim_id' => 'nullable|exists:reward_claims,id',
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $booking->update([
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'paid_amount'    => $validated['paid_amount'],
                'change_amount'  => $validated['change_amount'],
                'payment_at'     => now(),
                'admin_notes'    => $validated['admin_notes'] ?? $booking->admin_notes,
                'discount_amount'=> $validated['discount_amount'] ?? 0,
                'reward_claim_id'=> $validated['reward_claim_id'] ?? null,
            ]);

            // Update grand_total if discount is applied
            if (!empty($validated['discount_amount']) && $validated['discount_amount'] > 0) {
                $booking->grand_total = max(0, $booking->grand_total - $validated['discount_amount']);
                $booking->save();
            }

            // Mark voucher as used
            if (!empty($validated['reward_claim_id'])) {
                RewardClaim::where('id', $validated['reward_claim_id'])->update([
                    'status' => 'used',
                    'used_at' => now(),
                ]);
            }

            // Award loyalty points to the customer
            $booking->awardPoints();

            // Append payment tracking log
            $booking->trackingHistory()->create([
                'status'      => 'completed',
                'description' => 'Pembayaran LUNAS via ' . strtoupper($validated['payment_method'])
                    . '. Bayar: Rp ' . number_format($validated['paid_amount'], 0, ',', '.')
                    . ', Kembalian: Rp ' . number_format($validated['change_amount'], 0, ',', '.')
                    . '. Transaksi selesai.',
            ]);
        });

        return redirect()->route('admin.pos.index')
            ->with('success', 'Pembayaran #' . $booking->booking_code . ' berhasil!')
            ->with('success_transaction', [
                'code'           => $booking->booking_code,
                'customer_name'  => $booking->user->name ?? 'Walk-In',
                'license_plate'  => $booking->license_plate,
                'payment_method' => strtoupper($validated['payment_method']),
                'grand_total'    => $booking->grand_total,
                'paid_amount'    => $booking->paid_amount,
                'change_amount'  => $booking->change_amount,
            ]);
    }

    /**
     * Handle Direct Purchase Walk-In transaction.
     */
    public function walkIn(Request $request)
    {
        $validated = $request->validate([
            'customer_id'           => 'nullable|exists:users,id',
            'customer_name'         => 'nullable|string|max:255',
            'customer_phone'        => 'nullable|string|max:25',
            'license_plate'         => 'required|string|max:20',
            'vehicle_brand'         => 'required|string|max:100',
            'vehicle_type'          => 'required|string|max:100',
            'vehicle_year'          => 'required|string|max:4',
            'services'              => 'nullable|array',
            'services.*'            => 'exists:services,id',
            'spareparts'            => 'nullable|array',
            'spareparts.*.id'       => 'exists:spareparts,id',
            'spareparts.*.quantity' => 'integer|min:1',
            'payment_method'        => 'required|string|in:cash,transfer,qris',
            'paid_amount'           => 'required|numeric|min:0',
            'change_amount'         => 'required|numeric|min:0',
            'admin_notes'           => 'nullable|string|max:500',
            'discount_amount'       => 'nullable|numeric|min:0',
            'reward_claim_id'       => 'nullable|exists:reward_claims,id',
        ]);

        $booking = DB::transaction(function () use ($validated) {
            // ── Resolve customer ─────────────────────────────────────────────
            if (!empty($validated['customer_id'])) {
                // Existing registered customer selected explicitly
                $user = User::findOrFail($validated['customer_id']);
            } elseif (!empty($validated['customer_phone'])) {
                // Try to find by phone first
                $user = User::where('phone', $validated['customer_phone'])->first();

                if (!$user) {
                    $name  = $validated['customer_name'] ?? 'Pelanggan Walk-In';
                    $email = 'walkin_' . time() . '_' . Str::random(5) . '@arimotor.com';
                    $user  = User::create([
                        'name'     => $name,
                        'email'    => $email,
                        'phone'    => $validated['customer_phone'],
                        'password' => bcrypt(Str::random(16)),
                        'role'     => 'user',
                        'address'  => 'Walk-In Customer',
                    ]);
                }
            } elseif (!empty($validated['customer_name'])) {
                // Name provided but no phone — create temp account
                $email = 'walkin_' . time() . '_' . Str::random(5) . '@arimotor.com';
                $user  = User::create([
                    'name'     => $validated['customer_name'],
                    'email'    => $email,
                    'phone'    => null,
                    'password' => bcrypt(Str::random(16)),
                    'role'     => 'user',
                    'address'  => 'Walk-In Customer',
                ]);
            } else {
                // Fully anonymous — use shared guest account
                $user = User::where('email', 'walkin@arimotor.com')->first();
                if (!$user) {
                    $user = User::create([
                        'name'     => 'Pelanggan Walk-In',
                        'email'    => 'walkin@arimotor.com',
                        'phone'    => null,
                        'password' => bcrypt(Str::random(16)),
                        'role'     => 'user',
                        'address'  => 'AriMotor Workshop',
                    ]);
                }
            }

            // ── Create the POS booking record ─────────────────────────────────
            $bookingCode = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $booking = Booking::create([
                'booking_code'   => $bookingCode,
                'user_id'        => $user->id,
                'vehicle_type'   => $validated['vehicle_type'],
                'vehicle_brand'  => $validated['vehicle_brand'],
                'vehicle_year'   => $validated['vehicle_year'],
                'license_plate'  => strtoupper($validated['license_plate']),
                'complaint'      => 'Transaksi langsung POS Walk-In',
                'booking_date'   => now()->toDateString(),
                'booking_time'   => now()->toTimeString(),
                'status'         => 'completed',
                'completed_at'   => now(),
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'paid_amount'    => $validated['paid_amount'],
                'change_amount'  => $validated['change_amount'],
                'payment_at'     => now(),
                'admin_notes'    => $validated['admin_notes'] ?? null,
                'discount_amount'=> $validated['discount_amount'] ?? 0,
                'reward_claim_id'=> $validated['reward_claim_id'] ?? null,
            ]);

            // ── Attach services ───────────────────────────────────────────────
            $serviceTotal = 0;
            if (!empty($validated['services'])) {
                foreach ($validated['services'] as $serviceId) {
                    $service = Service::find($serviceId);
                    if ($service) {
                        $booking->services()->attach($service->id, ['price' => $service->price]);
                        $serviceTotal += $service->price;
                    }
                }
            }

            // ── Attach spareparts & decrement stock ───────────────────────────
            $sparepartTotal = 0;
            if (!empty($validated['spareparts'])) {
                foreach ($validated['spareparts'] as $spData) {
                    if (empty($spData['id']) || empty($spData['quantity'])) {
                        continue;
                    }
                    $sparepart = Sparepart::find($spData['id']);
                    if ($sparepart && $sparepart->stock >= $spData['quantity']) {
                        $qty      = (int) $spData['quantity'];
                        $subtotal = $sparepart->price * $qty;
                        $booking->spareparts()->attach($sparepart->id, [
                            'quantity' => $qty,
                            'price'    => $sparepart->price,
                            'subtotal' => $subtotal,
                        ]);
                        $sparepart->decrement('stock', $qty);
                        $sparepartTotal += $subtotal;
                    }
                }
            }

            // ── Finalize totals ───────────────────────────────────────────────
            $booking->service_total   = $serviceTotal;
            $booking->sparepart_total = $sparepartTotal;
            $discount = $validated['discount_amount'] ?? 0;
            $booking->grand_total     = max(0, $serviceTotal + $sparepartTotal - $discount);
            $booking->save();

            // ── Mark voucher as used ──────────────────────────────────────────
            if (!empty($validated['reward_claim_id'])) {
                RewardClaim::where('id', $validated['reward_claim_id'])->update([
                    'status' => 'used',
                    'used_at' => now(),
                ]);
            }

            // ── Award loyalty points ──────────────────────────────────────────
            $booking->awardPoints();

            // ── Tracking log ──────────────────────────────────────────────────
            $booking->trackingHistory()->create([
                'status'      => 'completed',
                'description' => 'Transaksi POS Walk-In dibuat dan dilunasi via '
                    . strtoupper($validated['payment_method'])
                    . '. Pelanggan: ' . $user->name . '.',
            ]);

            return $booking;
        });

        return redirect()->route('admin.pos.index')
            ->with('success', 'Transaksi #' . $booking->booking_code . ' berhasil diproses!')
            ->with('success_transaction', [
                'code'           => $booking->booking_code,
                'customer_name'  => $booking->user->name ?? 'Walk-In',
                'license_plate'  => $booking->license_plate,
                'payment_method' => strtoupper($validated['payment_method']),
                'grand_total'    => $booking->grand_total,
                'paid_amount'    => $booking->paid_amount,
                'change_amount'  => $booking->change_amount,
            ]);
    }
}
