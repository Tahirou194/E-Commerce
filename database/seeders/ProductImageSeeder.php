<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;

class ProductImageSeeder extends Seeder
{
    // Images spécifiques pour chaque produit
    private $productImages = [
        // Produits avec images disponibles localement
        'chaussures' => 'images/products/chaussures.jpg',
        'sac' => 'images/products/sac.jpg',
        'ordinateur' => 'images/default/ordinateur.jpg',
        'maison' => 'images/default/maison.jpg',
        
        // Fallback pour les produits sans image spécifique
        'smartphone' => 'images/default/ordinateur.jpg',  // Utilise l'image ordinateur comme fallback
        'canapé' => 'images/default/maison.jpg',        // Utilise l'image maison comme fallback
        'table' => 'images/default/maison.jpg',         // Utilise l'image maison comme fallback
    ];
    
    // Images par défaut par catégorie
    private $defaultImages = [
        'Informatique' => 'images/default/ordinateur.jpg',
        'Mode' => 'images/products/sac.jpg',  // Utilise l'image du sac comme fallback mode
        'Maison' => 'images/default/maison.jpg',
        'Sport' => 'images/products/chaussures.jpg',  // Utilise les chaussures pour le sport
        'Livres' => 'images/default/maison.jpg'      // Utilise l'image maison comme fallback
    ];

    public function run(): void
    {
        $products = Product::with('category')->get();
        
        if ($products->isEmpty()) {
            echo "Aucun produit trouvé dans la base de données.\n";
            return;
        }
        
        echo "Début de l'attribution des images aux produits...\n";
        
        foreach ($products as $product) {
            if (!$product->category) {
                echo "Produit ID {$product->id} ({$product->nom}) n'a pas de catégorie.\n";
                continue;
            }
            
            $categoryName = $product->category->nom;
            $productName = strtolower($product->nom);
            
            echo "\nTraitement du produit: {$product->nom} (ID: {$product->id}, Catégorie: {$categoryName})\n";
            
            // Chercher une image spécifique pour ce produit
            $imageUrl = null;
            $matchedKeyword = '';
            
            // Vérifier d'abord les correspondances exactes
            foreach ($this->productImages as $keyword => $url) {
                if (str_contains($productName, $keyword)) {
                    $imageUrl = $url;
                    $matchedKeyword = $keyword;
                    break;
                }
            }
            
            if ($imageUrl) {
                echo "- Image spécifique trouvée avec le mot-clé: {$matchedKeyword}\n";
            } else {
                // Si aucune image spécifique n'a été trouvée, utiliser une image par défaut pour la catégorie
                $imageUrl = $this->defaultImages[$categoryName] ?? $this->defaultImages['Informatique'];
                echo "- Utilisation de l'image par défaut pour la catégorie: {$categoryName}\n";
            }
            
            // Mettre à jour l'URL de l'image du produit
            $product->update([
                'image_url' => $imageUrl
            ]);
            
            echo "- Image attribuée: " . substr($imageUrl, 0, 60) . (strlen($imageUrl) > 60 ? '...' : '') . "\n";
        }
        
        echo "\nAttribution des images terminée.\n";
    }
}