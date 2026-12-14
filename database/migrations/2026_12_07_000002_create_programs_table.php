<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Anggota 1 - Program Donasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();            // PRG-0001
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->string('summary', 255);
            $table->text('description');
            $table->unsignedBigInteger('target_amount');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            // Status: draft | aktif | selesai | ditutup
            $table->string('status', 20)->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
