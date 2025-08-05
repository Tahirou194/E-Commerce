<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Paydunya\Setup;
use Paydunya\Checkout\Store;
use Paydunya\Checkout\CheckoutInvoice;
use Paydunya\Checkout\CheckoutInvoiceItem;
use Illuminate\Support\Str;

class PaydunyaPaymentController extends Controller
{
    public function __construct()
    {
        // Configuration de PayDunya
        Setup::setMasterKey(config('paydunya.master_key'));
        Setup::setPublicKey(config('paydunya.public_key'));
        Setup::setPrivateKey(config('paydunya.private_key'));
        Setup::setToken(config('paydunya.token'));
        Setup::setMode(config('paydunya.mode')); // 'test' ou 'live'
        
        // Configuration du store
        Store::setName(config('paydunya.store.name'));
        Store::setTagline(config('paydunya.store.tagline'));
        Store::setPhoneNumber(config('paydunya.store.phone_number'));
        Store::setPostalAddress(config('paydunya.store.postal_address'));
        Store::setLogoUrl(config('paydunya.store.logo_url'));
    }

    /**
     * Initialise le paiement PayDunya
     */
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id,user_id,'.Auth::id(),
        ]);

        $order = Order::with('items.product')->findOrFail($request->order_id);
        
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé à cette commande.');
        }

        // Vérifier que la commande n'est pas déjà payée
        if ($order->statut_paiement === 'payé') {
            return redirect()->route('orders.show', $order->id)
                ->with('warning', 'Cette commande a déjà été payée.');
        }

        // Créer une facture PayDunya
        $invoice = new CheckoutInvoice();
        $invoice->setTotalAmount($order->total);
        $invoice->setDescription("Paiement de la commande #" . $order->id);
        $invoice->addCustomData('order_id', $order->id);
        
        // Ajouter les articles de la commande
        foreach ($order->items as $item) {
            $invoiceItem = new CheckoutInvoiceItem(
                $item->product->nom,
                $item->quantite,
                $item->prix,
                $item->prix * $item->quantite
            );
            $invoice->addItem($invoiceItem);
        }

        // Définir les URLs de retour
        $invoice->setCancelUrl(route('paydunya.cancel'));
        $invoice->setReturnUrl(route('paydunya.return'));
        $invoice->setCallbackUrl(route('paydunya.webhook'));

        // Créer la facture
        if ($invoice->create()) {
            // Sauvegarder l'ID de la facture PayDunya
            $order->paydunya_invoice_id = $invoice->getInvoiceHash();
            $order->save();
            
            // Rediriger vers la page de paiement PayDunya
            return redirect($invoice->getInvoiceUrl());
        } else {
            Log::error('Erreur lors de la création de la facture PayDunya', [
                'order_id' => $order->id,
                'error' => $invoice->getDebugText()
            ]);
            
            return back()->with('error', 'Une erreur est survenue lors de la création du paiement. Veuillez réessayer.');
        }
    }

    /**
     * Gère le retour après paiement (succès ou échec)
     */
    public function handleReturn(Request $request)
    {
        $token = $request->query('token');
        
        if (empty($token)) {
            return redirect()->route('home')
                ->with('error', 'Token de paiement manquant.');
        }

        $invoice = new CheckoutInvoice();
        
        if ($invoice->confirm($token)) {
            // Paiement réussi
            $order = Order::where('paydunya_invoice_id', $invoice->getInvoiceHash())->first();
            
            if ($order) {
                // Mettre à jour le statut de la commande
                $order->update([
                    'statut_paiement' => 'payé',
                    'mode_paiement' => 'en ligne',
                    'date_paiement' => now()
                ]);
                
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Paiement effectué avec succès !');
            }
        }
        
        // En cas d'échec de confirmation
        return redirect()->route('orders.index')
            ->with('error', 'Impossible de confirmer le paiement. Veuillez vérifier votre commande ou contacter le support.');
    }

    /**
     * Gère l'annulation du paiement
     */
    public function handleCancel(Request $request)
    {
        return redirect()->route('cart.index')
            ->with('warning', 'Paiement annulé. Votre panier a été conservé.');
    }

    /**
     * Webhook pour les notifications de paiement
     */
    public function handleWebhook(Request $request)
    {
        $data = $request->all();
        
        // Vérifier la signature de la requête
        if (!isset($data['data']['hash']) || $data['data']['hash'] !== hash('sha512', config('paydunya.master_key'))) {
            Log::warning('Tentative d\'accès non autorisée au webhook PayDunya', [
                'ip' => $request->ip(),
                'data' => $data
            ]);
            
            return response()->json(['status' => 'unauthorized'], 401);
        }

        $invoice = new CheckoutInvoice();
        
        if ($invoice->confirm($data['data']['token'])) {
            $order = Order::where('paydunya_invoice_id', $invoice->getInvoiceHash())->first();
            
            if ($order && $order->statut_paiement !== 'payé') {
                // Mettre à jour le statut de la commande
                $order->update([
                    'statut_paiement' => 'payé',
                    'mode_paiement' => 'en ligne',
                    'date_paiement' => now()
                ]);
                
                // Ici, vous pourriez ajouter l'envoi d'email de confirmation, etc.
                Log::info('Paiement confirmé via webhook', ['order_id' => $order->id]);
            }
            
            return response()->json(['status' => 'success']);
        }
        
        return response()->json(['status' => 'error', 'message' => 'Erreur lors de la confirmation du paiement'], 400);
    }
}
