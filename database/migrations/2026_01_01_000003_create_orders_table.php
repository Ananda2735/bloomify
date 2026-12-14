<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('shipping_address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('distance_km', 8, 2)->default(0);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('saldo_used', 15, 2)->default(0);
            $table->integer('koin_used')->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->enum('payment_method', ['COD', 'Transfer Bank', 'E-Wallet']);
            $table->enum('payment_status', ['belum_dibayar', 'lunas'])->default('belum_dibayar');
            $table->enum('status', [
                'Menunggu Pembayaran',
                'Menunggu Konfirmasi',
                'Diproses',
                'Dipacking',
                'Diantar',
                'Dalam Perjalanan',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu Konfirmasi');
            $table->string('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
