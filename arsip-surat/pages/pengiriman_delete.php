<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../config/db.php";      // ✅ biar $pdo ada
require_once __DIR__ . "/../config/auth.php";
require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid");

// ambil bukti_path dulu untuk hapus file
$stmt = $pdo->prepare("SELECT bukti_path FROM pengiriman WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && !empty($row['bukti_path'])) {
  $abs = __DIR__ . "/../" . $row['bukti_path'];
  if (file_exists($abs)) @unlink($abs);
}

// hapus data
$pdo->prepare("DELETE FROM pengiriman WHERE id=?")->execute([$id]);

header("Location: pengiriman.php"); // ✅ aman karena sama folder pages
exit;