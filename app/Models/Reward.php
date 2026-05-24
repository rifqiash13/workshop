<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'points_required',
        'description',
        'is_active',
        'linked_type',
        'linked_id',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'points_required' => 'integer',
    ];

    /**
     * Legacy single linked item (kept for backward compat).
     */
    public function linkedItem()
    {
        return $this->morphTo('linked');
    }

    /**
     * Multiple linked items via pivot table.
     */
    public function linkedItems()
    {
        return $this->hasMany(RewardLinkedItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
