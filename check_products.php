<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illware\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Vérifier la connexion à la base de données
    DB::connection()->getPdo();
    echo "Connexion à la base de données réussie!\n";
    
    // Vérifier les tables
    $tables = DB::select('SHOW TABLES');
    echo "Tables dans la base de données :\n";
    foreach ($tables as $table) {
        print_r($table);
    }
    
    // Vérifier les produits
    $products = DB::table('products')->get();
    echo "\nProduits dans la base de données :\n";
    print_r($products->toArray());
    
} catch (\Exception $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
