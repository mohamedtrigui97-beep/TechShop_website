<?php
require __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['action'] ?? '') === 'add') {
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        if ($name !== '' && $price > 0) {
            $imageUrl = trim($_POST['image_url'] ?? '');
            db()->prepare('INSERT INTO products (category_id, name, description, image_url, price, stock) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([(int)$_POST['category_id'] ?: null, $name, trim($_POST['description'] ?? ''), $imageUrl !== '' ? $imageUrl : null, $price, max(0, (int)$_POST['stock'])]);
            flash_set('Produit ajouté.');
        } else {
            flash_set('Nom et prix valides requis.', 'err');
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        try {
            db()->prepare('DELETE FROM products WHERE id = ?')->execute([(int)$_POST['id']]);
            flash_set('Produit supprimé.');
        } catch (PDOException $e) {
            flash_set('Impossible : ce produit figure dans des commandes. Mettez son stock à 0.', 'err');
        }
    }
    redirect('admin/products.php');
}

$products = db()->query('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC')->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$title = 'Admin – Produits';
require __DIR__ . '/../includes/header.php';
?>
<h1>Administration</h1>
<p><a href="<?= url('admin/products.php') ?>">Produits</a> | <a href="<?= url('admin/orders.php') ?>">Commandes</a></p>

<h2>Ajouter un produit</h2>
<form method="post" class="form">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <label>Nom <input name="name" required></label>
  <label>Catégorie
    <select name="category_id"><option value="0">—</option>
      <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Description <textarea name="description" rows="3"></textarea></label>
  <label>Image (URL ou chemin, ex. assets/lampe-de-bureau-led.webp) <input name="image_url"></label>
  <label>Prix <input type="number" step="0.01" min="0.01" name="price" required></label>
  <label>Stock <input type="number" min="0" name="stock" value="0"></label>
  <button>Ajouter</button>
</form>

<h2>Produits</h2>
<table>
  <tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th></th></tr>
  <?php foreach ($products as $p): ?>
  <tr>
    <td><?= $p['id'] ?></td><td><?= e($p['name']) ?></td><td><?= e($p['category'] ?? '') ?></td>
    <td><?= price($p['price']) ?></td><td><?= $p['stock'] ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="link">Supprimer</button></form></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
