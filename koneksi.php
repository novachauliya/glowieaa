<?php
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'db_glowieaa3';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    error_log('Koneksi DB gagal: ' . $ex->getMessage());
    http_response_code(500);
    exit('Layanan toko Glowieaa sedang tidak tersedia. Coba lagi nanti.');
}

// bikin whitelist kategori utama produk
if (!defined('DAFTAR_KATEGORI')) {
    define('DAFTAR_KATEGORI', ['Skincare', 'Makeup']);
}

// whitelist sub-kategori, dikelompokkan per kategori
// dipakai buat validasi form dan buat filter dropdown sub-kategori di sisi JavaScript
if (!defined('DAFTAR_SUB_PER_KATEGORI')) {
    define('DAFTAR_SUB_PER_KATEGORI', [
        'Skincare' => ['Face Wash', 'Toner', 'Serum', 'Moisturizer', 'Sunscreen', 'Micellar Water'],
        'Makeup'   => ['Maskara', 'Setting Spray', 'Compact Powder', 'Loose Powder', 'Cushion', 'Blush', 'Lip Product'],
    ]);
}

// gabungan semua sub-kategori jadi satu daftar datar
if (!defined('DAFTAR_SUB_KATEGORI')) {
    $semua_sub = [];
    foreach (DAFTAR_SUB_PER_KATEGORI as $daftar_sub) {
        foreach ($daftar_sub as $nama_sub) {
            $semua_sub[] = $nama_sub;
        }
    }
    define('DAFTAR_SUB_KATEGORI', $semua_sub);
}
