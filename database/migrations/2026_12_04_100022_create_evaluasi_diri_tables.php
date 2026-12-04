<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * F03 Formulir Evaluasi Diri:
 *  - evaluasi_diri       : kolom 2 (Sangat baik / Baik / Tidak pernah) per CPMK
 *  - evaluasi_diri_bukti : kolom 4-5 (Nomor & Jenis dokumen) -> many-to-many,
 *                          karena satu bukti boleh mendukung banyak CPMK dan
 *                          satu CPMK boleh didukung banyak bukti.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_diri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_mk_id')->constrained('pengajuan_mk')->cascadeOnDelete();
            $table->foreignId('cpmk_id')->constrained('cpmk')->restrictOnDelete();
            $table->enum('profisiensi', ['sangat_baik', 'baik', 'tidak_pernah']);
            $table->timestamps();

            $table->unique(['pengajuan_mk_id', 'cpmk_id']);
        });

        Schema::create('evaluasi_diri_bukti', function (Blueprint $table) {
            $table->foreignId('evaluasi_diri_id')->constrained('evaluasi_diri')->cascadeOnDelete();
            $table->foreignId('dokumen_pendaftaran_id')->constrained('dokumen_pendaftaran')->cascadeOnDelete();
            $table->primary(['evaluasi_diri_id', 'dokumen_pendaftaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_diri_bukti');
        Schema::dropIfExists('evaluasi_diri');
    }
};
