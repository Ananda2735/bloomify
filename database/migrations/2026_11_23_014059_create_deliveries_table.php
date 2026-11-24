
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->unique()
                ->constrained()->cascadeOnDelete();

            $table->foreignId('courier_id')
                ->nullable()
                ->constrained('users')->nullOnDelete();

            $table->string('courier_name')->nullable();
            $table->string('courier_phone', 20)->nullable();

            $table->enum('status', [
                'waiting',
                'assigned',
                'picked_up',
                'on_delivery',
                'delivered',
                'failed'
            ])->default('waiting');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
