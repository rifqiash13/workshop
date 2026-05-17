<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function models()
    {
        return $this->hasMany(VehicleModel::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($type) {
            if (empty($type->slug)) {
                $type->slug = \Illuminate\Support\Str::slug($type->name);
            }
        });

        static::updating(function ($type) {
            if (empty($type->slug)) {
                $type->slug = \Illuminate\Support\Str::slug($type->name);
            }
        });
    }
}
