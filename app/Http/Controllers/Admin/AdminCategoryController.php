<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    // Liste des catégories
    public function index()
    {
        $categories = Category::orderByDesc('created_at')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    // Formulaire de création
    public function create()
    {
        return view('admin.categories.create');
    }

    // Enregistrement d'une nouvelle catégorie
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Category::create($request->only(['nom', 'description']));
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée !');
    }

    // Formulaire d'édition
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // Mise à jour d'une catégorie
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $category->update($request->only(['nom', 'description']));
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour !');
    }

    // Suppression d'une catégorie
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée !');
    }
}
