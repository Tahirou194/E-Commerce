<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Informatique', 'description' => 'Ordinateurs, accessoires, etc.'],
            ['nom' => 'Mode', 'description' => 'Vêtements, chaussures, accessoires.'],
            ['nom' => 'Maison', 'description' => 'Décoration, meubles, électroménager.'],
            ['nom' => 'Sport', 'description' => 'Équipements et vêtements de sport.'],
            ['nom' => 'Livres', 'description' => 'Romans, BD, manuels, etc.'],
            ['nom' => 'Beauté', 'description' => 'Cosmétiques, parfums, soins.'],
            ['nom' => 'Jouets', 'description' => 'Jouets pour enfants et jeux.'],
            ['nom' => 'Automobile', 'description' => 'Accessoires et pièces auto.'],
            ['nom' => 'Jardinage', 'description' => 'Outils et plantes de jardin.'],
            ['nom' => 'Musique', 'description' => 'Instruments et accessoires musicaux.'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
