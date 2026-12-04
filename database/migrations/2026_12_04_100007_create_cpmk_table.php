<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom 1 F03: "Kemampuan Akhir yang Diharapkan / CPMK".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cpmk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan');
            $table->text('deskripsi');
            $table->string('kode_cpl', 100)->nullable()->comment('mis. "P1, KU1, KK1, KK5"');
            $table->timestamps();

            $table->unique(['mata_kuliah_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cpmk');
    }
};
