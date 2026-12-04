<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar MK sebuah prodi bisa berubah tiap kurikulum. Pendaftaran
 * mengunci kurikulum yang dipakai agar pengajuan MK lama tidak rusak.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studi')->cascadeOnDelete();
            $table->string('nama', 100)->comment('mis. Kurikulum MBKM 2023');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedSmallInteger('total_sks')->nullable();
            $table->boolean('is_aktif')->default(false);
            $table->timestamps();

            $table->unique(['program_studi_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum');
    }
};
