@extends('layouts.app')

@section('title', 'Mes commandes')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Mes commandes</h1>
    @if($orders->isEmpty())
        <div class="alert alert-info">Vous n'avez pas encore passé de commande.</div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Voir le catalogue</a>
    @else
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->date }}</td>
                        <td>{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                        <td>{{ ucfirst($order->statut) }}</td>
                        <td>{{ ucfirst($order->statut_paiement) }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">Voir</a>
                            @if($order->invoice)
                                <a href="{{ route('account.downloadInvoice', $order->invoice->id) }}" class="btn btn-secondary btn-sm">Facture PDF</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection 