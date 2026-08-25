<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductSize;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'product_color_id' => ProductColor::factory(),
            'product_size_id' => ProductSize::factory(),
            'sku' => 'AQ-' . fake()->unique()->numerify('#####'),
            'stock' => fake()->numberBetween(0, 100),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}