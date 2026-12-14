<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Anggota 3 - Transaksi Donasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 40)->unique();        // DNT-20261207-AB12CD
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('donor_name', 100);
            $table->string('donor_email', 150);
            $table->boolean('is_anonymous')->default(false);
            $table->unsignedBigInteger('amount');
            $table->string('message', 500)->nullable();
            // Metode: transfer | tunai
            $table->string('payment_method', 30)->default('transfer');
            // Status: pending | paid | failed
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->string('admin_note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
