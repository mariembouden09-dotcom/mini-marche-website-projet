<?php
/*
 * commander.php — validation de la commande
 *
 * Étape A : le panier arrive de script.js (JSON) → on affiche le récapitulatif
 *           avec les VRAIS prix lus dans la base + le formulaire adresse/téléphone.
 * Étape B : le client confirme → TRANSACTION :
 *           vérifier le stock, INSERT commandes, INSERT details_commande, UPDATE stock.
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_connexion();   // il faut être connecté pour commander

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    rediriger("index.php#panier");
}

// ---------- 1) Lire le panier envoyé en JSON ----------
// Format attendu : [{"id": 3, "quantity": 2}, {"id": 7, "quantity": 1}]
$panier_json = $_POST["panier"] ?? "[]";
$panier      = json_decode($panier_json, true);

// On regroupe les quantités par id de produit, en refusant les valeurs bizarres
$quantites = [];
if (is_array($panier)) {
    foreach ($panier as $article) {
        $id  = (int) ($article["id"] ?? 0);
        $qte = (int) ($article["quantity"] ?? 0);
        if ($id > 0 && $qte > 0 && $qte <= 100) {
            $quantites[$id] = ($quantites[$id] ?? 0) + $qte;
        }
    }
}

if (count($quantites) === 0) {
    message("Votre panier est vide.", "erreur");
    rediriger("index.php#panier");
}

// ---------- 2) Lire les produits dans la base (on ne fait pas confiance aux prix du navigateur) ----------
// On fabrique autant de « ? » que de produits : WHERE id IN (?, ?, ?)
$marqueurs = implode(",", array_fill(0, count($quantites), "?"));
$requete = $connexion->prepare("SELECT id, nom, prix, stock, image FROM produits WHERE id IN ($marqueurs)");
$requete->execute(array_keys($quantites));

$lignes = [];
$total  = 0;
foreach ($requete->fetchAll() as $p) {
    $qte = $quantites[$p["id"]];
    $sous_total = $p["prix"] * $qte;
    $total += $sous_total;
    $lignes[] = ["produit" => $p, "quantite" => $qte, "sous_total" => $sous_total];
}

$erreur = "";

// ---------- 3) Le client a cliqué sur « Confirmer la commande » ----------
if (isset($_POST["confirmer"])) {
    $adresse   = trim($_POST["adresse"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");

    if ($adresse === "" || $telephone === "") {
        $erreur = "Veuillez saisir l'adresse de livraison et le téléphone.";
    } elseif (!preg_match('/^\+?[0-9 ]{9,15}$/', $telephone)) {
        $erreur = "Le numéro de téléphone n'est pas valide (ex. 0612345678).";
    } else {
        try {
            // Début de la transaction : soit TOUT est enregistré, soit RIEN
            $connexion->beginTransaction();

            $total_commande = 0;
            $prix_actuels   = [];   // prix de chaque produit au moment de l'achat
            $verif = $connexion->prepare("SELECT nom, prix, stock FROM produits WHERE id = :id FOR UPDATE");

            // a) Vérifier le stock de chaque produit (FOR UPDATE bloque la ligne pendant la transaction)
            foreach ($quantites as $id => $qte) {
                $verif->execute([":id" => $id]);
                $p = $verif->fetch();
                if (!$p) {
                    throw new Exception("Un produit du panier n'existe plus.");
                }
                if ($p["stock"] < $qte) {
                    throw new Exception("Stock insuffisant pour « " . $p["nom"] . " » (reste " . $p["stock"] . ").");
                }
                $prix_actuels[$id] = $p["prix"];
                $total_commande   += $p["prix"] * $qte;
            }

            // b) Créer la commande
            $ins = $connexion->prepare(
                "INSERT INTO commandes (utilisateur_id, total, adresse_livraison, telephone, mode_paiement, statut)
                 VALUES (:uid, :total, :adresse, :tel, 'Paiement à la livraison', 'En attente')"
            );
            $ins->execute([
                ":uid"     => $_SESSION["utilisateur_id"],
                ":total"   => $total_commande,
                ":adresse" => $adresse,
                ":tel"     => $telephone,
            ]);
            $commande_id = $connexion->lastInsertId();   // id de la commande créée

            // c) Ajouter chaque produit dans details_commande et diminuer le stock
            $detail = $connexion->prepare(
                "INSERT INTO details_commande (commande_id, produit_id, quantite, prix)
                 VALUES (:cid, :pid, :qte, :prix)"
            );
            $stock = $connexion->prepare("UPDATE produits SET stock = stock - :qte WHERE id = :id");

            foreach ($quantites as $id => $qte) {
                $detail->execute([":cid" => $commande_id, ":pid" => $id, ":qte" => $qte, ":prix" => $prix_actuels[$id]]);
                $stock->execute([":qte" => $qte, ":id" => $id]);
            }

            $connexion->commit();   // tout s'est bien passé : on valide

            $_SESSION["vider_panier"] = true;   // footer.php videra le panier du navigateur
            message("Merci ! Votre commande N° $commande_id a été enregistrée (paiement à la livraison).");
            rediriger("mes_commandes.php");

        } catch (Exception $e) {
            // Un problème : on annule tout ce qui a été fait dans la transaction
            if ($connexion->inTransaction()) {
                $connexion->rollBack();
            }
            $erreur = ($e instanceof PDOException) ? "Erreur lors de l'enregistrement de la commande." : $e->getMessage();
        }
    }
}

$titre_page = "Passer une commande";
require "includes/header.php";
?>

<section class="page-section">
  <div class="form-card large">
    <h2>🧾 Passer une commande</h2>

    <?php if ($erreur): ?>
      <div class="message message-erreur"><?= e($erreur) ?></div>
    <?php endif; ?>

    <table class="data-table">
      <thead>
        <tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th></tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td class="cellule-produit">
              <img src="<?= image_url($l["produit"]["image"]) ?>" alt="">
              <?= e($l["produit"]["nom"]) ?>
              <?php if ($l["produit"]["stock"] < $l["quantite"]): ?>
                <span class="alerte-stock">Stock : <?= (int) $l["produit"]["stock"] ?></span>
              <?php endif; ?>
            </td>
            <td><?= prix($l["produit"]["prix"]) ?></td>
            <td><?= (int) $l["quantite"] ?></td>
            <td><?= prix($l["sous_total"]) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><td colspan="3">Total</td><td><strong><?= prix($total) ?></strong></td></tr>
      </tfoot>
    </table>

    <form method="post" class="form-grid">
      <!-- On renvoie le même panier avec le formulaire -->
      <input type="hidden" name="panier" value="<?= e($panier_json) ?>">

      <label>Adresse de livraison
        <input type="text" name="adresse" value="<?= e($_POST["adresse"] ?? "") ?>" placeholder="Ex. Hay Lhassani, Dakhla" required>
      </label>
      <label>Téléphone
        <input type="tel" name="telephone" value="<?= e($_POST["telephone"] ?? "") ?>" placeholder="Ex. 0612345678" required>
      </label>
      <p class="info-paiement">💵 Mode de paiement : <strong>Paiement à la livraison</strong></p>

      <div class="form-actions">
        <a href="index.php#panier" class="btn-secondaire">⬅ Modifier le panier</a>
        <button type="submit" name="confirmer" value="1" class="checkout-btn">Confirmer la commande</button>
      </div>
    </form>
  </div>
</section>

<?php require "includes/footer.php"; ?>
