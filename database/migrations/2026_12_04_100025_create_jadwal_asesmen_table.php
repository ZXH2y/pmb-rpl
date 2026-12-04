<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jadwal asesmen / asesmen lanjutan (pernyataan no.3 pada F02 & F03:
 * "sesuai waktu dan tempat/platform daring yang ditentukan").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_asesmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->enum('metode', ['verifikasi_portofolio', 'wawancara', 'tes_tertulis', 'demonstrasi', 'observasi']);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->string('tautan_daring')->nullable();
            $table->enum('status', ['terjadwal', 'selesai', 'batal'])->default('terjadwal');
            $table->text('catatan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_asesmen');
    }
};
