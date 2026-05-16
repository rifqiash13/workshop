<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rack extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'column',
        'level',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'level'     => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function spareparts()
    {
        return $this->hasMany(Sparepart::class);
    }

    public function getTotalStockAttribute(): int
    {
        return $this->spareparts()->sum('stock');
    }

    public function getItemCountAttribute(): int
    {
        return $this->spareparts()->count();
    }

    public static function generateCode(string $name, string $column, int $level): string
    {
        $safeName = preg_replace('/[^a-zA-Z0-9]/', '', $name);
        return 'RAK-' . strtoupper(substr($safeName, 0, 3)) . strtoupper($column) . '-L' . $level;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
