<?php
require __DIR__ . "/../config/db.php";

$jenis = $_GET['jenis'] ?? '';
$dari  = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_$jenis.xls");

echo "<table border='1'>";

if ($jenis === "masuk") {
  $stmt = $pdo->prepare("SELECT no_surat, asal, perihal, tgl_surat, status FROM surat_masuk WHERE tgl_surat BETWEEN ? AND ?");
}

elseif ($jenis === "keluar") {
  $stmt = $pdo->prepare("SELECT no_surat, tujuan, perihal, tgl_surat, status FROM surat_keluar WHERE tgl_surat BETWEEN ? AND ?");
}

elseif ($jenis === "pengiriman") {
  $stmt = $pdo->prepare("
    SELECT sk.no_surat, sk.tujuan, p.tgl_kirim, p.metode, p.resi
    FROM pengiriman p
    JOIN surat_keluar sk ON sk.id = p.surat_keluar_id
    WHERE p.tgl_kirim BETWEEN ? AND ?
  ");
}

$stmt->execute([$dari, $sampai]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($data) {
  echo "<tr>";
  foreach(array_keys($data[0]) as $col) {
    echo "<th>$col</th>";
  }
  echo "</tr>";

  foreach($data as $row) {
    echo "<tr>";
    foreach($row as $val) {
      echo "<td>$val</td>";
    }
    echo "</tr>";
  }
}

echo "</table>";
exit;
