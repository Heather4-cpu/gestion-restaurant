# Gestion des stocks et dépenses — Restaurant

Application web en **PHP / HTML / CSS** (sans framework) pour gérer :
- le **stock** d'un restaurant (produits, quantités, seuils d'alerte, entrées/sorties) ;
- les **dépenses quotidiennes** (achats, charges, maintenance...).

## Structure du projet

```
gestion-restaurant/
├── config/
│   └── database.php        Connexion PDO (à configurer)
├── includes/
│   ├── functions.php        Fonctions utilitaires (formatage, flash, etc.)
│   ├── header.php           En-tête + menu latéral
│   └── footer.php           Pied de page
├── assets/css/style.css     Feuille de style
├── stock/
│   ├── liste.php             Liste des produits + jauges de niveau
│   ├── ajouter.php           Ajouter un produit
│   ├── modifier.php          Modifier un produit
│   ├── supprimer.php         Supprimer un produit
│   ├── mouvement.php         Enregistrer une entrée/sortie de stock
│   └── historique.php        Historique des mouvements
├── depenses/
│   ├── liste.php              Journal des dépenses + filtres
│   ├── ajouter.php            Nouvelle dépense
│   ├── modifier.php           Modifier une dépense
│   └── supprimer.php          Supprimer une dépense
├── index.php                 Tableau de bord (KPI + alertes)
└── database.sql              Script de création de la base de données
```

## Installation (avec XAMPP / WAMP / MAMP)

1. Copiez le dossier `gestion-restaurant` dans le répertoire web de votre serveur :
   - XAMPP (Windows) : `C:\xampp\htdocs\`
   - WAMP : `C:\wamp64\www\`
   - MAMP/Linux : `/var/www/html/`

2. Démarrez **Apache** et **MySQL** depuis votre panneau de contrôle.

3. Créez la base de données en important le fichier `database.sql` :
   - Via **phpMyAdmin** : onglet *Importer* → sélectionnez `database.sql` → *Exécuter*.
   - Ou en ligne de commande :
     ```
     mysql -u root -p < database.sql
     ```

4. Vérifiez/adaptez les identifiants de connexion dans `config/database.php` :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'restaurant_gestion');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. Ouvrez votre navigateur à l'adresse :
   ```
   http://localhost/gestion-restaurant/
   ```

## Fonctionnalités

**Tableau de bord**
- Total des dépenses du jour et du mois
- Valeur totale du stock
- Alertes de rupture / stock bas
- Dernières dépenses et derniers mouvements de stock

**Stock**
- Ajout, modification, suppression de produits
- Catégorie, unité de mesure, prix unitaire, seuil d'alerte
- Enregistrement des **entrées** (achats/livraisons) et **sorties** (consommation/pertes)
- Jauge visuelle du niveau de stock avec code couleur (vert / ambre / rouge)
- Historique complet des mouvements

**Dépenses**
- Ajout, modification, suppression de dépenses
- Catégorie, montant, mode de paiement, date, note
- Filtres par période et par catégorie
- Total calculé automatiquement selon la sélection

## Notes techniques

- Connexion à la base de données via **PDO** avec requêtes préparées (protection contre les injections SQL).
- Toutes les sorties HTML passent par la fonction `e()` (échappement `htmlspecialchars`) contre les failles XSS.
- Les messages de confirmation/erreur utilisent un système de "flash message" en session.
- Le design est autonome (aucune dépendance JS obligatoire), avec Google Fonts (Fraunces, Inter, IBM Plex Mono) chargées en CDN — l'application reste fonctionnelle hors-ligne, seule la typographie de secours s'applique alors.

## Évolutions possibles

- Authentification multi-utilisateurs (gérant, caissier...)
- Export PDF/Excel des dépenses et de l'état du stock
- Gestion des fournisseurs et des recettes (liaison stock ↔ plats vendus)
- Graphiques d'évolution des dépenses (Chart.js)
