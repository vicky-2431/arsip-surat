<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid.");

$title   = "Edit Surat Keluar";
$header  = "Edit Surat Keluar";
$current = "surat_keluar";

function detectStatusColAndOpts(PDO $pdo, string $table): array {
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
      if (str_starts_with($type,'enum(') && (str_contains($type,'draft')||str_contains($type,'kirim')||str_contains($type,'selesai'))) {
        $statusCol = $c['Field']; break;
      }
    }
  }

  $opts = ['Draft','Kirim','Selesai'];
  if ($statusCol) {
    foreach ($cols as $c) {
      if ($c['Field'] === $statusCol && stripos($c['Type'],"enum(") === 0) {
        preg_match_all("/'([^']+)'/", $c['Type'], $m);
        if (!empty($m[1])) $opts = $m[1];
      }
    }
  }
  return [$statusCol, $opts];
}

[$statusCol, $statusOpts] = detectStatusColAndOpts($pdo, "surat_keluar");
$selectStatus = $statusCol ? "`$statusCol` AS status_val" : "NULL AS status_val";

$stmt = $pdo->prepare("SELECT id, no_surat, tgl_surat, tujuan, perihal, $selectStatus, file_path FROM surat_keluar WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) die("Data tidak ditemukan.");

include __DIR__ . "/../partials/head.php";
?>
<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold mb-1">Edit Surat Keluar</div>
          <div class="text-muted small mb-3">Ubah data + file PDF (opsional).</div>

          <form method="post" action="/arsip-surat/pages/surat_keluar_save_edit.php" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

            <div class="col-lg-4">
              <label class="form-label">Nomor Surat</label>
              <input name="no_surat" class="form-control" required value="<?= htmlspecialchars($row['no_surat'] ?? '') ?>">
            </div>

            <div class="col-lg-3">
              <label class="form-label">Tanggal Surat</label>
              <input type="date" name="tgl_surat" class="form-control" required value="<?= htmlspecialchars($row['tgl_surat'] ?? '') ?>">
            </div>

            <div class="col-lg-5">
              <label class="form-label">Tujuan</label>
              <input name="tujuan" class="form-control" required value="<?= htmlspecialchars($row['tujuan'] ?? '') ?>">
            </div>

            <div class="col-12">
              <label class="form-label">Perihal</label>
              <input name="perihal" class="form-control" required value="<?= htmlspecialchars($row['perihal'] ?? '') ?>">
            </div>

            <div class="col-lg-4">
              <label class="form-label">Status</label>
              <select name="status_val" class="form-select">
                <?php foreach ($statusOpts as $opt): ?>
                  <option value="<?= htmlspecialchars($opt) ?>" <?= (($row['status_val'] ?? '') === $opt) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($opt) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-lg-8">
              <label class="form-label">Ganti PDF (opsional)</label>
              <input type="file" name="pdf" accept="application/pdf" class="form-control">
              <div class="text-muted small mt-1">
                File saat ini:
                <?php if (!empty($row['file_path'])): ?>
                  <a target="_blank" href="/arsip-surat/<?= htmlspecialchars($row['file_path']) ?>">Lihat PDF</a>
                <?php else: ?>
                  <span>-</span>
                <?php endif; ?>
              </div>
            </div>

            <div class="col-12 d-flex gap-2">
              <button class="btn btn-dark" type="submit"><i class="bi bi-save"></i> Simpan Perubahan</button>
              <a class="btn btn-outline-secondary" href="/arsip-surat/pages/surat_keluar.php">Kembali</a>
            </div>
          </form>

        </div>
      </div>
    </main>

    <?php include __DIR__ . "/../partials/footer.php"; ?>
  </div>
</div>
