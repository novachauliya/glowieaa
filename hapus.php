<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';

wajibAdmin();

// penghapusan hanya boleh lewat form POST (bukan lewat link biasa), supaya tidak kehapus tidak sengaja
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: daftar.php');
    exit;
}

cekCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    setFlash('galat', 'ID produk tidak valid.');
    header('Location: daftar.php');
    exit;
}

// ambil nama dan gambar dulu, buat pesan konfirmasi dan pembersihan file
$stmt = $db->prepare('SELECT nama_produk, gambar FROM produk WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($produk === null) {
    setFlash('galat', 'Produk tidak ditemukan. Mungkin sudah dihapus.');
    header('Location: daftar.php');
    exit;
}

try {
    $stmt = $db->prepare('DELETE FROM produk WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    // bersihkan file gambar kalau itu hasil upload dari form
    hapusGambarUpload($db, $produk['gambar'], $id);

    // kalau produk yang dihapus adalah "terakhir dilihat", cookie-nya ikut dihapus
    if ((int)($_COOKIE['glow_terakhir'] ?? 0) === $id) {
        setcookie('glow_terakhir', '', ['expires' => time() - 3600, 'path' => '/']);
    }

    setFlash('sukses', 'Produk "' . $produk['nama_produk'] . '" berhasil dihapus.');
} catch (mysqli_sql_exception $ex) {
    error_log('[Hapus Produk Error] ' . $ex->getMessage());
    setFlash('galat', 'Produk gagal dihapus. Coba lagi beberapa saat.');
}

header('Location: daftar.php');
exit;
