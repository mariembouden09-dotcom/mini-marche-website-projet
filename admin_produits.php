<?php
/*
 * admin_produits.php — liste des produits (réservé à l'administrateur)
 * Actions : ajouter, modifier, supprimer.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_admin();

// Filtre optionnel par catégorie : admin_produits.php?categorie=Boisson
$filtre = $_GET["categorie"] ?? "";

if (in_array($filtre, CATEGORIES_ADMIN, true)) {
    $requete = $connexion->prepare("SELECT * FROM produits WHERE categorie = :c ORDER BY id DESC");
    $requete->execute([":c" => $filtre]);
} else {
    $filtre  = "";
    $requete = $connexion->query("SELECT * FROM produits ORDER BY id DESC");
}
$produits = $requete->fetchAll();

$titre_page  = "Gestion des produits";
$page_active = "admin_produits";
require "includes/header.php";
?>

<section class="page-section">
  <div class="admin-head">
    <h2 class="titre-page">⚙ Gestion des produits <span class="compteur">(<?= count($produits) ?>)</span></h2>
    <a href="admin_produit_form.php" class="checkout-btn btn-lien">+ Ajouter un produit</a>
  </div>

  <form method="get" class="filtre">
    <label>Catégorie :
      <select name="categorie" onchange="this.form.submit()">
        <option value="">Toutes</option>
        <?php foreach (CATEGORIES_ADMIN as $c): ?>
          <option value="<?= e($c) ?>" <?= $c === $filtre ? "selected" : "" ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>ID</th><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
          <tr>
            <td><?= (int) $p["id"] ?></td>
            <td><img class="mini-img" src="<?= image_url($p["image"]) ?>" alt=""></td>
            <td><?= e($p["nom"]) ?></td>
            <td><?= e($p["categorie"]) ?></td>
            <td>
              <?= prix($p["prix"]) ?>
              <?php if ($p["ancien_prix"] !== null): ?>
                <br><span class="olde-price"><?= prix($p["ancien_prix"]) ?></span>
              <?php endif; ?>
            </td>
            <td class="<?= $p["stock"] <= 5 ? "stock-bas" : "" ?>"><?= (int) $p["stock"] ?></td>
            <td class="actions">
              <a class="btn-petit btn-modifier" href="admin_produit_form.php?id=<?= (int) $p["id"] ?>">Modifier</a>
              <!-- Suppression en POST (jamais avec un simple lien) + confirmation JavaScript -->
              <form action="admin_supprimer_produit.php" method="post"
                    onsubmit="return confirm('Supprimer « <?= e(addslashes($p["nom"])) ?> » ?');">
                <input type="hidden" name="id" value="<?= (int) $p["id"] ?>">
                <button type="submit" class="btn-petit btn-supprimer">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require "includes/footer.php"; ?>
