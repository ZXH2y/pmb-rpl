<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bagian DRH (Form 7/F07) selain pendidikan & pekerjaan:
 * pelatihan profesional, seminar/lokakarya, penghargaan, organisasi profesi.
 * Strukturnya mirip, jadi digabung dalam satu tabel dengan kolom `jenis`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_mahasiswa_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->enum('jenis', ['pelatihan', 'seminar', 'penghargaan', 'organisasi']);
            $table->string('nama_kegiatan', 200);
            $table->string('penyelenggara', 150)->nullable();
            $table->string('peran', 100)->nullable()->comment('peserta/pemateri/ketua/anggota');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->unsignedSmallInteger('durasi_jam')->nullable();
            $table->string('nomor_sertifikat', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_aktivitas');
    }
};
