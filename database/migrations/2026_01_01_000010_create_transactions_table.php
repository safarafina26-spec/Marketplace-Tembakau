<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 40)->unique();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('agreed_price', 15, 2);
            $table->decimal('quantity', 12, 2);
            $table->decimal('total_amount', 16, 2);
            $table->enum('payment_method', ['tunai', 'transfer_langsung', 'tempo_kesepakatan'])->default('tunai');
            $table->enum('payment_status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'dibatalkan'])->default('belum_bayar')->index();
            $table->string('payment_proof_path', 255)->nullable();
            $table->string('completion_proof_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
