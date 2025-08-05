@extends('admin.layout')

@section('title', 'Tableau de bord')

@push('styles')
<style>
    body, .admin-content {
        background: linear-gradient(135deg, #e0e7ff 0%, #f0abfc 100%) !important;
        min-height: 100vh;
    }
    .minimal-stats {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 2rem;
        margin: 2.5rem 0 2rem 0;
    }
    .minimal-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f1f1f1;
        min-width: 220px;
        padding: 2.2rem 2.5rem 1.5rem 2.5rem;
        text-align: center;
        box-shadow: none;
        margin-bottom: 1rem;
        transition: background 0.2s;
    }
    .minimal-card:hover {
        background: #f8fafc;
    }
    .minimal-title {
        font-size: 1.05rem;
        color: #888;
        font-weight: 500;
        margin-bottom: 0.7rem;
        letter-spacing: 0.5px;
    }
    .minimal-value {
        font-size: 2.3rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 0.2rem;
    }
    .minimal-sub {
        font-size: 0.95rem;
        color: #b0b0b0;
        margin-bottom: 0.2rem;
    }
    .minimal-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin: 2rem 0 2.5rem 0;
    }
    .minimal-btn {
        background: #f5f5f5;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #222;
        font-weight: 500;
        padding: 0.7rem 1.5rem;
        font-size: 1rem;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .minimal-btn:hover {
        background: #e5e7eb;
        color: #111;
    }
    .minimal-section {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f1f1f1;
        margin-bottom: 2rem;
        padding: 2rem 1.5rem;
    }
    .minimal-section-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 1.2rem;
        text-align: left;
    }
    .minimal-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .minimal-list li {
        padding: 0.7rem 0;
        border-bottom: 1px solid #f1f1f1;
        color: #444;
        font-size: 1rem;
    }
    .minimal-list li:last-child {
        border-bottom: none;
    }
    .empty-state {
        text-align: center;
        color: #bbb;
        padding: 2rem 0;
        font-size: 1.1rem;
    }
    @media (max-width: 900px) {
        .minimal-stats {
            flex-direction: column;
            align-items: center;
        }
        .minimal-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="minimal-stats">
        <div class="minimal-card">
            <div class="minimal-title">Chiffre d'affaires</div>
            <div class="minimal-value">{{ number_format($stats['chiffreAffaires'], 0, ',', ' ') }} FCFA</div>
            <div class="minimal-sub">Total encaissé</div>
        </div>
        <div class="minimal-card">
            <div class="minimal-title">Commandes</div>
            <div class="minimal-value">{{ $stats['nbCommandes'] }}</div>
            <div class="minimal-sub">Total</div>
        </div>
        <div class="minimal-card">
            <div class="minimal-title">Clients</div>
            <div class="minimal-value">{{ $stats['nbClients'] }}</div>
            <div class="minimal-sub">Inscrits</div>
        </div>
        <div class="minimal-card">
            <div class="minimal-title">Produits</div>
            <div class="minimal-value">{{ $stats['nbProduits'] }}</div>
            <div class="minimal-sub">En stock</div>
        </div>
    </div>
    <div class="minimal-actions">
        <a href="{{ route('admin.produits.create') }}" class="minimal-btn">Ajouter un produit</a>
        <a href="{{ route('admin.commandes.index') }}" class="minimal-btn">Voir les commandes</a>
        <a href="{{ route('admin.utilisateurs.index') }}" class="minimal-btn">Gérer les clients</a>
        <a href="{{ route('home') }}" class="minimal-btn" target="_blank">Voir le site</a>
    </div>
    <div class="row">
        <div class="col-md-7">
            <div class="minimal-section">
                <div class="minimal-section-title">Commandes récentes</div>
                @if($commandesRecentes->count() > 0)
                    <ul class="minimal-list">
                        @foreach($commandesRecentes as $commande)
                            <li>
                                #{{ $commande->id }} — {{ $commande->user->name ?? 'Client supprimé' }} — {{ number_format($commande->total, 0, ',', ' ') }} FCFA — {{ $commande->created_at->format('d/m/Y H:i') }}
                            </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="empty-state">Aucune commande récente</div>
                    @endif
            </div>
        </div>
        <div class="col-md-5">
            <div class="minimal-section">
                <div class="minimal-section-title">Produits populaires</div>
                @if($produitsPopulaires->count() > 0)
                    <ul class="minimal-list">
                        @foreach($produitsPopulaires as $produit)
                            <li>
                                {{ $produit->nom }} — {{ $produit->ventes ?? 0 }} ventes — {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                            </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="empty-state">Aucun produit populaire</div>
                    @endif
            </div>
        </div>
    </div>
</div>
@endsection