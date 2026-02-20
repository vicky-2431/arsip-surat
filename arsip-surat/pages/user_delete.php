<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if ($_SESSION['user']['role'] !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id<=0) die("ID tidak valid");

// jangan hapus admin utama
$stmt = $pdo->prepare("SELECT username FROM users WHERE id=?");
$stmt->execute([$id]);
$u = $stmt->fetch();

if ($u && $u['username'] === 'admin') {
  die("Admin utama tidak boleh dihapus.");
}

$pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);

header("Location: /arsip-surat/pages/user.php");
exit;
