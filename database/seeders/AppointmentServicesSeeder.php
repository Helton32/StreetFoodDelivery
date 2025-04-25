<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use App\Models\ServiceSubcategory;
use App\Models\AppointmentService;
use Illuminate\Database\Seeder;

class AppointmentServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Catégorie 1: Épilation Laser
        $cat1 = ServiceCategory::create([
            'name' => 'Épilation Laser Diode',
            'description' => 'Épilation durable avec notre laser de dernière génération',
            'display_order' => 1,
        ]);

        // Sous-catégories pour Épilation Laser
        $subcat1_1 = ServiceSubcategory::create([
            'category_id' => $cat1->id,
            'name' => 'Visage',
            'display_order' => 1,
        ]);

        $subcat1_2 = ServiceSubcategory::create([
            'category_id' => $cat1->id,
            'name' => 'Corps',
            'display_order' => 2,
        ]);

        // Services pour sous-catégorie "Visage"
        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_1->id,
            'name' => 'Lèvre supérieure',
            'duration' => '15min',
            'price' => 25.00,
            'display_order' => 1,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_1->id,
            'name' => 'Menton',
            'duration' => '15min',
            'price' => 25.00,
            'display_order' => 2,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_1->id,
            'name' => 'Joues',
            'duration' => '15min',
            'price' => 25.00,
            'display_order' => 3,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_1->id,
            'name' => 'Visage entier',
            'duration' => '30min',
            'price' => 60.00,
            'display_order' => 4,
        ]);

        // Services pour sous-catégorie "Corps"
        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_2->id,
            'name' => 'Jambes entières',
            'duration' => '45min',
            'price' => 120.00,
            'display_order' => 1,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_2->id,
            'name' => 'Demi jambes',
            'duration' => '30min',
            'price' => 80.00,
            'display_order' => 2,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_2->id,
            'name' => 'Aisselles',
            'duration' => '15min',
            'price' => 40.00,
            'display_order' => 3,
        ]);

        AppointmentService::create([
            'category_id' => $cat1->id,
            'subcategory_id' => $subcat1_2->id,
            'name' => 'Maillot simple',
            'duration' => '15min',
            'price' => 50.00,
            'display_order' => 4,
        ]);

        // Catégorie 2: Soins du Visage
        $cat2 = ServiceCategory::create([
            'name' => 'Soins du Visage',
            'description' => 'Nos soins pour sublimer votre peau',
            'display_order' => 2,
        ]);

        // Services directement dans la catégorie (sans sous-catégorie)
        AppointmentService::create([
            'category_id' => $cat2->id,
            'name' => 'Soin Hydratant',
            'description' => 'Soin hydratant et apaisant pour tous types de peau',
            'duration' => '45min',
            'price' => 65.00,
            'display_order' => 1,
        ]);

        AppointmentService::create([
            'category_id' => $cat2->id,
            'name' => 'Soin Anti-âge',
            'description' => 'Soin raffermissant et anti-rides',
            'duration' => '60min',
            'price' => 85.00,
            'display_order' => 2,
        ]);

        AppointmentService::create([
            'category_id' => $cat2->id,
            'name' => 'Soin Purifiant',
            'description' => 'Soin nettoyant pour peaux grasses',
            'duration' => '50min',
            'price' => 70.00,
            'display_order' => 3,
        ]);

        // Catégorie 3: Manucure et Pédicure
        $cat3 = ServiceCategory::create([
            'name' => 'Manucure et Pédicure',
            'description' => 'Soins des mains et des pieds',
            'display_order' => 3,
        ]);

        // Sous-catégories pour Manucure et Pédicure
        $subcat3_1 = ServiceSubcategory::create([
            'category_id' => $cat3->id,
            'name' => 'Manucure',
            'display_order' => 1,
        ]);

        $subcat3_2 = ServiceSubcategory::create([
            'category_id' => $cat3->id,
            'name' => 'Pédicure',
            'display_order' => 2,
        ]);

        // Services pour "Manucure"
        AppointmentService::create([
            'category_id' => $cat3->id,
            'subcategory_id' => $subcat3_1->id,
            'name' => 'Manucure simple',
            'duration' => '30min',
            'price' => 35.00,
            'display_order' => 1,
        ]);

        AppointmentService::create([
            'category_id' => $cat3->id,
            'subcategory_id' => $subcat3_1->id,
            'name' => 'Pose vernis semi-permanent',
            'duration' => '45min',
            'price' => 40.00,
            'display_order' => 2,
        ]);

        // Services pour "Pédicure"
        AppointmentService::create([
            'category_id' => $cat3->id,
            'subcategory_id' => $subcat3_2->id,
            'name' => 'Pédicure simple',
            'duration' => '40min',
            'price' => 45.00,
            'display_order' => 1,
        ]);

        AppointmentService::create([
            'category_id' => $cat3->id,
            'subcategory_id' => $subcat3_2->id,
            'name' => 'Pédicure médicale',
            'duration' => '60min',
            'price' => 60.00,
            'display_order' => 2,
        ]);
    }
}
