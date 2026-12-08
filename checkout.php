<?php
require __DIR__ . '/includes/functions.php';
$user = require_login();
$items = cart_items();
if (!$items) redirect('cart.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $address = trim($_POST['address'] ?? '');
    if ($address === '') {
        $error = 'Adresse de livraison obligatoire.';
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $total = 0.0;
            $lines = [];
            foreach ($_SESSION['cart'] as $pid => $qty) {
                // Verrouille la ligne produit pour éviter la survente
                $st = $pdo->prepare('SELECT name, price, stock FROM products WHERE id = ? FOR UPDATE');
                $st->execute([$pid]);
                $row = $st->fetch();
                if (!$row || $row['stock'] < $qty) {
                    throw new RuntimeException('Stock insuffisant pour : ' . ($row['name'] ?? 'produit supprimé'));
                }
                $lines[] = [$pid, (int)$qty, $row['price']];
                $total += $row['price'] * $qty;
            }
            $pdo->prepare('INSERT INTO orders (user_id, total, address) VALUES (?, ?, ?)')
                ->execute([$user['id'], $total, $address]);
            $orderId = (int)$pdo->lastInsertId();

            $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            $upd = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            foreach ($lines as [$pid, $qty, $unit]) {
                $ins->execute([$orderId, $pid, $qty, $unit]);
                $upd->execute([$qty, $pid]);
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            flash_set('Commande n°' . $orderId . ' enregistrée. Merci !');
            redirect('orders.php');
        } catch (RuntimeException $ex) {
            $pdo->rollBack();
            $error = $ex->getMessage();
        } catch (Throwable $ex) {
            $pdo->rollBack();
            error_log($ex->getMessage());
            $error = 'Une erreur est survenue, veuillez réessayer.';
        }
    }
}
$title = 'Validation de la commande';
require __DIR__ . '/includes/header.php';
?>
<h1>Valider la commande</h1>
<?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
<ul>
<?php foreach ($items as $it): ?>
  <li><?= e($it['name']) ?> × <?= $it['qty'] ?> — <?= price($it['subtotal']) ?></li>
<?php endforeach; ?>
</ul>
<p><strong>Total : <?= price(cart_total($items)) ?></strong></p>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Adresse de livraison <textarea name="address" rows="3" required></textarea></label>
  <button>Confirmer la commande</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
