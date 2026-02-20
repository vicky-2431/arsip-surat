<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require __DIR__ . "/config/db.php";

// ambil setting identitas (kalau tabel settings ada)
$st = null;
try {
  $st = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  $st = null;
}

$appName  = $st['app_name']  ?? 'Arsip Surat';
$instansi = $st['instansi']  ?? 'DPMD Batanghari';
$logoPath = $st['logo_path'] ?? 'assets/img/logo-batanghari.png';

// kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user'])) {
  header("Location: /arsip-surat/pages/dashboard.php");
  exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $error = "Username dan password wajib diisi.";
  } else {
    $st = $pdo->prepare("SELECT id, username, password, nama, role FROM users WHERE username = ? LIMIT 1");
    $st->execute([$username]);
    $u = $st->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($password, $u['password'])) {
      $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'username' => $u['username'],
        'nama' => $u['nama'],
        'role' => $u['role'],
      ];
      header("Location: /arsip-surat/pages/dashboard.php");
      exit;
    } else {
      $error = "Username atau password salah.";
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - <?= htmlspecialchars($appName) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- kalau kamu sudah punya style global Batanghari, pakai ini -->
  <link rel="stylesheet" href="/arsip-surat/assets/css/style.css?v=4">

  <style>
    /* fallback kalau style.css belum memuat variabel */
    :root{
      --bh-green:#0F6D4C;
      --bh-green-2:#0B5A3E;
      --bh-gold:#D6A537;
      --bh-ink:#0F172A;
      --bh-muted:#64748B;
      --bh-bg:#F5F7FB;
      --bh-card:#FFFFFF;
      --bh-line:#E6EAF2;
    }

    body{
      min-height:100vh;
      background:
        radial-gradient(900px 520px at 20% 10%, rgba(15,109,76,.14), transparent 60%),
        radial-gradient(900px 520px at 80% 20%, rgba(214,165,55,.12), transparent 55%),
        var(--bh-bg);
      color: var(--bh-ink);
    }

    .login-wrap{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 32px 16px;
    }

    .login-card{
      width:100%;
      max-width: 440px;
      background: var(--bh-card);
      border: 1px solid var(--bh-line);
      border-radius: 22px;
      box-shadow: 0 18px 45px rgba(15,23,42,.10);
      overflow:hidden;
    }

    .login-head{
      padding: 18px 20px 14px;
      border-bottom: 1px solid var(--bh-line);
      background: linear-gradient(90deg, rgba(15,109,76,.10), rgba(214,165,55,.10));
    }

    .login-brand{
      display:flex;
      gap:12px;
      align-items:center;
    }

    .login-logo{
      width:46px;height:46px;
      border-radius: 14px;
      background: rgba(255,255,255,.70);
      border:1px solid rgba(15,109,76,.18);
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
    }
    .login-logo img{width:38px;height:38px;object-fit:contain;}

    .login-title{
      font-weight: 900;
      letter-spacing:.2px;
      line-height:1.1;
      margin:0;
    }
    .login-subtitle{
      margin:2px 0 0;
      font-size:12px;
      color: var(--bh-muted);
    }

    .login-body{ padding: 18px 20px 20px; }

    .section-title{
      display:flex;
      align-items:center;
      gap:10px;
      margin: 6px 0 14px;
      font-weight:900;
    }
    .dot{
      width:10px;height:10px;
      border-radius:999px;
      background: var(--bh-gold);
    }

    .form-control{
      border-radius: 12px;
      border-color: var(--bh-line);
      padding: 10px 12px;
    }
    .form-control:focus{
      box-shadow: 0 0 0 .2rem rgba(15,109,76,.15);
      border-color: rgba(15,109,76,.35);
    }

    .input-group-text{
      border-radius: 12px;
      border-color: var(--bh-line);
      background:#fff;
    }

    .btn-login{
      width:100%;
      height:46px;
      border-radius: 14px;
      font-weight: 800;
      background: var(--bh-green);
      border-color: var(--bh-green);
    }
    .btn-login:hover{
      background: var(--bh-green-2);
      border-color: var(--bh-green-2);
    }

    .hint{
      margin-top:10px;
      font-size:12px;
      color: var(--bh-muted);
    }

    .login-foot{
      padding: 14px 20px;
      border-top: 1px solid var(--bh-line);
      background:#FBFCFE;
      font-size:12px;
      color: var(--bh-muted);
      text-align:center;
    }
  </style>
</head>

<body>
  <div class="login-wrap">
    <div class="login-card">

      <div class="login-head">
        <div class="login-brand">
          <div class="login-logo">
            <img src="/arsip-surat/<?= htmlspecialchars($logoPath) ?>" alt="Logo"
                 onerror="this.style.display='none'">
          </div>
          <div>
            <p class="login-title"><?= htmlspecialchars($appName) ?></p>
            <p class="login-subtitle"><?= htmlspecialchars($instansi) ?></p>
          </div>
        </div>
      </div>

      <div class="login-body">
        <div class="section-title">
          <span class="dot"></span>
          <span>Login Sistem</span>
        </div>

        <?php if ($error): ?>
          <div class="alert alert-danger py-2 mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ✅ action dikosongkan: submit ke login.php ini sendiri (anti Not Found) -->
        <form method="POST" action="" class="vstack gap-3">
          <div>
            <label class="form-label fw-semibold mb-1">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input class="form-control" name="username" placeholder="Masukkan username"
                     autocomplete="username" required autofocus>
            </div>
          </div>

          <div>
            <label class="form-label fw-semibold mb-1">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input class="form-control" type="password" name="password" placeholder="Masukkan password"
                     autocomplete="current-password" required>
            </div>
          </div>

          <button class="btn btn-dark btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
          </button>

          <div class="hint">
            <i class="bi bi-info-circle me-1"></i>
            Jika lupa password atau akun bermasalah, hubungi Admin DPMD Batanghari.
          </div>
        </form>
      </div>

      <div class="login-foot">
        © <?= date('Y') ?> <?= htmlspecialchars($instansi) ?>. MHS-Magang
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>