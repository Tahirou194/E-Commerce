@extends('admin.layout')

@section('title', 'Éditer un produit')

@section('content')
<h1 class="mb-4">Éditer le produit</h1>

<!-- Formulaire d'édition complet -->
<form action="{{ route('admin.produits.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" value="{{ $product->nom }}" required>
        @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" class="form-control">{{ $product->description }}</textarea>
        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="prix" class="form-label">Prix (FCFA)</label>
        <input type="number" step="0.01" name="prix" id="prix" class="form-control" value="{{ $product->prix }}" required>
        @error('prix')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" id="stock" class="form-control" value="{{ $product->stock }}" required>
        @error('stock')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Catégorie</label>
        <select name="category_id" id="category_id" class="form-select" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($product->category_id == $cat->id)>{{ $cat->nom }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="images" class="form-label">Ajouter des images</label>
        <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
        @error('images.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    
    @if($product->images->count())
        <div class="mb-3">
            <label class="form-label">Images existantes :</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($product->images as $img)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $img->url) }}" alt="Image" width="80" class="border rounded">
                        <button type="button" class="btn btn-sm btn-danger" style="position:absolute;top:0;right:0;" 
                                onclick="deleteImage({{ $product->id }}, {{ $img->id }})">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>

<script>
function deleteImage(productId, imageId) {
    if (confirm('Supprimer cette image ?')) {
        fetch(`/admin/produits/${productId}/image/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}
</script>

@endsection 