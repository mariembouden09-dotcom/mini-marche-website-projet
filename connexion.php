<?php
/*
 * connexion.php — connexion à la base de données avec PDO
 * Ce fichier est inclus au début de chaque page qui utilise MySQL :
 *     require_once "includes/connexion.php";
 * Ensuite, la page utilise la variable $connexion.
 */

$host     = "localhost";          // MySQL tourne sur ce PC (XAMPP)
$dbname   = "mini_marche_mariem"; // nom de la base
$username = "root";               // utilisateur MySQL par défaut de XAMPP
$password = "";                   // pas de mot de passe par défaut dans XAMPP

try {
    $connexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // En cas d'erreur SQL, PDO lance une exception (qu'on attrape avec catch)
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // fetch() renvoie des tableaux associatifs : $ligne["nom"], $ligne["prix"]...
    $connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Base absente : on propose d'aller sur la page d'installation
    if ($e->getCode() == 1049) {
        die('La base « mini_marche_mariem » n\'existe pas encore. '
          . '<a href="install.php">Cliquez ici pour l\'installer</a>.');
    }
    die("Erreur de connexion : " . $e->getMessage());
}
