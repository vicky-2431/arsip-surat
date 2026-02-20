<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if ($_SESSION['user']['role'] !== 'admin') { die("Akses ditolak"); }

require __DIR__ . "/../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id<=0) die("ID tidak valid");

$stmt = $pdo->prepare("SELECT id, username, nama, role FROM users WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) die("User tidak ditemukan");

$error="";

if ($_SERVER["REQUEST_METHOD"]==="POST") {
  $nama = trim($_POST['nama'] ?? '');
  $role = $_POST['role'] ?? 'user';
  $password = $_POST['password'] ?? '';

  if ($nama==='') $error="Nama wajib diisi.";
  else {
    $pdo->prepare("UPDATE users SET nama=?, role=? WHERE id=?")->execute([$nama,$role,$id]);

    if ($password!=="") {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash,$id]);
    }

    header("Location: /arsip-surat/pages/user.php");
    exit;
  }
}

$title="Edit User"; $header="Edit User"; $current="user";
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
            <label class="form-label">Username</label>
            <input class="form-control" value="<?= htmlspecialchars($data['username']) ?>" disabled>
          </div>

          <div class="col-md-6">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="user" <?= $data['role']=='user'?'selected':'' ?>>User</option>
              <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Nama *</label>
            <input class="form-control" name="nama" required value="<?= htmlspecialchars($data['nama']) ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Password Baru (opsional)</label>
            <input class="form-control" type="password" name="password" placeholder="Isi jika ingin ganti password">
          </div>

          <div class="col-12 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/arsip-surat/pages/user.php">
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
