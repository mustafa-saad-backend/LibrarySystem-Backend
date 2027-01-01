<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_ar' => 'تصنيف '.fake()->unique()->numberBetween(1,1000),
            'name-en' => 'Category '.fake()->unique()->numberBetween(1,1000),
            'description' => fake()->sentence(3),
        ];
    }
}
