<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiary extends Model
{
    public const TYPES = [
        'individu' => 'Individu',
        'keluarga' => 'Keluarga',
        'lembaga' => 'Lembaga / Yayasan',
        'komunitas' => 'Komunitas / Kelompok',
    ];

    protected $fillable = [
        'name',
        'type',
        'contact_person',
        'phone',
        'address',
        'city',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Beneficiary $beneficiary) {
            if (! $beneficiary->code) {
                $next = (static::max('id') ?? 0) + 1;
                $beneficiary->code = 'PNR-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
