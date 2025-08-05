@extends('admin.layout')

@section('title', 'Détail commande')

@section('content')
<h1 class="mb-4">Détail de la commande #{{ $order->id }}</h1>
<ul class="list-group mb-3">
    <li class="list-group-item"><strong>Client :</strong> {{ $order->user->name ?? '-' }}</li>
    <li class="list-group-item"><strong>Date :</strong> {{ $order->date }}</li>
    <li class="list-group-item"><strong>Adresse :</strong> {{ $order->adresse }}</li>
    <li class="list-group-item"><strong>Statut :</strong> {{ ucfirst($order->statut) }}</li>
    <li class="list-group-item"><strong>Paiement :</strong> {{ ucfirst($order->statut_paiement) }} ({{ $order->mode_paiement }})</li>
    <li class="list-group-item"><strong>Total :</strong> {{ number_format($order->total, 0, ',', ' ') }} FCFA</li>
</ul>
<h5>Produits commandés :</h5>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Sous-total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->nom ?? '-' }}</td>
                <td>{{ $item->quantite }}</td>
                <td>{{ number_format($item->prix, 0, ',', ' ') }} FCFA</td>
<td>{{ number_format($item->prix * $item->quantite, 0, ',', ' ') }} FCFA</td>
            </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('admin.commandes.index') }}" class="btn btn-secondary">Retour</a>
@if($order->invoice)
    <a href="{{ asset('storage/' . $order->invoice->chemin_pdf) }}" class="btn btn-primary" target="_blank">Télécharger la facture PDF</a>
@endif
@endsection 