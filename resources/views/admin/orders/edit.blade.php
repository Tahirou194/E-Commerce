@extends('admin.layout')

@section('title', 'Éditer commande')

@section('content')
<h1 class="mb-4">Éditer la commande #{{ $order->id }}</h1>
<form action="{{ route('admin.commandes.update', $order->id) }}" method="POST" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select name="statut" id="statut" class="form-select" required>
            <option value="en attente" @selected($order->statut == 'en attente')>En attente</option>
            <option value="expédiée" @selected($order->statut == 'expédiée')>Expédiée</option>
            <option value="livrée" @selected($order->statut == 'livrée')>Livrée</option>
            <option value="annulée" @selected($order->statut == 'annulée')>Annulée</option>
        </select>
        @error('statut')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="statut_paiement" class="form-label">Statut paiement</label>
        <select name="statut_paiement" id="statut_paiement" class="form-select" required>
            <option value="payé" @selected($order->statut_paiement == 'payé')>Payé</option>
            <option value="non payé" @selected($order->statut_paiement == 'non payé')>Non payé</option>
        </select>
        @error('statut_paiement')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.commandes.show', $order->id) }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 