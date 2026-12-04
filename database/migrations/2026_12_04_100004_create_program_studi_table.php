<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fakultas_id')->constrained('fakultas')->restrictOnDelete();
            $table->string('kode', 10)->unique();
            $table->string('kode_pddikti', 10)->nullable()->comment('dipakai saat pelaporan SIERRA');
            $table->string('nama', 150);
            $table->enum('jenjang', ['D3', 'D4', 'S1', 'S2', 'S3']);
            $table->foreignId('kaprodi_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('menerima_rpl')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_studi');
    }
};
