@extends('layouts.app')

@section('title', 'MA BOUTIQUE - Accueil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <div class="mb-5">
                <h1 class="display-4 fw-bold text-primary mb-4">
                    <i class="fas fa-shopping-bag me-3"></i>
                    Bienvenue chez MA BOUTIQUE
                </h1>
                <p class="lead text-muted mb-4">
                    Découvrez notre sélection de produits de qualité à des prix compétitifs
                </p>
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Livraison Rapide</h5>
                                <p class="card-text text-muted">Livraison gratuite pour toute commande</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Paiement Sécurisé</h5>
                                <p class="card-text text-muted">Paiement en ligne ou à la livraison</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Service Client</h5>
                                <p class="card-text text-muted">Support disponible 24h/24</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-6">
                <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 text-white font-semibold shadow-lg hover:from-purple-500 hover:to-blue-500 transition">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Voir le catalogue
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
