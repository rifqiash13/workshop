<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmBroadcast extends Model
{
    use HasFactory;

    protected $table = 'crm_broadcasts';

    protected $fillable = [
        'title',
        'message',
        'target_type',
        'sent_by',
        'sent_count',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
