<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Récupérer les catégories existantes
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            // Créer des catégories par défaut si elles n'existent pas
            CategorySeeder::class;
        }

        $products = [
            // INFORMATIQUE
            [
                'nom' => 'Ordinateur portable HP Pavilion',
                'description' => 'Ordinateur portable HP Pavilion 15" avec processeur Intel i5, 8GB RAM, 512GB SSD',
                'prix' => 450000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Smartphone Samsung Galaxy S23',
                'description' => 'Smartphone Samsung Galaxy S23 avec appareil photo 108MP et batterie longue durée',
                'prix' => 280000,
                'stock' => 25,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Tablette iPad Air',
                'description' => 'Tablette iPad Air 10.9" avec puce M1 et écran Liquid Retina',
                'prix' => 320000,
                'stock' => 12,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Écouteurs Bluetooth Sony WH-1000XM4',
                'description' => 'Écouteurs Bluetooth Sony avec réduction de bruit active',
                'prix' => 85000,
                'stock' => 18,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Montre connectée Apple Watch Series 8',
                'description' => 'Montre connectée Apple Watch avec GPS et surveillance cardiaque',
                'prix' => 180000,
                'stock' => 10,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Clavier mécanique Logitech',
                'description' => 'Clavier mécanique Logitech avec switches Cherry MX Blue',
                'prix' => 45000,
                'stock' => 20,
                'category_id' => $categories->where('nom', 'Informatique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400&h=300&fit=crop'
            ],

            // MODE
            [
                'nom' => 'Chaussures de sport Nike Air Max',
                'description' => 'Chaussures de sport Nike Air Max confortables pour le running',
                'prix' => 55000,
                'stock' => 30,
                'category_id' => $categories->where('nom', 'Mode')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Sac à dos Adidas Originals',
                'description' => 'Sac à dos Adidas Originals spacieux et résistant',
                'prix' => 35000,
                'stock' => 20,
                'category_id' => $categories->where('nom', 'Mode')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'T-shirt en coton bio',
                'description' => 'T-shirt en coton bio confortable et écologique',
                'prix' => 12000,
                'stock' => 50,
                'category_id' => $categories->where('nom', 'Mode')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Jean Levi\'s 501',
                'description' => 'Jean Levi\'s 501 classique en denim stretch',
                'prix' => 28000,
                'stock' => 35,
                'category_id' => $categories->where('nom', 'Mode')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Veste en cuir Zara',
                'description' => 'Veste en cuir synthétique Zara style moto',
                'prix' => 65000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Mode')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=300&fit=crop'
            ],

            // MAISON
            [
                'nom' => 'Canapé 3 places en cuir',
                'description' => 'Canapé moderne 3 places en cuir synthétique',
                'prix' => 350000,
                'stock' => 8,
                'category_id' => $categories->where('nom', 'Maison')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Table basse design',
                'description' => 'Table basse design moderne pour salon',
                'prix' => 55000,
                'stock' => 12,
                'category_id' => $categories->where('nom', 'Maison')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Lampadaire LED moderne',
                'description' => 'Lampadaire LED moderne avec télécommande',
                'prix' => 45000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Maison')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Machine à café Nespresso',
                'description' => 'Machine à café Nespresso avec 4 tailles de café',
                'prix' => 85000,
                'stock' => 10,
                'category_id' => $categories->where('nom', 'Maison')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Mixeur KitchenAid',
                'description' => 'Mixeur KitchenAid professionnel 5L',
                'prix' => 120000,
                'stock' => 8,
                'category_id' => $categories->where('nom', 'Maison')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=300&fit=crop'
            ],

            // SPORT
            [
                'nom' => 'Ballon de football Adidas',
                'description' => 'Ballon de football Adidas officiel taille 5',
                'prix' => 15000,
                'stock' => 25,
                'category_id' => $categories->where('nom', 'Sport')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Raquette de tennis Wilson',
                'description' => 'Raquette de tennis Wilson Pro Staff',
                'prix' => 45000,
                'stock' => 12,
                'category_id' => $categories->where('nom', 'Sport')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Tapis de yoga Lululemon',
                'description' => 'Tapis de yoga Lululemon antidérapant',
                'prix' => 25000,
                'stock' => 30,
                'category_id' => $categories->where('nom', 'Sport')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&h=300&fit=crop'
            ],

            // LIVRES
            [
                'nom' => 'Le Petit Prince - Antoine de Saint-Exupéry',
                'description' => 'Édition collector du Petit Prince avec illustrations originales',
                'prix' => 8500,
                'stock' => 40,
                'category_id' => $categories->where('nom', 'Livres')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Harry Potter à l\'école des sorciers',
                'description' => 'Premier tome de la série Harry Potter en français',
                'prix' => 12000,
                'stock' => 35,
                'category_id' => $categories->where('nom', 'Livres')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=300&fit=crop'
            ],

            // BEAUTÉ
            [
                'nom' => 'Parfum Chanel N°5',
                'description' => 'Parfum Chanel N°5 Eau de Parfum 50ml',
                'prix' => 85000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Beauté')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Kit maquillage MAC',
                'description' => 'Kit maquillage MAC avec fond de teint et poudre',
                'prix' => 45000,
                'stock' => 20,
                'category_id' => $categories->where('nom', 'Beauté')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Sérum visage La Roche-Posay',
                'description' => 'Sérum visage La Roche-Posay anti-âge',
                'prix' => 28000,
                'stock' => 25,
                'category_id' => $categories->where('nom', 'Beauté')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400&h=300&fit=crop'
            ],

            // JOUETS
            [
                'nom' => 'Lego Star Wars Millennium Falcon',
                'description' => 'Set Lego Star Wars Millennium Falcon 75192',
                'prix' => 850000,
                'stock' => 5,
                'category_id' => $categories->where('nom', 'Jouets')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Poupée Barbie Fashionista',
                'description' => 'Poupée Barbie Fashionista avec tenues incluses',
                'prix' => 25000,
                'stock' => 30,
                'category_id' => $categories->where('nom', 'Jouets')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Voiture télécommandée RC',
                'description' => 'Voiture télécommandée RC tout-terrain',
                'prix' => 45000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Jouets')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?w=400&h=300&fit=crop'
            ],

            // AUTOMOBILE
            [
                'nom' => 'GPS TomTom Go Premium',
                'description' => 'GPS TomTom Go Premium avec cartes Europe',
                'prix' => 85000,
                'stock' => 12,
                'category_id' => $categories->where('nom', 'Automobile')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Siège auto bébé Maxi-Cosi',
                'description' => 'Siège auto bébé Maxi-Cosi groupe 0-1',
                'prix' => 120000,
                'stock' => 8,
                'category_id' => $categories->where('nom', 'Automobile')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],

            // JARDINAGE
            [
                'nom' => 'Tondeuse à gazon Honda',
                'description' => 'Tondeuse à gazon Honda thermique 160cc',
                'prix' => 180000,
                'stock' => 6,
                'category_id' => $categories->where('nom', 'Jardinage')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Kit outils de jardinage',
                'description' => 'Kit complet d\'outils de jardinage professionnels',
                'prix' => 35000,
                'stock' => 20,
                'category_id' => $categories->where('nom', 'Jardinage')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Arrosoir en métal vintage',
                'description' => 'Arrosoir en métal vintage design rétro',
                'prix' => 8500,
                'stock' => 25,
                'category_id' => $categories->where('nom', 'Jardinage')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop'
            ],

            // MUSIQUE
            [
                'nom' => 'Guitare acoustique Yamaha',
                'description' => 'Guitare acoustique Yamaha F310 pour débutants',
                'prix' => 85000,
                'stock' => 10,
                'category_id' => $categories->where('nom', 'Musique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Piano numérique Roland',
                'description' => 'Piano numérique Roland FP-30 avec 88 touches',
                'prix' => 280000,
                'stock' => 5,
                'category_id' => $categories->where('nom', 'Musique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Microphone Shure SM58',
                'description' => 'Microphone Shure SM58 professionnel pour chant',
                'prix' => 45000,
                'stock' => 15,
                'category_id' => $categories->where('nom', 'Musique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'nom' => 'Casque audio Sennheiser HD 660S',
                'description' => 'Casque audio Sennheiser HD 660S haute fidélité',
                'prix' => 120000,
                'stock' => 8,
                'category_id' => $categories->where('nom', 'Musique')->first()->id,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop'
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create([
                'nom' => $productData['nom'],
                'description' => $productData['description'],
                'prix' => $productData['prix'],
                'stock' => $productData['stock'],
                'category_id' => $productData['category_id']
            ]);

            // Créer une image pour ce produit
            ProductImage::create([
                'product_id' => $product->id,
                'url' => $productData['image_url']
            ]);
        }
    }
}
