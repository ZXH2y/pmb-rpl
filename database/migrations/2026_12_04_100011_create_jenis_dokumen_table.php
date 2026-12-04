<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Master jenis dokumen:
 * - persyaratan      : ijazah SMA, ijazah S1, transkrip (flowchart langkah 4)
 * - bukti_portofolio : 15 jenis bukti pada F03 (riwayat pekerjaan, sertifikat
 *                      kompetensi, logbook, surat keterangan atasan, dst.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 150);
            $table->enum('kategori', ['persyaratan', 'bukti_portofolio']);
            $table->enum('berlaku_jalur', ['semua', 'transfer_kredit', 'perolehan_kredit'])->default('semua');
            $table->enum('jenjang_tujuan', ['S1', 'S2'])->nullable()->comment('NULL = semua jenjang');
            $table->boolean('wajib')->default(false);
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_dokumen');
    }
};
