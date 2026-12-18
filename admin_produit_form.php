<?php
/*
 * admin_produit_form.php — UN seul formulaire pour AJOUTER et MODIFIER un produit
 *   admin_produit_form.php        → ajout    (INSERT)
 *   admin_produit_form.php?id=5   → modification du produit 5 (UPDATE)
 * L'image peut être envoyée depuis l'ordinateur (upload) : elle est copiée dans images1/.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_admin();

$id      = (int) ($_GET["id"] ?? 0);
$modif   = $id > 0;                // true = modification, false = ajout
$erreurs = [];

// Valeurs par défaut du formulaire (ajout)
$produit = [
    "nom" => "", "description" => "", "prix" => "", "ancien_prix" => null,
    "image" => "", "categorie" => CATEGORIES[0], "stock" => 0,
];

// En modification : on charge le produit existant
if ($modif) {
    $requete = $connexion->prepare("SELECT * FROM produits WHERE id = :id");
    $requete->execute([":id" => $id]);
    $produit = $requete->fetch();
    if (!$produit) {
        message("Produit introuvable.", "erreur");
        rediriger("admin_produits.php");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1) Récupérer les champs
    $produit["nom"]         = trim($_POST["nom"] ?? "");
    $produit["description"] = trim($_POST["description"] ?? "");
    $produit["prix"]        = str_replace(",", ".", trim($_POST["prix"] ?? ""));
    $ancien                 = str_replace(",", ".", trim($_POST["ancien_prix"] ?? ""));
    $produit["ancien_prix"] = $ancien === "" ? null : $ancien;
    $produit["categorie"]   = $_POST["categorie"] ?? "";
    $produit["stock"]       = trim($_POST["stock"] ?? "");

    // 2) Vérifications
    if ($produit["nom"] === "") {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!is_numeric($produit["prix"]) || $produit["prix"] <= 0) {
        $erreurs[] = "Le prix doit être un nombre supérieur à 0.";
    }
    if ($produit["ancien_prix"] !== null && (!is_numeric($produit["ancien_prix"]) || $produit["ancien_prix"] <= $produit["prix"])) {
        $erreurs[] = "L'ancien prix (promotion) doit être supérieur au prix actuel.";
    }
    if (!in_array($produit["categorie"], CATEGORIES_ADMIN, true)) {
        $erreurs[] = "Catégorie invalide.";
    }
    if (filter_var($produit["stock"], FILTER_VALIDATE_INT) === false || $produit["stock"] < 0) {
        $erreurs[] = "Le stock doit être un nombre entier positif ou nul.";
    }

    // 3) Upload de l'image (facultatif)
    if (!empty($_FILES["image"]["name"])) {
        $fichier    = $_FILES["image"];
        $extension  = strtolower(pathinfo($fichier["name"], PATHINFO_EXTENSION));
        $autorisees = ["jpg", "jpeg", "png", "webp", "gif"];

        if ($fichier["error"] !== UPLOAD_ERR_OK) {
            $erreurs[] = "Erreur pendant l'envoi de l'image.";
        } elseif (!in_array($extension, $autorisees, true)) {
            $erreurs[] = "Format d'image refusé (jpg, jpeg, png, webp ou gif).";
        } elseif ($fichier["size"] > 2 * 1024 * 1024) {
            $erreurs[] = "L'image ne doit pas dépasser 2 Mo.";
        } elseif (getimagesize($fichier["tmp_name"]) === false) {
            $erreurs[] = "Le fichier envoyé n'est pas une image.";
        } elseif (!$erreurs) {
            // Nom unique pour ne jamais écraser une autre image
            $nouveau_nom = "produit_" . uniqid() . "." . $extension;
            if (move_uploaded_file($fichier["tmp_name"], __DIR__ . "/images1/" . $nouveau_nom)) {
                $produit["image"] = $nouveau_nom;
            } else {
                $erreurs[] = "Impossible d'enregistrer l'image.";
            }
        }
    }

    // 4) Enregistrer dans la base
    if (!$erreurs) {
        $valeurs = [
            ":nom"         => $produit["nom"],
            ":description" => $produit["description"] === "" ? null : $produit["description"],
            ":prix"        => $produit["prix"],
            ":ancien_prix" => $produit["ancien_prix"],
            ":image"       => $produit["image"] === "" ? null : $produit["image"],
            ":categorie"   => $produit["categorie"],
            ":stock"       => (int) $produit["stock"],
        ];

        if ($modif) {
            $sql = "UPDATE produits
                    SET nom = :nom, description = :description, prix = :prix, ancien_prix = :ancien_prix,
                        image = :image, categorie = :categorie, stock = :stock
                    WHERE id = :id";
            $valeurs[":id"] = $id;
            $texte = "Produit modifié avec succès.";
        } else {
            $sql = "INSERT INTO produits (nom, description, prix, ancien_prix, image, categorie, stock)
                    VALUES (:nom, :description, :prix, :ancien_prix, :image, :categorie, :stock)";
            $texte = "Produit ajouté avec succès.";
        }

        $requete = $connexion->prepare($sql);
        $requete->execute($valeurs);

        message($texte);
        rediriger("admin_produits.php");
    }
}

$titre_page  = $modif ? "Modifier un produit" : "Ajouter un produit";
$page_active = "admin_produits";
require "includes/header.php";
?>

<section class="page-section">
  <div class="form-card">
    <h2><?= $modif ? "✏ Modifier le produit N° " . $id : "➕ Ajouter un produit" ?></h2>

    <?php foreach ($erreurs as $err): ?>
      <div class="message message-erreur"><?= e($err) ?></div>
    <?php endforeach; ?>

    <!-- enctype="multipart/form-data" est OBLIGATOIRE pour envoyer un fichier -->
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <label>Nom du produit *
        <input type="text" name="nom" value="<?= e($produit["nom"]) ?>" required>
      </label>

      <label>Description
        <textarea name="description" rows="2"><?= e($produit["description"]) ?></textarea>
      </label>

      <div class="form-row">
        <label>Prix (DH) *
          <input type="number" name="prix" step="0.01" min="0.01" value="<?= e($produit["prix"]) ?>" required>
        </label>
        <label>Ancien prix (promotion)
          <input type="number" name="ancien_prix" step="0.01" min="0" value="<?= e($produit["ancien_prix"]) ?>" placeholder="Vide = pas de promo">
        </label>
      </div>

      <div class="form-row">
        <label>Catégorie *
          <select name="categorie">
            <?php foreach (CATEGORIES_ADMIN as $c): ?>
              <option value="<?= e($c) ?>" <?= $c === $produit["categorie"] ? "selected" : "" ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Stock *
          <input type="number" name="stock" min="0" step="1" value="<?= e($produit["stock"]) ?>" required>
        </label>
      </div>

      <label>Image (jpg, png, webp — 2 Mo max.)
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
      </label>
      <?php if ($produit["image"]): ?>
        <p class="image-actuelle">
          Image actuelle : <img class="mini-img" src="<?= image_url($produit["image"]) ?>" alt="">
          <small>(laisser vide pour la garder)</small>
        </p>
      <?php endif; ?>

      <div class="form-actions">
        <a href="admin_produits.php" class="btn-secondaire">Annuler</a>
        <button type="submit" class="checkout-btn"><?= $modif ? "Enregistrer" : "Ajouter" ?></button>
      </div>
    </form>
  </div>
</section>

<?php require "includes/footer.php"; ?>
