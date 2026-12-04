<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Satu baris = satu percobaan bayar di Midtrans Snap.
 * Dipisah dari `tagihan` karena order_id Midtrans harus unik per transaksi:
 * jika Snap kedaluwarsa / dibatalkan lalu pemohon bayar ulang, dibuat
 * order_id baru untuk tagihan yang sama.
 *
 * transaction_status (nilai dari Midtrans): pending, capture, settlement,
 * deny, cancel, expire, failure, refund, partial_refund, authorize.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan')->restrictOnDelete();
            $table->string('order_id', 50)->unique()->comment('dikirim ke Midtrans; maks 50 karakter');
            $table->unsignedBigInteger('gross_amount');

            // Respons Snap
            $table->string('snap_token', 100)->nullable();
            $table->string('snap_redirect_url')->nullable();

            // Data dari notifikasi / Status API Midtrans
            $table->string('midtrans_transaction_id', 64)->nullable()->unique();
            $table->string('payment_type', 30)->nullable()->comment('bank_transfer, echannel, qris, gopay, cstore, credit_card, ...');
            $table->string('bank', 20)->nullable();
            $table->string('va_number', 50)->nullable();
            $table->string('bill_key', 50)->nullable()->comment('Mandiri Bill');
            $table->string('biller_code', 20)->nullable()->comment('Mandiri Bill');
            $table->string('payment_code', 50)->nullable()->comment('Indomaret/Alfamart');
            $table->string('transaction_status', 20)->default('pending');
            $table->string('fraud_status', 20)->nullable();
            $table->string('status_code', 5)->nullable();
            $table->string('status_message')->nullable();
            $table->dateTime('transaction_time')->nullable();
            $table->dateTime('settlement_time')->nullable();
            $table->dateTime('expiry_time')->nullable();
            $table->json('respons_terakhir')->nullable();
            $table->timestamps();

            $table->index('transaction_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pembayaran');
    }
};
