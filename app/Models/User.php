<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasUlids;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'is_suspended',
        'google_id',
        'avatar',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
        'google_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'permissions'       => 'array',
            'is_suspended'      => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'management']);
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'owner']);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'management', 'owner']);
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->role === 'mechanic';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function mechanic()
    {
        return $this->hasOne(Mechanic::class);
    }

    public function customerVehicles()
    {
        return $this->hasMany(CustomerVehicle::class);
    }

    public function hasPermission(string $permission): bool
    {
        if (in_array($this->role, ['super_admin', 'owner'])) {
            return true;
        }

        if (! $this->permissions || ! is_array($this->permissions)) {
            if ($this->role === 'admin') {
                $defaults = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'workshop', 'profile_bengkel', 'settings', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
                return in_array($permission, $defaults);
            }
            if ($this->role === 'management') {
                $defaults = ['dashboard', 'bookings', 'messages', 'services', 'vehicles', 'spareparts', 'hrm-mechanics', 'finance-expenses', 'finance-reports', 'profile_bengkel', 'workshop', 'crm-customers', 'crm-broadcasts', 'crm-feedback', 'hrm-payroll'];
                return in_array($permission, $defaults);
            }
            return false;
        }

        return in_array($permission, $this->permissions);
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) {
            return null;
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar);
    }
}
