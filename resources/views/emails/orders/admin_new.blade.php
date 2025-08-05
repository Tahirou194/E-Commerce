@component('mail::message')
# Nouvelle commande reçue

Une nouvelle commande **#{{ $order->id }}** a été passée par {{ $order->user->name }} ({{ $order->user->email }}).

**Date :** {{ $order->date }}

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

La facture PDF est en pièce jointe.
@endcomponent
