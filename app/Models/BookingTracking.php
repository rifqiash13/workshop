<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTracking extends Model
{
    protected $table = 'booking_tracking';

    protected $fillable = [
        'booking_id',
        'status',
        'description',
        'photos',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function getStatusLabelAttribute(): string
    {
        $booking = new Booking(['status' => $this->status]);
        return $booking->status_label;
    }
}
