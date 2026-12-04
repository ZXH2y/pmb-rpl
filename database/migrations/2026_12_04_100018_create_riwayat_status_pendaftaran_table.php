<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jejak audit setiap perubahan status pendaftaran (siapa, kapan, catatan).
 * Dipakai untuk timeline di dashboard pemohon.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->string('status_lama', 30)->nullable();
            $table->string('status_baru', 30);
            $table->foreignId('diubah_oleh')->nullable()->comment('NULL = oleh sistem, mis. webhook Midtrans')->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pendaftaran');
    }
};
