@extends('layouts.app')

@section('title', 'Paiement réussi')

@section('content')
<div class="container py-4 text-center">
    <h1 class="mb-4 text-success">Merci pour votre paiement !</h1>
    <p class="lead">Votre commande a bien été enregistrée et payée.<br>
    Vous recevrez un e-mail de confirmation avec votre facture PDF.</p>
    <a href="{{ route('orders.index') }}" class="btn btn-primary mt-3">Voir mes commandes</a>
</div>
@endsection 