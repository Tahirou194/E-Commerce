<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // Initialiser le paiement PayDunya
    public function initiatePayment(Request $request)
    {
        Log::info('=== DÉBUT INITIATION PAIEMENT PAYDUNYA ===');
        Log::info('Données reçues pour le paiement: ', $request->all());
        
        try {
            // Validation des données
            $validated = $request->validate([
                'ville' => 'required|string|max:255',
                'mode_paiement' => 'required|in:en_ligne',
            ]);
            
            // Récupération du panier
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Panier vide'
                ], 400);
            }
            
            // Calcul du total
            $total = collect($cart)->reduce(function($carry, $item) {
                return $carry + ($item['prix'] * $item['quantity']);
            }, 0);
            
            // Créer la commande avec statut "en attente de paiement"
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'statut' => 'en attente',
                'mode_paiement' => 'en_ligne',
                'statut_paiement' => 'en attente',
                'adresse' => $validated['ville'],
                'date' => now(),
            ]);
            
            // Ajouter les articles de la commande
            foreach ($cart as $productId => $item) {
                $order->items()->create([
                    'product_id' => $productId,
                    'quantite' => $item['quantity'],
                    'prix' => $item['prix'],
                ]);
            }
            
            // Simuler l'URL de redirection PayDunya (en mode test)
            $redirectUrl = route('payment.success', ['order_id' => $order->id]);
            
            Log::info('Paiement initié avec succès', [
                'order_id' => $order->id,
                'redirect_url' => $redirectUrl
            ]);
            
            return response()->json([
                'success' => true,
                'redirect_url' => $redirectUrl,
                'order_id' => $order->id
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'initiation du paiement: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'initialisation du paiement'
            ], 500);
        }
    }
    
    // Page de succès du paiement (simulation)
    public function success(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        
        // Simuler un paiement réussi
        $order->update([
            'statut_paiement' => 'payé',
            'statut' => 'validé'
        ]);
        
        // Vider le panier
        session()->forget('cart');
        
        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Paiement effectué avec succès ! Votre commande a été validée.');
    }
    
    // Page d'échec du paiement
    public function failure(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        
        // Marquer le paiement comme échoué
        $order->update([
            'statut_paiement' => 'échoué',
            'statut' => 'annulé'
        ]);
        
        return redirect()->route('orders.show', $order->id)
            ->with('error', 'Le paiement a échoué. Votre commande a été annulée.');
    }
}
