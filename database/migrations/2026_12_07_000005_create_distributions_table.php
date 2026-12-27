<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Anggota 4 - Penyaluran Bantuan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();            // SLR-0001
            // relasi ke program dan penerima
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->foreignId('beneficiary_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // pencatat
            $table->unsignedBigInteger('amount');
            $table->date('distributed_at');
            // Status: direncanakan | disalurkan
            $table->string('status', 20)->default('direncanakan')->index();
            $table->string('description', 500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
