<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * F02 Bagian 1b "Data Pendidikan" + riwayat pendidikan pada DRH.
 * "Pendidikan terakhir" = baris dengan tahun_lulus terbaru (tidak disimpan
 * dobel di calon_mahasiswa agar tetap ternormalisasi).
 * status 'tidak_tamat' mengakomodasi syarat "pernah kuliah tetapi tidak tamat" (F01 IV).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_mahasiswa_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->enum('jenjang', ['SMA', 'SMK', 'MA', 'MAK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3']);
            $table->string('nama_institusi', 150);
            $table->string('program_studi', 150)->nullable()->comment('boleh kosong untuk SMA/sederajat');
            $table->unsignedSmallInteger('tahun_masuk')->nullable();
            $table->unsignedSmallInteger('tahun_lulus')->nullable();
            $table->enum('status', ['lulus', 'tidak_tamat'])->default('lulus');
            $table->decimal('ipk', 3, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pendidikan');
    }
};
