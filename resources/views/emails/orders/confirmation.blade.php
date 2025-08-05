@component('mail::message')
# Merci pour votre commande !

Bonjour {{ $order->user->name }},

Votre commande **#{{ $order->id }}** a bien été enregistrée le {{ $order->date }}.

**Adresse de livraison :**
{{ $order->adresse }}

**Récapitulatif :**
@component('mail::table')
| Produit | Quantité | Prix unitaire | Sous-total |
|---------|----------|--------------|------------|
@foreach($order->items as $item)
| {{ $item->product->nom ?? '-' }} | {{ $item->quantite }} | {{ number_format($item->prix, 0, ',', ' ') }} FCFA | {{ number_format($item->prix * $item->quantite, 0, ',', ' ') }} FCFA |
@endforeach
@endcomponent

**Total TTC :** {{ number_format($order->total, 0, ',', ' ') }} FCFA

Votre facture PDF est en pièce jointe.

Merci pour votre confiance !
@endcomponent
