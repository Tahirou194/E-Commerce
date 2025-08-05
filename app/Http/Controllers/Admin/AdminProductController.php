<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Liste des produits
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images']);

        // Filtrage par recherche
        if ($request->filled('q')) {
            $query->where('nom', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
        }

        // Filtrage par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtrage par stock
        if ($request->filled('stock')) {
            switch ($request->stock) {
                case 'high':
                    $query->where('stock', '>', 10);
                    break;
                case 'low':
                    $query->where('stock', '<=', 10)->where('stock', '>', 0);
                    break;
                case 'out':
                    $query->where('stock', 0);
                    break;
            }
        }

        $products = $query->orderByDesc('created_at')->paginate(15);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    // Formulaire de création
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // Enregistrement d'un nouveau produit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'images.required' => 'Veuillez sélectionner au moins une image',
            'images.*.image' => 'Le fichier doit être une image valide',
            'images.*.mimes' => 'Seuls les formats jpeg, png, jpg, gif et svg sont acceptés',
            'images.*.max' => 'L\'image ne doit pas dépasser 2 Mo',
        ]);
        $product = Product::create($request->only(['nom', 'description', 'prix', 'stock', 'category_id']));
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                // Extraire seulement le nom du fichier pour l'URL
                $filename = basename($path);
                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $filename,
                ]);
            }
        }
        return redirect()->route('admin.produits.index')->with('success', 'Produit créé !');
    }

    // Formulaire d'édition
    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Mise à jour d'un produit
    public function update(Request $request, $id)
    {
        // Debug: afficher les données reçues
        \Log::info('Update product request:', $request->all());
        
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'images.*.image' => 'Le fichier doit être une image valide',
            'images.*.mimes' => 'Seuls les formats jpeg, png, jpg, gif et svg sont acceptés',
            'images.*.max' => 'L\'image ne doit pas dépasser 2 Mo',
        ]);
        
        $product->update($request->only(['nom', 'description', 'prix', 'stock', 'category_id']));
        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                // Extraire seulement le nom du fichier pour l'URL
                $filename = basename($path);
                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $filename,
                ]);
            }
        }
        
        return redirect()->route('admin.produits.index')->with('success', 'Produit mis à jour !');
    }

    // Suppression d'un produit
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        // Supprimer les images associées
        foreach ($product->images as $image) {
            // Reconstruire le chemin complet pour la suppression
            Storage::disk('public')->delete('products/' . $image->url);
            $image->delete();
        }
        $product->delete();
        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé !');
    }

    public function deleteImage($productId, $imageId)
    {
        $image = ProductImage::findOrFail($imageId);
        // Reconstruire le chemin complet pour la suppression
        Storage::disk('public')->delete('products/' . $image->url);
        $image->delete();
        return back()->with('success', 'Image supprimée avec succès.');
    }
}
