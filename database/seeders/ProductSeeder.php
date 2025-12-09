<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;  // N'oublie pas d'importer le modèle Product

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'T-shirt Homme',
            'description' => 'T-shirt 100% coton, confortable et résistant.',
            'price' => 15000,
        ]);

        Product::create([
            'name' => 'Jean Slim',
            'description' => 'Jean slim fit, coupe moderne.',
            'price' => 30000,
        ]);
    }
}
