<?php
require __DIR__ . '/includes/functions.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id'];
        redirect('index.php');
    }
    $error = 'Email ou mot de passe incorrect.';
}
$title = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<h1>Connexion</h1>
<?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Email <input type="email" name="email" required></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <button>Se connecter</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
