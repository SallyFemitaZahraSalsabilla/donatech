<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Anggota 3 - Transaksi Donasi.
 *
 * Membuat tabel `donations`: satu baris untuk setiap transaksi donasi.
 */
return new class extends Migration
{
    // Dijalankan oleh `php artisan migrate`: membuat tabel donations.
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 40)->unique();        // DNT-20261207-AB12CD
            // Relasi ke tabel programs; program yang sudah punya donasi tidak bisa dihapus (restrictOnDelete).
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            // Relasi ke tabel users; boleh kosong untuk donatur tamu, dan menjadi null jika akunnya dihapus.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('donor_name', 100);
            $table->string('donor_email', 150);
            $table->boolean('is_anonymous')->default(false);
            // Nominal dalam rupiah, bilangan bulat tanpa desimal.
            $table->unsignedBigInteger('amount');
            $table->string('message', 500)->nullable();
            // Metode: transfer | tunai
            $table->string('payment_method', 30)->default('transfer');
            // Status: pending | paid | failed
            $table->string('status', 20)->default('pending')->index();
            // Terisi saat status berubah menjadi Berhasil.
            $table->timestamp('paid_at')->nullable();
            $table->string('admin_note', 255)->nullable();
            // created_at (tanggal transaksi dibuat) dan updated_at.
            $table->timestamps();
        });
    }

    // Dijalankan saat rollback: menghapus tabel donations.
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
