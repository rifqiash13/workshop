<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardLinkedItem extends Model
{
    protected $table = 'reward_linked_items';

    protected $fillable = [
        'reward_id',
        'linked_type',
        'linked_id',
    ];

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    /**
     * Get the actual linked model (Sparepart or Service).
     */
    public function linkedModel()
    {
        return $this->morphTo('linked');
    }
}
