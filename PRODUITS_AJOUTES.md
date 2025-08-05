# 📦 Catalogue de Produits - Boutique E-Commerce

## 🎯 Vue d'ensemble
Votre boutique e-commerce contient maintenant **plus de 30 produits** répartis dans **10 catégories** différentes, tous avec des images de haute qualité et des prix en FCFA.

## 📋 Catégories disponibles

### 1. 🖥️ **Informatique** (6 produits)
- Ordinateur portable HP Pavilion - 450 000 FCFA
- Smartphone Samsung Galaxy S23 - 280 000 FCFA
- Tablette iPad Air - 320 000 FCFA
- Écouteurs Bluetooth Sony WH-1000XM4 - 85 000 FCFA
- Montre connectée Apple Watch Series 8 - 180 000 FCFA
- Clavier mécanique Logitech - 45 000 FCFA

### 2. 👕 **Mode** (5 produits)
- Chaussures de sport Nike Air Max - 55 000 FCFA
- Sac à dos Adidas Originals - 35 000 FCFA
- T-shirt en coton bio - 12 000 FCFA
- Jean Levi's 501 - 28 000 FCFA
- Veste en cuir Zara - 65 000 FCFA

### 3. 🏠 **Maison** (5 produits)
- Canapé 3 places en cuir - 350 000 FCFA
- Table basse design - 55 000 FCFA
- Lampadaire LED moderne - 45 000 FCFA
- Machine à café Nespresso - 85 000 FCFA
- Mixeur KitchenAid - 120 000 FCFA

### 4. ⚽ **Sport** (3 produits)
- Ballon de football Adidas - 15 000 FCFA
- Raquette de tennis Wilson - 45 000 FCFA
- Tapis de yoga Lululemon - 25 000 FCFA

### 5. 📚 **Livres** (2 produits)
- Le Petit Prince - Antoine de Saint-Exupéry - 8 500 FCFA
- Harry Potter à l'école des sorciers - 12 000 FCFA

### 6. 💄 **Beauté** (3 produits)
- Parfum Chanel N°5 - 85 000 FCFA
- Kit maquillage MAC - 45 000 FCFA
- Sérum visage La Roche-Posay - 28 000 FCFA

### 7. 🧸 **Jouets** (3 produits)
- Lego Star Wars Millennium Falcon - 850 000 FCFA
- Poupée Barbie Fashionista - 25 000 FCFA
- Voiture télécommandée RC - 45 000 FCFA

### 8. 🚗 **Automobile** (2 produits)
- GPS TomTom Go Premium - 85 000 FCFA
- Siège auto bébé Maxi-Cosi - 120 000 FCFA

### 9. 🌱 **Jardinage** (3 produits)
- Tondeuse à gazon Honda - 180 000 FCFA
- Kit outils de jardinage - 35 000 FCFA
- Arrosoir en métal vintage - 8 500 FCFA

### 10. 🎵 **Musique** (4 produits)
- Guitare acoustique Yamaha - 85 000 FCFA
- Piano numérique Roland - 280 000 FCFA
- Microphone Shure SM58 - 45 000 FCFA
- Casque audio Sennheiser HD 660S - 120 000 FCFA

## 🚀 Comment utiliser

### Pour exécuter les seeders :
```bash
# Option 1 : Utiliser le script PowerShell
.\seed_products.ps1

# Option 2 : Commandes manuelles
php artisan migrate:fresh
php artisan db:seed
```

### Pour vérifier les produits :
```bash
php artisan tinker
# Puis dans tinker :
App\Models\Product::count(); // Nombre total de produits
App\Models\Category::count(); // Nombre de catégories
App\Models\Product::with('category')->get(); // Voir tous les produits avec leurs catégories
```

## 📊 Statistiques
- **Total produits** : 35+
- **Total catégories** : 10
- **Prix moyen** : ~150 000 FCFA
- **Gamme de prix** : 8 500 - 850 000 FCFA
- **Images** : Toutes les images sont hébergées sur Unsplash (haute qualité)

## 🎨 Fonctionnalités
- ✅ Prix en FCFA
- ✅ Images de haute qualité
- ✅ Descriptions détaillées
- ✅ Stock réaliste
- ✅ Catégorisation complète
- ✅ Compatible avec le système de panier existant

## 🔧 Maintenance
Pour ajouter de nouveaux produits, modifiez le fichier `database/seeders/ProductSeeder.php` et relancez les seeders.

---
*Dernière mise à jour : $(Get-Date)* 