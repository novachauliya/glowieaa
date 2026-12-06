<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/pesanan_fungsi.php';

wajibAnggota();

// pembeli boleh membatalkan pesanannya selama masih "diproses", dan mengonfirmasi "diterima" saat sudah "dikirim"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    $aksi = $_POST['aksi'] ?? '';

    if ($id === false || $id === null || !in_array($aksi, ['batal', 'terima'], true)) {
        setFlash('galat', 'Permintaan tidak valid.');
    } elseif ($aksi === 'terima') {
        $pesan_error = terimaPesanan($db, $id, (int)$_SESSION['id']);
        setFlash($pesan_error === '' ? 'sukses' : 'galat', $pesan_error === '' ? 'Terima kasih! Pesananmu ditandai selesai.' : $pesan_error);
    } else {
        $pesan_error = batalkanPesanan($db, $id, (int)$_SESSION['id']);
        if ($pesan_error === '') {
            setFlash('sukses', 'Pesanan dibatalkan dan stok dikembalikan.');
        } else {
            setFlash('galat', $pesan_error);
        }
    }
    header('Location: pesanan.php');
    exit;
}

// ambil semua pesanan milik user yang login, yang terbaru di atas
$stmt = $db->prepare('SELECT id, total, metode_bayar, nama_penerima, no_hp, alamat, estimasi_tiba, diterima_pada, status, created_at FROM pesanan WHERE pengguna_id = ? ORDER BY id DESC');
$pengguna_id = (int)$_SESSION['id'];
$stmt->bind_param('i', $pengguna_id);
$stmt->execute();
$daftar_pesanan = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// tempelkan isi barang ke tiap pesanan
foreach ($daftar_pesanan as $i => $pesanan) {
    $daftar_pesanan[$i]['item'] = ambilItemPesanan($db, (int)$pesanan['id']);
}

$judul_halaman = 'Pesanan saya';
require_once __DIR__ . '/layout.php';
kepalaHalaman($judul_halaman);
?>
    <main class="wadah pesanan-halaman">
        <a href="daftar.php" class="kembali">Kembali ke katalog</a>

        <div class="halaman-kepala">
            <h1 class="judul-form">Pesanan saya</h1>
            <p class="lead"><?= count($daftar_pesanan) ?> pesanan tercatat di akunmu</p>
        </div>

        <?php if (empty($daftar_pesanan)): ?>
            <div class="kosong">
                <h2>Belum ada pesanan</h2>
                <p>Pesanan yang kamu checkout akan muncul di sini.</p>
                <a href="daftar.php" class="tombol tombol-utama kosong-aksi">Mulai belanja</a>
            </div>
        <?php else: ?>
            <div class="pesanan-daftar">
                <?php foreach ($daftar_pesanan as $ps) { tampilkanKartuPesanan($ps); } ?>
            </div>
        <?php endif; ?>
    </main>
<?php kakiHalaman(); ?>