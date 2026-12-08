<?php
require __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  $id = (int)($_POST['product_id'] ?? 0);
  $p = product_find($id);

  if ($p) {
    $qty = (int)($_POST['qty'] ?? 1);
    $current = (int)($_SESSION['cart'][$id] ?? 0);
    if ($action === 'add') {
      $_SESSION['cart'][$id] = min($current + max(1, $qty), (int)$p['stock']);
      flash_set('Produit ajouté au panier.');
    } elseif ($action === 'update') {
      if ($qty <= 0) unset($_SESSION['cart'][$id]);
      else $_SESSION['cart'][$id] = min($qty, (int)$p['stock']);
    } elseif ($action === 'remove') {
      unset($_SESSION['cart'][$id]);
    }
  }
  redirect('cart.php');
}

$items = cart_items();
$title = 'Panier';
require __DIR__ . '/includes/header.php';
?>
<h1>Votre panier</h1>
<?php if (!$items): ?>
  <p>Votre panier est vide. <a href="<?= url() ?>">Voir le catalogue</a></p>
<?php else: ?>
  <table>
    <tr>
      <th>Produit</th>
      <th>Prix</th>
      <th>Quantité</th>
      <th>Sous-total</th>
      <th></th>
    </tr>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= e($it['name']) ?></td>
        <td><?= price($it['price']) ?></td>
        <td>
          <form method="post" class="row">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" value="<?= $it['id'] ?>">
            <input type="number" name="qty" value="<?= $it['qty'] ?>" min="0" max="<?= (int)$it['stock'] ?>">
            <button>OK</button>
          </form>
        </td>
        <td><?= price($it['subtotal']) ?></td>
        <td>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="remove">
            <input type="hidden" name="product_id" value="<?= $it['id'] ?>">
            <button class="link">Retirer</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <tr>
      <td colspan="3"><strong>Total</strong></td>
      <td colspan="2"><strong><?= price(cart_total($items)) ?></strong></td>
    </tr>
  </table>
  <p><a class="btn" href="<?= url('checkout.php') ?>">Passer la commande</a></p>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>