<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'fuel_level',
        'odometer',
        'body_condition',
        'items_checked',
        'additional_notes',
        'customer_signature',
        'inspected_by',
    ];

    protected function casts(): array
    {
        return [
            'items_checked' => 'array',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
