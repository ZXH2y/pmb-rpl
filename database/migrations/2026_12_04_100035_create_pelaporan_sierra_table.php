<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 15: pengelola mengekspor data hasil RPL dalam format
 * pelaporan SIERRA. Satu baris = satu batch ekspor.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelaporan_sierra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_pendaftaran')->restrictOnDelete();
            $table->foreignId('program_studi_id')->nullable()->comment('NULL = semua prodi')->constrained('program_studi')->nullOnDelete();
            $table->unsignedInteger('jumlah_peserta')->default(0);
            $table->string('file_ekspor_path')->nullable();
            $table->enum('status', ['draft', 'terkirim'])->default('draft');
            $table->foreignId('dilaporkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dilaporkan_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelaporan_sierra');
    }
};
