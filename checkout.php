<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/pesanan_fungsi.php';

// hanya pembeli yang boleh checkout
wajibAnggota();

// checkout hanya boleh lewat form POST dari halaman keranjang
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: keranjang.php');
    exit;
}

cekCsrf();

$keranjang = $_SESSION['keranjang'] ?? [];
if (empty($keranjang)) {
    setFlash('galat', 'Keranjang masih kosong.');
    header('Location: keranjang.php');
    exit;
}

// metode pembayaran harus salah satu dari daftar yang diizinkan
$metode = $_POST['metode_bayar'] ?? '';
if (!is_string($metode) || !isset(LABEL_METODE[$metode])) {
    setFlash('galat', 'Pilih metode pembayaran dulu.');
    header('Location: keranjang.php');
    exit;
}

// alamat pengiriman: nama penerima, no. HP, dan alamat lengkap
$nama_penerima = trim((string)($_POST['nama_penerima'] ?? ''));
$no_hp         = preg_replace('/[\s-]+/', '', (string)($_POST['no_hp'] ?? ''));
$alamat        = trim((string)($_POST['alamat'] ?? ''));

$galat_alamat = [];
if (mb_strlen($nama_penerima) < 3 || mb_strlen($nama_penerima) > 100) {
    $galat_alamat[] = 'Nama penerima harus 3 sampai 100 karakter';
}
if (!preg_match('/^\+?[0-9]{9,15}$/', $no_hp)) {
    $galat_alamat[] = 'No. HP harus berupa angka 9 sampai 15 digit';
}
if (mb_strlen($alamat) < 10 || mb_strlen($alamat) > 300) {
    $galat_alamat[] = 'alamat harus 10 sampai 300 karakter';
}
if (!empty($galat_alamat)) {
    $_SESSION['isi_alamat'] = ['nama_penerima' => $nama_penerima, 'no_hp' => $no_hp, 'alamat' => $alamat];
    setFlash('galat', implode(', ', $galat_alamat) . '.');
    header('Location: keranjang.php');
    exit;
}

$pengguna_id = (int)$_SESSION['id'];

// semua langkah di bawah dibungkus transaksi: kalau satu gagal, semuanya dibatalkan
$db->begin_transaction();
try {
    $baris   = [];   
    $masalah = [];   
    $hilang  = [];   
    $total   = 0;

    // harga dan stok dibaca ulang dari database (bukan dari sesi) dan barisnya dikunci
    // supaya tidak ada pembeli lain yang bisa mengambil stok yang sama di saat bersamaan
    $stmt = $db->prepare('SELECT id, nama_produk, harga, stok FROM produk WHERE id = ? FOR UPDATE');
    foreach ($keranjang as $id_produk => $jumlah) {
        $id_produk = (int)$id_produk;
        $jumlah    = (int)$jumlah;

        $stmt->bind_param('i', $id_produk);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();

        if ($p === null) {
            $hilang[]  = $id_produk;
            $masalah[] = 'ada produk yang sudah tidak tersedia';
        } elseif ((int)$p['stok'] < $jumlah) {
            $masalah[] = $p['nama_produk'] . ' (stok tersisa ' . (int)$p['stok'] . ')';
        } else {
            $subtotal = (int)$p['harga'] * $jumlah;
            $total   += $subtotal;
            $baris[]  = [
                'id'       => (int)$p['id'],
                'nama'     => $p['nama_produk'],
                'harga'    => (int)$p['harga'],
                'jumlah'   => $jumlah,
                'subtotal' => $subtotal,
            ];
        }
    }
    $stmt->close();

    // kalau ada masalah, batalkan semuanya dan kembali ke keranjang
    if (!empty($masalah)) {
        $db->rollback();
        foreach ($hilang as $id_hilang) {
            unset($_SESSION['keranjang'][$id_hilang]);
        }
        setFlash('galat', 'Checkout dibatalkan karena stok tidak cukup: ' . implode(', ', $masalah) . '.');
        header('Location: keranjang.php');
        exit;
    }

    // simpan pesanan baru
    $stmt = $db->prepare('INSERT INTO pesanan (pengguna_id, total, metode_bayar, nama_penerima, no_hp, alamat) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iissss', $pengguna_id, $total, $metode, $nama_penerima, $no_hp, $alamat);
    $stmt->execute();
    $id_pesanan = (int)$db->insert_id;
    $stmt->close();

    // simpan tiap barang ke detail_pesanan dan kurangi stok produknya
    $stmt_detail = $db->prepare('INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt_stok   = $db->prepare('UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?');

    foreach ($baris as $b) {
        $stmt_detail->bind_param('iisiii', $id_pesanan, $b['id'], $b['nama'], $b['harga'], $b['jumlah'], $b['subtotal']);
        $stmt_detail->execute();

        $stmt_stok->bind_param('iii', $b['jumlah'], $b['id'], $b['jumlah']);
        $stmt_stok->execute();
        // pengaman terakhir: kalau stok gagal dikurangi, seluruh transaksi dibatalkan
        if ($stmt_stok->affected_rows !== 1) {
            throw new RuntimeException('Stok tidak cukup saat checkout.');
        }
    }
    $stmt_detail->close();
    $stmt_stok->close();

    $db->commit();

    // checkout berhasil: kosongkan keranjang dan arahkan ke daftar pesanan
    $_SESSION['keranjang'] = [];
    setFlash('sukses', 'Pembayaran via ' . LABEL_METODE[$metode] . ' berhasil. Pesananmu sedang diproses.');
    header('Location: pesanan.php');
    exit;

} catch (Throwable $ex) {
    $db->rollback();
    error_log('[Checkout Error] ' . $ex->getMessage());
    setFlash('galat', 'Checkout gagal. Coba lagi beberapa saat.');
    header('Location: keranjang.php');
    exit;
}