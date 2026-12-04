<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * F02 Bagian 1a "Data Pribadi" + data pribadi pada F03 & Daftar Riwayat Hidup.
 * Satu user (role calon_mahasiswa) = satu profil.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calon_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('nama_lengkap', 150);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('status_perkawinan', ['lajang', 'menikah', 'pernah_menikah']);
            $table->string('kebangsaan', 50)->default('Indonesia');
            $table->text('alamat');
            $table->string('kode_pos', 10)->nullable();
            $table->string('telp_rumah', 20)->nullable();
            $table->string('telp_kantor', 20)->nullable();
            $table->string('no_hp', 20);
            $table->string('pas_foto_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_mahasiswa');
    }
};
