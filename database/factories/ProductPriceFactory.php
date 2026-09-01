<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductPriceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => fake()->randomFloat(2, 150000, 500000),
            'sale_price' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
