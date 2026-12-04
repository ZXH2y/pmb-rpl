<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Konversi nilai angka -> huruf untuk Daftar Nilai Asesmen RPL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skala_nilai', function (Blueprint $table) {
            $table->id();
            $table->string('huruf', 2)->unique();
            $table->decimal('nilai_min', 5, 2);
            $table->decimal('nilai_max', 5, 2);
            $table->decimal('bobot', 3, 2)->comment('mis. A = 4.00');
            $table->boolean('lulus')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skala_nilai');
    }
};
