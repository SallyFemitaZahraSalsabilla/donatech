<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * [ANGGOTA 3] Model Transaksi Donasi.
 *
 * Satu baris = satu donasi dari donatur untuk sebuah program.
 * Alur status: Menunggu (pending) -> Berhasil (paid) atau Gagal (failed).
 * Hanya transaksi berstatus Berhasil yang dihitung sebagai dana terkumpul.
 */
class Donation extends Model
{
    // Kode status yang disimpan di kolom `status` pada tabel donations.
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    // Label dan warna badge untuk tiap status (dipakai di tabel dan halaman detail).
    public const STATUSES = [
        self::STATUS_PENDING => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-800'],
        self::STATUS_PAID => ['label' => 'Berhasil', 'class' => 'bg-green-100 text-green-800'],
        self::STATUS_FAILED => ['label' => 'Gagal', 'class' => 'bg-red-100 text-red-800'],
    ];

    // Pilihan metode pembayaran: kunci disimpan di database, nilai ditampilkan ke pengguna.
    public const METHODS = [
        'transfer' => 'Transfer Bank',
        'tunai' => 'Tunai',
    ];

    // Kolom yang boleh diisi lewat Donation::create() / update() (mass assignment).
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

    // Mengubah tipe data otomatis: nominal jadi angka, anonim jadi true/false, tanggal bayar jadi objek tanggal.
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_anonymous' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }

    // Dijalankan otomatis oleh Laravel saat model dimuat; di sini untuk mendaftarkan event saat data dibuat.
    protected static function booted(): void
    {
        // Nomor transaksi dibuat otomatis, contoh: DNT-20261207-K3P9XA
        static::creating(function (Donation $donation) {
            // Buat nomor baru hanya jika order_id belum diisi.
            if (! $donation->order_id) {
                $donation->order_id = 'DNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
            }
        });
    }

    // Relasi: setiap donasi milik satu program donasi.
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    // Relasi: akun donatur yang membuat donasi (kosong jika berdonasi sebagai tamu).
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Teks status untuk ditampilkan, contoh: 'Berhasil'.
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    // Kelas warna badge status (Tailwind).
    public function statusClass(): string
    {
        return self::STATUSES[$this->status]['class'] ?? 'bg-gray-100 text-gray-700';
    }

    // Teks metode bayar untuk ditampilkan, contoh: 'Transfer Bank'.
    public function methodLabel(): string
    {
        return self::METHODS[$this->payment_method] ?? $this->payment_method;
    }

    /** Nama yang tampil di halaman publik (jika anonim disamarkan). */
    public function publicName(): string
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }

    // True jika donasi sudah berstatus Berhasil (dipakai untuk mencegah penghapusan).
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
