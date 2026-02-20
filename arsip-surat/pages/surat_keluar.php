<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }

$isAdmin = ($_SESSION['user']['role'] ?? 'user') === 'admin';

require __DIR__ . "/../config/db.php";

$title   = "Surat Keluar";
$header  = "Surat Keluar";
$current = "surat_keluar";

/** Detect status column + enum options */
function detectStatusCol(PDO $pdo, string $table): array {
  $cols = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
  $names = array_map(fn($c)=>$c['Field'], $cols);

  // kandidat nama umum
  $candidates = ['status','status_surat','status_keluar','status_surat_keluar','status_kirim','status_pengiriman'];
  $statusCol = null;

  foreach ($candidates as $cand) {
    if (in_array($cand, $names, true)) { $statusCol = $cand; break; }
  }

  // kalau belum ketemu: cari ENUM yang berisi kata Draft/Kirim/Selesai
  if (!$statusCol) {
    foreach ($cols as $c) {
      $type = strtolower($c['Type']);
      if (str_starts_with($type, 'enum(') && (
          str_contains($type, 'draft') || str_contains($type, 'kirim') || str_contains($type, 'selesai')
        )) {
        $statusCol = $c['Field'];
        break;
      }
    }
  }

  // ambil opsi enum kalau enum
  $statusOpts = ['Draft','Kirim','Selesai']; // fallback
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

$q = trim($_GET['q'] ?? "");
$where = "";
$params = [];

if ($q !== "") {
  $where = "WHERE no_surat LIKE ? OR tujuan LIKE ? OR perihal LIKE ?";
  $like = "%$q%";
  $params = [$like, $like, $like];
}

// SELECT dinamis status
$selectStatus = $statusCol ? "`$statusCol` AS status_val" : "NULL AS status_val";

$sql = "SELECT id, no_surat, tgl_surat, tujuan, perihal, $selectStatus, file_path, created_at
        FROM surat_keluar
        $where
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include __DIR__ . "/../partials/head.php";
?>
<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">

      <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
        <form class="d-flex gap-2" method="get">
          <input class="form-control" style="min-width:280px"
                name="q" value="<?= htmlspecialchars($q) ?>"
                placeholder="Cari nomor surat / perihal / tujuan...">
          <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Cari</button>
            <div class="col-auto">
    <a class="btn btn-outline-secondary h-100 px-4 d-flex align-items-center justify-content-center"
        href="surat_masuk.php">
      Reset
    </a>
  </div>
        </form>

        <?php if ($isAdmin): ?>
          <a class="btn btn-outline-dark" href="/arsip-surat/pages/surat_keluar_form.php">
            <i class="bi bi-plus-lg"></i> Tambah Surat Keluar
          </a>
        <?php endif; ?>
      </div>

      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold">Daftar Surat Keluar</div>
          <div class="text-muted small mb-3"></div>

          <div class="table-responsive">
            <table class="table align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width:60px">No</th>
                  <th>Nomor Surat</th>
                  <th style="width:140px">Tanggal Surat</th>
                  <th>Tujuan</th>
                  <th>Perihal</th>
                  <th style="width:140px">Status</th>
                  <th style="width:110px">File</th>
                  <?php if ($isAdmin): ?>
                    <th style="width:120px" class="text-center">Aksi</th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <?php if (!$rows): ?>
                  <tr><td colspan="<?= $isAdmin ? 8 : 7 ?>" class="text-center text-muted py-4">
                    Belum ada data surat keluar.
                  </td></tr>
                <?php endif; ?>

                <?php foreach ($rows as $i => $r): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['no_surat'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['tgl_surat'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['tujuan'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['perihal'] ?? '') ?></td>

                    <td>
                      <?php
                        $sv = $r['status_val'] ?? null;
                        if (!$sv) {
                          echo '<span class="text-muted small">-</span>';
                        } else {
                          $badge = 'bg-secondary-subtle text-dark';
                          $low = strtolower($sv);
                          if (str_contains($low,'draft')) $badge = 'bg-warning-subtle text-dark';
                          if (str_contains($low,'kirim')) $badge = 'bg-info-subtle text-dark';
                          if (str_contains($low,'selesai')) $badge = 'bg-success-subtle text-dark';
                          echo '<span class="badge '.$badge.'">'.htmlspecialchars($sv).'</span>';
                        }
                      ?>
                    </td>

                    <td>
                      <?php if (!empty($r['file_path'])): ?>
                        <a class="btn btn-sm btn-outline-secondary" target="_blank"
                            href="/arsip-surat/<?= htmlspecialchars($r['file_path']) ?>">
                          <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>
                      <?php else: ?>
                        <span class="text-muted small">-</span>
                      <?php endif; ?>
                    </td>

                    <?php if ($isAdmin): ?>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                          <a class="btn btn-sm btn-outline-secondary"
                              href="/arsip-surat/pages/surat_keluar_edit.php?id=<?= (int)$r['id'] ?>">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <a class="btn btn-sm btn-outline-danger"
                              onclick="return confirmDelete(
                                '/arsip-surat/pages/surat_keluar_delete.php?id=<?= (int)$r['id'] ?>',
                                'Surat Keluar',
                                '<?= htmlspecialchars($r['no_surat'] ?? '-') ?>'
                              )"
                              href="#">
                            <i class="bi bi-trash"></i>
                          </a>
                        </div>
                      </td>
                    <?php endif; ?>

                  </tr>
                <?php endforeach; ?>
              </tbody>
              
            </table>
          </div>
          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/dashboard.php">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>
      </div>

    </main>
    <?php include __DIR__ . "/../partials/footer.php"; ?>
  </div>
</div>
