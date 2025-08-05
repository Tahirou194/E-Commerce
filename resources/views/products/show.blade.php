@extends('layouts.app')

@section('title', $product->nom)

@section('content')
<style>
    .product-detail-card {
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 4px 32px 0 rgba(80, 80, 180, 0.13);
        padding: 2.5rem 2rem;
        margin: 2rem auto;
        max-width: 900px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 2rem;
    }
    .product-detail-img-box {
        flex: 1 1 320px;
        min-width: 280px;
        max-width: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f6fa;
        border-radius: 18px;
        overflow: hidden;
        height: 350px;
    }
    .product-detail-img-box img {
        max-height: 320px;
        width: auto;
        object-fit: contain;
    }
    .product-detail-info {
        flex: 2 1 350px;
        min-width: 260px;
    }
    .product-detail-title {
        font-size: 2.1rem;
        font-weight: 700;
        margin-bottom: 1.2rem;
        color: #222;
    }
    .product-detail-price {
        color: #1abc9c;
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 1.2rem;
    }
    .product-detail-desc {
        font-size: 1.1rem;
        color: #444;
        margin-bottom: 1.5rem;
    }
    .product-detail-cat {
        font-size: 1rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }
    .product-detail-stock {
        font-size: 1rem;
        color: #888;
        margin-bottom: 1.2rem;
    }
    .product-detail-btn {
        border-radius: 25px;
        font-weight: 500;
        background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
        color: #fff;
        border: none;
        padding: 0.7rem 2.2rem;
        font-size: 1.1rem;
        transition: background 0.2s;
    }
    .product-detail-btn:hover {
        background: linear-gradient(90deg, #fc5c7d 0%, #6a82fb 100%);
        color: #fff;
    }
    @media (max-width: 900px) {
        .product-detail-card { flex-direction: column; padding: 2rem 1rem; }
        .product-detail-img-box { margin-bottom: 1.5rem; }
    }
</style>
<div class="container py-4">
    <div class="product-detail-card">
        <div class="product-detail-img-box">
            @if($product->images->count())
                @php
                    $imgUrl = $product->images->first()->url;
                    $isExternal = Str::startsWith($imgUrl, 'http');
                @endphp
                <img 
                    src="{{ $isExternal ? $imgUrl : asset('storage/products/' . $imgUrl) }}" 
                    alt="{{ $product->nom }}"
                    onerror="this.onerror=null; this.src='https://via.placeholder.com/800x600?text={{ urlencode($product->nom) }}'; this.style.objectFit='cover';"
                >
            @else
                <img 
                    src="https://via.placeholder.com/800x600?text={{ urlencode($product->nom) }}" 
                     alt="{{ $product->nom }}" 
                >
            @endif
        </div>
        <div class="product-detail-info">
            <div class="product-detail-title">{{ $product->nom }}</div>
            <div class="product-detail-price">{{ number_format($product->prix, 0, ',', ' ') }} FCFA</div>
            @if($product->description)
                <div class="product-detail-desc">{{ $product->description }}</div>
            @endif
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group mb-3" style="max-width: 250px;">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                    <button class="product-detail-btn" @if($product->stock < 1) disabled @endif>Ajouter au panier</button>
                </div>
                @if($product->stock < 1)
                    <div class="text-danger mb-3">Produit en rupture de stock</div>
                @endif
            </form>
            <div class="product-detail-cat"><strong>Catégorie :</strong> {{ $product->category->nom ?? '-' }}</div>
            <div class="product-detail-stock"><strong>Stock :</strong> {{ $product->stock }} disponible(s)</div>
        </div>
    </div>
</div>
@endsection