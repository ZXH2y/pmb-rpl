<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 2 (konsultasi dengan pengelola) dan langkah 5
 * (arahan pemilihan prodi). Konsultasi bisa terjadi sebelum calon punya akun,
 * jadi user_id nullable dan identitas disimpan di nama_pemohon/kontak.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pemohon', 150);
            $table->string('kontak', 100)->comment('no HP / email');
            $table->enum('kanal', ['sistem', 'langsung', 'whatsapp', 'telepon', 'email'])->default('sistem');
            $table->text('pertanyaan');
            $table->text('tanggapan')->nullable();
            $table->foreignId('rekomendasi_prodi_id')->nullable()->constrained('program_studi')->nullOnDelete();
            $table->foreignId('pengelola_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditanggapi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
