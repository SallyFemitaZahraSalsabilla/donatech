<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_DONATUR = 'donatur';
    public const ROLE_PENGELOLA = 'pengelola';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_DONATUR => 'Donatur',
        self::ROLE_PENGELOLA => 'Pengelola Penyaluran',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPengelola(): bool
    {
        return $this->role === self::ROLE_PENGELOLA;
    }

    public function isDonatur(): bool
    {
        return $this->role === self::ROLE_DONATUR;
    }

    /** Admin & Pengelola boleh membuka panel /admin. */
    public function canAccessPanel(): bool
    {
        return $this->isAdmin() || $this->isPengelola();
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    /** Halaman tujuan setelah login sesuai role. */
    public function homeRoute(): string
    {
        return $this->canAccessPanel()
            ? route('admin.dashboard')
            : route('account.donations');
    }
}
