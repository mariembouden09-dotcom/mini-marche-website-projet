<?php
/*
 * admin_supprimer_produit.php — supprime un produit (formulaire POST de admin_produits.php)
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

exiger_admin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    rediriger("admin_produits.php");
}

$id = (int) ($_POST["id"] ?? 0);

try {
    $requete = $connexion->prepare("DELETE FROM produits WHERE id = :id");
    $requete->execute([":id" => $id]);

    if ($requete->rowCount() > 0) {
        message("Produit supprimé.");
    } else {
        message("Produit introuvable.", "erreur");
    }
} catch (PDOException $e) {
    // 23000 : le produit apparaît dans une commande (clé étrangère) → on ne peut pas le supprimer
    if ($e->getCode() == 23000) {
        message("Ce produit fait partie d'une commande : il ne peut pas être supprimé. Mettez son stock à 0.", "erreur");
    } else {
        message("Erreur lors de la suppression.", "erreur");
    }
}

rediriger("admin_produits.php");
