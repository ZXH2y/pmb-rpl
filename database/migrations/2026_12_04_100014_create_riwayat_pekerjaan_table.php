<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat pekerjaan (DRH) + "data pekerjaan saat ini" (F02 Bagian 1).
 * tanggal_selesai NULL = masih bekerja di sana.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_mahasiswa_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->string('nama_instansi', 150);
            $table->string('jabatan', 100);
            $table->string('alamat_instansi')->nullable();
            $table->string('telp_instansi', 20)->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->text('uraian_tugas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pekerjaan');
    }
};
