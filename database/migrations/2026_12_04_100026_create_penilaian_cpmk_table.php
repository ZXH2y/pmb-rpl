<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * F03 kolom 3 "Hasil evaluasi Asesor": V (valid), A (autentik), T (terkini),
 * M (memadai) per CPMK. Disimpan per asesor (Penilai 1 dan Penilai 2 masing-masing).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_cpmk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_asesor_id')->constrained('penugasan_asesor')->cascadeOnDelete();
            $table->foreignId('evaluasi_diri_id')->constrained('evaluasi_diri')->cascadeOnDelete();
            $table->boolean('valid')->default(false);
            $table->boolean('autentik')->default(false);
            $table->boolean('terkini')->default(false);
            $table->boolean('memadai')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['penugasan_asesor_id', 'evaluasi_diri_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_cpmk');
    }
};
