<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 13: Berita Acara Pleno per prodi penerima RPL
 * (ditandatangani Dekan lewat tabel `tanda_tangan`).
 * pleno_peserta = daftar pendaftar yang diputuskan dalam pleno tsb.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pleno', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studi')->restrictOnDelete();
            $table->foreignId('periode_id')->constrained('periode_pendaftaran')->restrictOnDelete();
            $table->string('nomor_berita_acara', 100)->unique();
            $table->date('tanggal_pleno');
            $table->string('tempat', 150)->nullable();
            $table->text('catatan')->nullable();
            $table->string('file_path')->nullable();
            $table->foreignId('sk_rektor_id')->nullable()->constrained('sk_rektor')->nullOnDelete();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('pleno_peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pleno_id')->constrained('pleno')->cascadeOnDelete();
            $table->foreignId('pendaftaran_id')->unique()->constrained('pendaftaran')->cascadeOnDelete();
            $table->enum('keputusan', ['diterima', 'tidak_diterima']);
            $table->unsignedSmallInteger('total_sks_diakui')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pleno_peserta');
        Schema::dropIfExists('pleno');
    }
};
