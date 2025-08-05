<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // Liste des utilisateurs
    public function index()
    {
        $users = User::orderByDesc('created_at')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    // Détail d'un utilisateur + historique commandes
    public function show($id)
    {
        $user = User::findOrFail($id);
        $orders = Order::where('user_id', $id)->orderByDesc('date')->get();
        return view('admin.users.show', compact('user', 'orders'));
    }

    // Formulaire d'édition
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Mise à jour d'un utilisateur
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:client,admin',
        ]);
        $user->update($request->only(['name', 'email', 'role']));
        return redirect()->route('admin.utilisateurs.index')->with('success', 'Utilisateur mis à jour !');
    }

    // Suppression d'un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.utilisateurs.index')->with('success', 'Utilisateur supprimé !');
    }
}
