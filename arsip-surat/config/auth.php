<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login() {
  if (!isset($_SESSION['user'])) {
    header("Location: /arsip-surat/login.php");
    exit;
  }
}

function is_admin(): bool {
  return (($_SESSION['user']['role'] ?? '') === 'admin');
}

function require_admin() {
  require_login();
  if (!is_admin()) {
    die("Akses ditolak. Hanya admin yang boleh melakukan aksi ini.");
  }
}
