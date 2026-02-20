<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if (($_SESSION['user']['role'] ?? '') !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

$title="Pengaturan"; $header="Pengaturan"; $current="pengaturan";

$success = "";
$error = "";

// ambil settings
$st = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
if (!$st) {
  $pdo->exec("INSERT INTO settings (id, app_name, instansi, logo_path) VALUES (1,'Arsip Surat','DPMD Batanghari','assets/img/logo-batanghari.png')");
  $st = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
}

/**
 * SAVE IDENTITAS (nama aplikasi + instansi + logo)
 */
if (isset($_POST['save_identitas'])) {
  $app_name = trim($_POST['app_name'] ?? '');
  $instansi = trim($_POST['instansi'] ?? '');

  if ($app_name === '' || $instansi === '') {
    $error = "Nama aplikasi dan instansi wajib diisi.";
  } else {

    $logo_path = $st['logo_path'];

    // upload logo opsional
    if (!empty($_FILES['logo']['name'])) {
      $tmp  = $_FILES['logo']['tmp_name'];
      $size = $_FILES['logo']['size'];
      $err  = $_FILES['logo']['error'];

      if ($err !== UPLOAD_ERR_OK) $error = "Upload logo gagal.";
      elseif ($size > 2 * 1024 * 1024) $error = "Logo terlalu besar. Maks 2MB.";
      else {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed = ["png","jpg","jpeg","webp"];
        if (!in_array($ext, $allowed)) $error = "Logo harus PNG/JPG/WEBP.";
        else {
          $uploadDir = __DIR__ . "/../assets/img/";
          if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

          $safeName = "logo_instansi_" . date("Ymd_His") . "." . $ext;
          $dest = $uploadDir . $safeName;

          if (!move_uploaded_file($tmp, $dest)) $error = "Gagal menyimpan file logo.";
          else {
            $logo_path = "assets/img/" . $safeName;
          }
        }
      }
    }

    if ($error === "") {
      $upd = $pdo->prepare("UPDATE settings SET app_name=?, instansi=?, logo_path=? WHERE id=1");
      $upd->execute([$app_name, $instansi, $logo_path]);
      $success = "Identitas berhasil disimpan.";
      $st = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
    }
  }
}

/**
 * GANTI PASSWORD AKUN (akun login)
 */
if (isset($_POST['save_password'])) {
  $old = $_POST['old_password'] ?? '';
  $new = $_POST['new_password'] ?? '';
  $new2 = $_POST['new_password2'] ?? '';

  if ($old==='' || $new==='' || $new2==='') {
    $error = "Semua field password wajib diisi.";
  } elseif ($new !== $new2) {
    $error = "Password baru dan konfirmasi tidak sama.";
  } elseif (strlen($new) < 6) {
    $error = "Password baru minimal 6 karakter.";
  } else {
    $uid = (int)$_SESSION['user']['id'];
    $u = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $u->execute([$uid]);
    $user = $u->fetch();

    if (!$user || !password_verify($old, $user['password'])) {
      $error = "Password lama salah.";
    } else {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $uid]);
      $success = "Password berhasil diganti.";
    }
  }
}

?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4" style="max-width: 980px;">

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="card border-0 shadow-soft">
        <div class="card-body">
          <div class="fw-semibold">Pengaturan</div>
          <div class="text-muted small">Kelola identitas aplikasi & akun.</div>

          <div class="row g-3 mt-2">
            <!-- Identitas -->
            <div class="col-md-6">
              <div class="p-3 rounded border h-100">
                <div class="fw-semibold mb-2">Aplikasi</div>

                <form method="POST" enctype="multipart/form-data" class="vstack gap-2">
                  <input type="hidden" name="save_identitas" value="1">

                  <label class="form-label mb-0">Nama Aplikasi</label>
                  <input class="form-control" name="app_name" value="<?= htmlspecialchars($st['app_name']) ?>" required>

                  <label class="form-label mb-0">Nama Instansi</label>
                  <input class="form-control" name="instansi" value="<?= htmlspecialchars($st['instansi']) ?>" required>

                  <label class="form-label mb-0">Logo (opsional)</label>
                  <input class="form-control" type="file" name="logo" accept="image/*">

                  <div class="text-muted small">
                    Logo saat ini:
                    <a target="_blank" href="/arsip-surat/<?= htmlspecialchars($st['logo_path']) ?>">Lihat</a>
                  </div>

                  <button class="btn btn-dark mt-2">
                    <i class="bi bi-save"></i> Simpan Identitas
                  </button>
                </form>
              </div>
            </div>

            <!-- Password -->
            <div class="col-md-6">
              <div class="p-3 rounded border h-100">
                <div class="fw-semibold mb-2">Akun</div>

                <form method="POST" class="vstack gap-2">
                  <input type="hidden" name="save_password" value="1">

                  <label class="form-label mb-0">Password Lama</label>
                  <input class="form-control" type="password" name="old_password" required>

                  <label class="form-label mb-0">Password Baru</label>
                  <input class="form-control" type="password" name="new_password" required>

                  <label class="form-label mb-0">Konfirmasi Password Baru</label>
                  <input class="form-control" type="password" name="new_password2" required>

                  <button class="btn btn-dark mt-2">
                    <i class="bi bi-key"></i> Ganti Password
                  </button>
                </form>
              </div>
            </div>

          </div>

          <div class="alert alert-info mt-3 mb-0">
            Setelah simpan identitas, logo & nama instansi akan otomatis berubah di sidebar (refresh halaman).
          </div>

        </div>
      </div>

    </main>
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
