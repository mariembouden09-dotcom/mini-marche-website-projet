<?php
/*
 * mes_commandes.php — historique des commandes du client connecté
 * Utilise une jointure (INNER JOIN) entre details_commande et produits.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_connexion();

// 1) Les commandes de l'utilisateur connecté (la plus récente en premier)
$requete = $connexion->prepare(
    "SELECT * FROM commandes WHERE utilisateur_id = :uid ORDER BY date_commande DESC, id DESC"
);
$requete->execute([":uid" => $_SESSION["utilisateur_id"]]);
$commandes = $requete->fetchAll();

// 2) Requête préparée pour lire les produits d'une commande
$requete_details = $connexion->prepare(
    "SELECT details_commande.quantite, details_commande.prix, produits.nom, produits.image
     FROM details_commande
     INNER JOIN produits ON produits.id = details_commande.produit_id
     WHERE details_commande.commande_id = :cid"
);

$titre_page = "Mes commandes";
require "includes/header.php";
?>

<section class="page-section">
  <h2 class="titre-page">📋 Mes commandes</h2>

  <?php if (count($commandes) === 0): ?>
    <div class="form-card">
      <p class="vide">Vous n'avez pas encore passé de commande.</p>
      <a class="checkout-btn btn-lien" href="index.php">Voir les produits</a>
    </div>
  <?php endif; ?>

  <?php foreach ($commandes as $commande): ?>
    <?php
      $requete_details->execute([":cid" => $commande["id"]]);
      $details = $requete_details->fetchAll();
    ?>
    <article class="order-card">
      <div class="order-head">
        <h3>Commande N° <?= (int) $commande["id"] ?></h3>
        <span class="badge-statut statut-<?= e(strtolower(str_replace(["é", " "], ["e", "-"], $commande["statut"]))) ?>">
          <?= e($commande["statut"]) ?>
        </span>
      </div>
      <p class="order-meta">
        📅 <?= e(date("d/m/Y H:i", strtotime($commande["date_commande"]))) ?>
        · 📍 <?= e($commande["adresse_livraison"]) ?>
        · 📞 <?= e($commande["telephone"]) ?>
      </p>
      <ul class="order-lines">
        <?php foreach ($details as $d): ?>
          <li>
            <img src="<?= image_url($d["image"]) ?>" alt="">
            <span><?= e($d["nom"]) ?></span>
            <span><?= (int) $d["quantite"] ?> × <?= prix($d["prix"]) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="order-total">Total : <strong><?= prix($commande["total"]) ?></strong> · <?= e($commande["mode_paiement"]) ?></p>
    </article>
  <?php endforeach; ?>
</section>

<?php require "includes/footer.php"; ?>
