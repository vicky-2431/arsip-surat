<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$nama = $_SESSION['user']['nama'] ?? $_SESSION['user']['username'] ?? 'Pengguna';
$role = $_SESSION['user']['role'] ?? 'user';

$current = $current ?? '';
$header  = $header  ?? 'Aplikasi';

$descMap = [
  'dashboard'     => 'Ringkasan aktivitas dan statistik arsip surat untuk memantau pekerjaan hari ini.',
  'surat_masuk'   => 'Kelola surat masuk: pencatatan, disposisi, status proses, dan arsip dokumen.',
  'surat_keluar'  => 'Kelola surat keluar: penyusunan, verifikasi, status penandatanganan, dan pengiriman.',
  'pengiriman'    => 'Manajemen pengiriman surat keluar: metode kirim, resi, penerima, bukti, dan catatan.',
  'laporan'       => 'Rekapitulasi data surat masuk/keluar dan pengiriman untuk kebutuhan pelaporan.',
  'user'          => 'Manajemen akun pengguna: tambah, ubah hak akses, dan pengaturan user sistem.',
  'pengaturan'    => 'Pengaturan identitas aplikasi: logo, nama instansi, dan konfigurasi dasar sistem.',
];
$desc = $descMap[$current] ?? 'Kelola data arsip surat secara aman, rapi, dan terstruktur.';

date_default_timezone_set('Asia/Jakarta');
$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

$ts = time();
$dayName = $hari[(int)date('w',$ts)];
$day = date('d',$ts);
$mon = $bulan[(int)date('n',$ts)];
$year = date('Y',$ts);
$clock = date('H:i:s',$ts);

$roleLabel = ($role === 'admin') ? 'Administrator' : 'User';
?>

<div class="topbar">
  <div class="page-head">
    <div class="page-left">
      <div class="title"><?= htmlspecialchars($header) ?></div>
      <div class="desc"><?= htmlspecialchars($desc) ?></div>
    </div>

    <div class="pills">

      <div class="pill">
        <i class="bi bi-calendar3"></i>
        <strong><?= $dayName ?></strong>, <?= $day ?> <?= $mon ?> <?= $year ?>
      </div>

      <div class="pill">
        <i class="bi bi-clock"></i>
        <?= $clock ?>
      </div>

      <button type="button" class="pill" id="themeToggle" title="Mode Gelap/Terang">
        <i class="bi bi-moon-stars"></i>
        <span class="d-none d-md-inline">Mode</span>
      </button>

      <!-- Dropdown Role / User -->
      <div class="dropdown">
        <button
          class="pill role dropdown-toggle"
          type="button"
          id="userMenu"
          data-bs-toggle="dropdown"
          data-bs-display="static"
          aria-expanded="false">
          <i class="bi bi-person-circle"></i>
          <?= htmlspecialchars($roleLabel) ?>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
          <li class="px-3 py-2">
            <div class="fw-bold"><?= htmlspecialchars($nama) ?></div>
            <div class="text-muted small"><?= htmlspecialchars($roleLabel) ?></div>
          </li>

          <li><hr class="dropdown-divider"></li>

          <!-- Optional: arahkan ke pengaturan -->
          <li>
            <a class="dropdown-item d-flex align-items-center gap-2"
                href="/arsip-surat/pages/pengaturan.php">
              <i class="bi bi-gear"></i> Pengaturan
            </a>
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center gap-2"
                href="/arsip-surat/logout.php">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>
        </ul>
      </div>

    </div>
  </div>
</div>