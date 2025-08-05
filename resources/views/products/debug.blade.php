@extends('layouts.app')

@section('title', 'Débogage des produits')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Débogage des produits</h1>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>URL de l'image</th>
                    <th>Catégorie</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->nom }}</td>
                    <td style="max-width: 300px; word-break: break-all;">
                        {{ $product->image_url ?? 'Aucune image' }}
                    </td>
                    <td>{{ $product->category->nom ?? 'Aucune catégorie' }}</td>
                    <td>
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" 
                                 style="max-width: 100px; max-height: 100px;"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/100?text=Erreur+chargement';">
                        @else
                            <span class="text-muted">Aucune image</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            Retour au catalogue
        </a>
    </div>
</div>
@endsection
