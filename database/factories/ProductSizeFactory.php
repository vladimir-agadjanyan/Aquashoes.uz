<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductSizeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => (string) fake()->numberBetween(36, 45),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
