<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? 'user') !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$title="Form Surat Masuk"; $header="Surat Masuk"; $current="surat_masuk";

$id = (int)($_GET['id'] ?? 0);
$row = [
  'no_surat'=>'','tgl_surat'=>'','tgl_terima'=>'','asal'=>'','perihal'=>'',
  'sifat'=>'Biasa','status'=>'Perlu Disposisi','file_path'=>''
];

if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM surat_masuk WHERE id=?");
  $stmt->execute([$id]);
  $dbRow = $stmt->fetch();
  if ($dbRow) $row = $dbRow;
}

include __DIR__."/../partials/head.php";
?>
<div class="app-wrap d-flex">
  <?php include __DIR__."/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__."/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold mb-1"><?= $id ? "Edit Surat Masuk" : "Tambah Surat Masuk" ?></div>
          <div class="text-muted small mb-3">Isi format.</div>

          <form method="post" action="/arsip-surat/pages/surat_masuk_save.php" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="col-lg-4">
              <label class="form-label">Nomor Surat</label>
              <input class="form-control" name="no_surat" required value="<?= htmlspecialchars($row['no_surat'] ?? '') ?>">
            </div>

            <div class="col-lg-4">
              <label class="form-label">Tanggal Surat</label>
              <input type="date" class="form-control" name="tgl_surat" value="<?= htmlspecialchars($row['tgl_surat'] ?? '') ?>">
            </div>

            <div class="col-lg-4">
              <label class="form-label">Tanggal Terima</label>
              <input type="date" class="form-control" name="tgl_terima" value="<?= htmlspecialchars($row['tgl_terima'] ?? '') ?>">
            </div>

            <div class="col-lg-6">
              <label class="form-label">Asal</label>
              <input class="form-control" name="asal" required value="<?= htmlspecialchars($row['asal'] ?? '') ?>">
            </div>

            <div class="col-lg-6">
              <label class="form-label">Perihal / Nama Surat</label>
              <input class="form-control" name="perihal" required value="<?= htmlspecialchars($row['perihal'] ?? '') ?>">
            </div>

            <div class="col-lg-3">
              <label class="form-label">Sifat</label>
              <select class="form-select" name="sifat">
                <?php foreach(['Biasa','Penting','Rahasia'] as $opt): ?>
                  <option value="<?= $opt ?>" <?= (($row['sifat'] ?? '') === $opt) ? 'selected':'' ?>><?= $opt ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-lg-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <?php foreach(['Perlu Disposisi','Didisposisi','Diproses','Selesai'] as $opt): ?>
                  <option value="<?= $opt ?>" <?= (($row['status'] ?? '') === $opt) ? 'selected':'' ?>><?= $opt ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-lg-6">
              <label class="form-label">Upload PDF (opsional)</label>
              <input type="file" class="form-control" name="pdf" accept="application/pdf">
              <?php if(!empty($row['file_path'])): ?>
                <div class="small mt-1">File saat ini:
                  <a target="_blank" href="/arsip-surat/<?= htmlspecialchars($row['file_path']) ?>">Lihat PDF</a>
                </div>
              <?php endif; ?>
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
  </div>
</div>
<?php include __DIR__."/../partials/footer.php"; ?>
