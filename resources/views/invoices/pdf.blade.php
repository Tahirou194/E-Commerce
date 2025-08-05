<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture #{{ $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .header { margin-bottom: 30px; }
        .header h2 { margin: 0; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .total { text-align: right; font-size: 16px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Facture #{{ $order->id }}</h2>
        <div>Date : {{ $order->date }}</div>
    </div>
    <div class="info">
        <strong>Client :</strong> {{ $order->user->name }}<br>
        <strong>Email :</strong> {{ $order->user->email }}<br>
        <strong>Adresse de livraison :</strong> {{ $order->adresse }}<br>
        <strong>Mode de paiement :</strong> {{ ucfirst($order->mode_paiement) }}<br>
    </div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->nom ?? '-' }}</td>
                    <td>{{ $item->quantite }}</td>
                    <td>{{ number_format($item->prix, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="total">Total TTC : {{ number_format($order->total, 0, ',', ' ') }} FCFA</div>
</body>
</html>