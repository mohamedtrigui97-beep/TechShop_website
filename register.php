<?php
require __DIR__ . '/includes/functions.php';
$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($name === '') $errors[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if (strlen($pass) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';

    if (!$errors) {
        try {
            $st = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            flash_set('Bienvenue, ' . $name . ' !');
            redirect('index.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'Cet email est déjà utilisé.';
            else throw $ex;
        }
    }
}
$title = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<h1>Inscription</h1>
<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Nom <input name="name" value="<?= e($name) ?>" required></label>
  <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <button>Créer mon compte</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
