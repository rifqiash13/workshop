<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class FinancialExpense extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'type',
        'category',
        'name',
        'amount',
        'expense_date',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    /**
     * Scope a query to only include fixed costs.
     */
    public function scopeFixed($query)
    {
        return $query->where('type', 'fixed');
    }

    /**
     * Scope a query to only include variable costs.
     */
    public function scopeVariable($query)
    {
        return $query->where('type', 'variable');
    }
}
