<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryTranslationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'locale' => 'ru',
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }
}
