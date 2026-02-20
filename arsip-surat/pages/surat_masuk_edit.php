<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: /arsip-surat/login.php"); exit;
}

require __DIR__ . "/../config/auth.php";
require_login();


$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("ID tidak valid"); }

// ambil data
$stmt = $pdo->prepare("SELECT * FROM surat_masuk WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { die("Data tidak ditemukan"); }

$error = "";

// proses update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $no_surat   = trim($_POST['no_surat'] ?? '');
  $tgl_surat  = $_POST['tgl_surat'] ?? null;
  $tgl_terima = $_POST['tgl_terima'] ?? null;
  $asal       = trim($_POST['asal'] ?? '');
  $perihal    = trim($_POST['perihal'] ?? '');
  $sifat      = $_POST['sifat'] ?? 'Biasa';
  $lampiran   = trim($_POST['lampiran'] ?? '');
  $status     = $_POST['status'] ?? $data['status'];

  if ($no_surat === '' || $asal === '' || $perihal === '') {
    $error = "Nomor surat, asal, dan perihal wajib diisi.";
  } else {

    // upload PDF baru (opsional)
    $file_path = $data['file_path'];

    if (!empty($_FILES['file_pdf']['name'])) {
      $tmp  = $_FILES['file_pdf']['tmp_name'];
      $size = $_FILES['file_pdf']['size'];
      $err  = $_FILES['file_pdf']['error'];

      if ($err !== UPLOAD_ERR_OK) {
        $error = "Upload gagal. Coba ulangi.";
      } elseif ($size > 5 * 1024 * 1024) {
        $error = "File terlalu besar. Maks 5MB.";
      } else {
        $ext = strtolower(pathinfo($_FILES['file_pdf']['name'], PATHINFO_EXTENSION));
        if ($ext !== "pdf") {
          $error = "File harus PDF.";
        } else {
          $uploadDir = __DIR__ . "/../uploads/surat_masuk/";
          if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

          $safeName = "SM_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . ".pdf";
          $dest = $uploadDir . $safeName;

          if (!move_uploaded_file($tmp, $dest)) {
            $error = "Gagal menyimpan file upload.";
          } else {
            // hapus file lama kalau ada
            if (!empty($data['file_path'])) {
              $oldAbs = __DIR__ . "/../" . $data['file_path'];
              if (file_exists($oldAbs)) @unlink($oldAbs);
            }
            $file_path = "uploads/surat_masuk/" . $safeName;
          }
        }
      }
    }

    if ($error === "") {
      $upd = $pdo->prepare("
        UPDATE surat_masuk
        SET no_surat=?, tgl_surat=?, tgl_terima=?, asal=?, perihal=?, sifat=?, lampiran=?, status=?, file_path=?
        WHERE id=?
      ");
      $upd->execute([
        $no_surat,
        $tgl_surat ?: null,
        $tgl_terima ?: null,
        $asal,
        $perihal,
        $sifat,
        $lampiran ?: null,
        $status,
        $file_path,
        $id
      ]);

      header("Location: /arsip-surat/pages/surat_masuk.php");
      exit;
    }
  }
}

$title  = "Edit Surat Masuk";
$header = "Edit Surat Masuk";
$current = "masuk";
?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4" style="max-width: 980px;">
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="card border-0 shadow-soft p-3">
        <form class="row g-3" method="POST" enctype="multipart/form-data">

          <div class="col-md-6">
            <label class="form-label">Nomor Surat *</label>
            <input class="form-control" name="no_surat" required value="<?= htmlspecialchars($data['no_surat']) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Sifat</label>
            <select class="form-select" name="sifat">
              <?php foreach(['Biasa','Penting','Rahasia'] as $s): ?>
                <option value="<?= $s ?>" <?= $data['sifat']===$s?'selected':'' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal Surat</label>
            <input type="date" class="form-control" name="tgl_surat" value="<?= htmlspecialchars($data['tgl_surat'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal Terima</label>
            <input type="date" class="form-control" name="tgl_terima" value="<?= htmlspecialchars($data['tgl_terima'] ?? '') ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Asal *</label>
            <input class="form-control" name="asal" required value="<?= htmlspecialchars($data['asal']) ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Perihal / Nama Surat *</label>
            <input class="form-control" name="perihal" required value="<?= htmlspecialchars($data['perihal']) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Lampiran</label>
            <input class="form-control" name="lampiran" value="<?= htmlspecialchars($data['lampiran'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <?php foreach(['Perlu Disposisi','Didisposisi','Diproses','Selesai'] as $st): ?>
                <option value="<?= $st ?>" <?= $data['status']===$st?'selected':'' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Ganti PDF (opsional)</label>
            <input type="file" class="form-control" name="file_pdf" accept="application/pdf">
            <div class="text-muted small mt-1">
              PDF sekarang:
              <?php if (!empty($data['file_path'])): ?>
                <a target="_blank" href="/arsip-surat/<?= htmlspecialchars($data['file_path']) ?>">Lihat PDF</a>
              <?php else: ?>
                <span class="text-muted">Belum ada</span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/surat_masuk.php">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-dark">
              <i class="bi bi-save"></i> Update
            </button>
          </div>

        </form>
      </div>
    </main>
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
