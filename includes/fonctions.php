<?php
/*
 * fonctions.php — petites fonctions utilisées dans toutes les pages
 */

// On démarre la session une seule fois (elle garde l'utilisateur connecté)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Les catégories affichées dans le menu
const CATEGORIES = ["Boisson", "Fruit & légume", "Boulangerie", "Produits laitiers", "Electromenager", "Cosmetique"];

// Catégories possibles dans le formulaire admin (+ « Autres » pour les produits hors menu)
const CATEGORIES_ADMIN = ["Boisson", "Fruit & légume", "Boulangerie", "Produits laitiers", "Electromenager", "Cosmetique", "Autres"];

// Les statuts possibles d'une commande
const STATUTS = ["En attente", "Confirmée", "Livrée", "Annulée"];


// Protéger l'affichage : transforme < > " ' & en texte (contre les failles XSS)
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

// Chemin d'une image du dossier images1 (les espaces et accents sont encodés)
function image_url($image)
{
    if ($image === null || $image === "") {
        return "images1/logo.jpg";
    }
    return "images1/" . rawurlencode($image);
}

// Afficher un prix : 12.5 → « 12.50 DH »
function prix($valeur)
{
    return number_format((float) $valeur, 2, ".", " ") . " DH";
}

// L'utilisateur est-il connecté ?
function est_connecte()
{
    return isset($_SESSION["utilisateur_id"]);
}

// L'utilisateur connecté est-il administrateur ?
function est_admin()
{
    return est_connecte() && ($_SESSION["role"] ?? "") === "admin";
}

// Enregistrer un message à afficher sur la page suivante
function message($texte, $type = "succes")
{
    $_SESSION["message"] = ["texte" => $texte, "type" => $type];
}

// Afficher le message (s'il existe) puis l'effacer
function afficher_message()
{
    if (!empty($_SESSION["message"])) {
        $m = $_SESSION["message"];
        echo '<div class="message message-' . e($m["type"]) . '">' . e($m["texte"]) . '</div>';
        unset($_SESSION["message"]);
    }
}

// Aller vers une autre page et arrêter le script
function rediriger($page)
{
    header("Location: " . $page);
    exit;
}

// Bloquer la page si personne n'est connecté
function exiger_connexion()
{
    if (!est_connecte()) {
        message("Connectez-vous d'abord pour accéder à cette page.", "erreur");
        rediriger("compte.php?onglet=connexion");
    }
}

// Bloquer la page si l'utilisateur n'est pas administrateur
function exiger_admin()
{
    if (!est_admin()) {
        message("Accès refusé : cette page est réservée à l'administrateur.", "erreur");
        rediriger("compte.php");
    }
}
