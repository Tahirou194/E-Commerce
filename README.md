# Ma Boutique - Plateforme E-commerce

![Ma Boutique](https://via.placeholder.com/1200x400?text=Ma+Boutique+E-commerce)

Plateforme e-commerce complète développée avec Laravel, offrant une expérience d'achat fluide et sécurisée avec différentes options de paiement.

## 🚀 Fonctionnalités

### Pour les clients
- 🛍️ Catalogue de produits avec catégories
- 🛒 Panier d'achat
- 💳 Paiement sécurisé en ligne (Wave, Orange Money)
- 📧 Notifications par email
- 📱 Interface responsive

### Pour les administrateurs
- 📊 Tableau de bord avec statistiques avancées
- 📦 Gestion des produits et catégories
- 📝 Gestion des commandes
- 👥 Gestion des utilisateurs
- 📈 Graphiques et rapports de vente

## 🛠️ Technologies utilisées

- **Backend** : Laravel 10.x
- **Frontend** : Bootstrap 5, jQuery, Chart.js
- **Base de données** : MySQL
- **Paiement** : PayDunya (Wave, Orange Money)
- **Autres** : Font Awesome, SweetAlert2

## 🚀 Installation

1. **Cloner le dépôt**
   ```bash
   git clone https://github.com/votre-utilisateur/ma-boutique.git
   cd ma-boutique
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurer la base de données**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ma_boutique
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Exécuter les migrations**
   ```bash
   php artisan migrate --seed
   ```

6. **Lancer le serveur**
   ```bash
   php artisan serve
   ```

## 📝 Configuration PayDunya

1. Créez un compte sur [PayDunya](https://paydunya.com)
2. Obtenez vos clés API
3. Configurez les variables d'environnement :
   ```env
   PAYDUNYA_MASTER_KEY=
   PAYDUNYA_PRIVATE_KEY=
   PAYDUNYA_PUBLIC_KEY=
   PAYDUNYA_TOKEN=
   PAYDUNYA_MODE=test
   ```

## 📊 Statistiques du projet

- Nombre de fonctionnalités implémentées : 15+
- Lignes de code : 10,000+
- Temps de développement : 2 mois

## 📞 Support

Pour toute question ou support, veuillez ouvrir une issue sur GitHub ou contacter l'équipe de développement.

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
"# E-Commerce" 
