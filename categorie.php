<?php
/*
 * categorie.php — UNE seule page pour toutes les catégories
 * Exemple : categorie.php?nom=Boisson affiche tous les produits de la catégorie Boisson.
 * (Avant, il fallait une page HTML par catégorie : Boisson.html, Boulangerie.html...)
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

$nom = $_GET["nom"] ?? "";

// On accepte seulement une catégorie connue
if (!in_array($nom, CATEGORIES, true)) {
    rediriger("index.php");
}

$requete = $connexion->prepare("SELECT * FROM produits WHERE categorie = :categorie ORDER BY nom");
$requete->execute([":categorie" => $nom]);
$produits = $requete->fetchAll();

$titre_page  = $nom;
$page_active = $nom;
$avec_panier = true;
require "includes/header.php";
?>

<section class="products">
  <div class="section-head">
    <h2><?= e($nom) ?> <span class="compteur">(<?= count($produits) ?> produits)</span></h2>
  </div>

  <?php if (count($produits) === 0): ?>
    <p class="vide">Aucun produit dans cette catégorie pour le moment.</p>
  <?php endif; ?>

  <?php foreach ($produits as $produit) { include "includes/carte_produit.php"; } ?>
</section>

<?php require "includes/footer.php"; ?>
