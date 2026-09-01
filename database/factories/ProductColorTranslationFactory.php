<?php

namespace Database\Factories;

use App\Models\ProductColor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductColorTranslationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_color_id' => ProductColor::factory(),
            'locale' => 'ru',
            'name' => fake()->colorName(),
        ];
    }
}
