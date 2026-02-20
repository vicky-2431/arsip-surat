<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }
if ($_SESSION['user']['role'] !== 'admin') { die("Akses ditolak (admin only)"); }

require __DIR__ . "/../config/db.php";

$title="Manajemen User"; $header="Manajemen User"; $current="user";

$rows = $pdo->query("SELECT id, username, nama, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>

<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>
  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">

      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <div class="fw-semibold">Daftar User</div>
          <div class="text-muted small">Hanya admin yang bisa mengelola user.</div>
        </div>
        <a class="btn btn-outline-dark" href="/arsip-surat/pages/user_form.php">
          <i class="bi bi-plus-lg"></i> Tambah User
        </a>
      </div>

      <div class="card border-0 shadow-soft">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:60px;">No</th>
                <th>Username</th>
                <th>Nama</th>
                <th style="width:120px;">Role</th>
                <th style="width:180px;">Dibuat</th>
                <th style="width:120px;" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($rows as $i => $r): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($r['username']) ?></td>
                  <td><?= htmlspecialchars($r['nama']) ?></td>
                  <td><span class="badge text-bg-light border"><?= htmlspecialchars($r['role']) ?></span></td>
                  <td><?= htmlspecialchars($r['created_at']) ?></td>
                  <td class="text-center">
                    <div class="d-inline-flex gap-2">
                      <a class="btn btn-sm btn-outline-secondary"
                         href="/arsip-surat/pages/user_edit.php?id=<?= (int)$r['id'] ?>">
                        <i class="bi bi-pencil"></i>
                      </a>

                      <?php if ($r['username'] !== 'admin'): ?>
                      <a class="btn btn-sm btn-outline-danger"
                         onclick="return confirm('Yakin hapus user ini?')"
                         href="/arsip-surat/pages/user_delete.php?id=<?= (int)$r['id'] ?>">
                        <i class="bi bi-trash"></i>
                      </a>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <?php if(!$rows): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada user.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
