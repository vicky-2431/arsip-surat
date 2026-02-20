<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../config/db.php";     // ✅ WAJIB: biar $pdo ada
require_once __DIR__ . "/../config/auth.php";
require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid");

// ambil data pengiriman
$stmt = $pdo->prepare("SELECT * FROM pengiriman WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) die("Data pengiriman tidak ditemukan");

// ambil daftar surat keluar untuk dropdown
$surat = $pdo->query("
  SELECT id, no_surat, tujuan, perihal, status
  FROM surat_keluar
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $surat_id = (int)($_POST['surat_keluar_id'] ?? 0);
  $tgl_kirim = $_POST['tgl_kirim'] ?? "";
  $metode = $_POST['metode'] ?? "Kurir";
  $resi = trim($_POST['resi'] ?? "");
  $penerima = trim($_POST['penerima'] ?? "");
  $catatan = trim($_POST['catatan'] ?? "");

  if ($surat_id <= 0 || $tgl_kirim === "") {
    $error = "Surat keluar dan tanggal kirim wajib diisi.";
  } else {

    // handle ganti bukti (opsional)
    $bukti_path = $data['bukti_path'] ?? null;

    if (!empty($_FILES['bukti']['name'])) {
      $tmp  = $_FILES['bukti']['tmp_name'] ?? '';
      $size = (int)($_FILES['bukti']['size'] ?? 0);
      $err  = (int)($_FILES['bukti']['error'] ?? UPLOAD_ERR_NO_FILE);

      if ($err !== UPLOAD_ERR_OK) $error = "Upload bukti gagal.";
      elseif ($size > 5 * 1024 * 1024) $error = "Bukti terlalu besar. Maks 5MB.";
      else {
        $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png","webp","pdf"];

        if (!in_array($ext, $allowed)) $error = "Format bukti harus jpg/png/webp/pdf.";
        else {
          $uploadDir = __DIR__ . "/../uploads/bukti_kirim/";
          if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

          $safeName = "BK_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
          $dest = $uploadDir . $safeName;

          if (!move_uploaded_file($tmp, $dest)) {
            $error = "Gagal menyimpan file bukti.";
          } else {
            // hapus bukti lama (kalau ada)
            if (!empty($data['bukti_path'])) {
              $oldAbs = __DIR__ . "/../" . $data['bukti_path'];
              if (file_exists($oldAbs)) @unlink($oldAbs);
            }
            $bukti_path = "uploads/bukti_kirim/" . $safeName;
          }
        }
      }
    }

    if ($error === "") {
      // simpan perubahan pengiriman
      $upd = $pdo->prepare("
        UPDATE pengiriman
        SET surat_keluar_id=?, tgl_kirim=?, metode=?, resi=?, penerima=?, catatan=?, bukti_path=?
        WHERE id=?
      ");
      $upd->execute([
        $surat_id,
        $tgl_kirim,
        $metode,
        $resi !== "" ? $resi : null,
        $penerima !== "" ? $penerima : null,
        $catatan !== "" ? $catatan : null,
        $bukti_path,
        $id
      ]);

      // pastikan surat keluar jadi Dikirim
      $pdo->prepare("UPDATE surat_keluar SET status='Dikirim' WHERE id=?")->execute([$surat_id]);

      header("Location: /arsip-surat/pages/pengiriman.php");
      exit;
    }
  }
}

$title="Edit Pengiriman"; $header="Edit Pengiriman"; $current="pengiriman";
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

          <div class="col-12">
            <label class="form-label">Pilih Surat Keluar *</label>
            <select class="form-select" name="surat_keluar_id" required>
              <option value="">-- pilih surat --</option>
              <?php foreach($surat as $s): ?>
                <option value="<?= (int)$s['id'] ?>" <?= ((int)($data['surat_keluar_id'] ?? 0)===(int)$s['id'])?'selected':'' ?>>
                  <?= htmlspecialchars($s['no_surat'] ?? '-') ?> | <?= htmlspecialchars($s['tujuan'] ?? '-') ?> | <?= htmlspecialchars($s['perihal'] ?? '-') ?> (<?= htmlspecialchars($s['status'] ?? '-') ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal Kirim *</label>
            <input type="date" class="form-control" name="tgl_kirim" required
                   value="<?= htmlspecialchars($data['tgl_kirim'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Metode Kirim *</label>
            <select class="form-select" name="metode" required>
              <?php foreach(['Kurir','Pos','Email','Ekspedisi','Diantar Langsung'] as $m): ?>
                <option value="<?= $m ?>" <?= (($data['metode'] ?? '')===$m)?'selected':'' ?>><?= $m ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Resi (opsional)</label>
            <input class="form-control" name="resi" value="<?= htmlspecialchars($data['resi'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Penerima (opsional)</label>
            <input class="form-control" name="penerima" value="<?= htmlspecialchars($data['penerima'] ?? '') ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Catatan (opsional)</label>
            <input class="form-control" name="catatan" value="<?= htmlspecialchars($data['catatan'] ?? '') ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Ganti Bukti Kirim (opsional)</label>
            <input type="file" class="form-control" name="bukti" accept="image/*,application/pdf">
            <div class="text-muted small mt-1">
              Bukti sekarang:
              <?php if (!empty($data['bukti_path'])): ?>
                <a target="_blank" href="/arsip-surat/<?= htmlspecialchars($data['bukti_path']) ?>">Lihat Bukti</a>
              <?php else: ?>
                <span class="text-muted">Belum ada</span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/pengiriman.php">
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