<?php
/*
 * deconnexion.php — ferme la session de l'utilisateur
 */
require_once "includes/fonctions.php";

$_SESSION = [];        // vider toutes les variables de session
session_destroy();     // détruire la session côté serveur

session_start();       // nouvelle session vide, juste pour afficher le message
message("Vous êtes déconnecté(e).");
rediriger("compte.php?onglet=connexion");
