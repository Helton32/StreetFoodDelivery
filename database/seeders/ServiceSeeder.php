<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les catégories
        $beautyCategory = Category::firstOrCreate(['name' => 'Beauté et esthétique']);
        $nailsCategory = Category::firstOrCreate(['name' => 'Onglerie']);
        $lashCategory = Category::firstOrCreate(['name' => 'Extensions de cils']);
        $trainingCategory = Category::firstOrCreate(['name' => 'Formations']);

        // Services de beauté
        Service::create([
            'name' => 'Extension de cils - Volume Russe',
            'description' => 'Extension de cils avec technique Volume Russe pour un effet volume impressionnant. Un résultat glamour et dense pour sublimer votre regard.',
            'price' => 79.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_8c88b0cf4ee1948e4f7551d2084dd983_491.jpg',
            'category_id' => $lashCategory->id,
            'duration' => 90,
            'is_formation' => false,
            'benefits' => "Effet volume glamour\nCils légers et confortables\nRésultat sur-mesure\nPose réalisée par une professionnelle",
        ]);

        Service::create([
            'name' => 'Extension de cils - Cil à cil',
            'description' => 'Extension de cils classique cil à cil pour un résultat naturel. Chaque cil est posé minutieusement un à un sur vos cils naturels.',
            'price' => 59.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_6d364b68a4b04f20b103fb6cfc448cfe~mv2.jpg',
            'category_id' => $lashCategory->id,
            'duration' => 60,
            'is_formation' => false,
            'benefits' => "Résultat naturel\nLéger et confortable\nAdapté à vos cils naturels\nPose professionnelle",
        ]);

        Service::create([
            'name' => 'Rehaussement de cils + teinture',
            'description' => 'Le rehaussement de cils est une technique qui permet de courber vos cils naturels. La teinture apporte une intensité supplémentaire pour un regard de biche sans mascara.',
            'price' => 49.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_e8fccb85401434f02da45721d16c19d3_491.jpg',
            'category_id' => $beautyCategory->id,
            'duration' => 45,
            'is_formation' => false,
            'benefits' => "Cils recourbés et intensifiés\nSans extension\nEffet mascara sans maquillage\nRésultat durable jusqu'à 6 semaines",
        ]);

        Service::create([
            'name' => 'Pose d\'ongles en gel',
            'description' => 'Pose complète d\'ongles en gel avec modelage sur mesure. Finition parfaite avec vernis semi-permanent et design simple inclus.',
            'price' => 54.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_d8a1fa6928f75ae0c115bf993efcf43b_491.jpg',
            'category_id' => $nailsCategory->id,
            'duration' => 75,
            'is_formation' => false,
            'benefits' => "Ongles renforcés et allongés\nFinition brillante longue durée\nDesign simple inclus\nMatériaux de qualité professionnelle",
        ]);

        Service::create([
            'name' => 'Microblading des sourcils',
            'description' => 'Le microblading est une technique semi-permanente qui permet de redessiner les sourcils poil par poil pour un résultat naturel. Première séance avec la retouche à 1 mois incluse.',
            'price' => 149.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_d3eb65d745bb29d40ab804bde3eb4fff_491.jpg',
            'category_id' => $beautyCategory->id,
            'duration' => 120,
            'is_formation' => false,
            'benefits' => "Résultat naturel poil à poil\nRetouche à 1 mois incluse\nPigmentation semi-permanente\nAdapté à votre morphologie",
        ]);

        Service::create([
            'name' => 'Blanchiment dentaire cosmétique',
            'description' => 'Traitement de blanchiment dentaire cosmétique sans peroxyde. Résultat visible dès la première séance pour un sourire éclatant.',
            'price' => 79.99,
            'image' => 'https://static.wixstatic.com/media/a14b70_d0d8386d1fbe12c92da7ec75ecba24b1_491.jpg',
            'category_id' => $beautyCategory->id,
            'duration' => 60,
            'is_formation' => false,
            'benefits' => "Résultat immédiat\nTraitement sans peroxyde\nProcédé sûr et confortable\nProtection de l'émail",
        ]);

        // Formations
        Service::create([
            'name' => 'Formation Extension de cils - Volume Russe',
            'description' => 'Formation complète à la technique d\'extension de cils Volume Russe. Vous apprendrez à créer vos propres bouquets et à réaliser une pose complète pour un effet volume glamour. Formation certifiée avec kit de démarrage inclus.',
            'price' => 999.00,
            'image' => 'https://static.wixstatic.com/media/a14b70_8c88b0cf4ee1948e4f7551d2084dd983_491.jpg',
            'category_id' => $trainingCategory->id,
            'duration' => 21, // en heures (3 jours)
            'is_formation' => true,
            'benefits' => "Création de bouquets\nTechnique de pose complète\nConnaissance des produits\nCertification professionnelle\nKit de démarrage inclus\nSuivi post-formation",
            'level' => 'Intermédiaire',
            'prerequisites' => 'Une première expérience en extension de cils est recommandée mais pas obligatoire.'
        ]);

        Service::create([
            'name' => 'Formation Extension de cils - Cil à cil',
            'description' => 'Formation initiale à la technique d\'extension de cils cil à cil. Apprenez les bases et la technique pour poser des extensions une à une. Formation certifiée avec kit de démarrage inclus.',
            'price' => 799.00,
            'image' => 'https://static.wixstatic.com/media/a14b70_6d364b68a4b04f20b103fb6cfc448cfe~mv2.jpg',
            'category_id' => $trainingCategory->id,
            'duration' => 14, // en heures (2 jours)
            'is_formation' => true,
            'benefits' => "Technique de pose cil à cil\nSécurité et hygiène\nDécouverte des produits\nCertification professionnelle\nKit de démarrage inclus\nSuivi post-formation",
            'level' => 'Débutant',
            'prerequisites' => 'Aucun prérequis nécessaire.'
        ]);

        Service::create([
            'name' => 'Formation Microblading',
            'description' => 'Formation complète à la technique du microblading des sourcils. Vous apprendrez à dessiner les sourcils poil par poil pour un résultat naturel. Formation certifiée avec kit de démarrage inclus.',
            'price' => 1299.00,
            'image' => 'https://static.wixstatic.com/media/a14b70_d3eb65d745bb29d40ab804bde3eb4fff_491.jpg',
            'category_id' => $trainingCategory->id,
            'duration' => 35, // en heures (5 jours)
            'is_formation' => true,
            'benefits' => "Technique de microblading\nColorimétrie\nDessin de sourcils\nHygiène et règlementation\nCertification professionnelle\nKit complet inclus\nSuivi post-formation",
            'level' => 'Tous niveaux',
            'prerequisites' => 'Cette formation est accessible à tous, aucun prérequis nécessaire. Une sensibilité artistique est un plus.'
        ]);

        Service::create([
            'name' => 'Formation Pose d\'ongles en gel',
            'description' => 'Formation complète aux techniques de pose d\'ongles en gel. Vous apprendrez les bases de la prothésie ongulaire, le modelage et la finition. Formation certifiée avec kit de démarrage inclus.',
            'price' => 899.00,
            'image' => 'https://static.wixstatic.com/media/a14b70_d8a1fa6928f75ae0c115bf993efcf43b_491.jpg',
            'category_id' => $trainingCategory->id,
            'duration' => 28, // en heures (4 jours)
            'is_formation' => true,
            'benefits' => "Prothésie ongulaire\nModelage et sculpture\nTechniques de décoration\nCertification professionnelle\nKit de démarrage inclus\nSuivi post-formation",
            'level' => 'Débutant',
            'prerequisites' => 'Aucun prérequis nécessaire.'
        ]);

        Service::create([
            'name' => 'Formation Pack Regard Complet',
            'description' => 'Formation complète regroupant les techniques de rehaussement de cils, browlift (rehaussement de sourcils) et teinture. Formation certifiée avec kit de démarrage inclus.',
            'price' => 699.00,
            'image' => 'https://static.wixstatic.com/media/a14b70_e8fccb85401434f02da45721d16c19d3_491.jpg',
            'category_id' => $trainingCategory->id,
            'duration' => 14, // en heures (2 jours)
            'is_formation' => true,
            'benefits' => "Rehaussement de cils\nRehaussement de sourcils\nTeinture cils et sourcils\nCertification professionnelle\nKit de démarrage inclus\nSuivi post-formation",
            'level' => 'Débutant',
            'prerequisites' => 'Aucun prérequis nécessaire.'
        ]);
    }
}
