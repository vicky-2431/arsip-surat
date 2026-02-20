<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/db.php";
require_login();

$title="Pengiriman";
$header="Pengiriman";
$current="pengiriman";

$isAdmin = is_admin();
$q = trim($_GET['q'] ?? '');

// Query pakai JOIN ke surat_keluar supaya no_surat & tujuan muncul + catatan ikut tampil
$sql = "
  SELECT
    p.id,
    sk.no_surat,
    sk.tujuan,
    p.tgl_kirim,
    p.metode,
    p.resi,
    p.penerima,
    p.catatan,
    p.bukti_path
  FROM pengiriman p
  LEFT JOIN surat_keluar sk ON sk.id = p.surat_keluar_id
";

$params = [];
if ($q !== '') {
  $sql .= " WHERE
    sk.no_surat LIKE ?
    OR sk.tujuan LIKE ?
    OR p.resi LIKE ?
    OR p.penerima LIKE ?
    OR p.catatan LIKE ?
  ";
  $like = "%$q%";
  $params = [$like,$like,$like,$like,$like];
}

$sql .= " ORDER BY p.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="card border-0 shadow-soft">
        <div class="card-body">

          <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <form class="d-flex gap-2" method="GET" style="max-width:700px; width:100%;">
              <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>"
                      placeholder="Cari no surat / tujuan / resi / penerima / catatan...">
              <button class="btn btn-dark" type="submit">
                <i class="bi bi-search"></i> Cari
              </button>

              <a class="btn btn-outline-secondary d-flex align-items-center justify-content-center"
                  href="/arsip-surat/pages/pengiriman.php">
                Reset
              </a>
            </form>

            <?php if ($isAdmin): ?>
              <a class="btn btn-outline-dark" href="/arsip-surat/pages/pengiriman_form.php">
                <i class="bi bi-plus-lg"></i> Tambah Pengiriman
              </a>
            <?php endif; ?>
          </div>

          <div class="fw-semibold">Daftar Pengiriman</div>

          <div class="table-responsive">
            <table class="table align-middle table-hover">
              <thead class="table-light">
                <div class="text-muted small mb-3"></div>


                <tr>
                  <th style="width:60px">No</th>
                  <th style="width:160px">No Surat</th>
                  <th>Tujuan</th>
                  <th style="width:140px">Tgl Kirim</th>
                  <th style="width:140px">Metode</th>
                  <th style="width:160px">Resi</th>
                  <th>Penerima</th>
                  <th style="width:110px" class="text-center">Catatan</th>
                  <th style="width:120px" class="text-center">Bukti</th>
                  <?php if ($isAdmin): ?>
                    <th style="width:150px" class="text-center">Aksi</th>
                  <?php endif; ?>
                </tr>
              </thead>

              <tbody>
                <?php if (!$rows): ?>
                  <tr>
                    <td colspan="<?= $isAdmin ? 10 : 9 ?>" class="text-center text-muted py-5">
                      Belum ada data pengiriman.
                    </td>
                  </tr>
                <?php endif; ?>

                <?php foreach ($rows as $i => $r): ?>
                  <tr>
                    <td><?= $i+1 ?></td>

                    <td class="fw-semibold">
                      <?= htmlspecialchars($r['no_surat'] ?? '-') ?>
                    </td>

                    <td><?= htmlspecialchars($r['tujuan'] ?? '-') ?></td>

                    <td><?= htmlspecialchars($r['tgl_kirim'] ?? '-') ?></td>

                    <td>
                      <span class="badge text-bg-light border">
                        <?= htmlspecialchars($r['metode'] ?? '-') ?>
                      </span>
                    </td>

                    <td><?= htmlspecialchars($r['resi'] ?? '-') ?></td>

                    <td><?= htmlspecialchars($r['penerima'] ?? '-') ?></td>

                    <!-- CATATAN -->
                    <td class="text-center">
                      <?php if (!empty($r['catatan'])): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                data-bs-toggle="modal" data-bs-target="#catatanModal<?= (int)$r['id'] ?>">
                          <i class="bi bi-chat-left-text"></i> Lihat
                        </button>

                        <div class="modal fade" id="catatanModal<?= (int)$r['id'] ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Catatan Pengiriman</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                              <div class="catatan-box">
                                <?= nl2br(htmlspecialchars($r['catatan'] ?? '-')) ?>
                              </div>
                            </div>
                            </div>
                          </div>
                        </div>
                      <?php else: ?>
                        <span class="text-muted small">-</span>
                      <?php endif; ?>
                    </td>

                    <!-- BUKTI -->
                    <td class="text-center">
                      <?php if (!empty($r['bukti_path'])): ?>
                        <a class="btn btn-sm btn-outline-secondary" target="_blank"
                            href="/arsip-surat/<?= htmlspecialchars($r['bukti_path']) ?>">
                          <i class="bi bi-image"></i> Bukti
                        </a>
                      <?php else: ?>
                        <span class="text-muted small">-</span>
                      <?php endif; ?>
                    </td>

                    <?php if ($isAdmin): ?>
                      <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                          <a class="btn btn-sm btn-outline-secondary"
                              href="/arsip-surat/pages/pengiriman_edit.php?id=<?= (int)$r['id'] ?>">
                            <i class="bi bi-pencil"></i>
                          </a>

                          <a class="btn btn-sm btn-outline-danger"
   onclick="return confirmDelete(
     '/arsip-surat/pages/pengiriman_delete.php?id=<?= (int)$r['id'] ?>',
     'pengiriman',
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
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>