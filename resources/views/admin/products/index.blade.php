@extends('admin.layout')

@section('title', 'Gestion des produits')

@push('styles')
<style>
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .product-card {
        background: white;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    
    .product-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }
    
    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 16px 16px 0 0;
        transition: transform 0.3s ease;
    }
    
    .product-card:hover .product-image {
        transform: scale(1.05);
    }
    
    .product-info {
        padding: 1.5rem;
    }
    
    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }
    
    .product-category {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    
    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--success-color);
        margin-bottom: 1rem;
    }
    
    .product-stock {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }
    
    .stock-high {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }
    
    .stock-medium {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
    }
    
    .stock-low {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
    }
    
    .product-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    
    .btn-action {
        flex: 1;
        padding: 0.75rem;
        border-radius: 12px;
        font-weight: 500;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
    }
    
    .btn-edit:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        transform: translateY(-2px);
        color: white;
    }
    
    .btn-delete {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        color: white;
    }
    
    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626, var(--danger-color));
        transform: translateY(-2px);
        color: white;
    }
    
    .stats-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .stat-item {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .filters-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box input {
        padding-left: 3rem;
    }
    
    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-secondary);
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header avec statistiques -->
    <div class="stats-header" data-aos="fade-down">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 mb-2">Gestion des produits</h1>
                <p class="mb-0 opacity-75">Gérez votre catalogue de produits</p>
            </div>
            <a href="{{ route('admin.produits.create') }}" class="btn btn-light btn-modern">
                <i class="fas fa-plus me-2"></i>Ajouter un produit
            </a>
        </div>
        
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $products->total() }}</div>
                <div class="stat-label">Total produits</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $products->where('stock', '>', 10)->count() }}</div>
                <div class="stat-label">En stock</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $products->where('stock', '<=', 10)->where('stock', '>', 0)->count() }}</div>
                <div class="stat-label">Stock faible</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $products->where('stock', 0)->count() }}</div>
                <div class="stat-label">Rupture</div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="filters-section" data-aos="fade-up">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="q" class="form-control" placeholder="Rechercher un produit..." value="{{ request('q') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock" class="form-select">
                    <option value="">Tous les stocks</option>
                    <option value="high" @selected(request('stock') == 'high')>En stock</option>
                    <option value="low" @selected(request('stock') == 'low')>Stock faible</option>
                    <option value="out" @selected(request('stock') == 'out')>Rupture</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-modern me-2">
                    <i class="fas fa-filter me-2"></i>Filtrer
                </button>
                <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-times me-2"></i>Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Grille des produits -->
    @if($products->count() > 0)
        <div class="product-grid" data-aos="fade-up" data-aos-delay="200">
            @foreach($products as $product)
                <div class="product-card" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <!-- Image du produit -->
                    <div class="position-relative">
                    @if($product->images->count())
                            @php
                                $imgUrl = $product->images->first()->url;
                                $isExternal = Str::startsWith($imgUrl, 'http');
                            @endphp
                            <img src="{{ $isExternal ? $imgUrl : asset('storage/products/' . $imgUrl) }}" 
                                 alt="{{ $product->nom }}" 
                                 class="product-image"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/400x200?text={{ urlencode($product->nom) }}';">
                    @else
                            <img src="https://via.placeholder.com/400x200?text={{ urlencode($product->nom) }}" 
                                 alt="{{ $product->nom }}" 
                                 class="product-image">
                    @endif
                        
                        <!-- Badge de statut -->
                        <div class="position-absolute top-0 end-0 m-2">
                    @if($product->stock > 10)
                                <span class="badge bg-success">En stock</span>
                    @elseif($product->stock > 0)
                                <span class="badge bg-warning">Stock faible</span>
                    @else
                        <span class="badge bg-danger">Rupture</span>
                    @endif
                        </div>
                    </div>
                    
                    <!-- Informations du produit -->
                    <div class="product-info">
                        <h3 class="product-title">{{ $product->nom }}</h3>
                        <div class="product-category">
                            <i class="fas fa-tag me-1"></i>{{ $product->category->nom ?? 'Sans catégorie' }}
                        </div>
                        <div class="product-price">
                            {{ number_format($product->prix, 0, ',', ' ') }} FCFA
                        </div>
                        <div class="product-stock {{ $product->stock > 10 ? 'stock-high' : ($product->stock > 0 ? 'stock-medium' : 'stock-low') }}">
                            <i class="fas fa-boxes me-1"></i>
                            Stock: {{ $product->stock }}
                        </div>
                        
                        <!-- Actions -->
                        <div class="product-actions">
                            <a href="{{ route('admin.produits.edit', $product->id) }}" class="btn-action btn-edit">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form action="{{ route('admin.produits.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                        @csrf
                        @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                        </button>
                    </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4" data-aos="fade-up">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    @else
        <!-- État vide -->
        <div class="empty-state" data-aos="fade-up">
            <i class="fas fa-box-open"></i>
            <h3>Aucun produit trouvé</h3>
            <p class="mb-4">Aucun produit ne correspond à vos critères de recherche.</p>
            <a href="{{ route('admin.produits.create') }}" class="btn btn-primary btn-modern">
                <i class="fas fa-plus me-2"></i>Ajouter votre premier produit
            </a>
        </div>
    @endif
</div>
@endsection 