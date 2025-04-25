<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DishSeeder extends Seeder
{
    public function run()
    {
        // Vider d'abord toutes les données existantes
        // Ne pas utiliser truncate à cause des contraintes de clés étrangères
        Dish::query()->delete();
        
        // S'assurer que le dossier existe
        $publicImagesPath = public_path('images/dishes');
        $storageImagesPath = storage_path('app/public/images/dishes');
        
        if (!File::exists($publicImagesPath)) {
            File::makeDirectory($publicImagesPath, 0755, true);
        }
        
        if (!File::exists($storageImagesPath)) {
            File::makeDirectory($storageImagesPath, 0755, true);
        }

        // Récupérer les catégories
        $entreesCategory = Category::where('name', 'Entrées')->first();
        $platsCategory = Category::where('name', 'Plats principaux')->first();
        $dessertsCategory = Category::where('name', 'Desserts')->first();
        $boissonsCategory = Category::where('name', 'Boissons')->first();
        
        // 1. Entrées
        $entrees = [
            [
                'name' => 'Samoussas au poulet',
                'description' => 'Délicieux samoussas maison au poulet épicé et légumes',
                'price' => 6.50,
                'image' => 'entree-samossas.jpg',
            ],
            [
                'name' => 'Nems aux légumes',
                'description' => 'Rouleaux de printemps frits aux légumes frais',
                'price' => 5.50,
                'image' => 'entree-nems.jpg',
            ],
            [
                'name' => 'Falafels',
                'description' => 'Boulettes de pois chiches aux épices du Moyen-Orient',
                'price' => 4.50,
                'image' => 'entree-falafels.jpg',
            ],
            [
                'name' => 'Bruschetta tomate basilic',
                'description' => 'Tranches de pain grillé garnies de tomates fraîches et basilic',
                'price' => 5.00,
                'image' => 'entree-bruschetta.jpg',
            ],
        ];
        
        // 2. Plats principaux
        $plats = [
            [
                'name' => 'Tacos al Pastor',
                'description' => 'Authentiques tacos mexicains au porc mariné, ananas et coriandre',
                'price' => 12.50,
                'image' => 'plat-tacos.jpg',
            ],
            [
                'name' => 'Burger Gourmet',
                'description' => 'Burger artisanal avec steak haché frais, cheddar affiné et sauce maison',
                'price' => 14.90,
                'image' => 'plat-burger.jpg',
            ],
            [
                'name' => 'Pad Thaï au poulet',
                'description' => 'Nouilles de riz sautées au poulet, cacahuètes et sauce tamarin',
                'price' => 13.50,
                'image' => 'plat-padthai.jpg',
            ],
            [
                'name' => 'Poke Bowl Saumon',
                'description' => 'Bol de riz avec saumon frais, avocat, mangue et sauce soja',
                'price' => 15.90,
                'image' => 'plat-pokebowl.jpg',
            ],
            [
                'name' => 'Gyros Grec',
                'description' => 'Sandwich grec à la viande grillée, sauce tzatziki et légumes frais',
                'price' => 11.50,
                'image' => 'plat-gyros.jpg',
            ],
            [
                'name' => 'Falafel Wrap',
                'description' => 'Wrap aux falafels, houmous, légumes frais et sauce tahini',
                'price' => 10.90,
                'image' => 'plat-falafelwrap.jpg',
            ],
        ];
        
        // 3. Desserts
        $desserts = [
            [
                'name' => 'Churros & Chocolat',
                'description' => 'Bâtonnets de pâte frits saupoudrés de sucre, servis avec sauce chocolat',
                'price' => 6.50,
                'image' => 'dessert-churros.jpg',
            ],
            [
                'name' => 'Cheesecake New-Yorkais',
                'description' => 'Gâteau au fromage crémeux sur une base de biscuit graham',
                'price' => 7.50,
                'image' => 'dessert-cheesecake.jpg',
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Dessert italien au mascarpone, café et cacao',
                'price' => 6.90,
                'image' => 'dessert-tiramisu.jpg',
            ],
            [
                'name' => 'Mochi Glacé',
                'description' => 'Petites boules de glace enrobées de pâte de riz japonaise',
                'price' => 8.50,
                'image' => 'dessert-mochi.jpg',
            ],
        ];
        
        // 4. Boissons
        $boissons = [
            [
                'name' => 'Bubble Tea Taro',
                'description' => 'Thé au lait parfumé au taro avec perles de tapioca',
                'price' => 5.90,
                'image' => 'boisson-bubbletea.jpg',
            ],
            [
                'name' => 'Limonade Maison',
                'description' => 'Citrons pressés, sucre de canne et eau pétillante',
                'price' => 4.50,
                'image' => 'boisson-limonade.jpg',
            ],
            [
                'name' => 'Smoothie Fruits Rouges',
                'description' => 'Mélange onctueux de fraises, framboises et myrtilles',
                'price' => 6.50,
                'image' => 'boisson-smoothie.jpg',
            ],
            [
                'name' => 'Café Vietnamien',
                'description' => 'Café filtre servi avec lait condensé sucré',
                'price' => 4.90,
                'image' => 'boisson-cafe-vietnamien.jpg',
            ],
        ];
        
        // 1. Créer des images exemple pour chaque plat - Style restaurant
        $createDemoImage = function($filename, $text, $category) use ($publicImagesPath, $storageImagesPath) {
            // Créer une image pour la démonstration
            $width = 600;
            $height = 400;
            
            // Créer une nouvelle image
            $image = imagecreatetruecolor($width, $height);
            
            // Créer des couleurs en fonction de la catégorie
            $colors = [
                'Entrées' => [183, 121, 31], // Ambre foncé
                'Plats principaux' => [169, 90, 27], // Marron-rouge
                'Desserts' => [193, 56, 87], // Rose-rouge
                'Boissons' => [107, 117, 38], // Olive
            ];
            
            $bgColor = $colors[$category] ?? [180, 83, 9]; // Couleur par défaut
            
            // Créer des couleurs
            $background = imagecolorallocate($image, $bgColor[0], $bgColor[1], $bgColor[2]);
            $textColor = imagecolorallocate($image, 255, 255, 255);
            $overlayColor = imagecolorallocate($image, 0, 0, 0);
            $borderColor = imagecolorallocate($image, 255, 255, 255);
            $accentColor = imagecolorallocate($image, 255, 215, 140);
            
            // Remplir l'arrière-plan
            imagefill($image, 0, 0, $background);
            
            // Ajouter un motif ou une texture
            for ($i = 0; $i < $width; $i += 10) {
                for ($j = 0; $j < $height; $j += 10) {
                    if (($i + $j) % 20 == 0) {
                        imagefilledrectangle($image, $i, $j, $i + 1, $j + 1, $accentColor);
                    }
                }
            }
            
            // Ajouter une bordure décorative
            imagerectangle($image, 10, 10, $width - 10, $height - 10, $borderColor);
            imagerectangle($image, 15, 15, $width - 15, $height - 15, $borderColor);
            
            // Ajouter une zone semi-transparente pour le texte
            $overlay = imagecreatetruecolor($width - 100, 100);
            imagefill($overlay, 0, 0, $overlayColor);
            imagecopymerge($image, $overlay, 50, ($height - 100) / 2, 0, 0, $width - 100, 100, 60);
            imagedestroy($overlay);
            
            // Écrire le nom du plat
            $font = 5; // Police intégrée 
            $textWidth = imagefontwidth($font) * strlen($text);
            $textHeight = imagefontheight($font);
            
            // Centrer le texte
            $x = ($width - $textWidth) / 2;
            $y = ($height - $textHeight) / 2;
            
            // Écrire le texte du plat
            imagestring($image, $font, $x, $y, $text, $textColor);
            
            // Ajouter une petite icône ou un dessin en fonction de la catégorie
            $icons = [
                'Entrées' => '★ ENTRÉE ★',
                'Plats principaux' => '★ PLAT ★',
                'Desserts' => '★ DESSERT ★',
                'Boissons' => '★ BOISSON ★',
            ];
            
            $categoryText = $icons[$category] ?? '★ SPÉCIALITÉ ★';
            $catTextWidth = imagefontwidth(3) * strlen($categoryText);
            imagestring($image, 3, ($width - $catTextWidth) / 2, $y + 20, $categoryText, $accentColor);
            
            // Sauvegarder l'image dans les deux emplacements
            imagejpeg($image, $publicImagesPath . '/' . $filename);
            imagejpeg($image, $storageImagesPath . '/' . $filename);
            
            // Libérer la mémoire
            imagedestroy($image);
            
            return $filename;
        };
        
        // Insertion des entrées
        foreach ($entrees as $entree) {
            $imagePath = $createDemoImage($entree['image'], $entree['name'], 'Entrées');
            
            Dish::create([
                'name' => $entree['name'],
                'description' => $entree['description'],
                'price' => $entree['price'],
                'image' => 'images/dishes/' . $imagePath,
                'category_id' => $entreesCategory->id,
            ]);
        }
        
        // Insertion des plats principaux
        foreach ($plats as $plat) {
            $imagePath = $createDemoImage($plat['image'], $plat['name'], 'Plats principaux');
            
            Dish::create([
                'name' => $plat['name'],
                'description' => $plat['description'],
                'price' => $plat['price'],
                'image' => 'images/dishes/' . $imagePath,
                'category_id' => $platsCategory->id,
            ]);
        }
        
        // Insertion des desserts
        foreach ($desserts as $dessert) {
            $imagePath = $createDemoImage($dessert['image'], $dessert['name'], 'Desserts');
            
            Dish::create([
                'name' => $dessert['name'],
                'description' => $dessert['description'],
                'price' => $dessert['price'],
                'image' => 'images/dishes/' . $imagePath,
                'category_id' => $dessertsCategory->id,
            ]);
        }
        
        // Insertion des boissons
        foreach ($boissons as $boisson) {
            $imagePath = $createDemoImage($boisson['image'], $boisson['name'], 'Boissons');
            
            Dish::create([
                'name' => $boisson['name'],
                'description' => $boisson['description'],
                'price' => $boisson['price'],
                'image' => 'images/dishes/' . $imagePath,
                'category_id' => $boissonsCategory->id,
            ]);
        }
    }
}
