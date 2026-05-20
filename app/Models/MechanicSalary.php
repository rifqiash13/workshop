<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MechanicSalary extends Model
{
    use HasFactory;

    protected $table = 'mechanic_salaries';

    protected $fillable = [
        'mechanic_id',
        'period',
        'base_salary',
        'service_commissions',
        'bonus',
        'deductions',
        'net_salary',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'decimal:2',
            'service_commissions' => 'decimal:2',
            'bonus' => 'decimal:2',
            'deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }
}
