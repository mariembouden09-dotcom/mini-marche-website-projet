<?php
/*
 * install.php — installation en une fois
 * 1. crée la base mini_marche_mariem, les 4 tables et les produits (fichier database.sql)
 * 2. crée le compte administrateur avec le formulaire ci-dessous
 * Si un administrateur existe déjà, la page refuse de recommencer.
 */
require_once "includes/fonctions.php";

$erreur = "";
$termine = false;

try {
    // Connexion à MySQL SANS choisir de base (elle n'existe peut-être pas encore)
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // La base existe-t-elle déjà ?
    $base_existe = $pdo->query("SHOW DATABASES LIKE 'mini_marche_mariem'")->fetch() !== false;

    // Si oui : y a-t-il déjà un administrateur ?
    $admin_existe = false;
    if ($base_existe) {
        $pdo->exec("USE mini_marche_mariem");
        $table = $pdo->query("SHOW TABLES LIKE 'utilisateurs'")->fetch();
        if ($table) {
            $admin_existe = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin'")->fetchColumn() > 0;
        }
    }
} catch (PDOException $e) {
    die("MySQL ne répond pas. Vérifiez que MySQL est démarré dans XAMPP. (" . e($e->getMessage()) . ")");
}

if (!$admin_existe && $_SERVER["REQUEST_METHOD"] === "POST") {
    $nom    = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $mdp    = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || $prenom === "" || $email === "" || $mdp === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        try {
            // Étape 1 : créer la base + tables + produits (seulement si la base n'existe pas)
            if (!$base_existe) {
                $pdo->exec(file_get_contents(__DIR__ . "/database.sql"));
            }
            $pdo->exec("USE mini_marche_mariem");

            // Étape 2 : créer le compte administrateur
            $requete = $pdo->prepare(
                "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role)
                 VALUES (:nom, :prenom, :email, :mdp, 'admin')"
            );
            $requete->execute([
                ":nom"    => $nom,
                ":prenom" => $prenom,
                ":email"  => $email,
                ":mdp"    => password_hash($mdp, PASSWORD_DEFAULT),
            ]);
            $termine = true;
        } catch (PDOException $e) {
            $erreur = "Erreur pendant l'installation : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Installation - Mini-Supermarket</title>
  <link rel="stylesheet" href="styl.css">
</head>
<body>
  <section class="account-page">
    <div class="account-box animated-account-box">
      <div class="install-logo">
        <img src="images1/logo.jpg" alt="logo">
        <div>
          <h1 class="brand-name">Mini-Supermarket</h1>
          <p class="brand-subtitle">Installation du site</p>
        </div>
      </div>
      <h2 class="account-title">⚙ Installation</h2>

      <?php if ($admin_existe): ?>
        <p class="account-text">Le site est déjà installé : la base existe et un administrateur a été créé.</p>
        <a class="login-btn btn-lien" href="index.php">Aller au site</a>

      <?php elseif ($termine): ?>
        <div class="message message-succes">Installation terminée ✅ Base, tables, produits et compte administrateur créés.</div>
        <a class="login-btn btn-lien" href="compte.php?onglet=connexion">Se connecter</a>

      <?php else: ?>
        <p class="account-text">
          Cette page crée la base <strong>mini_marche_mariem</strong>, les 4 tables, les produits,
          puis votre compte <strong>administrateur</strong>.
        </p>
        <?php if ($erreur): ?>
          <div class="message message-erreur"><?= e($erreur) ?></div>
        <?php endif; ?>
        <form method="post" class="form-compte">
          <div class="input-group"><input type="text" name="nom" placeholder="Nom (ex. Bouden)" value="<?= e($_POST["nom"] ?? "") ?>" required></div>
          <div class="input-group"><input type="text" name="prenom" placeholder="Prénom (ex. Mariem)" value="<?= e($_POST["prenom"] ?? "") ?>" required></div>
          <div class="input-group"><input type="email" name="email" placeholder="Email" value="<?= e($_POST["email"] ?? "") ?>" required></div>
          <div class="input-group"><input type="password" name="mot_de_passe" placeholder="Mot de passe (6 caractères min.)" required></div>
          <button type="submit" class="login-btn">Installer</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
</body>
</html>
