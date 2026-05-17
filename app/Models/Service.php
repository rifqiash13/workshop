<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;
    
    const CATEGORIES = [
        'service_ringan' => 'Servis Ringan',
        'servis_rutin' => 'Servis Rutin',
        'perawatan_cvt' => 'Perawatan CVT',
        'pelumasan' => 'Pelumasan (Ganti Oli)',
        'tune_up' => 'Tune Up & Injeksi',
        'pengereman' => 'Pengereman',
        'perbaikan_berat' => 'Perbaikan Berat',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'name',
        'short_description',
        'description',
        'price',
        'icon',
        'estimated_duration',
        'is_active',
        'show_on_homepage',
        'category',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
        ];
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_services')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeHomepage($query)
    {
        return $query->where('is_active', true)->where('show_on_homepage', true);
    }
}
