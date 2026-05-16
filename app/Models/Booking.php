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
        ];
    }

    public static function generateBookingCode(): string
    {
        $prefix = 'ARI';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "{$prefix}-{$date}-{$random}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
            'pickup_on_the_way' => 'Penjemputan Sedang Dalam Perjalanan',
            'vehicle_picked_up' => 'Kendaraan Sudah Dijemput',
            'checking' => 'Sedang Dicek',
            'in_progress' => 'Sedang Dikerjakan',
            'waiting_sparepart' => 'Menunggu Sparepart',
            'almost_done' => 'Hampir Selesai',
            'completed' => 'Selesai',
            'delivery_on_the_way' => 'Kendaraan Sedang Diantar',
            'delivered' => 'Kendaraan Sudah Diantar',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => '#eab308',
            'confirmed' => '#3b82f6',
            'pickup_on_the_way' => '#8b5cf6',
            'vehicle_picked_up' => '#6366f1',
            'checking' => '#06b6d4',
            'in_progress' => '#f97316',
            'waiting_sparepart' => '#ef4444',
            'almost_done' => '#14b8a6',
            'completed' => '#22c55e',
            'delivery_on_the_way' => '#8b5cf6',
            'delivered' => '#22c55e',
            'cancelled' => '#6b7280',
            default => '#6b7280',
        };
    }

    public function getStatusPercentageAttribute(): int
    {
        return match ($this->status) {
            'pending' => 5,
            'confirmed' => 15,
            'pickup_on_the_way' => 20,
            'vehicle_picked_up' => 25,
            'checking' => 35,
            'in_progress' => 55,
            'waiting_sparepart' => 60,
            'almost_done' => 80,
            'completed' => 100,
            'delivery_on_the_way' => 90,
            'delivered' => 100,
            'cancelled' => 0,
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
}
