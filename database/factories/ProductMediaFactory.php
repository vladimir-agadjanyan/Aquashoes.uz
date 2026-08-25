<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'type' => 'image',
            'path' => 'products/demo/product-' . fake()->numberBetween(1, 8) . '.jpg',
            'sort_order' => 0,
            'is_main' => false,
        ];
    }
}