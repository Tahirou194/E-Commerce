@extends('admin.layout')

@section('title', 'Détail utilisateur')

@section('content')
<h1 class="mb-4">Détail de l'utilisateur #{{ $user->id }}</h1>
<ul class="list-group mb-3">
    <li class="list-group-item"><strong>Nom :</strong> {{ $user->name }}</li>
    <li class="list-group-item"><strong>Email :</strong> {{ $user->email }}</li>
    <li class="list-group-item"><strong>Rôle :</strong> {{ ucfirst($user->role) }}</li>
</ul>
<h5>Historique des commandes :</h5>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Paiement</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->date }}</td>
                <td>{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                <td>{{ ucfirst($order->statut) }}</td>
                <td>{{ ucfirst($order->statut_paiement) }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Aucune commande.</td></tr>
        @endforelse
    </tbody>
</table>
<a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-secondary">Retour</a>
@endsection 