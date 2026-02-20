<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

function detectStatusCol(PDO $pdo, string $table): ?string {
  $cols = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
  $names = array_map(fn($c)=>$c['Field'], $cols);

  $candidates = ['status','status_surat','status_keluar','status_surat_keluar','status_kirim','status_pengiriman'];
  foreach ($candidates as $cand) {
    if (in_array($cand, $names, true)) return $cand;
  }

  foreach ($cols as $c) {
    $type = strtolower($c['Type']);
    if (str_starts_with($type, 'enum(') && (str_contains($type,'draft')||str_contains($type,'kirim')||str_contains($type,'selesai'))) {
      return $c['Field'];
    }
  }
  return null;
}

$statusCol = detectStatusCol($pdo, "surat_keluar");

$no_surat  = trim($_POST['no_surat'] ?? '');
$tgl_surat = trim($_POST['tgl_surat'] ?? '');
$tujuan    = trim($_POST['tujuan'] ?? '');
$perihal   = trim($_POST['perihal'] ?? '');
$statusVal = trim($_POST['status_val'] ?? '');

if ($no_surat === '' || $tgl_surat === '' || $tujuan === '' || $perihal === '') {
  die("Input wajib belum lengkap.");
}

$filePath = null;

// upload PDF
if (!empty($_FILES['pdf']['name'])) {
  if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) die("Upload gagal.");

  $ext = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));
  if ($ext !== 'pdf') die("File harus PDF.");

  $dir = __DIR__ . "/../uploads/surat_keluar";
  if (!is_dir($dir)) mkdir($dir, 0777, true);

  $safeName = "SK_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . ".pdf";
  $dest = $dir . "/" . $safeName;

  if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $dest)) die("Gagal menyimpan file.");

  $filePath = "uploads/surat_keluar/" . $safeName; // disimpan relatif dari /arsip-surat/
}

// insert dinamis
if ($statusCol) {
  $sql = "INSERT INTO surat_keluar (no_surat, tgl_surat, tujuan, perihal, `$statusCol`, file_path, created_at)
          VALUES (?, ?, ?, ?, ?, ?, NOW())";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$no_surat, $tgl_surat, $tujuan, $perihal, ($statusVal ?: null), $filePath]);
} else {
  $sql = "INSERT INTO surat_keluar (no_surat, tgl_surat, tujuan, perihal, file_path, created_at)
          VALUES (?, ?, ?, ?, ?, NOW())";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$no_surat, $tgl_surat, $tujuan, $perihal, $filePath]);
}

header("Location: /arsip-surat/pages/surat_keluar.php");
exit;
