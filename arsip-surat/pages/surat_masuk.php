<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }

require __DIR__ . "/../config/db.php";

$title="Surat Masuk"; $header="Surat Masuk"; $current="surat_masuk";
$role = $_SESSION['user']['role'] ?? 'user';
$isAdmin = ($role === 'admin');

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM surat_masuk";
if ($q !== '') {
  $sql .= " WHERE no_surat LIKE ? OR asal LIKE ? OR perihal LIKE ?";
  $like = "%$q%";
  $params = [$like,$like,$like];
}
$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include __DIR__."/../partials/head.php";
?>
<div class="app-wrap d-flex">
  <?php include __DIR__."/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__."/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
          <input class="form-control" style="min-width:280px"
                 name="q" value="<?= htmlspecialchars($q) ?>"
                 placeholder="Cari nomor surat / perihal / tujuan...">
          <button class="btn btn-dark"><i class="bi bi-search"></i> Cari</button>
         <div class="col-auto">
    <a class="btn btn-outline-secondary h-100 px-4 d-flex align-items-center justify-content-center"
       href="surat_masuk.php">
      Reset
    </a>
  </div>
        </form>

        <?php if($isAdmin): ?>
          <a class="btn btn-outline-dark" href="/arsip-surat/pages/surat_masuk_form.php">
            <i class="bi bi-plus-lg"></i> Tambah Surat Masuk
          </a>
        <?php endif; ?>
      </div>

      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold mb-2">Daftar Surat Masuk</div>
          <div class="text-muted small mb-3"></div>



          <div class="table-responsive">
            <table class="table align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width:60px">No</th>
                  <th>Nomor Surat</th>
                  <th style="width:140px">Tanggal Surat</th>
                  <th style="width:140px">Tanggal Terima</th>
                  <th>Asal</th>
                  <th>Perihal</th>
                  <th style="width:120px">Sifat</th>
                  <th style="width:140px">Status</th>
                  <th style="width:120px">File</th>
                  <?php if($isAdmin): ?><th style="width:120px" class="text-center">Aksi</th><?php endif; ?>
                </tr>
              </thead>
              <tbody>
              <?php if(!$rows): ?>
                <tr><td colspan="<?= $isAdmin?10:9 ?>" class="text-center text-muted py-4">
                  Belum ada data surat masuk.
                </td></tr>
              <?php endif; ?>

              <?php foreach($rows as $i=>$r): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($r['no_surat'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['tgl_surat'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['tgl_terima'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['asal'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['perihal'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['sifat'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['status'] ?? '-') ?></td>

                  <td>
                    <?php if(!empty($r['file_path'])): ?>
                      <a class="btn btn-sm btn-outline-secondary" target="_blank"
                          href="/arsip-surat/<?= htmlspecialchars($r['file_path']) ?>">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                      </a>
                    <?php else: ?>
                      <span class="text-muted small">-</span>
                    <?php endif; ?>
                  </td>

                  <?php if($isAdmin): ?>
                  <td class="text-center">
                    <div class="d-inline-flex gap-2">
                      <a class="btn btn-sm btn-outline-secondary"
                          href="/arsip-surat/pages/surat_masuk_form.php?id=<?= (int)$r['id'] ?>">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <a class="btn btn-sm btn-outline-danger"
                          onclick="return confirmDelete(
                            '/arsip-surat/pages/surat_masuk_delete.php?id=<?= (int)$r['id'] ?>',
                            'Surat Masuk',
                            '<?= htmlspecialchars($r['no_surat'] ?? '-') ?>'
                          )"
                          href="#">
                          <i class="bi bi-trash"></i>
                        </a>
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
<?php include __DIR__."/../partials/footer.php"; ?>
