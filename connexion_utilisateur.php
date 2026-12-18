<?php
/*
 * connexion_utilisateur.php — traite le formulaire de connexion de compte.php
 * Étapes : chercher l'email → password_verify → ouvrir la session
 */
require_once "includes/connexion.php";
require_once "includes/fonctions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    rediriger("compte.php?onglet=connexion");
}

$email = trim($_POST["email"] ?? "");
$mdp   = $_POST["mot_de_passe"] ?? "";

// 1) Chercher l'utilisateur par son email
$requete = $connexion->prepare("SELECT * FROM utilisateurs WHERE email = :email");
$requete->execute([":email" => $email]);
$utilisateur = $requete->fetch();   // false si aucun utilisateur trouvé

// 2) Comparer le mot de passe saisi avec le mot de passe haché de la base
if ($utilisateur && password_verify($mdp, $utilisateur["mot_de_passe"])) {

    // 3) Nouvel identifiant de session (sécurité), puis on garde les infos utiles
    session_regenerate_id(true);
    $_SESSION["utilisateur_id"] = $utilisateur["id"];
    $_SESSION["nom"]            = $utilisateur["nom"];
    $_SESSION["prenom"]         = $utilisateur["prenom"];
    $_SESSION["role"]           = $utilisateur["role"];

    message("Bienvenue, " . $utilisateur["prenom"] . " !");
    rediriger("compte.php");
}

// Même message que l'email ou le mot de passe soit faux (on ne donne pas d'indice)
message("Email ou mot de passe incorrect.", "erreur");
rediriger("compte.php?onglet=connexion");
