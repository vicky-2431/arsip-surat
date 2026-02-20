<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
require __DIR__ . "/../config/db.php";

$title="Tambah Pengiriman"; $header="Tambah Pengiriman"; $current="pengiriman";

// ambil surat keluar yang belum dikirim (biar rapi)
$surat = $pdo->query("SELECT id, no_surat, tujuan, perihal, status FROM surat_keluar ORDER BY id DESC")->fetchAll();
?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4" style="max-width: 980px;">
      <?php if (!empty($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err']) ?></div>
      <?php endif; ?>

      <div class="card border-0 shadow-soft p-3">
        <form class="row g-3" method="POST" action="/arsip-surat/pages/pengiriman_save.php" enctype="multipart/form-data">

          <div class="col-12">
            <label class="form-label">Pilih Surat Keluar *</label>
            <select class="form-select" name="surat_keluar_id" required>
              <option value="">-- pilih surat --</option>
              <?php foreach($surat as $s): ?>
                <option value="<?= (int)$s['id'] ?>">
                  <?= htmlspecialchars($s['no_surat']) ?> | <?= htmlspecialchars($s['tujuan']) ?> | <?= htmlspecialchars($s['perihal']) ?> (<?= htmlspecialchars($s['status']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal Kirim *</label>
            <input type="date" class="form-control" name="tgl_kirim" required value="<?= date('Y-m-d') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Metode Kirim *</label>
            <select class="form-select" name="metode" required>
              <option>Kurir</option>
              <option>Pos</option>
              <option>Email</option>
              <option>Ekspedisi</option>
              <option>Diantar Langsung</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Resi (opsional)</label>
            <input class="form-control" name="resi" placeholder="Nomor resi / tracking">
          </div>

          <div class="col-md-6">
            <label class="form-label">Penerima (opsional)</label>
            <input class="form-control" name="penerima" placeholder="Nama penerima">
          </div>

          <div class="col-12">
            <label class="form-label">Catatan (opsional)</label>
            <input class="form-control" name="catatan" placeholder="Contoh: diserahkan via front office">
          </div>

          <div class="col-12">
            <label class="form-label">Upload Bukti Kirim (opsional)</label>
            <input type="file" class="form-control" name="bukti" accept="image/*,application/pdf">
            <div class="text-muted small mt-1">Boleh foto (jpg/png) atau PDF, max 5MB.</div>
          </div>

          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/pengiriman.php">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-dark">
              <i class="bi bi-save"></i> Simpan
            </button>
          </div>

        </form>
      </div>
    </main>
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
