<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pmb_payment_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('pmb_payments')->cascadeOnDelete();
            $table->string('nomor_kwitansi', 64)->unique();
            $table->decimal('nominal_bayar', 15, 2);
            $table->string('metode_pembayaran', 30)->default('transfer');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->string('file_bukti_bayar')->nullable();
            $table->string('catatan')->nullable();
            $table->enum('status', ['pending', 'menunggu_verifikasi', 'lunas', 'ditolak'])->default('menunggu_verifikasi');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pmb_payment_installments');
    }
};
