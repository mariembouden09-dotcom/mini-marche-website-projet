<?php
/*
 * carte_produit.php — affiche UNE carte produit
 * Avant de l'inclure, la variable $produit doit contenir une ligne de la table produits.
 * Les attributs data-id, data-name, data-price et data-stock sont lus par script.js (panier).
 */
$en_promo = $produit["ancien_prix"] !== null;
$en_stock = $produit["stock"] > 0;
?>
<div class="product-card fade-in"
     data-id="<?= (int) $produit["id"] ?>"
     data-name="<?= e($produit["nom"]) ?>"
     data-price="<?= e($produit["prix"]) ?>"
     data-stock="<?= (int) $produit["stock"] ?>">

  <?php if ($en_promo): ?>
    <span class="badge-promo">Promotion</span>
  <?php endif; ?>

  <img src="<?= image_url($produit["image"]) ?>" alt="<?= e($produit["nom"]) ?>">
  <h3><?= e($produit["nom"]) ?></h3>

  <?php if (!empty($produit["description"])): ?>
    <p class="product-meta"><?= e($produit["description"]) ?></p>
  <?php endif; ?>

  <?php if ($en_promo): ?>
    <p class="olde-price"><?= prix($produit["ancien_prix"]) ?></p>
  <?php endif; ?>

  <div class="price-card">
    <span class="price"><?= prix($produit["prix"]) ?></span>
    <?php if ($en_stock): ?>
      <button class="card-btn">Ajouter au panier</button>
    <?php else: ?>
      <button class="card-btn" disabled>Rupture de stock</button>
    <?php endif; ?>
  </div>
</div>
