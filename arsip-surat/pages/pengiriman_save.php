<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
require __DIR__ . "/../config/db.php";

$surat_id = (int)($_POST['surat_keluar_id'] ?? 0);
$tgl_kirim = $_POST['tgl_kirim'] ?? "";
$metode = $_POST['metode'] ?? "Kurir";
$resi = trim($_POST['resi'] ?? "");
$penerima = trim($_POST['penerima'] ?? "");
$catatan = trim($_POST['catatan'] ?? "");

if ($surat_id <= 0 || $tgl_kirim === "") {
  header("Location: /arsip-surat/pages/pengiriman_form.php?err=" . urlencode("Surat keluar dan tanggal kirim wajib diisi."));
  exit;
}

// upload bukti (opsional)
$bukti_path = null;
if (!empty($_FILES['bukti']['name'])) {
  $tmp  = $_FILES['bukti']['tmp_name'];
  $size = $_FILES['bukti']['size'];
  $err  = $_FILES['bukti']['error'];

  if ($err !== UPLOAD_ERR_OK) {
    header("Location: /arsip-surat/pages/pengiriman_form.php?err=" . urlencode("Upload bukti gagal.")); exit;
  }
  if ($size > 5 * 1024 * 1024) {
    header("Location: /arsip-surat/pages/pengiriman_form.php?err=" . urlencode("Bukti terlalu besar. Maks 5MB.")); exit;
  }

  $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
  $allowed = ["jpg","jpeg","png","webp","pdf"];
  if (!in_array($ext, $allowed)) {
    header("Location: /arsip-surat/pages/pengiriman_form.php?err=" . urlencode("Format bukti harus jpg/png/webp/pdf.")); exit;
  }

  $uploadDir = __DIR__ . "/../uploads/bukti_kirim/";
  if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

  $safeName = "BK_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
  $dest = $uploadDir . $safeName;

  if (!move_uploaded_file($tmp, $dest)) {
    header("Location: /arsip-surat/pages/pengiriman_form.php?err=" . urlencode("Gagal menyimpan file bukti.")); exit;
  }

  $bukti_path = "uploads/bukti_kirim/" . $safeName;
}

$created_by = $_SESSION['user']['id'] ?? null;

// simpan pengiriman
$stmt = $pdo->prepare("
  INSERT INTO pengiriman (surat_keluar_id, tgl_kirim, metode, resi, penerima, catatan, bukti_path, created_by)
  VALUES (?,?,?,?,?,?,?,?)
");
$stmt->execute([
  $surat_id, $tgl_kirim, $metode,
  $resi ?: null,
  $penerima ?: null,
  $catatan ?: null,
  $bukti_path,
  $created_by
]);

// update status surat keluar jadi Dikirim
$upd = $pdo->prepare("UPDATE surat_keluar SET status='Dikirim' WHERE id=?");
$upd->execute([$surat_id]);

header("Location: /arsip-surat/pages/pengiriman.php");
exit;
