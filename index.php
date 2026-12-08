<?php
require __DIR__ . '/includes/functions.php';

$cat = (int)($_GET['cat'] ?? 0);
$q = trim($_GET['q'] ?? '');

$sql = 'SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE 1';
$params = [];
if ($cat) { $sql .= ' AND p.category_id = ?'; $params[] = $cat; }
if ($q !== '') { $sql .= ' AND p.name LIKE ?'; $params[] = '%' . $q . '%'; }
$sql .= ' ORDER BY p.created_at DESC, p.id DESC';
$st = db()->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$title = 'Catalogue';
require __DIR__ . '/includes/header.php';
?>
<section class="catalog-header">
  <div>
    <p class="catalog-eyebrow">Boutique électronique</p>
    <h1>Découvrez nos produits</h1>
  </div>
  <span class="catalog-count"><?= count($products) ?> produit<?= count($products) > 1 ? 's' : '' ?></span>
</section>

<form class="catalog-filters" method="get">
  <label class="search-field">
    <span>Rechercher</span>
    <input name="q" placeholder="Nom du produit…" value="<?= e($q) ?>">
  </label>
  <label class="category-field">
    <span>Catégorie</span>
    <select name="cat">
      <option value="0">Toutes les catégories</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="filter-button" type="submit">Filtrer</button>
</form>

<div class="grid" id="products">
<?php foreach ($products as $p): ?>
  <article class="card">
    <a class="card-image-link" href="<?= url('product.php?id=' . $p['id']) ?>">
      <?php if (!empty($p['image_url'])): ?>
        <img class="product-image" src="<?= e(url($p['image_url'])) ?>" alt="<?= e($p['name']) ?>">
      <?php else: ?>
        <div class="ph"><?= e(mb_substr($p['name'], 0, 1)) ?></div>
      <?php endif ?>
    </a>
    <div class="card-body">
      <span class="product-category"><?= e($p['category'] ?? 'Électronique') ?></span>
      <h3><a href="<?= url('product.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a></h3>
      <div class="card-footer">
        <p class="price"><?= price($p['price']) ?></p>
        <?php if ($p['stock'] > 0): ?>
          <form method="post" action="<?= url('cart.php') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <input type="hidden" name="qty" value="1">
            <button class="add-cart-button" type="submit">Ajouter</button>
          </form>
        <?php else: ?>
          <span class="out-of-stock">Rupture</span>
        <?php endif; ?>
      </div>
    </div>
  </article>
<?php endforeach; ?>
<?php if (!$products): ?><p>Aucun produit trouvé.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
