<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Log mentah setiap HTTP notification (webhook) dari Midtrans.
 * Gunanya: audit, debugging, dan idempotensi (notifikasi yang sama bisa
 * dikirim berkali-kali). signature_valid = hasil cek
 * sha512(order_id + status_code + gross_amount + server_key).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('midtrans_notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_pembayaran_id')->nullable()->constrained('transaksi_pembayaran')->nullOnDelete();
            $table->string('order_id', 50)->index();
            $table->string('transaction_status', 20)->nullable();
            $table->string('status_code', 5)->nullable();
            $table->string('gross_amount', 30)->nullable()->comment('disimpan apa adanya, mis. "350000.00"');
            $table->string('signature_key', 255)->nullable();
            $table->boolean('signature_valid')->default(false);
            $table->json('payload');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('diproses_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('midtrans_notifikasi');
    }
};
