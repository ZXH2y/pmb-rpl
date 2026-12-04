<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Semua berkas unggahan pemohon: dokumen persyaratan (flowchart langkah 4)
 * dan bukti portofolio F03. nomor_bukti = kolom 4 "Nomor Dokumen" pada F03,
 * berurutan per pendaftaran; satu bukti boleh dipakai untuk banyak CPMK.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->foreignId('jenis_dokumen_id')->constrained('jenis_dokumen')->restrictOnDelete();
            $table->unsignedSmallInteger('nomor_bukti')->nullable();
            $table->string('judul', 200)->comment('mis. Sertifikat BNSP Junior Web Developer');
            $table->text('keterangan')->nullable();
            $table->string('file_path');
            $table->string('nama_file_asli');
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran_kb');
            $table->enum('status_verifikasi', ['menunggu', 'valid', 'ditolak'])->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'nomor_bukti']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendaftaran');
    }
};
