# Mini-Supermarket — version PHP / MySQL

Réalisé par **Mariem Bouden** — EST Dakhla, filière CDL, module Développement Web Avancé.

Le site part de la première version en HTML, CSS et JavaScript (pages `*.html`). Cette version ajoute PHP et MySQL : comptes, catalogue lu dans la base, commandes et espace administrateur.

## Installation (une seule fois)

1. Dans **XAMPP**, démarrer **Apache** et **MySQL**.
2. Ouvrir `http://localhost/mini-marche-mariem/install.php`.
3. Remplir le formulaire (nom, prénom, email, mot de passe). La page crée alors :
   - la base `mini_marche_mariem` et ses 4 tables ;
   - les 91 produits des anciennes pages HTML ;
   - votre compte **administrateur**.
4. Ouvrir `http://localhost/mini-marche-mariem/index.php`.

Autre méthode : importer `database.sql` dans phpMyAdmin (onglet Importer), puis ouvrir `install.php` pour créer le compte administrateur.

## Rôle de chaque fichier

| Fichier | Rôle | Notions PHP |
|---|---|---|
| `includes/connexion.php` | Connexion à MySQL | PDO, try/catch |
| `includes/fonctions.php` | Fonctions communes, session, catégories | session_start, htmlspecialchars |
| `includes/header.php` / `footer.php` | En-tête, menu, panier, pied de page communs | include / require |
| `includes/carte_produit.php` | Affichage d'une carte produit | Variables, conditions |
| `install.php` | Crée la base et le compte admin | CREATE DATABASE, password_hash |
| `index.php` | Accueil : nouveautés, promotions, 4 produits par catégorie | SELECT, foreach, requête préparée |
| `categorie.php?nom=…` | Une seule page pour toutes les catégories | $_GET, WHERE |
| `promotion.php` | Produits dont `ancien_prix` est rempli | IS NOT NULL |
| `compte.php` | Inscription / connexion, ou espace personnel | Formulaires POST, $_SESSION |
| `inscription.php` | Crée un compte client | INSERT, password_hash, erreur 23000 |
| `connexion_utilisateur.php` | Connecte l'utilisateur | password_verify, session_regenerate_id |
| `deconnexion.php` | Déconnecte l'utilisateur | session_destroy |
| `commander.php` | Récapitulatif et validation de la commande | JSON, transaction, FOR UPDATE |
| `mes_commandes.php` | Historique des commandes du client | INNER JOIN |
| `admin_produits.php` | Liste des produits (admin) | Contrôle du rôle |
| `admin_produit_form.php` | Ajouter / modifier un produit + image | INSERT / UPDATE, upload ($_FILES) |
| `admin_supprimer_produit.php` | Supprimer un produit | DELETE, clé étrangère |
| `admin_commandes.php` | Toutes les commandes + statut | UPDATE, transaction, remise en stock |
| `script.js` | Mode sombre, recherche, panier (localStorage) | JavaScript |
| `database.sql` | Structure de la base + produits de départ | SQL |

## Base de données `mini_marche_mariem`

- **utilisateurs** (id, nom, prenom, email, mot_de_passe, role, date_creation)
- **produits** (id, nom, description, prix, ancien_prix, image, categorie, stock, date_ajout)
- **commandes** (id, utilisateur_id → utilisateurs, total, adresse_livraison, telephone, mode_paiement, statut, date_commande)
- **details_commande** (id, commande_id → commandes, produit_id → produits, quantite, prix)

## Améliorations par rapport à la première version

- Inscription et connexion en PHP (mot de passe haché), et plus dans le localStorage.
- Tous les produits sont dans la base, donc tous peuvent être commandés.
- Une seule page `categorie.php` remplace les 6 pages HTML de catégories.
- Promotions gérées par la colonne `ancien_prix`.
- Envoi d'images depuis le formulaire administrateur.
- Contrôle du stock lors de la commande ; stock remis si la commande est annulée.

Les fichiers `*.html` de la première version sont conservés. Le dossier `ancienne_version/` garde aussi l'ancien `script.js` et l'ancien `styl.css`.
