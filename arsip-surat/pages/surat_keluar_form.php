<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

$title   = "Tambah Surat Keluar";
$header  = "Tambah Surat Keluar";
$current = "surat_keluar";

function detectStatusCol(PDO $pdo, string $table): array {
  $cols = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
  $names = array_map(fn($c)=>$c['Field'], $cols);

  $candidates = ['status','status_surat','status_keluar','status_surat_keluar','status_kirim','status_pengiriman'];
  $statusCol = null;

  foreach ($candidates as $cand) {
    if (in_array($cand, $names, true)) { $statusCol = $cand; break; }
  }

  if (!$statusCol) {
    foreach ($cols as $c) {
      $type = strtolower($c['Type']);
      if (str_starts_with($type, 'enum(') && (str_contains($type,'draft')||str_contains($type,'kirim')||str_contains($type,'selesai'))) {
        $statusCol = $c['Field']; break;
      }
    }
  }

  $statusOpts = ['Draft','Kirim','Selesai'];
  if ($statusCol) {
    foreach ($cols as $c) {
      if ($c['Field'] === $statusCol) {
        $type = $c['Type'];
        if (stripos($type, "enum(") === 0) {
          preg_match_all("/'([^']+)'/", $type, $m);
          if (!empty($m[1])) $statusOpts = $m[1];
        }
      }
    }
  }
  return [$statusCol, $statusOpts];
}
[$statusCol, $statusOpts] = detectStatusCol($pdo, "surat_keluar");

include __DIR__ . "/../partials/head.php";
?>
<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold mb-1">Form Surat Keluar</div>
          <div class="text-muted small mb-3">Isi data surat keluar.</div>

          <form method="post" action="/arsip-surat/pages/surat_keluar_save.php" enctype="multipart/form-data" class="row g-3">
            <div class="col-lg-4">
              <label class="form-label">Nomor Surat</label>
              <input name="no_surat" class="form-control" required>
            </div>

            <div class="col-lg-3">
              <label class="form-label">Tanggal Surat</label>
              <input type="date" name="tgl_surat" class="form-control" required>
            </div>

            <div class="col-lg-5">
              <label class="form-label">Tujuan</label>
              <input name="tujuan" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label">Perihal</label>
              <input name="perihal" class="form-control" required>
            </div>

            <div class="col-lg-4">
              <label class="form-label">Status</label>
              <select name="status_val" class="form-select">
                <?php foreach ($statusOpts as $opt): ?>
                  <option value="<?= htmlspecialchars($opt) ?>"><?= htmlspecialchars($opt) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="text-muted small mt-1">
                (<b><?= htmlspecialchars($statusCol ?: '-') ?></b>)
              </div>
            </div>

            <div class="col-lg-8">
              <label class="form-label">Upload PDF (opsional)</label>
              <input type="file" name="pdf" accept="application/pdf" class="form-control">
              <div class="text-muted small mt-1"> <code></code></div>
            </div>

            <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/pengiriman.php">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-dark">
              <i class="bi bi-save"></i> Simpan
            </button>
          </div>

        </div>
      </div>
    </main>

    <?php include __DIR__ . "/../partials/footer.php"; ?>
  </div>
</div>
