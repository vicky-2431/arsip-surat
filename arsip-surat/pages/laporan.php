<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: /arsip-surat/login.php");
  exit;
}

require __DIR__ . "/../config/db.php";

$title   = "Laporan";
$header  = "Laporan";
$current = "laporan";

$jenis = $_GET['jenis'] ?? '';
$dari  = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$data = [];

if ($jenis && $dari && $sampai) {

  if ($jenis === "masuk") {
    $stmt = $pdo->prepare("
      SELECT no_surat, asal, perihal, tgl_surat, status
      FROM surat_masuk
      WHERE tgl_surat BETWEEN ? AND ?
      ORDER BY tgl_surat DESC
    ");
  }

  elseif ($jenis === "keluar") {
    $stmt = $pdo->prepare("
      SELECT no_surat, tujuan, perihal, tgl_surat, status
      FROM surat_keluar
      WHERE tgl_surat BETWEEN ? AND ?
      ORDER BY tgl_surat DESC
    ");
  }

  elseif ($jenis === "pengiriman") {
    $stmt = $pdo->prepare("
      SELECT sk.no_surat, sk.tujuan, p.tgl_kirim, p.metode, p.resi
      FROM pengiriman p
      JOIN surat_keluar sk ON sk.id = p.surat_keluar_id
      WHERE p.tgl_kirim BETWEEN ? AND ?
      ORDER BY p.tgl_kirim DESC
    ");
  }

  $stmt->execute([$dari, $sampai]);
  $data = $stmt->fetchAll();
}
?>

<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
<?php include __DIR__ . "/../partials/sidebar.php"; ?>

<div class="flex-grow-1">
<?php include __DIR__ . "/../partials/navbar.php"; ?>

<main class="container-fluid p-3 p-lg-4">

<div class="card border-0 shadow-soft p-3 mb-3">
  <form class="row g-3">

    <div class="col-md-3">
      <label class="form-label">Jenis Laporan</label>
      <select class="form-select" name="jenis" required>
        <option value="">-- Pilih --</option>
        <option value="masuk" <?= $jenis=="masuk"?'selected':'' ?>>Surat Masuk</option>
        <option value="keluar" <?= $jenis=="keluar"?'selected':'' ?>>Surat Keluar</option>
        <option value="pengiriman" <?= $jenis=="pengiriman"?'selected':'' ?>>Pengiriman</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Dari Tanggal</label>
      <input type="date" class="form-control" name="dari" value="<?= htmlspecialchars($dari) ?>" required>
    </div>

    <div class="col-md-3">
      <label class="form-label">Sampai Tanggal</label>
      <input type="date" class="form-control" name="sampai" value="<?= htmlspecialchars($sampai) ?>" required>
    </div>

    <div class="col-md-3 d-flex align-items-end gap-2">
      <button class="btn btn-dark w-100">
        <i class="bi bi-search"></i> Tampilkan
      </button>
    </div>

  </form>
</div>

<?php if ($data): ?>

<div class="card border-0 shadow-soft">
  <div class="card-body">
    <div class="fw-semibold mb-2">Hasil Laporan</div>

    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <div class="text-muted small mb-3"></div>


          <tr>
            <?php foreach(array_keys($data[0]) as $col): ?>
              <th><?= strtoupper($col) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach($data as $row): ?>
            <tr>
              <?php foreach($row as $val): ?>
                <td><?= htmlspecialchars($val) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <a class="btn btn-success mt-2"
       href="/arsip-surat/pages/laporan_export.php?jenis=<?= $jenis ?>&dari=<?= $dari ?>&sampai=<?= $sampai ?>">
       <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
 
  </div>
  
</div>

<?php endif; ?>

</main>
</div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
