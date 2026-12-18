<?php
/*
 * header.php — début commun à toutes les pages (en-tête + menu + panier)
 * Variables à définir AVANT d'inclure ce fichier :
 *   $titre_page  : texte de l'onglet du navigateur
 *   $page_active : "accueil", "promotion" ou le nom d'une catégorie
 *   $avec_panier : true pour afficher le panier (pages produits)
 */
$titre_page  = $titre_page  ?? "Mini-Supermarket";
$page_active = $page_active ?? "";
$avec_panier = $avec_panier ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titre_page) ?> - Mini-Supermarket</title>
  <link rel="stylesheet" href="styl.css">
</head>
<body>
  <header class="top-header">
    <div class="left-group">
      <button id="modeToggle" class="mode-btn">🌙</button>
      <a href="index.php" class="logo-wrap">
        <div class="logo"><img src="images1/logo.jpg" alt="logo"></div>
        <div>
          <h1 class="brand-name">Mini-Supermarket</h1>
          <p class="brand-subtitle">Les meilleurs produits aux meilleurs prix</p>
        </div>
      </a>
    </div>

    <?php if ($avec_panier): ?>
    <div class="search-container">
      <input type="text" id="search" class="search-bar" placeholder="Rechercher un produit...">
      <button class="search-button">🔍</button>
    </div>
    <?php endif; ?>

    <div class="header-actions">
      <?php if (est_connecte()): ?>
        <span class="user-chip">👋 <?= e($_SESSION["prenom"]) ?></span>
      <?php endif; ?>
      <div class="cart-icon">
        <a href="<?= $avec_panier ? "#panier" : "index.php#panier" ?>" class="header-icon">🛒</a>
        <span id="cart-badge">0</span>
      </div>
      <a href="compte.php" class="header-icon account-link" title="Mon compte">👤</a>
    </div>
  </header>

  <nav class="main-nav">
    <ul class="nav-menu">
      <li><a href="index.php" class="<?= $page_active === "accueil" ? "active" : "" ?>">Accueil</a></li>
      <?php foreach (CATEGORIES as $cat): ?>
        <li>
          <a href="categorie.php?nom=<?= urlencode($cat) ?>" class="<?= $page_active === $cat ? "active" : "" ?>">
            <?= e($cat) ?>
          </a>
        </li>
      <?php endforeach; ?>
      <li><a href="promotion.php" class="<?= $page_active === "promotion" ? "active" : "" ?>">Promotion</a></li>
      <?php if (est_admin()): ?>
        <li><a href="admin_produits.php" class="nav-admin <?= $page_active === "admin_produits" ? "active" : "" ?>">⚙ Produits</a></li>
        <li><a href="admin_commandes.php" class="nav-admin <?= $page_active === "admin_commandes" ? "active" : "" ?>">📦 Commandes</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="page-messages"><?php afficher_message(); ?></div>

  <?php if ($avec_panier): ?>
  <section class="cart-section" id="panier">
    <div class="cart-box">
      <h2>🛒 Mon Panier</h2>
      <div id="cart-items"></div>
      <div class="cart-summary">
        <p>Articles : <span id="cart-count">0</span></p>
        <p>Total : <span id="cart-total">0.00</span> DH</p>
      </div>
      <div class="cart-buttons">
        <button id="clear-cart" class="clear-cart-btn">Vider le panier</button>
        <!-- Le panier (en JSON) est envoyé à commander.php par ce formulaire -->
        <form id="form-commande" action="commander.php" method="post">
          <input type="hidden" name="panier" id="panier-json">
          <button type="submit" class="checkout-btn">Passer la commande</button>
        </form>
      </div>
    </div>
  </section>
  <?php endif; ?>
