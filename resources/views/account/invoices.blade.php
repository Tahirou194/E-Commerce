@extends('layouts.app')

@section('title', 'Mes factures')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Mes factures</h1>
    @if($invoices->isEmpty())
        <div class="alert alert-info">Aucune facture disponible.</div>
    @else
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Commande</th>
                    <th>Télécharger</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->id }}</td>
                        <td>{{ $invoice->created_at->format('d/m/Y') }}</td>
                        <td>#{{ $invoice->order->id ?? '-' }}</td>
                        <td>
                            <a href="{{ route('account.downloadInvoice', $invoice->id) }}" class="btn btn-primary btn-sm">PDF</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection 