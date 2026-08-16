<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('product_color_id')
                ->constrained('product_colors')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('product_size_id')
                ->constrained('product_sizes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('sku')->unique();
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique([
                'product_id',
                'product_color_id',
                'product_size_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
