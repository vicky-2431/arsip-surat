<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid.");

$stmt = $pdo->prepare("SELECT file_path FROM surat_keluar WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row && !empty($row['file_path'])) {
  $abs = __DIR__ . "/../" . $row['file_path'];
  if (is_file($abs)) @unlink($abs);
}

$pdo->prepare("DELETE FROM surat_keluar WHERE id=?")->execute([$id]);

header("Location: /arsip-surat/pages/surat_keluar.php");
exit;
