<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productName = fake()->sentence(rand(5, 10));
        return [
            'slug' => Str::slug($productName),
            'nama_produk' => $productName,
            'author_id' => User::factory(),
            'category_id' => Category::factory(),
            'deskripsi' => fake()->text(),
            'harga' => fake()->randomNumber(5, true)
        ];
    }
}
