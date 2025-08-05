<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminNewOrder;

class OrderController extends Controller
{
    // Formulaire de commande
    public function create()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }
        return view('orders.create', compact('cart'));
    }

    // Validation et enregistrement de la commande
    public function store(Request $request)
    {
        \Log::info('=== DÉBUT TRAITEMENT COMMANDE ===');
        \Log::info('Données reçues pour la commande : ', $request->all());
        
        try {
            // Validation des données
            $validated = $request->validate([
                'ville' => 'required|string|max:255',
                'mode_paiement' => 'required|in:livraison,en_ligne',
            ]);
            \Log::info('Validation des données réussie', $validated);
            
            // Récupération du panier
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                \Log::warning('Tentative de commande avec un panier vide');
                return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
            }
            \Log::info('Panier récupéré', ['items_count' => count($cart)]);
            
            DB::beginTransaction();
            \Log::info('Début de la transaction de base de données');
            
            // Calcul du total
            $total = collect($cart)->reduce(function($carry, $item) {
                return $carry + ($item['prix'] * $item['quantity']);
            }, 0);
            \Log::info('Total calculé', ['total' => $total]);
            
            // Création de la commande
            $orderData = [
                'user_id' => Auth::id(),
                'total' => $total,
                'statut' => 'en attente',
                'mode_paiement' => $validated['mode_paiement'],
                'statut_paiement' => $validated['mode_paiement'] === 'en_ligne' ? 'en attente' : 'non payé',
                'adresse' => $validated['ville'],
                'date' => Carbon::now(),
            ];
            \Log::info('Création de la commande avec les données', $orderData);
            
            $order = Order::create($orderData);
            \Log::info('Commande créée', ['order_id' => $order->id]);
            
            // Ajout des articles de la commande
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                
                if (!$product) {
                    throw new \Exception("Produit introuvable avec l'ID: $productId");
                }
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit: {$product->nom}. Stock disponible: {$product->stock}, Quantité demandée: {$item['quantity']}");
                }
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantite' => $item['quantity'],
                    'prix' => $item['prix'],
                ]);
                \Log::info('Article ajouté à la commande', [
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['prix']
                ]);
                
                // Mise à jour du stock
                $product->stock -= $item['quantity'];
                $product->save();
                \Log::info('Stock mis à jour', [
                    'product_id' => $product->id,
                    'new_stock' => $product->stock
                ]);
            }
            
            // Génération de la facture PDF
            try {
                $pdf = Pdf::loadView('invoices.pdf', ['order' => $order->load(['user', 'items.product'])]);
                $pdfPath = 'factures/facture_' . $order->id . '.pdf';
                \Storage::disk('public')->put($pdfPath, $pdf->output());
                \Log::info('Facture PDF générée', ['path' => $pdfPath]);
                
                Invoice::create([
                    'order_id' => $order->id,
                    'chemin_pdf' => $pdfPath,
                ]);
                \Log::info('Facture enregistrée en base de données');
                
                // Envoi des emails (en tâche de fond si possible)
                try {
                    Mail::to($order->user->email)->send(new OrderConfirmation($order, $pdfPath));
                    \Log::info('Email de confirmation envoyé au client', ['email' => $order->user->email]);
                    
                    Mail::to(config('mail.admin_address', 'admin@demo.com'))->send(new AdminNewOrder($order, $pdfPath));
                    \Log::info('Notification de nouvelle commande envoyée à l\'admin');
                } catch (\Exception $e) {
                    // On ne bloque pas le processus si l'envoi d'email échoue
                    \Log::error('Erreur lors de l\'envoi des emails: ' . $e->getMessage());
                }
                
            } catch (\Exception $e) {
                // On continue même si la génération du PDF échoue
                \Log::error('Erreur lors de la génération du PDF: ' . $e->getMessage());
            }
            
            DB::commit();
            \Log::info('Transaction de base de données terminée avec succès');
            
            // Vidage du panier
            session()->forget('cart');
            \Log::info('Panier vidé après commande réussie');
            
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Commande passée avec succès !');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation: ' . json_encode($e->errors()));
            return back()->withErrors($e->errors())->withInput();
                
        } catch (\Exception $e) {
            try {
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                    \Log::error('Erreur de transaction, rollback effectué: ' . $e->getMessage());
                }
            } catch (\Exception $rollbackException) {
                \Log::error('Erreur lors du rollback: ' . $rollbackException->getMessage());
            }
            \Log::error('Erreur lors de la création de la commande: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()
                ->with('error', 'Une erreur est survenue lors de la validation de votre commande: ' . $e->getMessage())
                ->withInput();
        } finally {
            \Log::info('=== FIN TRAITEMENT COMMANDE ===');
        }
    }

    // Historique des commandes du client
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderByDesc('date')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    // Détail d'une commande
    public function show($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // Télécharger la facture PDF
    public function downloadInvoice($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        
        if (!$order->invoice) {
            // Si la facture n'existe pas encore, on la génère
            $pdf = Pdf::loadView('invoices.pdf', ['order' => $order]);
            $pdfPath = 'factures/facture_' . $order->id . '.pdf';
            
            // Création du répertoire s'il n'existe pas
            if (!\Storage::disk('public')->exists('factures')) {
                \Storage::disk('public')->makeDirectory('factures');
            }
            
            \Storage::disk('public')->put($pdfPath, $pdf->output());
            
            $invoice = Invoice::create([
                'order_id' => $order->id,
                'chemin_pdf' => $pdfPath,
            ]);
            
            return $pdf->download('facture-' . $order->id . '.pdf');
        }
        
        // Si la facture existe déjà, on la télécharge
        if (\Storage::disk('public')->exists($order->invoice->chemin_pdf)) {
            return response()->download(
                storage_path('app/public/' . $order->invoice->chemin_pdf),
                'facture-' . $order->id . '.pdf',
                ['Content-Type' => 'application/pdf']
            );
        }
        
        // En cas d'erreur, on régénère le PDF
        $pdf = Pdf::loadView('invoices.pdf', ['order' => $order]);
        return $pdf->download('facture-' . $order->id . '.pdf');
    }
}
