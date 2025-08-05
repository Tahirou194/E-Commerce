<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Liste des commandes
    public function index()
    {
        $orders = Order::with('user')->orderByDesc('date')->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    // Détail d'une commande
    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'invoice'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Formulaire d'édition (statut, paiement)
    public function edit($id)
    {
        $order = Order::with(['user', 'items.product', 'invoice'])->findOrFail($id);
        return view('admin.orders.edit', compact('order'));
    }

    // Mise à jour du statut ou du paiement
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'statut' => 'required|in:en attente,expédiée,livrée,annulée',
            'statut_paiement' => 'required|in:payé,non payé',
        ]);
        $order->statut = $request->statut;
        $order->statut_paiement = $request->statut_paiement;
        $order->save();
        return redirect()->route('admin.commandes.show', $order->id)->with('success', 'Commande mise à jour !');
    }

    // Suppression d'une commande
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('admin.commandes.index')->with('success', 'Commande supprimée !');
    }
}
