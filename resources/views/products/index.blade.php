@extends('layouts.app')

@section('title', 'Catalogue')

@section('content')
<style>
    .product-card {
        border-radius: 18px;
        box-shadow: 0 4px 24px 0 rgba(80, 80, 180, 0.10);
        transition: box-shadow 0.2s, transform 0.2s;
        background: #fff;
        border: none;
        min-height: 420px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .product-card:hover {
        box-shadow: 0 8px 32px 0 rgba(80, 80, 180, 0.18);
        transform: translateY(-4px) scale(1.02);
    }
    .product-img-box {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f6fa;
        border-radius: 18px 18px 0 0;
        overflow: hidden;
    }
    .product-img-box img {
        max-height: 180px;
        width: auto;
        object-fit: contain;
        transition: transform 0.2s;
    }
    .product-card:hover .product-img-box img {
        transform: scale(1.07) rotate(-2deg);
    }
    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #222;
    }
    .product-price {
        color: #1abc9c;
        font-size: 1.2rem;
        font-weight: bold;
    }
    .product-category {
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
    .product-stock {
        font-size: 0.9rem;
        color: #888;
        margin-bottom: 0.5rem;
    }
    .product-btn {
        border-radius: 25px;
        font-weight: 500;
        background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
        color: #fff;
        border: none;
        transition: background 0.2s;
    }
    .product-btn:hover {
        background: linear-gradient(90deg, #fc5c7d 0%, #6a82fb 100%);
        color: #fff;
    }
</style>
<div class="container py-4">
    <h1 class="mb-4">Catalogue de produits</h1>
    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>{{ $products->total() }}</strong> produits disponibles dans notre catalogue. 
            Utilisez les filtres ci-dessous pour affiner votre recherche.
        </div>
    @else
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            Affichage de tous les <strong>{{ $products->count() }}</strong> produits disponibles.
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                Affichage de <strong>{{ $products->count() }}</strong> produits sur <strong>{{ $products->total() }}</strong> disponibles
            @else
                Affichage de <strong>{{ $products->count() }}</strong> produits
            @endif
        </p>
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->total() > 0)
            <small class="text-muted">
                Page {{ $products->currentPage() }} sur {{ $products->lastPage() }}
            </small>
        @endif
    </div>
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="q" class="form-control" placeholder="Recherche..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="per_page" class="form-select">
                <option value="12" @selected(request('per_page') == 12)>12 produits</option>
                <option value="24" @selected(request('per_page') == 24 || !request('per_page'))>24 produits</option>
                <option value="36" @selected(request('per_page') == 36)>36 produits</option>
                <option value="48" @selected(request('per_page') == 48)>48 produits</option>
                <option value="all" @selected(request('per_page') == 'all')>Tous les produits</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                <div class="card product-card w-100">
                    <div class="product-img-box">
                        @if($product->images->count())
                            @php
                                $imgUrl = $product->images->first()->url;
                                $isExternal = Str::startsWith($imgUrl, 'http');
                        @endphp
                        <img 
                                src="{{ $isExternal ? $imgUrl : asset('storage/products/' . $imgUrl) }}" 
                                alt="{{ $product->nom }}"
                                onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text={{ urlencode($product->nom) }}'; this.style.objectFit='cover';"
                                loading="lazy"
                            >
                        @else
                            <img 
                                src="https://via.placeholder.com/400x300?text={{ urlencode($product->nom) }}" 
                            alt="{{ $product->nom }}" 
                            loading="lazy"
                        >
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="product-title">{{ $product->nom }}</div>
                        <div class="product-category">Catégorie : {{ $product->category->nom ?? '-' }}</div>
                        <div class="product-stock">Stock : {{ $product->stock }}</div>
                        <div class="product-price mb-2">{{ number_format($product->prix, 0, ',', ' ') }} FCFA</div>
                        <a href="{{ route('products.show', $product->id) }}" class="btn product-btn mt-auto">Voir</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">Aucun produit trouvé.</div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection 