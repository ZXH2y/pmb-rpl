<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dokumen yang diterbitkan setelah asesmen (flowchart langkah 12):
 *  Transfer kredit : daftar_nilai_asesmen, rekapitulasi_transfer
 *  Perolehan kredit: formulir_asesmen, berita_acara_nilai, daftar_nilai_asesmen
 * Isi dokumen dirender (PDF) dari data penilaian; tabel ini menyimpan nomor,
 * tanggal & file hasil render. Tanda tangan disimpan di tabel `tanda_tangan`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->enum('jenis', ['daftar_nilai_asesmen', 'rekapitulasi_transfer', 'formulir_asesmen', 'berita_acara_nilai']);
            $table->string('nomor_dokumen', 100)->nullable();
            $table->date('tanggal_dokumen');
            $table->string('file_path')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_hasil');
    }
};
