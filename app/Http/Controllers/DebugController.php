<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function products()
    {
        // Désactiver le débogage des requêtes SQL
        \DB::disableQueryLog();
        
        // Récupérer tous les produits avec leurs catégories
        $products = Product::with('category')->get();
        
        // Afficher les informations de débogage
        echo "<h1>Débogage des produits</h1>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nom</th><th>Prix</th><th>Catégorie</th><th>Image URL</th><th>Image</th></tr>";
        
        foreach ($products as $product) {
            $imageUrl = $product->image_url ?: 'Aucune image';
            $imageTag = $product->image_url 
                ? "<img src='$imageUrl' style='max-width: 100px; max-height: 100px;'>" 
                : 'Aucune image';
                
            echo "<tr>";
            echo "<td>{$product->id}</td>";
            echo "<td>{$product->nom}</td>";
            echo "<td>{$product->prix} FCFA</td>";
            echo "<td>" . ($product->category->nom ?? 'Aucune') . "</td>";
            echo "<td>$imageUrl</td>";
            echo "<td>$imageTag</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        // Afficher le contenu du dossier des images
        $productsDir = public_path('images/products');
        $defaultDir = public_path('images/default');
        
        echo "<h2>Images disponibles dans public/images/products</h2>";
        echo "<pre>";
        if (is_dir($productsDir)) {
            $files = scandir($productsDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    echo "<img src='/images/products/$file' style='max-width: 100px; margin: 5px;'>";
                }
            }
        } else {
            echo "Le dossier $productsDir n'existe pas";
        }
        echo "</pre>";
        
        echo "<h2>Images disponibles dans public/images/default</h2>";
        echo "<pre>";
        if (is_dir($defaultDir)) {
            $files = scandir($defaultDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    echo "<img src='/images/default/$file' style='max-width: 100px; margin: 5px;'>";
                }
            }
        } else {
            echo "Le dossier $defaultDir n'existe pas";
        }
        echo "</pre>";
    }
}
