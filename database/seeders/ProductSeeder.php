<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Palette de cils gourmande',
                'price' => 20.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/palette-cils.jpg'
            ],
            [
                'name' => 'Remover crème',
                'price' => 15.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/remover-creme.jpg'
            ],
            [
                'name' => 'Colle gourmande',
                'price' => null,
                'in_stock' => false,
                'image_url' => 'https://example.com/image_urls/colle-gourmande.jpg'
            ],
            [
                'name' => 'TROUSSE DE TOILETTE',
                'price' => 9.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/trousse.jpg'
            ],
            [
                'name' => 'SERUM CILS',
                'price' => 20.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/serum-cils.jpg'
            ],
            [
                'name' => 'KIT BROWLIFT LASHLIFT',
                'price' => 35.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/kit-browlift.jpg'
            ],
            [
                'name' => 'BROW SOAP',
                'price' => 5.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/brow-soap.jpg'
            ],
            [
                'name' => 'SHAMPOING ENTRETIEN CILS',
                'price' => 12.00,
                'in_stock' => true,
                'image_url' => 'https://example.com/image_urls/shampooing-cils.jpg'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
