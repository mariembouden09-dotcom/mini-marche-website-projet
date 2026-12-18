<?php
/*
 * inscription.php — traite le formulaire d'inscription de compte.php
 * Étapes : récupérer → vérifier → hacher le mot de passe → INSERT → message → redirection
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

// On accepte seulement un formulaire envoyé en POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    rediriger("compte.php");
}

// 1) Récupérer les champs (trim enlève les espaces au début et à la fin)
$nom    = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$email  = trim($_POST["email"] ?? "");
$mdp    = $_POST["mot_de_passe"] ?? "";

// 2) Vérifications
if ($nom === "" || $prenom === "" || $email === "" || $mdp === "") {
    message("Veuillez remplir tous les champs.", "erreur");
    rediriger("compte.php");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    message("L'adresse email n'est pas valide.", "erreur");
    rediriger("compte.php");
}
if (strlen($mdp) < 6) {
    message("Le mot de passe doit contenir au moins 6 caractères.", "erreur");
    rediriger("compte.php");
}

// 3) Hacher le mot de passe : on ne stocke JAMAIS le mot de passe en clair
$mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);

// 4) Insertion avec une requête préparée (protège contre l'injection SQL)
try {
    $requete = $connexion->prepare(
        "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe)
         VALUES (:nom, :prenom, :email, :mdp)"
    );
    $requete->execute([
        ":nom"    => $nom,
        ":prenom" => $prenom,
        ":email"  => $email,
        ":mdp"    => $mdp_hache,
    ]);
    // Le rôle n'est pas envoyé : MySQL met la valeur par défaut « client »

    message("Inscription réussie ! Vous pouvez maintenant vous connecter.");
    rediriger("compte.php?onglet=connexion");

} catch (PDOException $e) {
    // Code 23000 = contrainte UNIQUE violée : l'email existe déjà
    if ($e->getCode() == 23000) {
        message("Cette adresse email est déjà utilisée.", "erreur");
    } else {
        message("Erreur lors de l'inscription.", "erreur");
    }
    rediriger("compte.php");
}
