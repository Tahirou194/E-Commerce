# Script pour tester l'affichage des images dans l'admin
Write-Host "=== TEST DES IMAGES ADMIN ===" -ForegroundColor Green
Write-Host ""

# Vérifier les produits avec leurs images
Write-Host "1. Vérification des produits et images..." -ForegroundColor Yellow
php artisan tinker --execute="
echo '=== PRODUITS AVEC IMAGES ===' . PHP_EOL;
foreach(App\Models\Product::with('images')->get() as \$product) {
    echo 'Produit: ' . \$product->nom . PHP_EOL;
    echo '  - Images: ' . \$product->images->count() . PHP_EOL;
    foreach(\$product->images as \$img) {
        echo '  - URL: ' . \$img->url . PHP_EOL;
        \$isExternal = Str::startsWith(\$img->url, 'http');
        echo '  - Externe: ' . (\$isExternal ? 'OUI' : 'NON') . PHP_EOL;
    }
    echo '---' . PHP_EOL;
}
"

Write-Host ""
Write-Host "2. Test de l'URL admin:" -ForegroundColor Yellow
Write-Host "Ouvrez votre navigateur et allez sur: http://localhost:8000/admin/produits" -ForegroundColor Cyan

Write-Host ""
Write-Host "=== RÉSULTAT ATTENDU ===" -ForegroundColor Green
Write-Host "✅ Images des produits visibles (80x60px)" -ForegroundColor Green
Write-Host "✅ Boutons 'Modifier' et 'Supprimer' avec texte" -ForegroundColor Green
Write-Host "✅ Images externes (Unsplash) chargées correctement" -ForegroundColor Green
Write-Host "✅ Effet hover sur les images" -ForegroundColor Green

Write-Host ""
Write-Host "🔧 Si les images ne s'affichent pas:" -ForegroundColor Yellow
Write-Host "1. Vérifiez la console du navigateur (F12)" -ForegroundColor White
Write-Host "2. Vérifiez que les URLs Unsplash sont accessibles" -ForegroundColor White
Write-Host "3. Relancez le serveur: php artisan serve" -ForegroundColor White

Write-Host ""
Write-Host "🎉 Test terminé ! Vérifiez votre interface admin." -ForegroundColor Green 