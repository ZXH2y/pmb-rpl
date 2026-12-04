<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Peran pengguna. Satu user bisa punya lebih dari satu peran
 * (mis. dosen yang menjadi Kaprodi sekaligus Asesor).
 * Seed: calon_mahasiswa, pengelola, tim_pmb, keuangan, kaprodi, asesor,
 *       kabiro_akademik, warek1, dekan, admin
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50)->unique()->comment('slug peran, mis. kaprodi');
            $table->string('label', 100)->comment('nama tampilan, mis. Ketua Program Studi');
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->primary(['user_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
    }
};
