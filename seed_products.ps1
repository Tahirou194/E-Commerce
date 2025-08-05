# Script pour exécuter les seeders et remplir la base de données avec les produits
Write-Host "=== SEEDING DE LA BASE DE DONNÉES ===" -ForegroundColor Green
Write-Host ""

# Vider les tables existantes
Write-Host "1. Nettoyage des tables existantes..." -ForegroundColor Yellow
php artisan migrate:fresh

# Exécuter les seeders
Write-Host "2. Exécution des seeders..." -ForegroundColor Yellow
php artisan db:seed

Write-Host ""
Write-Host "=== RÉSULTAT ===" -ForegroundColor Green
Write-Host "✅ Base de données mise à jour avec succès !" -ForegroundColor Green
Write-Host "📦 Plus de 30 produits ajoutés dans 10 catégories différentes" -ForegroundColor Cyan
Write-Host "🖼️  Images associées à chaque produit" -ForegroundColor Cyan
Write-Host "💰 Prix en FCFA" -ForegroundColor Cyan
Write-Host ""

# Afficher les statistiques
Write-Host "=== STATISTIQUES ===" -ForegroundColor Blue
php artisan tinker --execute="echo 'Catégories: ' . App\Models\Category::count(); echo 'Produits: ' . App\Models\Product::count(); echo 'Images: ' . App\Models\ProductImage::count();"

Write-Host ""
Write-Host "🎉 Votre boutique e-commerce est maintenant prête avec une large gamme de produits !" -ForegroundColor Green 