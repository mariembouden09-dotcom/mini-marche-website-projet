<?php
/*
 * promotion.php — produits en promotion
 * Un produit est en promotion quand sa colonne ancien_prix n'est pas vide (NULL).
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

$produits = $connexion->query(
    "SELECT * FROM produits WHERE ancien_prix IS NOT NULL ORDER BY nom"
)->fetchAll();

$titre_page  = "Promotion";
$page_active = "promotion";
$avec_panier = true;
require "includes/header.php";
?>

<div class="promo-video">
  <video class="promo-video-m" autoplay loop muted preload="auto">
    <source src="video/1221.mp4" type="video/mp4">
  </video>
</div>

<section class="products">
  <div class="section-head">
    <h2>🔥 Promotions <span class="compteur">(<?= count($produits) ?> produits)</span></h2>
  </div>
  <?php foreach ($produits as $produit) { include "includes/carte_produit.php"; } ?>
</section>

<?php require "includes/footer.php"; ?>
