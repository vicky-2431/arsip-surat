<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_POST['id'] ?? 0);

$no_surat   = trim($_POST['no_surat'] ?? '');
$tgl_surat  = $_POST['tgl_surat'] ?? null;
$tgl_terima = $_POST['tgl_terima'] ?? null;
$asal       = trim($_POST['asal'] ?? '');
$perihal    = trim($_POST['perihal'] ?? '');
$sifat      = $_POST['sifat'] ?? 'Biasa';
$status     = $_POST['status'] ?? 'Perlu Disposisi';

if ($no_surat === '' || $asal === '' || $perihal === '') die("Data wajib belum diisi");

// ambil file lama
$oldPath = '';
if ($id) {
  $stmt = $pdo->prepare("SELECT file_path FROM surat_masuk WHERE id=?");
  $stmt->execute([$id]);
  $oldPath = (string)($stmt->fetchColumn() ?? '');
}

// upload pdf jika ada
$filePath = $oldPath;
if (!empty($_FILES['pdf']['name'])) {
  if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) die("Upload error");
  $ext = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));
  if ($ext !== 'pdf') die("File harus PDF");

  $dir = __DIR__ . "/../uploads/surat_masuk";
  if (!is_dir($dir)) mkdir($dir, 0777, true);

  $newName = "SM_" . date("Ymd_His") . "_" . rand(1000,9999) . ".pdf";
  $destAbs = $dir . "/" . $newName;

  if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $destAbs)) die("Gagal simpan file");

  $filePath = "uploads/surat_masuk/" . $newName;
}

if ($id) {
  $stmt = $pdo->prepare("UPDATE surat_masuk SET no_surat=?, tgl_surat=?, tgl_terima=?, asal=?, perihal=?, sifat=?, status=?, file_path=? WHERE id=?");
  $stmt->execute([$no_surat,$tgl_surat,$tgl_terima,$asal,$perihal,$sifat,$status,$filePath,$id]);
} else {
  $stmt = $pdo->prepare("INSERT INTO surat_masuk (no_surat,tgl_surat,tgl_terima,asal,perihal,sifat,status,file_path) VALUES (?,?,?,?,?,?,?,?)");
  $stmt->execute([$no_surat,$tgl_surat,$tgl_terima,$asal,$perihal,$sifat,$status,$filePath]);
}

header("Location: /arsip-surat/pages/surat_masuk.php");
exit;
