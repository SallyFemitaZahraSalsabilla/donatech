<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    public const STATUSES = [
        'draft' => ['label' => 'Draft', 'class' => 'bg-slate-100 text-slate-600'],
        'aktif' => ['label' => 'Aktif', 'class' => 'bg-emerald-100 text-emerald-700'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-sky-100 text-sky-700'],
        'ditutup' => ['label' => 'Ditutup', 'class' => 'bg-rose-100 text-rose-700'],
    ];

    protected $fillable = [
        'category_id',
        'title',
        'summary',
        'description',
        'target_amount',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            // Kode otomatis saat data baru dibuat, contoh: PRG-0001
            if (! $program->code) {
                $next = (static::max('id') ?? 0) + 1;
                $program->code = 'PRG-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }

            // Slug unik untuk URL publik, contoh: "bantuan-banjir-demak-prg-0001"
            $program->slug = Str::slug($program->title.' '.$program->code);
        });
    }

    // ------------------------------------------------------------------ Relasi

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    // ------------------------------------------------------------------ Scope

    /**
     * Menambahkan kolom hitungan: collected_amount, distributed_amount, donors_count.
     */
    public function scopeWithFunds(Builder $query): Builder
    {
        return $query
            ->withSum(['donations as collected_amount' => fn ($q) => $q->where('status', Donation::STATUS_PAID)], 'amount')
            ->withSum(['distributions as distributed_amount' => fn ($q) => $q->where('status', Distribution::STATUS_DONE)], 'amount')
            ->withCount(['donations as donors_count' => fn ($q) => $q->where('status', Donation::STATUS_PAID)]);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    // ------------------------------------------------------------------ Helper

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function statusClass(): string
    {
        return self::STATUSES[$this->status]['class'] ?? 'bg-slate-100 text-slate-600';
    }

    /** Total donasi yang sudah dibayar. */
    public function collected(): int
    {
        if (array_key_exists('collected_amount', $this->attributes)) {
            return (int) $this->attributes['collected_amount'];
        }

        return (int) $this->donations()->where('status', Donation::STATUS_PAID)->sum('amount');
    }

    /** Total dana yang sudah disalurkan. */
    public function distributed(): int
    {
        if (array_key_exists('distributed_amount', $this->attributes)) {
            return (int) $this->attributes['distributed_amount'];
        }

        return (int) $this->distributions()->where('status', Distribution::STATUS_DONE)->sum('amount');
    }

    /** Sisa dana yang belum disalurkan / dialokasikan. */
    public function balance(): int
    {
        return $this->collected() - $this->distributed();
    }

    public function progress(): int
    {
        return percent($this->collected(), $this->target_amount);
    }

    public function daysLeft(): ?int
    {
        if (! $this->end_date) {
            return null;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($this->end_date, false));
    }

    public function acceptsDonation(): bool
    {
        return $this->status === 'aktif'
            && (! $this->end_date || $this->end_date->endOfDay()->isFuture());
    }
}
