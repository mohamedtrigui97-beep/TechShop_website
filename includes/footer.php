</main>
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-brand">
      <a class="footer-logo" href="<?= url() ?>">
        <span class="footer-logo-mark">T</span>
        <span>Tech<span>Shop</span></span>
      </a>
      <p>Votre boutique spécialisée dans les équipements électroniques et accessoires.</p>
    </div>

    <div class="footer-links">
      <h3>Navigation</h3>
      <a href="<?= url() ?>">Accueil</a>
      <a href="<?= url() ?>#products">Produits</a>
      <a href="<?= url('cart.php') ?>">Mon panier</a>
    </div>

    <div class="footer-links">
      <h3>Aide</h3>
      <a href="<?= url('orders.php') ?>">Mes commandes</a>
      <a href="<?= url('login.php') ?>">Mon compte</a>
      <a href="mailto:contact@techshop.tn">Nous contacter</a>
    </div>

    <div class="footer-contact">
      <h3>Contact</h3>
      <p>contact@techshop.tn</p>
      <p>Tunisie</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© <?= date('Y') ?> TechShop. Tous droits réservés.</p>
  </div>
</footer>
</body>
</html>
