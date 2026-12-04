<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tarif biaya pendaftaran & asesmen per periode (opsional per prodi).
 * program_studi_id NULL = tarif umum untuk semua prodi.
 * Catatan: MySQL menganggap NULL selalu berbeda, jadi duplikasi tarif umum
 * dicegah di validasi aplikasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_biaya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_pendaftaran')->cascadeOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->cascadeOnDelete();
            $table->enum('jenis', ['pendaftaran', 'asesmen']);
            $table->unsignedBigInteger('nominal')->comment('rupiah, tanpa desimal (gross_amount Midtrans IDR = integer)');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['periode_id', 'program_studi_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_biaya');
    }
};
