<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel 1 pada F01 / Bagian 2 pada F02 / judul tiap halaman F03.
 * Diisi Kaprodi (flowchart langkah 1).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kurikulum_id')->constrained('kurikulum')->cascadeOnDelete();
            $table->string('kode', 20)->comment('mis. MWP 2825');
            $table->string('nama', 150);
            $table->unsignedTinyInteger('sks');
            $table->unsignedTinyInteger('semester')->nullable();
            $table->text('deskripsi')->nullable()->comment('paragraf deskripsi MK pada F03');
            $table->boolean('dapat_direkognisi')->default(true)->comment('kolom "RPL" bertanda v pada F01');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['kurikulum_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
    }
};
