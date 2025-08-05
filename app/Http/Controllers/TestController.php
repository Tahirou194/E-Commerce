<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class TestController extends Controller
{
    public function test()
    {
        try {
            // Vérifier la connexion à la base de données
            \DB::connection()->getPdo();
            echo "Connexion à la base de données réussie!<br><br>";
            
            // Vérifier les tables
            $tables = \DB::select('SHOW TABLES');
            echo "Tables dans la base de données :<br>";
            foreach ($tables as $table) {
                echo json_encode($table) . "<br>";
            }
            
            // Vérifier les catégories
            $categories = Category::all();
            echo "<br>Catégories : " . $categories->count() . "<br>";
            
            // Vérifier les produits
            $products = Product::with('category')->get();
            echo "Produits : " . $products->count() . "<br><br>";
            
            foreach ($products as $product) {
                echo "ID: " . $product->id . " - " . $product->nom . " (Catégorie: " . ($product->category->nom ?? 'Aucune') . ")<br>";
            }
            
        } catch (\Exception $e) {
            echo "Erreur : " . $e->getMessage();
        }
    }
}
