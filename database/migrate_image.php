<?php
require __DIR__ . '/../config/config.php';

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$column = $pdo->query("SHOW COLUMNS FROM products LIKE 'image_url'")->fetch();
if (!$column) {
    $pdo->exec('ALTER TABLE products ADD COLUMN image_url VARCHAR(255) NULL AFTER description');
}

$st = $pdo->prepare("UPDATE products SET image_url = 'assets/lampe-de-bureau-led.webp' WHERE name = 'Lampe de bureau LED'");
$st->execute();
echo "Image migration complete.\n";
