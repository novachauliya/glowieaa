<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// mencegah browser nyimpen cache halaman privat setelah user logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// fungsi helper buat escape string untuk mencegah celah keamanan XSS
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// fungsi buat ngecek apakah user udah login atau belum
function wajibLogin() {
    if (!isset($_SESSION['id'])) {
        header('Location: login.php');
        exit;
    }
}

// true kalau user yang login perannya admin
function adalahAdmin() {
    return isset($_SESSION['peran']) && $_SESSION['peran'] === 'admin';
}

// fungsi proteksi khusus halaman admin (harus login dan perannya admin)
function wajibAdmin() {
    wajibLogin();
    if (!adalahAdmin()) {
        http_response_code(403);
        exit('Akses Ditolak: Halaman ini khusus Admin Glowieaa.');
    }
}

// true kalau user yang login perannya anggota (pembeli)
function adalahAnggota() {
    return isset($_SESSION['peran']) && $_SESSION['peran'] === 'anggota';
}

// proteksi halaman khusus pembeli (keranjang, checkout, pesanan saya)
function wajibAnggota() {
    wajibLogin();
    if (!adalahAnggota()) {
        http_response_code(403);
        exit('Akses Ditolak: Halaman ini khusus akun anggota (pembeli).');
    }
}

// keranjang disimpan di sesi dengan bentuk [id_produk => jumlah]. fungsi ini menghitung total jumlah barang untuk lencana di navigasi
function jumlahItemKeranjang() {
    $total = 0;
    foreach (($_SESSION['keranjang'] ?? []) as $jumlah) {
        $total += (int)$jumlah;
    }
    return $total;
}

function rupiah($angka) {
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

function setFlash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambilFlash() {
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// token CSRF - dipakai di semua form yang mengubah data (tambah, edit, hapus)
function tokenCsrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function inputCsrf() {
    return '<input type="hidden" name="csrf" value="' . e(tokenCsrf()) . '">';
}

function cekCsrf() {
    $kiriman = $_POST['csrf'] ?? '';
    if (!is_string($kiriman) || !hash_equals($_SESSION['csrf'] ?? '', $kiriman)) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function urlGambar($nama) {
    $nama = basename((string)$nama);
    if ($nama === '' || !is_file(__DIR__ . '/image/' . $nama)) {
        return null;
    }
    return 'image/' . rawurlencode($nama);
}

function hapusGambarUpload($db, $nama, $kecuali_id) {
    $nama = basename((string)$nama);
    if (strpos($nama, 'produk_') !== 0) {
        return;
    }
    $stmt = $db->prepare('SELECT COUNT(*) AS jml FROM produk WHERE gambar = ? AND id <> ?');
    $stmt->bind_param('si', $nama, $kecuali_id);
    $stmt->execute();
    $jumlah = (int)$stmt->get_result()->fetch_assoc()['jml'];
    $stmt->close();

    $path = __DIR__ . '/image/' . $nama;
    if ($jumlah === 0 && is_file($path)) {
        unlink($path);
    }
}

// ubah format tanggal database jadi bahasa Indonesia, misal: 12 November 2026
function tanggalIndo($waktu) {
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime((string)$waktu);
    if ($t === false) {
        return (string)$waktu;
    }
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

// tanggal dan jam bahasa Indonesia, misal: 12 November 2026, 14:30
function tanggalJamIndo($waktu) {
    $t = strtotime((string)$waktu);
    if ($t === false) {
        return (string)$waktu;
    }
    return tanggalIndo($waktu) . ', ' . date('H:i', $t);
}
