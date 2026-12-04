<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Biodata Penilai 1 dan Penilai 2" (flowchart langkah 12).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_asesor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nidn', 20)->nullable()->unique();
            $table->string('nama_dengan_gelar', 150);
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->nullOnDelete();
            $table->string('jabatan_fungsional', 50)->nullable();
            $table->string('pangkat_golongan', 50)->nullable();
            $table->string('pendidikan_terakhir', 50)->nullable();
            $table->string('bidang_keahlian', 150)->nullable();
            $table->string('nomor_sertifikat_asesor', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_asesor');
    }
};
