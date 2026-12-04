<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flowchart langkah 8: satu tagihan gabungan per pendaftaran berisi
 * 2 item (biaya pendaftaran + biaya asesmen RPL).
 * - tagihan      : "invoice" milik sistem (status bisnis)
 * - tagihan_item : dikirim sebagai item_details ke Midtrans Snap
 * Tagihan dibuat saat pendaftaran lolos cek F01-F03 (status -> menunggu_pembayaran).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->restrictOnDelete();
            $table->string('nomor_tagihan', 30)->unique()->comment('mis. INV-RPL-2026-0001');
            $table->unsignedBigInteger('total')->comment('rupiah');
            $table->enum('status', [
                'belum_dibayar', 'menunggu_pembayaran', 'lunas',
                'kedaluwarsa', 'gagal', 'dibatalkan', 'dikembalikan',
            ])->default('belum_dibayar');
            $table->dateTime('jatuh_tempo')->nullable();
            $table->dateTime('dibayar_at')->nullable();
            $table->string('metode_pembayaran', 50)->nullable()->comment('disalin dari transaksi yang settlement');
            $table->foreignId('dikonfirmasi_keuangan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dikonfirmasi_keuangan_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('tagihan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $table->foreignId('tarif_biaya_id')->nullable()->constrained('tarif_biaya')->nullOnDelete();
            $table->enum('jenis', ['pendaftaran', 'asesmen']);
            $table->string('deskripsi', 50)->comment('maks 50 karakter: batas item_details.name Midtrans');
            $table->unsignedBigInteger('harga');
            $table->unsignedSmallInteger('qty')->default(1);
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_item');
        Schema::dropIfExists('tagihan');
    }
};
