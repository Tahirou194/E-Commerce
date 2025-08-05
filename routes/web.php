<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaydunyaPaymentController;

// Accueil et catalogue
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produits/{id}', [ProductController::class, 'show'])->name('products.show');

// Panier
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/modifier/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/panier/supprimer/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Commande (auth obligatoire)
Route::middleware('auth')->group(function() {
    Route::get('/commande', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/commande', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/mes-commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mes-commandes/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/mes-commandes/{id}/facture', [OrderController::class, 'downloadInvoice'])->name('orders.invoice');

    // Compte client
    Route::get('/mon-compte', [AccountController::class, 'show'])->name('account.show');
    Route::post('/mon-compte', [AccountController::class, 'update'])->name('account.update');
    Route::get('/mes-factures', [AccountController::class, 'invoices'])->name('account.invoices');
    Route::get('/facture/{id}/telecharger', [AccountController::class, 'downloadInvoice'])->name('account.downloadInvoice');

    // Routes de paiement PayDunya
    Route::post('/paiement/paydunya/initier', [PaymentController::class, 'initiatePayment'])->name('paydunya.initiate');
    Route::get('/paiement/success/{order_id}', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/paiement/failure/{order_id}', [PaymentController::class, 'failure'])->name('payment.failure');
    

});

// Routes Back-Office Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produits', \App\Http\Controllers\Admin\AdminProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\AdminCategoryController::class);
    Route::resource('commandes', \App\Http\Controllers\Admin\AdminOrderController::class);
    Route::resource('utilisateurs', \App\Http\Controllers\Admin\AdminUserController::class);
    Route::delete('produits/{product}/image/{image}', [\App\Http\Controllers\Admin\AdminProductController::class, 'deleteImage'])->name('produits.image.delete');
});

// Routes de débogage
Route::get('/debug/produits', [ProductController::class, 'debug'])->name('products.debug');
Route::get('/debug2', [\App\Http\Controllers\DebugController::class, 'products'])->name('debug.products');

// Route de test temporaire
Route::get('/test-db', [\App\Http\Controllers\TestController::class, 'test']);

// Auth routes Laravel (login, register, logout, etc.)
// use Illuminate\Support\Facades\Auth;
// Auth::routes();

require __DIR__.'/auth.php';
