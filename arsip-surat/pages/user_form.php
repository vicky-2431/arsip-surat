<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if ($_SESSION['user']['role'] !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST['username'] ?? '');
  $nama = trim($_POST['nama'] ?? '');
  $role = $_POST['role'] ?? 'user';
  $password = $_POST['password'] ?? '';

  if ($username==='' || $nama==='' || $password==='') {
    $error = "Semua field wajib diisi.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    try {
      $stmt = $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?,?,?,?)");
      $stmt->execute([$username, $hash, $nama, $role]);
      header("Location: /arsip-surat/pages/user.php");
      exit;
    } catch(Exception $e) {
      $error = "Username sudah dipakai.";
    }
  }
}

$title="Tambah User"; $header="Tambah User"; $current="user";
?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4" style="max-width:980px;">
      <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

      <div class="card border-0 shadow-soft p-3">
        <form class="row g-3" method="POST">
          <div class="col-md-6">
            <label class="form-label">Username *</label>
            <input class="form-control" name="username" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Nama *</label>
            <input class="form-control" name="nama" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Password *</label>
            <input class="form-control" type="password" name="password" required>
          </div>

          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/user.php">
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
