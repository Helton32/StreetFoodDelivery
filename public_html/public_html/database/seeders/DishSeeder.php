<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Category;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $categories = Category::all(); // Récupère toutes les catégories existantes

        foreach (range(1, 50) as $index) {
            Dish::create([
                'name' => $faker->words(3, true),
                'description' => $faker->sentence(),
                'price' => $faker->randomFloat(2, 5, 50),
                'image' => $faker->imageUrl(640, 480, 'food', true, 'Dish'),
                'category_id' => $categories->random()->id, // Assigne une catégorie aléatoire
            ]);
        }
    }
}
