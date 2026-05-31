<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $categoryName = fake()->sentence(rand(5, 10), false);
        return [
            'slug' => Str::slug($categoryName),
            'name' => $categoryName,
            'color' => fake()->text(),
        ];
    }
}
