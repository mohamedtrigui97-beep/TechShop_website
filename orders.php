<?php
require __DIR__ . '/includes/functions.php';
$user = require_login();
$st = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$st->execute([$user['id']]);
$orders = $st->fetchAll();
$itemsSt = db()->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?');
$title = 'Mes commandes';
require __DIR__ . '/includes/header.php';
?>
<h1>Mes commandes</h1>
<?php foreach ($orders as $o): $itemsSt->execute([$o['id']]); ?>
  <section class="card wide">
    <h3>Commande n°<?= $o['id'] ?> — <?= e($o['created_at']) ?> — <em><?= e($o['status']) ?></em></h3>
    <ul>
    <?php foreach ($itemsSt->fetchAll() as $i): ?>
      <li><?= e($i['name']) ?> × <?= $i['quantity'] ?> (<?= price($i['unit_price']) ?>)</li>
    <?php endforeach; ?>
    </ul>
    <strong>Total : <?= price($o['total']) ?></strong>
  </section>
<?php endforeach; ?>
<?php if (!$orders): ?><p>Aucune commande pour le moment.</p><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
