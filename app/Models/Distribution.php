<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * [ANGGOTA 4] Model Penyaluran Bantuan (tabel distributions).
 * Mencatat dana dari sebuah program yang disalurkan kepada penerima bantuan.
 */
class Distribution extends Model
{
    // Dua status penyaluran: masih direncanakan atau sudah disalurkan
    public const STATUS_PLANNED = 'direncanakan';
    public const STATUS_DONE = 'disalurkan';

    public const STATUSES = [
        self::STATUS_PLANNED => ['label' => 'Direncanakan', 'class' => 'bg-amber-100 text-amber-700'],
        self::STATUS_DONE => ['label' => 'Disalurkan', 'class' => 'bg-emerald-100 text-emerald-700'],
    ];

    // Kolom yang boleh diisi melalui create()/update() (mass assignment)
    protected $fillable = [
        'program_id',
        'beneficiary_id',
        'user_id',
        'amount',
        'distributed_at',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'distributed_at' => 'date',
        ];
    }

    /** Membuat kode penyaluran otomatis (SLR-0001, SLR-0002, ...) saat data disimpan. */
    protected static function booted(): void
    {
        static::saving(function (Distribution $distribution) {
            if (! $distribution->code) {
                $next = (static::max('id') ?? 0) + 1;
                $distribution->code = 'SLR-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /** Relasi: setiap penyaluran berasal dari satu program donasi. */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /** Relasi: setiap penyaluran diberikan kepada satu penerima bantuan. */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /** Relasi: admin/pengelola yang mencatat penyaluran. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Label dan warna badge status untuk ditampilkan di view. */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function statusClass(): string
    {
        return self::STATUSES[$this->status]['class'] ?? 'bg-slate-100 text-slate-600';
    }
}
