<?php
require __DIR__ . "/config/db.php";

$hash = password_hash("123456", PASSWORD_DEFAULT);

$pdo->prepare("UPDATE users SET password=? WHERE username='admin'")
    ->execute([$hash]);

echo "Password admin berhasil direset ke: 123456";
