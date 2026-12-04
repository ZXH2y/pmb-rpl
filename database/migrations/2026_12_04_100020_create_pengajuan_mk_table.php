<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * F02 Bagian 2: MK yang diajukan RPL (hanya baris "Ya" yang disimpan),
 * beserta keterangan Transfer sks / Perolehan sks.
 * Kolom nilai_akhir_* & status_rekognisi = keputusan akhir setelah
 * nilai Penilai 1 & Penilai 2 digabung (dasar Daftar Nilai Asesmen RPL).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_mk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->restrictOnDelete();
            $table->enum('jenis_rekognisi', ['transfer_sks', 'perolehan_sks']);
            $table->enum('status_rekognisi', ['diajukan', 'diakui', 'tidak_diakui'])->default('diajukan');
            $table->decimal('nilai_akhir_angka', 5, 2)->nullable();
            $table->string('nilai_akhir_huruf', 2)->nullable();
            $table->unsignedTinyInteger('sks_diakui')->nullable();
            $table->text('catatan_keputusan')->nullable();
            $table->foreignId('ditetapkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditetapkan_at')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'mata_kuliah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_mk');
    }
};
