<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nilai & rekomendasi tiap asesor per MK yang diajukan (isi "Formulir Asesmen RPL").
 * Nilai akhir (gabungan 2 asesor) disimpan di pengajuan_mk.nilai_akhir_*.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_mk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_asesor_id')->constrained('penugasan_asesor')->cascadeOnDelete();
            $table->foreignId('pengajuan_mk_id')->constrained('pengajuan_mk')->cascadeOnDelete();
            $table->decimal('nilai_angka', 5, 2)->nullable();
            $table->string('nilai_huruf', 2)->nullable();
            $table->enum('rekomendasi', ['diakui', 'tidak_diakui']);
            $table->text('catatan')->nullable();
            $table->timestamp('dinilai_at')->nullable();
            $table->timestamps();

            $table->unique(['penugasan_asesor_id', 'pengajuan_mk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_mk');
    }
};
