<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Noticias', 'Proyectos', 'Nutrición'];

        foreach ($categories as $name) {
            Category::firstOrCreate([
                'name' => $name,
                'slug' => str()->slug($name),
            ]);
        }
    }
}
