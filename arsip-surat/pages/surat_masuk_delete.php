<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if (!$id) die("ID kosong");

$stmt = $pdo->prepare("SELECT file_path FROM surat_masuk WHERE id=?");
$stmt->execute([$id]);
$file = (string)($stmt->fetchColumn() ?? '');

$pdo->prepare("DELETE FROM surat_masuk WHERE id=?")->execute([$id]);

// hapus file fisik jika ada
if ($file) {
  $abs = __DIR__ . "/../" . $file;
  if (is_file($abs)) @unlink($abs);
}

header("Location: /arsip-surat/pages/surat_masuk.php");
exit;
