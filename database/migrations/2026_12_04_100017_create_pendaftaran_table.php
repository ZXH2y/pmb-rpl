<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel inti: satu permohonan RPL (F02) seorang calon pada satu periode & prodi.
 *
 * Alur status (sesuai flowchart):
 *   draft -> diajukan -> [perlu_revisi -> diajukan]   (langkah 6-7, cek F01-F03)
 *   -> menunggu_pembayaran                             (lolos cek, tagihan dibuat)
 *   -> lunas                                           (notifikasi Midtrans settlement, langkah 8)
 *   -> asesmen                                         (asesor ditugaskan, langkah 9-11)
 *   -> selesai_asesmen                                 (nilai & BA nilai terbit, langkah 12)
 *   -> ditetapkan                                      (pleno + SK Rektor, langkah 13-14)
 *   ditolak / dibatalkan dapat terjadi di tengah alur.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pendaftaran', 30)->unique()->comment('mis. RPL-2026-0001');
            $table->foreignId('calon_mahasiswa_id')->constrained('calon_mahasiswa')->restrictOnDelete();
            $table->foreignId('periode_id')->constrained('periode_pendaftaran')->restrictOnDelete();
            $table->foreignId('program_studi_id')->constrained('program_studi')->restrictOnDelete();
            $table->foreignId('kurikulum_id')->constrained('kurikulum')->restrictOnDelete();
            $table->enum('jalur_rpl', ['transfer_kredit', 'perolehan_kredit', 'kombinasi'])
                ->comment('menentukan dokumen persyaratan yang wajib diunggah');
            $table->enum('status', [
                'draft', 'diajukan', 'perlu_revisi', 'menunggu_pembayaran', 'lunas',
                'asesmen', 'selesai_asesmen', 'ditetapkan', 'ditolak', 'dibatalkan',
            ])->default('draft');

            // Pernyataan & tanda tangan pemohon (akhir F02 dan akhir F03)
            $table->timestamp('pernyataan_f02_at')->nullable();
            $table->timestamp('pernyataan_f03_at')->nullable();
            $table->string('tempat_pernyataan', 100)->nullable();
            $table->string('tanda_tangan_path')->nullable();

            // Verifikasi pengelola (langkah 7)
            $table->timestamp('diajukan_at')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();

            // Hasil akhir
            $table->unsignedSmallInteger('total_sks_diakui')->nullable()->comment('cache dari pengajuan_mk yang diakui');
            $table->string('nim', 20)->nullable()->unique()->comment('diisi setelah ditetapkan & registrasi kuliah');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['calon_mahasiswa_id', 'periode_id', 'program_studi_id'], 'pendaftaran_unik_per_periode_prodi');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
