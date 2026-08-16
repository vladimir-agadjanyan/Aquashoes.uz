<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_color_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_color_id')
                ->constrained('product_colors')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('locale', 5);
            $table->string('name');
            $table->timestamps();
            $table->unique([
                'product_color_id',
                'locale',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_color_translations');
    }
};
