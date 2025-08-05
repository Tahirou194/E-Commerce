<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    // Afficher le profil utilisateur
    public function show()
    {
        $user = Auth::user();
        return view('account.show', compact('user'));
    }

    // Mettre à jour le profil utilisateur
    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        return redirect()->route('account.show')->with('success', 'Profil mis à jour !');
    }

    // Liste des factures du client
    public function invoices()
    {
        $invoices = Invoice::whereHas('order', function($q) {
            $q->where('user_id', Auth::id());
        })->with('order')->orderByDesc('created_at')->get();
        return view('account.invoices', compact('invoices'));
    }

    // Télécharger une facture PDF
    public function downloadInvoice($id)
    {
        $invoice = Invoice::whereHas('order', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);
        if (!Storage::exists($invoice->chemin_pdf)) {
            return back()->with('error', 'Fichier non trouvé.');
        }
        return Storage::download($invoice->chemin_pdf);
    }
}
