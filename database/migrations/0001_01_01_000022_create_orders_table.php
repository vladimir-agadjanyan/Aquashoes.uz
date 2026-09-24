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

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('order_number')
                ->unique();

            $table->string('status')
                ->default('pending');

            $table->string('customer_name');

            $table->string('customer_phone');

            $table->string('customer_email')
                ->nullable();

            $table->string('delivery_method');

            $table->text('delivery_address')
                ->nullable();

            $table->string('payment_method');

            $table->string('payment_status')
                ->default('pending');

            $table->decimal('subtotal', 12, 2);

            $table->decimal('delivery_price', 12, 2)
                ->default(0);

            $table->decimal('total', 12, 2);

            $table->text('comment')
                ->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
