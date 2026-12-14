<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    public const STATUS_PLANNED = 'direncanakan';
    public const STATUS_DONE = 'disalurkan';

    public const STATUSES = [
        self::STATUS_PLANNED => ['label' => 'Direncanakan', 'class' => 'bg-amber-100 text-amber-700'],
        self::STATUS_DONE => ['label' => 'Disalurkan', 'class' => 'bg-emerald-100 text-emerald-700'],
    ];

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

    protected static function booted(): void
    {
        static::saving(function (Distribution $distribution) {
            if (! $distribution->code) {
                $next = (static::max('id') ?? 0) + 1;
                $distribution->code = 'SLR-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function statusClass(): string
    {
        return self::STATUSES[$this->status]['class'] ?? 'bg-slate-100 text-slate-600';
    }
}
