<?php
/*
 * admin_commandes.php — toutes les commandes + changement de statut (administrateur)
 * Si une commande est annulée, les produits sont remis en stock.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_admin();

// ---------- Changement de statut (formulaire POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $commande_id = (int) ($_POST["commande_id"] ?? 0);
    $statut      = $_POST["statut"] ?? "";

    if (!in_array($statut, STATUTS, true)) {
        message("Statut invalide.", "erreur");
        rediriger("admin_commandes.php");
    }

    try {
        $connexion->beginTransaction();

        $lire = $connexion->prepare("SELECT statut FROM commandes WHERE id = :id FOR UPDATE");
        $lire->execute([":id" => $commande_id]);
        $ancien = $lire->fetchColumn();

        if ($ancien === false) {
            throw new Exception("Commande introuvable.");
        }
        if ($ancien === "Annulée") {
            throw new Exception("Une commande annulée ne peut plus changer de statut.");
        }

        // Annulation : on remet les quantités en stock
        if ($statut === "Annulée") {
            $remettre = $connexion->prepare(
                "UPDATE produits
                 INNER JOIN details_commande ON details_commande.produit_id = produits.id
                 SET produits.stock = produits.stock + details_commande.quantite
                 WHERE details_commande.commande_id = :id"
            );
            $remettre->execute([":id" => $commande_id]);
        }

        $maj = $connexion->prepare("UPDATE commandes SET statut = :statut WHERE id = :id");
        $maj->execute([":statut" => $statut, ":id" => $commande_id]);

        $connexion->commit();
        message("Commande N° $commande_id : statut « $statut » enregistré.");

    } catch (Exception $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        message($e instanceof PDOException ? "Erreur lors de la mise à jour." : $e->getMessage(), "erreur");
    }
    rediriger("admin_commandes.php");
}

// ---------- Liste des commandes avec le nom du client (jointure) ----------
$commandes = $connexion->query(
    "SELECT commandes.*, utilisateurs.nom, utilisateurs.prenom, utilisateurs.email
     FROM commandes
     INNER JOIN utilisateurs ON utilisateurs.id = commandes.utilisateur_id
     ORDER BY commandes.date_commande DESC, commandes.id DESC"
)->fetchAll();

$requete_details = $connexion->prepare(
    "SELECT details_commande.quantite, details_commande.prix, produits.nom
     FROM details_commande
     INNER JOIN produits ON produits.id = details_commande.produit_id
     WHERE details_commande.commande_id = :cid"
);

$titre_page  = "Gestion des commandes";
$page_active = "admin_commandes";
require "includes/header.php";
?>

<section class="page-section">
  <h2 class="titre-page">📦 Gestion des commandes <span class="compteur">(<?= count($commandes) ?>)</span></h2>

  <?php if (count($commandes) === 0): ?>
    <div class="form-card"><p class="vide">Aucune commande pour le moment.</p></div>
  <?php endif; ?>

  <?php foreach ($commandes as $c): ?>
    <?php
      $requete_details->execute([":cid" => $c["id"]]);
      $details = $requete_details->fetchAll();
    ?>
    <article class="order-card">
      <div class="order-head">
        <h3>Commande N° <?= (int) $c["id"] ?> — <?= e($c["prenom"] . " " . $c["nom"]) ?></h3>
        <span class="badge-statut statut-<?= e(strtolower(str_replace(["é", " "], ["e", "-"], $c["statut"]))) ?>">
          <?= e($c["statut"]) ?>
        </span>
      </div>
      <p class="order-meta">
        📅 <?= e(date("d/m/Y H:i", strtotime($c["date_commande"]))) ?>
        · ✉ <?= e($c["email"]) ?> · 📞 <?= e($c["telephone"]) ?>
        · 📍 <?= e($c["adresse_livraison"]) ?>
      </p>
      <ul class="order-lines simple">
        <?php foreach ($details as $d): ?>
          <li><span><?= e($d["nom"]) ?></span><span><?= (int) $d["quantite"] ?> × <?= prix($d["prix"]) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <div class="order-foot">
        <p class="order-total">Total : <strong><?= prix($c["total"]) ?></strong></p>

        <?php if ($c["statut"] !== "Annulée"): ?>
          <form method="post" class="form-statut">
            <input type="hidden" name="commande_id" value="<?= (int) $c["id"] ?>">
            <select name="statut">
              <?php foreach (STATUTS as $s): ?>
                <option value="<?= e($s) ?>" <?= $s === $c["statut"] ? "selected" : "" ?>><?= e($s) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-petit btn-modifier">Mettre à jour</button>
          </form>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<?php require "includes/footer.php"; ?>
