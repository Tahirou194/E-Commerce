<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques principales simplifiées
        $stats = $this->getMainStats();
        
        // Commandes récentes
        $commandesRecentes = $this->getRecentOrders();
        
        // Produits populaires
        $produitsPopulaires = $this->getPopularProducts();

        return view('admin.dashboard', compact(
            'stats',
            'commandesRecentes',
            'produitsPopulaires'
        ));
    }

    /**
     * Récupère les statistiques principales
     */
    private function getMainStats()
    {
        // Chiffre d'affaires total
        $chiffreAffaires = Order::where('statut_paiement', 'payé')->sum('total');
        
        // Nombre de commandes
        $nbCommandes = Order::count();
        
        // Nombre de clients
        $nbClients = User::where('role', 'client')->count();
        
        // Nombre de produits
        $nbProduits = Product::count();

        return [
            'chiffreAffaires' => $chiffreAffaires,
            'nbCommandes' => $nbCommandes,
            'nbClients' => $nbClients,
            'nbProduits' => $nbProduits
        ];
    }

    /**
     * Récupère les commandes récentes
     */
    private function getRecentOrders()
    {
        return Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Récupère les produits populaires
     */
    private function getPopularProducts()
    {
        return Product::withCount(['orderItems as ventes' => function($query) {
            $query->select(DB::raw('COALESCE(SUM(quantite), 0)'));
        }])
        ->orderByDesc('ventes')
        ->take(5)
        ->get();
    }
}
