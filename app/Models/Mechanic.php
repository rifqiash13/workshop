<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mechanic extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email',
        'name',
        'phone',
        'ktp_number',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'birth_date',
        'specialization',
        'daily_wage',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function salaries()
    {
        return $this->hasMany(MechanicSalary::class);
    }

    public function attendances()
    {
        return $this->hasMany(MechanicAttendance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
