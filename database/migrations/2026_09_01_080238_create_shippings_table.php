<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();
            $table->string('shipping_method');
            $table->string('shipping_status')
                ->default('pending');
            $table->decimal(
                'shipping_cost',
                12,
                2
            )->default(0);
            $table->string('tracking_number')
                ->nullable();
            $table->string('carrier')
                ->nullable();
            $table->timestamp('shipped_at')
                ->nullable();
            $table->timestamp('delivered_at')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};
