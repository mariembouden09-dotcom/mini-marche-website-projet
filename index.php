<?php
/*
 * index.php — page d'accueil
 * Pour chaque catégorie, on affiche 4 produits lus dans la table produits.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

// 1) Les 4 derniers produits ajoutés (les ajouts de l'admin apparaissent ici)
$nouveautes = $connexion->query(
    "SELECT * FROM produits ORDER BY date_ajout DESC, id DESC LIMIT 4"
)->fetchAll();

// 2) Les produits en promotion (ancien_prix rempli)
$promotions = $connexion->query(
    "SELECT * FROM produits WHERE ancien_prix IS NOT NULL ORDER BY id LIMIT 4"
)->fetchAll();

// 3) 4 produits par catégorie : on prépare la requête UNE fois, on l'exécute pour chaque catégorie
$requete = $connexion->prepare("SELECT * FROM produits WHERE categorie = :categorie ORDER BY id LIMIT 4");
$par_categorie = [];
foreach (CATEGORIES as $categorie) {
    $requete->execute([":categorie" => $categorie]);
    $par_categorie[$categorie] = $requete->fetchAll();
}

$titre_page  = "Accueil";
$page_active = "accueil";
$avec_panier = true;
require "includes/header.php";
?>

<section class="products">
  <div class="section-head">
    <h2>🆕 Nouveautés</h2>
  </div>
  <?php foreach ($nouveautes as $produit) { include "includes/carte_produit.php"; } ?>
</section>

<?php if ($promotions): ?>
<section class="products">
  <div class="section-head">
    <h2>🔥 Promotions</h2>
    <a href="promotion.php">Voir tout →</a>
  </div>
  <?php foreach ($promotions as $produit) { include "includes/carte_produit.php"; } ?>
</section>
<?php endif; ?>

<?php foreach ($par_categorie as $categorie => $produits): ?>
  <?php if (count($produits) > 0): ?>
  <section class="products">
    <div class="section-head">
      <h2><?= e($categorie) ?></h2>
      <a href="categorie.php?nom=<?= urlencode($categorie) ?>">Voir tout →</a>
    </div>
    <?php foreach ($produits as $produit) { include "includes/carte_produit.php"; } ?>
  </section>
  <?php endif; ?>
<?php endforeach; ?>

<?php require "includes/footer.php"; ?>
