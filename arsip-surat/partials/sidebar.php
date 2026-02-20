<?php
// partials/sidebar.php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . "/../config/db.php";

$current = $current ?? '';
$role = $_SESSION['user']['role'] ?? 'user';
$modeText = strtoupper($role);

// ambil setting identitas
$st = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
$appName  = $st['app_name']  ?? 'Arsip Surat';
$instansi = $st['instansi']  ?? 'DPMD Batanghari';
$logoPath = $st['logo_path'] ?? 'assets/img/logo-batanghari.png';
?>

<aside class="sidebar-wrap">
  <div class="brand">
    <div class="brand-logo">
      <img src="/arsip-surat/<?= htmlspecialchars($logoPath) ?>" alt="Logo"
          onerror="this.style.display='none'">
    </div>
    <div class="brand-text">
      <div class="brand-title"><?= htmlspecialchars($appName) ?></div>
      <div class="brand-subtitle"><?= htmlspecialchars($instansi) ?></div>
      <div class="role-pill <?= $role === 'admin' ? 'is-admin' : 'is-user' ?>">
  <?= strtoupper($role) ?>
</div>
    </div>
  </div>

  <div class="menu-group">
    <div class="menu-label">Menu</div>

    <a class="menu-link <?= $current==='dashboard'?'active':'' ?>" href="/arsip-surat/pages/dashboard.php">
      <i class="bi bi-house-door"></i><span>Dashboard</span>
    </a>
  </div>

  <div class="menu-group">
    <div class="menu-label">Surat</div>
    

    <a class="menu-link <?= $current==='surat_masuk'?'active':'' ?>" href="/arsip-surat/pages/surat_masuk.php">
      <i class="bi bi-envelope"></i><span>Surat Masuk</span>
    </a>

    <a class="menu-link <?= $current==='surat_keluar'?'active':'' ?>" href="/arsip-surat/pages/surat_keluar.php">
      <i class="bi bi-send"></i><span>Surat Keluar</span>
    </a>

    <a class="menu-link <?= $current==='pengiriman'?'active':'' ?>" href="/arsip-surat/pages/pengiriman.php">
      <i class="bi bi-truck"></i><span>Pengiriman</span>
    </a>

    <a class="menu-link <?= $current==='laporan'?'active':'' ?>" href="/arsip-surat/pages/laporan.php">
      <i class="bi bi-bar-chart"></i><span>Laporan</span>
    </a>
  </div>

  <?php if ($role === 'admin'): ?>
    <div class="menu-group">
      <div class="menu-label">Admin</div>

      <a class="menu-link <?= $current==='user'?'active':'' ?>" href="/arsip-surat/pages/user.php">
        <i class="bi bi-people"></i><span>Manajemen User</span>
      </a>

      <a class="menu-link <?= $current==='pengaturan'?'active':'' ?>" href="/arsip-surat/pages/pengaturan.php">
        <i class="bi bi-gear"></i><span>Pengaturan</span>
      </a>
    </div>
  <?php endif; ?>

  <div class="sidebar-footer">
  
</div>
</aside>

<style>
.role-pill{
  display:inline-flex;
  align-items:center;
  gap:6px;
  margin-top:8px;
  padding:3px 10px;
  border-radius:999px;
  font-size:10px;
  font-weight:900;
  letter-spacing:.6px;
  border:1px solid var(--bh-line);
  background: var(--bh-soft);
}
.role-pill.is-admin{
  background: rgba(15,109,76,.10);
  border-color: rgba(15,109,76,.25);
  color: var(--bh-green);
}
.role-pill.is-user{
  background: rgba(100,116,139,.10);
  border-color: rgba(100,116,139,.20);
  color:#334155;
}

/* label jadi kecil, rapi, tidak terlalu jauh */
.menu-group{ margin-top: 12px; }
.menu-label{
  margin: 10px 8px 6px;
  font-size: 11px;
  color: var(--bh-muted);
  text-transform: uppercase;
  letter-spacing: .14em;
}

/* menu item lebih rapat */
.menu-link{
  display:flex;
  align-items:center;
  gap:10px;
  padding: 10px 12px;          /* lebih rapat dari sebelumnya */
  margin: 6px 6px;
  border-radius: 14px;
  text-decoration:none;
  color: var(--bh-ink);
  border: 1px solid transparent;
}
.menu-link i{
  font-size:18px;
  color:#0b1220;
  width:22px;                  /* ikon rata */
  display:inline-flex;
  justify-content:center;
}
.menu-link span{
  font-weight:600;
}

.menu-link:hover{
  background:#F2F6FA;
  border-color: var(--bh-line);
}

.menu-link.active{
  background: linear-gradient(90deg, rgba(15,109,76,.16), rgba(214,165,55,.10));
  border-color: rgba(15,109,76,.25);
}
.menu-link.active i{ color: var(--bh-green); }
.menu-link.active span{ font-weight:900; }

/* optional: garis pemisah halus antara group */
.menu-sep{
  height:1px;
  background: var(--bh-line);
  margin: 10px 8px;
}

.sidebar-footer{
  margin-top: 22px;
  padding-top: 14px;
  border-top: 1px solid var(--bh-line);
  color: var(--bh-muted);
  font-size: 12px;
}
.sidebar-footer .sf-title{
  font-weight: 800;
  color: var(--bh-ink);
  font-size: 12.5px;
}
.sidebar-footer .sf-sub{
  margin-top: 2px;
}

.menu-link{ margin: 4px 0; }
.menu-group{ margin-top: 8px; }

.sidebar-wrap{
  background: linear-gradient(
    180deg,
    #f6f9f7 0%,
    #eef4f1 100%
  );
}

.sidebar-wrap{
  background: #f3f7f5;
}

/* SIDEBAR */
.sidebar-wrap{
  background: linear-gradient(180deg,#f4f8f6 0%, #e9f1ee 100%);
  border-right: 1px solid #dce7e2;
  position: relative;
}

/* Aksen emas atas */
.sidebar-wrap::before{
  content:"";
  display:block;
  height:4px;
  background: linear-gradient(90deg,#d4af37,#0f6d4c);
}

.sidebar-brand{
  padding:18px 20px;
}

.sidebar-brand img{
  width:60px;
  height:auto;
}

.sidebar-brand .role-badge{
  background:#e7f3ee;
  color:#0f6d4c;
  border:1px solid #c9e3d8;
  font-weight:600;
}
</style>
