<?php
/*
 * compte.php — page « Mon compte »
 * - visiteur : formulaires Inscription / Connexion (envoyés en POST)
 * - utilisateur connecté : message de bienvenue + liens selon le rôle
 */
require_once "includes/fonctions.php";

// Quel onglet ouvrir ? (compte.php?onglet=connexion ouvre l'onglet Connexion)
$onglet = ($_GET["onglet"] ?? "") === "connexion" ? "connexion" : "inscription";

$titre_page = "Mon compte";
require "includes/header.php";
?>

<section class="account-page">
  <div class="account-box animated-account-box">
    <h2 class="account-title">👤 Mon Compte</h2>

    <?php if (est_connecte()): ?>
      <!-- ===== Utilisateur connecté ===== -->
      <p class="account-text">
        Bienvenue, <strong><?= e($_SESSION["prenom"] . " " . $_SESSION["nom"]) ?></strong>
      </p>
      <p class="role-badge role-<?= e($_SESSION["role"]) ?>">
        <?= $_SESSION["role"] === "admin" ? "Administrateur" : "Client" ?>
      </p>

      <div class="compte-liens">
        <a class="login-btn btn-lien" href="mes_commandes.php">📋 Mes commandes</a>
        <?php if (est_admin()): ?>
          <a class="login-btn btn-lien btn-sombre" href="admin_produits.php">⚙ Gestion des produits</a>
          <a class="login-btn btn-lien btn-sombre" href="admin_commandes.php">📦 Gestion des commandes</a>
        <?php endif; ?>
      </div>

      <form action="deconnexion.php" method="post">
        <button type="submit" class="logout-btn">Se déconnecter</button>
      </form>

    <?php else: ?>
      <!-- ===== Visiteur ===== -->
      <p class="account-text">Inscris-toi ou connecte-toi</p>

      <div class="tabs">
        <button type="button" class="tab-btn <?= $onglet === "inscription" ? "active" : "" ?>"
                onclick="showTab('registerTab', this)">Inscription</button>
        <button type="button" class="tab-btn <?= $onglet === "connexion" ? "active" : "" ?>"
                onclick="showTab('loginTab', this)">Connexion</button>
      </div>

      <!-- Formulaire d'inscription → inscription.php -->
      <form id="registerTab" class="tab-content <?= $onglet === "inscription" ? "active-tab" : "" ?>"
            action="inscription.php" method="post">
        <div class="input-group"><input type="text" name="nom" placeholder="Nom" required></div>
        <div class="input-group"><input type="text" name="prenom" placeholder="Prénom" required></div>
        <div class="input-group"><input type="email" name="email" placeholder="Email" required></div>
        <div class="input-group"><input type="password" name="mot_de_passe" placeholder="Mot de passe (6 caractères min.)" minlength="6" required></div>
        <button type="submit" class="login-btn pulse-btn">S'inscrire</button>
      </form>

      <!-- Formulaire de connexion → connexion_utilisateur.php -->
      <form id="loginTab" class="tab-content <?= $onglet === "connexion" ? "active-tab" : "" ?>"
            action="connexion_utilisateur.php" method="post">
        <div class="input-group"><input type="email" name="email" placeholder="Email" required></div>
        <div class="input-group"><input type="password" name="mot_de_passe" placeholder="Mot de passe" required></div>
        <button type="submit" class="login-btn pulse-btn">Se connecter</button>
      </form>
    <?php endif; ?>

    <div class="account-links">
      <a href="index.php">⬅ Retour à l'accueil</a>
    </div>
  </div>
</section>

<?php require "includes/footer.php"; ?>
