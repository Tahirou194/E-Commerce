@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Mon panier')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Mon panier</h1>
    @if(empty($cart))
        <div class="alert alert-info">Votre panier est vide.</div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Voir le catalogue</a>
    @else
        <form action="" method="POST">
            @csrf
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $total += $item['prix'] * $item['quantity']; @endphp
                        <tr>
                            <td>
                                @php
                                    $product = App\Models\Product::find($id);
                                    $imageUrl = $product && $product->images->count() ? $product->images->first()->url : null;
                                    $isExternal = $imageUrl && Str::startsWith($imageUrl, 'http');
                                @endphp
                                @if($imageUrl)
                                    <img 
                                        src="{{ $isExternal ? $imageUrl : asset('storage/products/' . $imageUrl) }}" 
                                        alt="{{ $item['nom'] }}" 
                                        width="50" 
                                        height="50"
                                        class="me-2 rounded"
                                        style="object-fit: cover;"
                                        onerror="this.onerror=null; this.src='https://via.placeholder.com/50x50?text={{ urlencode(substr($item['nom'], 0, 1)) }}';"
                                    >
                                @else
                                    <img 
                                        src="https://via.placeholder.com/50x50?text={{ urlencode(substr($item['nom'], 0, 1)) }}" 
                                        alt="{{ $item['nom'] }}" 
                                        width="50" 
                                        height="50"
                                        class="me-2 rounded"
                                        style="object-fit: cover;"
                                    >
                                @endif
                                {{ $item['nom'] }}
                            </td>
                            <td>{{ number_format($item['prix'], 0, ',', ' ') }} FCFA</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control d-inline-block" style="width: 70px;">
                                    <button class="btn btn-sm btn-outline-primary ms-1">OK</button>
                                </form>
                            </td>
                            <td>{{ number_format($item['prix'] * $item['quantity'], 0, ',', ' ') }} FCFA</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" onsubmit="return confirm('Retirer ce produit ?');" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-end mb-3">
                <strong>Total : {{ number_format($total, 0, ',', ' ') }} FCFA</strong>
            </div>
            <div class="text-end">
                <a href="{{ route('orders.create') }}" class="btn btn-success">Passer la commande</a>
            </div>
        </form>
    @endif
</div>
@endsection 