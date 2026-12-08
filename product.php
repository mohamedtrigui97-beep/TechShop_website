<?php
require __DIR__ . '/includes/functions.php';
$p = product_find((int)($_GET['id'] ?? 0));
if (!$p) {
  http_response_code(404);
  exit('Produit introuvable.');
}
$title = $p['name'];
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($p['name']) ?></h1>
<?php if (!empty($p['image_url'])): ?>
  <img class="product-detail-image" src="<?= e(url($p['image_url'])) ?>" alt="<?= e($p['name']) ?>">
<?php endif ?>
<p class="price"><?= price($p['price']) ?></p>
<p><?= nl2br(e($p['description'])) ?></p>
<?php if ($p['stock'] > 0): ?>
  <p class="muted">En stock : <?= (int)$p['stock'] ?></p>
  <form method="post" action="<?= url('cart.php') ?>" class="row">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
    <input type="number" name="qty" value="1" min="1" max="<?= (int)$p['stock'] ?>">
    <button>Ajouter au panier</button>
  </form>
<?php else: ?><p class="muted">Rupture de stock</p><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>