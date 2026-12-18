<?php
/*
 * footer.php — fin commune à toutes les pages
 */
?>
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>Mini-Supermarket</h3>
        <p>Les meilleurs produits aux meilleurs prix.</p>
      </div>

      <div class="footer-section">
        <h4>Liens importants</h4>
        <ul>
          <li><a href="index.php">Accueil</a></li>
          <li><a href="promotion.php">Promotion</a></li>
          <li><a href="compte.php">Mon compte</a></li>
          <?php if (est_connecte()): ?>
            <li><a href="mes_commandes.php">Mes commandes</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Me contacter</h4>
        <p>📍 Maroc</p>
        <p>📞 +212 601615019</p>
        <p>📧 mariembouden09@gmail.com</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date("Y") ?> Mini-Supermarket — Réalisé par Mariem Bouden</p>
    </div>
  </footer>

  <?php if (!empty($_SESSION["vider_panier"])): ?>
    <!-- La commande vient d'être enregistrée : on vide le panier du navigateur -->
    <script>localStorage.removeItem("cart");</script>
    <?php unset($_SESSION["vider_panier"]); ?>
  <?php endif; ?>

  <script src="script.js"></script>
</body>
</html>
