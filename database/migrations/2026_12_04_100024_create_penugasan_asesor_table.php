<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 10: Kaprodi menugaskan Tim Penilai (Penilai 1 & Penilai 2)
 * untuk satu pendaftaran.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_asesor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->foreignId('asesor_id')->constrained('users')->restrictOnDelete();
            $table->enum('peran', ['penilai_1', 'penilai_2']);
            $table->string('nomor_surat_tugas', 100)->nullable();
            $table->foreignId('ditugaskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditugaskan_at')->useCurrent();
            $table->enum('status', ['ditugaskan', 'proses', 'selesai'])->default('ditugaskan');
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'peran']);
            $table->unique(['pendaftaran_id', 'asesor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_asesor');
    }
};
