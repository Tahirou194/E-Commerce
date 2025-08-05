# Script pour tester l'affichage des produits
Write-Host "=== TEST D'AFFICHAGE DES PRODUITS ===" -ForegroundColor Green
Write-Host ""

# Vérifier le nombre de produits dans la base de données
Write-Host "1. Vérification du nombre de produits..." -ForegroundColor Yellow
php artisan tinker --execute="echo 'Total produits: ' . App\Models\Product::count(); echo 'Total catégories: ' . App\Models\Category::count(); echo 'Total images: ' . App\Models\ProductImage::count();"

Write-Host ""
Write-Host "2. Détail par catégorie:" -ForegroundColor Yellow
php artisan tinker --execute="
foreach(App\Models\Category::withCount('products')->get() as \$cat) {
    echo \$cat->nom . ': ' . \$cat->products_count . ' produits' . PHP_EOL;
}
"

Write-Host ""
Write-Host "3. Test de l'URL de la page d'accueil:" -ForegroundColor Yellow
Write-Host "Ouvrez votre navigateur et allez sur: http://localhost:8000" -ForegroundColor Cyan
Write-Host "Ou testez avec différents paramètres:" -ForegroundColor Cyan
Write-Host "  - http://localhost:8000?per_page=24" -ForegroundColor White
Write-Host "  - http://localhost:8000?per_page=36" -ForegroundColor White
Write-Host "  - http://localhost:8000?per_page=all" -ForegroundColor White

Write-Host ""
Write-Host "=== RÉSULTAT ATTENDU ===" -ForegroundColor Green
Write-Host "✅ Plus de 30 produits devraient être visibles" -ForegroundColor Green
Write-Host "✅ Option pour afficher 24, 36, 48 ou tous les produits" -ForegroundColor Green
Write-Host "✅ Pagination fonctionnelle" -ForegroundColor Green
Write-Host "✅ Filtres par catégorie et recherche" -ForegroundColor Green

Write-Host ""
Write-Host "🎉 Test terminé ! Vérifiez votre page d'accueil." -ForegroundColor Green 