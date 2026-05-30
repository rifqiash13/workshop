<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'customer_vehicle_id',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_year',
        'license_plate',
        'complaint',
        'booking_date',
        'booking_time',
        'pickup_delivery',
        'pickup_type',
        'pickup_address',
        'pickup_distance_km',
        'pickup_cost_per_km',
        'pickup_total_cost',
        'service_total',
        'sparepart_total',
        'grand_total',
        'status',
        'admin_notes',
        'mechanic_id',
        'mechanic_name',
        'damage_description',
        'damage_photos',
        'confirmed_at',
        'completed_at',
        'is_points_awarded',
        'payment_method',
        'payment_status',
        'paid_amount',
        'change_amount',
        'payment_at',
        'discount_amount',
        'reward_claim_id',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'pickup_delivery' => 'boolean',
            'pickup_distance_km' => 'decimal:2',
            'pickup_cost_per_km' => 'decimal:2',
            'pickup_total_cost' => 'decimal:2',
            'service_total' => 'decimal:2',
            'sparepart_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'damage_photos' => 'array',
            'is_points_awarded' => 'boolean',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'payment_at' => 'datetime',
        ];
    }

    public function awardPoints(): void
    {
        if ($this->status === 'completed' && !$this->is_points_awarded) {
            // Do not award points if a reward was claimed in this transaction
            if (!empty($this->reward_claim_id)) {
                $this->update(['is_points_awarded' => true]);
                return;
            }

            $servicePoints = floor(($this->service_total ?? 0) / 1000);
            $sparepartPoints = floor(($this->sparepart_total ?? 0) / 2000);
            $pointsToAward = $servicePoints + $sparepartPoints;

            if ($pointsToAward > 0 && $this->user) {
                $this->user->increment('points', $pointsToAward);
            }
            $this->update(['is_points_awarded' => true]);
        }
    }

    public static function generateBookingCode(): string
    {
        $prefix = 'AM';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "{$prefix}-{$date}-{$random}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customerVehicle()
    {
        return $this->belongsTo(CustomerVehicle::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_services')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function spareparts()
    {
        return $this->belongsToMany(Sparepart::class, 'booking_spareparts')
            ->withPivot('quantity', 'price', 'subtotal')
            ->withTimestamps();
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function messages()
    {
        return $this->hasMany(BookingMessage::class)->orderBy('created_at', 'asc');
    }

    public function trackingHistory()
    {
        return $this->hasMany(BookingTracking::class)->orderBy('created_at', 'desc');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'vehicle_picked_up' => 'motor sudah di jemput',
            'in_progress' => 'sedang dikerjakan',
            'delivery_on_the_way' => 'Dalam Pengantaran',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            // Fallback for legacy status rows
            'pickup_on_the_way' => 'Penjemputan Sedang Dalam Perjalanan',
            'checking' => 'Sedang Dicek',
            'waiting_sparepart' => 'Menunggu Sparepart',
            'almost_done' => 'Hampir Selesai',
            'delivered' => 'Kendaraan Sudah Diantar',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => '#eab308',
            'confirmed' => '#3b82f6',
            'vehicle_picked_up' => '#6366f1',
            'in_progress' => '#f97316',
            'delivery_on_the_way' => '#8b5cf6',
            'completed' => '#22c55e',
            'cancelled' => '#6b7280',
            // Fallback for legacy status rows
            'pickup_on_the_way' => '#8b5cf6',
            'checking' => '#06b6d4',
            'waiting_sparepart' => '#ef4444',
            'almost_done' => '#14b8a6',
            'delivered' => '#22c55e',
            default => '#6b7280',
        };
    }

    public function getStatusPercentageAttribute(): int
    {
        return match ($this->status) {
            'pending' => 10,
            'confirmed' => 30,
            'vehicle_picked_up' => 50,
            'in_progress' => 70,
            'delivery_on_the_way' => 90,
            'completed' => 100,
            'cancelled' => 0,
            // Fallback for legacy status rows
            'pickup_on_the_way' => 20,
            'checking' => 35,
            'waiting_sparepart' => 60,
            'almost_done' => 80,
            'delivered' => 100,
            default => 0,
        };
    }

    public function calculateTotals(): void
    {
        $this->service_total = $this->services->sum('pivot.price');
        $this->sparepart_total = $this->spareparts->sum('pivot.subtotal');
        $this->grand_total = $this->service_total + $this->sparepart_total + ($this->pickup_total_cost ?? 0);
        $this->save();
    }

    public function checklist()
    {
        return $this->hasOne(BookingChecklist::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function rewardClaim()
    {
        return $this->belongsTo(RewardClaim::class);
    }

    public function feedback()
    {
        return $this->hasOne(CustomerFeedback::class, 'booking_id');
    }
}
