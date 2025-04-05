<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crée 10 utilisateurs fictifs
        User::factory(10)->create();

        // Crée un utilisateur spécifique pour les tests
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Appel des seeders supplémentaires
        $this->call([
            CategorySeeder::class,
            DishSeeder::class, // Appel de DishSeeder une seule fois
        ]);
    }
}
