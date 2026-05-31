<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->create([
            'slug' => 'novel',
            'name' => 'Novel',
            'color' => 'bg-red-200'
        ]);

        Category::factory()->create([
            'slug' => 'komik',
            'name' => 'Komik',
            'color' => 'bg-green-200'
        ]);

        Category::factory()->create([
            'slug' => 'cerpen',
            'name' => 'Cerpen',
            'color' => 'bg-blue-200'
        ]);

        Category::factory()->create([
            'slug' => 'biografi',
            'name' => 'Biografi',
            'color' => 'bg-yellow-200'
        ]);

        Category::factory()->create([
            'slug' => 'sejarah',
            'name' => 'Sejarah',
            'color' => 'bg-purple-200'
        ]);

        Category::factory()->create([
            'slug' => 'pendidikan',
            'name' => 'Pendidikan',
            'color' => 'bg-indigo-200'
        ]);

        Category::factory()->create([
            'slug' => 'teknologi',
            'name' => 'Teknologi',
            'color' => 'bg-cyan-200'
        ]);

        Category::factory()->create([
            'slug' => 'agama',
            'name' => 'Agama',
            'color' => 'bg-emerald-200'
        ]);

        Category::factory()->create([
            'slug' => 'psikologi',
            'name' => 'Psikologi',
            'color' => 'bg-pink-200'
        ]);

        Category::factory()->create([
            'slug' => 'bisnis',
            'name' => 'Bisnis',
            'color' => 'bg-orange-200'
        ]);
    }
}
