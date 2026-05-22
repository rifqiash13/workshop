<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MechanicAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'mechanic_id',
        'date',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }
}
