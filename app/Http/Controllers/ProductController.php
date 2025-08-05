<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Affichage du catalogue avec filtre, recherche, pagination
    public function index(Request $request)
    {
        $query = Product::query();

        // Filtrage par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Recherche par mot-clé
        if ($request->filled('q')) {
            $query->where('nom', 'like', '%'.$request->q.'%');
        }

        // Afficher plus de produits sur la page d'accueil
        $perPage = $request->get('per_page', 24); // 24 produits par défaut au lieu de 12
        
        // Si per_page = 'all', afficher tous les produits sans pagination
        if ($perPage === 'all') {
            $products = $query->with('images', 'category')->get();
        } else {
            $products = $query->with('images', 'category')->paginate($perPage);
        }
        $categories = Category::all();

        // Log pour débogage
        \Log::info('Produits chargés : ' . $products->count());
        \Log::info('Catégories chargées : ' . $categories->count());
        
        // Debug: Afficher les informations des produits dans les logs
        foreach ($products as $product) {
            \Log::info(sprintf(
                'Produit ID: %d, Nom: %s, Image URL: %s, Catégorie: %s',
                $product->id,
                $product->nom,
                $product->image_url ?? 'Aucune image',
                $product->category->nom ?? 'Aucune catégorie'
            ));
        }

        return view('products.index', compact('products', 'categories'));
    }

    // Affichage de la fiche produit
    public function show($id)
    {
        $product = Product::with('images', 'category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Affiche les informations de débogage pour tous les produits
     */
    public function debug()
    {
        $products = Product::with('category')->get();
        
        // Log pour débogage
        foreach ($products as $product) {
            \Log::info(sprintf(
                'DEBUG Produit - ID: %d, Nom: %s, Image URL: %s, Catégorie: %s',
                $product->id,
                $product->nom,
                $product->image_url ?? 'Aucune image',
                $product->category->nom ?? 'Aucune catégorie'
            ));
        }
        
        return view('products.debug', compact('products'));
    }
}
