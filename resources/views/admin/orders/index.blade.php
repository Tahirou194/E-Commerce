@extends('admin.layout')

@section('title', 'Commandes')

@section('content')
<h1 class="mb-4">Gestion des commandes</h1>
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Paiement</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                <td>{{ ucfirst($order->statut) }}</td>
                <td>{{ ucfirst($order->statut_paiement) }}</td>
                <td>{{ $order->date }}</td>
                <td>
                    <a href="{{ route('admin.commandes.show', $order->id) }}" class="btn btn-info btn-sm">Voir</a>
                    <a href="{{ route('admin.commandes.edit', $order->id) }}" class="btn btn-primary btn-sm">Éditer</a>
                    <form action="{{ route('admin.commandes.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette commande ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Aucune commande trouvée.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $orders->links() }}
@endsection 