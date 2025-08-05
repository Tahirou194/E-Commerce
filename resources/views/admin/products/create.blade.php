@extends('admin.layout')

@section('title', 'Ajouter un produit')

@section('content')
<h1 class="mb-4">Ajouter un produit</h1>
<form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data" class="card p-4">
    @csrf
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="prix" class="form-label">Prix (FCFA)</label>
        <input type="number" step="0.01" name="prix" id="prix" class="form-control" value="{{ old('prix') }}" required>
        @error('prix')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', 0) }}" required>
        @error('stock')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Catégorie</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">-- Choisir --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->nom }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="images" class="form-label">Images</label>
        <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
        @error('images.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-success">Créer</button>
    <a href="{{ route('admin.produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 