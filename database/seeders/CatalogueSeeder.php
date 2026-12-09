<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            'bureau' => [
                'name' => 'Bureau',
                'description' => 'Éclairage et rangement pour le bureau.',
                'is_active' => true,
                'products' => [
                    [
                        'name' => 'Lampe de bureau',
                        'description' => 'Lampe orientable pour éclairer le plan de travail.',
                        'price' => '49.90',
                        'stock' => 14,
                        // https://unsplash.com/photos/fpeTDWHXXjE
                        'image' => 'https://images.unsplash.com/photo-1740204245792-374791da9bf0?w=640&h=480&fit=crop&auto=format&q=80',
                    ],
                    [
                        'name' => 'Pot à crayons',
                        'description' => 'Rangez stylos, feutres et ciseaux à portée de main.',
                        'price' => '8.50',
                        'stock' => 6,
                    ],
                    [
                        'name' => 'Tasse en céramique',
                        'description' => 'Tasse émaillée à anse pour les boissons chaudes.',
                        'price' => '16.00',
                        'stock' => 0,
                        // https://unsplash.com/photos/iTrcrFW8_kE
                        'image' => 'https://images.unsplash.com/photo-1628697414660-5f85c3b03d96?w=640&h=480&fit=crop&auto=format&q=80',
                    ],
                ],
            ],
            'electronique' => [
                'name' => 'Électronique',
                'description' => 'Périphériques et accessoires informatiques.',
                'is_active' => true,
                'products' => [
                    [
                        'name' => 'Clavier mécanique compact',
                        'description' => 'Clavier filaire au format compact avec touches interchangeables.',
                        'price' => '79.90',
                        'stock' => 8,
                        // https://unsplash.com/photos/pgK2Khi85dU
                        'image' => 'https://images.unsplash.com/photo-1684057770946-8c75c30e28e1?w=640&h=480&fit=crop&auto=format&q=80',
                    ],
                    [
                        'name' => 'Souris sans fil',
                        'description' => 'Souris compacte avec récepteur USB.',
                        'price' => '24.00',
                        'stock' => 11,
                    ],
                ],
            ],
            'papeterie' => [
                'name' => 'Papeterie',
                'description' => 'Carnets et instruments d’écriture au quotidien.',
                'is_active' => true,
                'products' => [
                    [
                        'name' => 'Carnet à spirale',
                        'description' => 'Carnet A5 à couverture noire et pages lignées.',
                        'price' => '12.50',
                        'stock' => 24,
                        // https://unsplash.com/photos/edWz3EYB3qQ
                        'image' => 'https://images.unsplash.com/photo-1584628805114-3e1d90e0bfed?w=640&h=480&fit=crop&auto=format&q=80',
                    ],
                    [
                        'name' => 'Stylo à encre noire',
                        'description' => 'Stylo à pointe fine et recharge remplaçable.',
                        'price' => '4.90',
                        'stock' => 32,
                    ],
                ],
            ],
            'collection-saisonniere' => [
                'name' => 'Collection saisonnière',
                'description' => 'Une catégorie inactive sans produit pour tester la suppression.',
                'is_active' => false,
                'products' => [],
            ],
        ];

        foreach ($samples as $slug => $sample) {
            // firstOrCreate permet de relancer le seeder sans remplacer les valeurs déjà modifiées.
            $category = Category::query()->firstOrCreate(['slug' => $slug], [
                'name' => $sample['name'],
                'description' => $sample['description'],
                'is_active' => $sample['is_active'],
            ]);

            foreach ($sample['products'] as $product) {
                // La relation remplit category_id à partir de la catégorie parente.
                $category->products()->firstOrCreate(['name' => $product['name']], $product);
            }
        }
    }
}
