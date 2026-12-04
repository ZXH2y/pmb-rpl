<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Persetujuan / tanda tangan elektronik berjenjang (polymorphic).
 *  - BA Nilai Mahasiswa (dokumen_hasil) : Kaprodi (1) -> Kabiro Akademik (2) -> Warek I (3)
 *  - BA Pleno (pleno)                   : Dekan
 * `urutan` menjaga agar penanda tangan berikutnya baru bisa menyetujui
 * setelah penanda tangan sebelumnya selesai.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanda_tangan', function (Blueprint $table) {
            $table->id();
            $table->morphs('dokumen'); // dokumen_type, dokumen_id
            $table->foreignId('penanda_tangan_id')->constrained('users')->restrictOnDelete();
            $table->enum('jabatan', ['asesor', 'kaprodi', 'kabiro_akademik', 'warek1', 'dekan', 'rektor']);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamp('ditandatangani_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['dokumen_type', 'dokumen_id', 'penanda_tangan_id'], 'tanda_tangan_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanda_tangan');
    }
};
