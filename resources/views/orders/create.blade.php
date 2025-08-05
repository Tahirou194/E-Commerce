@extends('layouts.app')

@section('title', 'Passer commande')

@push('styles')
<style>
    .payment-method {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
    }
    .payment-method:hover {
        border-color: #0d6efd;
        background-color: #f8f9fa;
    }
    .payment-method.active {
        border: 2px solid #0d6efd;
        background-color: #f0f7ff;
    }
    .payment-method input[type="radio"] {
        position: absolute;
        opacity: 0;
    }
    .payment-method .method-content {
        display: flex;
        align-items: center;
    }
    .payment-method .method-icon {
        width: 40px;
        margin-right: 15px;
        text-align: center;
    }
    .payment-method .method-icon i {
        font-size: 1.75rem;
    }
    .payment-method .method-details {
        flex: 1;
    }
    .payment-method .method-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .payment-method .method-description {
        font-size: 0.875rem;
        color: #6c757d;
        margin-bottom: 0;
    }
    .online-payment-options {
        padding-left: 30px;
        margin-top: 10px;
        display: none;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Passer ma commande</h1>
    @if(empty($cart))
        <div class="alert alert-info">Votre panier est vide.</div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Voir le catalogue</a>
    @else
        <form id="order-form" action="{{ route('orders.store') }}" method="POST" class="card p-4">
            @csrf
            <div class="mb-3">
                <label for="ville" class="form-label">Ville de livraison</label>
                <input type="text" name="ville" id="ville" class="form-control" required placeholder="Entrez la ville de livraison (ex : Paris, Dakar, New York...)" value="{{ old('ville') }}">
                @error('ville')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold mb-3">Méthode de paiement</label>
                
                <!-- Paiement à la livraison -->
                <div class="payment-method mb-3" id="livraison-method">
                    <div class="method-content">
                        <div class="method-icon">
                            <i class="fas fa-truck text-primary"></i>
                        </div>
                        <div class="method-details">
                            <div class="method-title">Paiement à la livraison</div>
                            <p class="method-description">Payez en espèces à la réception de votre commande</p>
                        </div>
                        <input type="radio" name="mode_paiement" id="paiement_livraison" value="livraison" checked>
                    </div>
                </div>

                <!-- Paiement en ligne -->
                <div class="payment-method" id="online-method">
                    <div class="method-content">
                        <div class="method-icon">
                            <i class="fas fa-credit-card text-success"></i>
                        </div>
                        <div class="method-details">
                            <div class="method-title">Paiement en ligne sécurisé</div>
                            <p class="method-description">Paiement sécurisé par carte bancaire ou mobile money</p>
                        </div>
                        <input type="radio" name="mode_paiement" id="paiement_online" value="en_ligne">
                    </div>
                    
                    <!-- Options de paiement en ligne (cachées par défaut) -->
                    <div class="online-payment-options" id="onlinePaymentOptions">
                        <div class="payment-method mb-2">
                            <div class="method-content">
                                <div class="method-icon">
                                    <i class="fas fa-mobile-alt text-info"></i>
                                </div>
                                <div class="method-details">
                                    <div class="method-title">Orange Money</div>
                                    <p class="method-description">Paiement sécurisé via votre compte Orange Money</p>
                                </div>
                                <input type="radio" name="mobile_money_provider" id="orange_money" value="orange_money">
                            </div>
                        </div>
                        
                        <div class="payment-method">
                            <div class="method-content">
                                <div class="method-icon">
                                    <i class="fas fa-wave-square text-warning"></i>
                                </div>
                                <div class="method-details">
                                    <div class="method-title">Wave</div>
                                    <p class="method-description">Paiement sécurisé via votre compte Wave</p>
                                </div>
                                <input type="radio" name="mobile_money_provider" id="wave" value="wave">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="onlinePaymentInfo" class="alert alert-info mt-3 d-none">
                    <i class="fas fa-lock me-2"></i> Paiement 100% sécurisé. Vos informations de paiement sont cryptées.
                </div>
            </div>
            <h5 class="mt-4">Récapitulatif</h5>
            <ul class="list-group mb-3">
                @php $total = 0; @endphp
                @foreach($cart as $item)
                    @php $total += $item['prix'] * $item['quantity']; @endphp
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $item['nom'] }} x {{ $item['quantity'] }}
                        <span>{{ number_format($item['prix'] * $item['quantity'], 0, ',', ' ') }} FCFA</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <strong>Total</strong>
                    <strong>{{ number_format($total, 0, ',', ' ') }} FCFA</strong>
                </li>
            </ul>
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au panier
                </a>
                <button type="submit" id="submit-order-btn" class="btn btn-success">
                    <span id="submit-text">Valider la commande</span>
                    <span id="loading-spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </form>
    @endif
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('order-form');
        const submitBtn = document.getElementById('submit-order-btn');
        const submitText = document.getElementById('submit-text');
        const loadingSpinner = document.getElementById('loading-spinner');
        const onlinePaymentInfo = document.getElementById('onlinePaymentInfo');
        const paymentMethods = document.querySelectorAll('input[name="mode_paiement"]');

        // Afficher/masquer les informations de paiement en ligne
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'en_ligne') {
                    onlinePaymentInfo.classList.remove('d-none');
                } else {
                    onlinePaymentInfo.classList.add('d-none');
                }
            });
        });

        // Gestion de la soumission du formulaire
        form.addEventListener('submit', function(e) {
            const selectedPayment = document.querySelector('input[name="mode_paiement"]:checked');
            if (selectedPayment && selectedPayment.value === 'en_ligne') {
                e.preventDefault();
                // Désactiver le bouton et afficher le spinner
                submitBtn.disabled = true;
                submitText.textContent = 'Redirection vers PayDunya...';
                loadingSpinner.classList.remove('d-none');
                // Créer un formulaire temporaire pour envoyer la requête AJAX
                const formData = new FormData(form);
                // Envoyer la requête AJAX pour initier le paiement PayDunya
                fetch('{{ route("paydunya.initiate") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.redirect_url) {
                        // Rediriger vers la page de paiement PayDunya
                        window.location.href = data.redirect_url;
                    } else {
                        throw new Error('Aucune URL de redirection reçue');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue lors de l\'initialisation du paiement. Veuillez réessayer.');
                    submitBtn.disabled = false;
                    submitText.textContent = 'Valider la commande';
                    loadingSpinner.classList.add('d-none');
                });
            }
            // Sinon, le submit se fait normalement pour la livraison
        });
    });
</script>
@endpush