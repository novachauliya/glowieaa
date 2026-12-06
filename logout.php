<?php
require_once __DIR__ . '/sesi.php';

// hapus semua variabel sesi dan hancurkan sesi yang sedang aktif
session_unset();
session_destroy();

// cookie sesi di browser juga dihapus
setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/']);

// mengalihkan halaman kembali ke form login
header('Location: login.php');
exit;
