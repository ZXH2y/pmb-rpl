<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Khusus transfer sks: MK dari PT asal (sesuai transkrip) yang disetarakan
 * dengan satu MK tujuan. Dibuat tabel tersendiri karena satu MK tujuan bisa
 * disetarakan dari lebih dari satu MK asal. Dasar "Rekapitulasi Hasil Asesmen (Transfer)".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mk_asal_transfer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_mk_id')->constrained('pengajuan_mk')->cascadeOnDelete();
            $table->string('nama_institusi', 150);
            $table->string('kode_mk', 20)->nullable();
            $table->string('nama_mk', 150);
            $table->unsignedTinyInteger('sks');
            $table->string('nilai_huruf', 2);
            $table->decimal('nilai_angka', 5, 2)->nullable();
            $table->foreignId('dokumen_pendaftaran_id')->nullable()->comment('transkrip yang menjadi bukti')->constrained('dokumen_pendaftaran')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mk_asal_transfer');
    }
};
