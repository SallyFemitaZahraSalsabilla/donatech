<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * [ANGGOTA 3] Model Transaksi Donasi.
 */
class Donation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    public const STATUSES = [
        self::STATUS_PENDING => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-800'],
        self::STATUS_PAID => ['label' => 'Berhasil', 'class' => 'bg-green-100 text-green-800'],
        self::STATUS_FAILED => ['label' => 'Gagal', 'class' => 'bg-red-100 text-red-800'],
    ];

    public const METHODS = [
        'transfer' => 'Transfer Bank',
        'tunai' => 'Tunai',
    ];

    protected $fillable = [
        'program_id',
        'user_id',
        'donor_name',
        'donor_email',
        'is_anonymous',
        'amount',
        'message',
        'payment_method',
        'status',
        'paid_at',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_anonymous' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Nomor transaksi dibuat otomatis, contoh: DNT-20261207-K3P9XA
        static::creating(function (Donation $donation) {
            if (! $donation->order_id) {
                $donation->order_id = 'DNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
            }
        });
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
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
        return self::STATUSES[$this->status]['class'] ?? 'bg-gray-100 text-gray-700';
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->payment_method] ?? $this->payment_method;
    }

    /** Nama yang tampil di halaman publik (jika anonim disamarkan). */
    public function publicName(): string
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
