<?php $user = current_user(); $flash = flash_get(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Boutique') ?> – TechShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body>
<header class="site-header">
  <div class="header-container">
    <a class="brand" href="<?= url() ?>" aria-label="Accueil TechShop">
      <span class="brand-mark">T</span>
      <span class="brand-name">Tech<span>Shop</span></span>
    </a>

    <nav class="main-nav" aria-label="Navigation principale">
      <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="<?= url() ?>">Accueil</a>
      <a class="nav-link" href="<?= url() ?>#products">Produits</a>
      <?php if ($user): ?>
        <a class="nav-link" href="<?= url('orders.php') ?>">Mes commandes</a>
        <?php if ($user['role'] === 'admin'): ?>
          <a class="nav-link" href="<?= url('admin/products.php') ?>">Administration</a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>

    <div class="header-actions">
      <a class="cart-link" href="<?= url('cart.php') ?>" aria-label="Voir le panier">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 7H6M10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/>
        </svg>
        <span>Panier</span>
        <strong class="cart-count"><?= cart_count() ?></strong>
      </a>

      <?php if ($user): ?>
        <div class="account-menu">
          <span class="account-avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
          <span class="account-name"><?= e($user['name']) ?></span>
          <form method="post" action="<?= url('logout.php') ?>" class="logout-form">
            <?= csrf_field() ?>
            <button class="logout-button" type="submit" title="Déconnexion">Déconnexion</button>
          </form>
        </div>
      <?php else: ?>
        <a class="login-link" href="<?= url('login.php') ?>">Connexion</a>
        <a class="register-link" href="<?= url('register.php') ?>">Créer un compte</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main>
<?php if ($flash): ?><div class="flash <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
