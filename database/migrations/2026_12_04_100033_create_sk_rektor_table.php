<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 14: SK Rektor penetapan hasil RPL; lampirannya
 * disusun oleh Tim Penilai dari hasil pleno.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sk_rektor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_pendaftaran')->restrictOnDelete();
            $table->string('nomor_sk', 100)->unique();
            $table->date('tanggal_sk');
            $table->string('tentang');
            $table->string('file_sk_path')->nullable();
            $table->string('file_lampiran_path')->nullable();
            $table->foreignId('lampiran_dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sk_rektor');
    }
};
