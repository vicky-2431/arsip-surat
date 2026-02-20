<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) { header("Location: /arsip-surat/login.php"); exit; }

require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/db.php";
require_login();

$title="Dashboard";
$header="Dashboard";
$current="dashboard";

$nama = $_SESSION['user']['nama'] ?? $_SESSION['user']['username'] ?? 'Pengguna';
$isAdmin = is_admin();

/* ===== Hitung data (sesuaikan kalau nama kolom berbeda) ===== */
$sm_bulan = 0; $sm_perlu = 0;
$sk_bulan = 0; $sk_draft = 0; $sk_kirim = 0;
$arsip_total = 0;
$pending_kirim = 0;

try {
  $sm_bulan = (int)$pdo->query("
    SELECT COUNT(*) FROM surat_masuk
    WHERE MONTH(tgl_terima)=MONTH(CURDATE()) AND YEAR(tgl_terima)=YEAR(CURDATE())
  ")->fetchColumn();

  $sm_perlu = (int)$pdo->query("
    SELECT COUNT(*) FROM surat_masuk
    WHERE status='Perlu Disposisi'
  ")->fetchColumn();

  $sk_bulan = (int)$pdo->query("
    SELECT COUNT(*) FROM surat_keluar
    WHERE MONTH(tgl_surat)=MONTH(CURDATE()) AND YEAR(tgl_surat)=YEAR(CURDATE())
  ")->fetchColumn();

  $sk_draft = (int)$pdo->query("SELECT COUNT(*) FROM surat_keluar WHERE status='Draft'")->fetchColumn();
  $sk_kirim = (int)$pdo->query("SELECT COUNT(*) FROM surat_keluar WHERE status='Dikirim'")->fetchColumn();

  $arsip_total = (int)$pdo->query("
    SELECT (SELECT COUNT(*) FROM surat_masuk) + (SELECT COUNT(*) FROM surat_keluar)
  ")->fetchColumn();

  $pending_kirim = (int)$pdo->query("
    SELECT COUNT(*) FROM pengiriman
    WHERE bukti_path IS NULL OR bukti_path=''
  ")->fetchColumn();
} catch (Exception $e) {
  // biarkan 0 jika struktur beda
}

/* ===== Aktivitas terbaru ===== */
$latest_sm = [];
$latest_sk = [];
try {
  $latest_sm = $pdo->query("
    SELECT id, no_surat, perihal, tgl_terima
    FROM surat_masuk
    ORDER BY id DESC
    LIMIT 4
  ")->fetchAll(PDO::FETCH_ASSOC);

  $latest_sk = $pdo->query("
    SELECT id, no_surat, tujuan, tgl_surat, status
    FROM surat_keluar
    ORDER BY id DESC
    LIMIT 4
  ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

function skBadgeClass($status){
  $s = strtolower(trim((string)$status));
  if ($s === 'dikirim') return 'green';
  if ($s === 'draft') return 'gray';
  return 'gold';
}
?>
<?php include __DIR__ . "/../partials/head.php"; ?>

<div class="app-wrap d-flex">
  <?php include __DIR__ . "/../partials/sidebar.php"; ?>

  <div class="flex-grow-1">
    <?php include __DIR__ . "/../partials/navbar.php"; ?>

    <main class="container-fluid p-3 p-lg-4">
      <div class="db-wrap">

        <!-- Header -->
        <div class="db-header">
          <div>
            <h2 class="db-title">Dashboard</h2>
            <div class="db-sub">
              Selamat datang, <strong><?= htmlspecialchars($nama) ?></strong> •
              Anda masuk sebagai
              <span class="db-badge <?= $isAdmin ? 'green' : 'gray' ?>">
                <?= $isAdmin ? 'Admin' : 'User' ?>
              </span>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <div class="db-stats">
          <div class="db-card">
            <div class="db-stat">
              <div>
                <div class="db-label">Surat Masuk</div>
                <div class="db-kpi"><?= (int)$sm_bulan ?></div>
                <div class="db-meta">Bulan ini • Perlu disposisi: <strong><?= (int)$sm_perlu ?></strong></div>
              </div>
              <div class="db-ico"><i class="bi bi-envelope"></i></div>
            </div>
          </div>

          <div class="db-card">
            <div class="db-stat">
              <div>
                <div class="db-label">Surat Keluar</div>
                <div class="db-kpi"><?= (int)$sk_bulan ?></div>
                <div class="db-meta">Draft: <strong><?= (int)$sk_draft ?></strong> • Dikirim: <strong><?= (int)$sk_kirim ?></strong></div>
              </div>
              <div class="db-ico"><i class="bi bi-send"></i></div>
            </div>
          </div>

          <div class="db-card">
            <div class="db-stat">
              <div>
                <div class="db-label">Arsip Total</div>
                <div class="db-kpi"><?= (int)$arsip_total ?></div>
                <div class="db-meta">Masuk + Keluar</div>
              </div>
              <div class="db-ico"><i class="bi bi-archive"></i></div>
            </div>
          </div>

          <div class="db-card">
            <div class="db-stat">
              <div>
                <div class="db-label">Pengiriman Pending</div>
                <div class="db-kpi"><?= (int)$pending_kirim ?></div>
                <div class="db-meta">Bukti kirim belum diunggah</div>
              </div>
              <div class="db-ico"><i class="bi bi-truck"></i></div>
            </div>
          </div>
        </div>

        <div class="db-card mb-3">
  <div class="d-flex align-items-start justify-content-between gap-3">
    <div>
      <h5 class="db-section-title">Butuh Tindakan</h5>
      <div class="db-section-note">Ringkasan pekerjaan yang perlu ditangani</div>
    </div>
    <span class="db-badge gold">Hari ini</span>
  </div>

  <div class="row g-3 mt-1">
    <div class="col-12 col-md-4">
      <a class="db-action" href="/arsip-surat/pages/surat_masuk.php?status=Perlu%20Disposisi">
        <div class="ico"><i class="bi bi-inboxes"></i></div>
        <div>
          <div class="t">Perlu Disposisi</div>
          <div class="s"><strong><?= (int)$sm_perlu ?></strong> surat menunggu</div>
        </div>
      </a>
    </div>

    <div class="col-12 col-md-4">
      <a class="db-action" href="/arsip-surat/pages/surat_keluar.php?status=Draft">
        <div class="ico"><i class="bi bi-file-earmark-text"></i></div>
        <div>
          <div class="t">Draft Surat Keluar</div>
          <div class="s"><strong><?= (int)$sk_draft ?></strong> perlu dilengkapi</div>
        </div>
      </a>
    </div>

    <div class="col-12 col-md-4">
      <a class="db-action" href="/arsip-surat/pages/pengiriman.php?filter=pending_bukti">
        <div class="ico"><i class="bi bi-truck"></i></div>
        <div>
          <div class="t">Pending Bukti Kirim</div>
          <div class="s"><strong><?= (int)$pending_kirim ?></strong> belum diunggah</div>
        </div>
      </a>
    </div>
  </div>
</div>

        <!-- Bottom Grid -->
        <div class="db-grid">

          <!-- Left: Quick actions + access info -->
          <div class="db-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
              <div>
                <h5 class="db-section-title">Aksi Cepat</h5>
                <div class="db-section-note">Akses menu utama</div>
              </div>
            </div>

            <div class="db-actions">
              <a class="db-action" href="/arsip-surat/pages/surat_masuk.php">
                <div class="ico"><i class="bi bi-envelope"></i></div>
                <div>
                  <div class="t">Surat Masuk</div>
                  <div class="s">Lihat & kelola surat masuk</div>
                </div>
              </a>

              <a class="db-action" href="/arsip-surat/pages/surat_keluar.php">
                <div class="ico"><i class="bi bi-send"></i></div>
                <div>
                  <div class="t">Surat Keluar</div>
                  <div class="s">Buat & verifikasi surat</div>
                </div>
              </a>

              <a class="db-action" href="/arsip-surat/pages/pengiriman.php">
                <div class="ico"><i class="bi bi-truck"></i></div>
                <div>
                  <div class="t">Pengiriman</div>
                  <div class="s">Input resi & bukti kirim</div>
                </div>
              </a>
            </div>

            <div class="db-info">
              <div>
                <div class="fw-bold">Informasi Akses Sistem</div>
                <div class="text-muted small">
                  <?= $isAdmin
                    ? "Anda memiliki akses penuh untuk menambah, mengubah, dan menghapus data surat masuk, surat keluar, serta pengiriman."
                    : "Anda hanya dapat melihat data. Hubungi Admin jika membutuhkan perubahan atau penambahan data." ?>
                </div>
              </div>
              <div class="db-pill"><?= $isAdmin ? 'AKSES ADMIN' : 'AKSES USER' ?></div>
            </div>
          </div>

          <!-- Right: Recent activity -->
          <div class="db-card">
  <div class="d-flex align-items-start justify-content-between gap-3">
    <div>
      <h5 class="db-section-title">Aktivitas Terbaru</h5>
      <div class="db-section-note">Ringkasan data terbaru</div>
    </div>
  </div>

  <div class="act-grid mt-2">

    <!-- Surat Masuk -->
    <div>
      <div class="act-head">
        <div class="act-title">
          <span class="act-dot"></span> Surat Masuk
        </div>
      </div>

      <?php if (!$latest_sm): ?>
        <div class="text-muted small">Belum ada data.</div>
      <?php else: ?>
        <?php foreach ($latest_sm as $x): ?>
          <div class="act-item">
            <div class="act-row">
              <div class="act-left">
                <div class="no"><?= htmlspecialchars($x['no_surat'] ?? '-') ?></div>
                <div class="sub"><?= htmlspecialchars($x['perihal'] ?? '-') ?></div>
                <div class="act-date"><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($x['tgl_terima'] ?? '-') ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Surat Keluar -->
    <div>
      <div class="act-head">
        <div class="act-title">
          <span class="act-dot gold"></span> Surat Keluar
        </div>
      </div>

      <?php if (!$latest_sk): ?>
        <div class="text-muted small">Belum ada data.</div>
      <?php else: ?>
        <?php foreach ($latest_sk as $x): ?>
          <div class="act-item">
            <div class="act-row">
              <div class="act-left">
                <div class="no"><?= htmlspecialchars($x['no_surat'] ?? '-') ?></div>
                <div class="sub"><?= htmlspecialchars($x['tujuan'] ?? '-') ?></div>
                <div class="act-date"><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($x['tgl_surat'] ?? '-') ?></div>
              </div>

              <div class="right">
                <span class="db-badge <?= skBadgeClass($x['status'] ?? '') ?>">
                  <?= htmlspecialchars($x['status'] ?? '-') ?>
                </span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</div>

          </div>

        </div><!-- /db-grid -->

      </div><!-- /db-wrap -->
    </main>
  </div>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>