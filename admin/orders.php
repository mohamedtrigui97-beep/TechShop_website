<?php
require __DIR__ . '/../includes/functions.php';
require_admin();
$statuses = ['en_attente', 'payee', 'expediee', 'livree', 'annulee'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status = $_POST['status'] ?? '';
    if (in_array($status, $statuses, true)) {
        db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, (int)$_POST['id']]);
        flash_set('Statut mis à jour.');
    }
    redirect('admin/orders.php');
}
$orders = db()->query('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC')->fetchAll();
$title = 'Admin – Commandes';
require __DIR__ . '/../includes/header.php';
?>
<h1>Administration</h1>
<p><a href="<?= url('admin/products.php') ?>">Produits</a> | <a href="<?= url('admin/orders.php') ?>">Commandes</a></p>
<table>
  <tr><th>N°</th><th>Client</th><th>Total</th><th>Adresse</th><th>Statut</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td><?= $o['id'] ?></td><td><?= e($o['name']) ?><br><small><?= e($o['email']) ?></small></td>
    <td><?= price($o['total']) ?></td><td><?= nl2br(e($o['address'])) ?></td>
    <td>
      <form method="post" class="row">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>">
        <select name="status">
          <?php foreach ($statuses as $s): ?><option <?= $s === $o['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
        </select>
        <button>OK</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
