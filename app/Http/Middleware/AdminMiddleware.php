<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vous devez être connecté.');
        }
        
        // Temporairement, permettre l'accès à tous les utilisateurs connectés
        // if (Auth::user()->role !== 'admin') {
        //     return redirect('/')->with('error', 'Accès réservé aux administrateurs.');
        // }
        
        return $next($request);
    }
}
