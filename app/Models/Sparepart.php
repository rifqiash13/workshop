<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'part_number',
        'description',
        'price',
        'cost_price',
        'stock',
        'image',
        'is_active',
        'rack_id',
        'rack_position',
        'min_stock',
        'margin_percentage',
    ];

    protected function casts(): array
    {
        return [
            'price'      => 'decimal:2',
            'cost_price' => 'decimal:2',
            'is_active'  => 'boolean',
        ];
    }

    public function rack()
    {
        return $this->belongsTo(Rack::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_spareparts')
            ->withPivot('quantity', 'price', 'subtotal')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
