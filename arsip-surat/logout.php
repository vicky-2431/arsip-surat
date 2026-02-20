<?php
// logout.php
session_start();

// hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// balik ke login
header("Location: /arsip-surat/login.php");
exit;
