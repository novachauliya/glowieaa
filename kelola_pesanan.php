<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/pesanan_fungsi.php';

wajibAdmin();

$status_valid = ['semua', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $aksi = $_POST['aksi'] ?? '';
    $id   = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    // filter yang sedang dibuka dipertahankan setelah aksi
    $filter_kembali = $_POST['status'] ?? 'semua';
    if (!in_array($filter_kembali, $status_valid, true)) {
        $filter_kembali = 'semua';
    }

    if ($id === false || $id === null) {
        setFlash('galat', 'ID pesanan tidak valid.');
    } elseif ($aksi === 'kirim') {
        $pesan_error = kirimPesanan($db, $id);
        if ($pesan_error === '') {
            setFlash('sukses', 'Pesanan #' . $id . ' ditandai dikirim. Menunggu konfirmasi pembeli.');
        } else {
            setFlash('galat', $pesan_error);
        }
    } elseif ($aksi === 'selesai') {
        $pesan_error = selesaikanPesanan($db, $id);
        if ($pesan_error === '') {
            setFlash('sukses', 'Pesanan #' . $id . ' ditandai selesai.');
        } else {
            setFlash('galat', $pesan_error);
        }
    } elseif ($aksi === 'batal') {
        $pesan_error = batalkanPesanan($db, $id, null);
        if ($pesan_error === '') {
            setFlash('sukses', 'Pesanan #' . $id . ' dibatalkan dan stok dikembalikan.');
        } else {
            setFlash('galat', $pesan_error);
        }
    } else {
        setFlash('galat', 'Aksi tidak dikenal.');
    }

    header('Location: kelola_pesanan.php' . ($filter_kembali === 'semua' ? '' : '?status=' . $filter_kembali));
    exit;
}

// ringkasan jumlah pesanan per status
$statistik = ['diproses' => 0, 'dikirim' => 0, 'selesai' => 0, 'dibatalkan' => 0];
$pendapatan = 0;
$hasil_stat = $db->query('SELECT status, COUNT(*) AS jml, SUM(total) AS jumlah_total FROM pesanan GROUP BY status');
foreach ($hasil_stat->fetch_all(MYSQLI_ASSOC) as $baris_stat) {
    $statistik[$baris_stat['status']] = (int)$baris_stat['jml'];
    if ($baris_stat['status'] === 'selesai') {
        $pendapatan = (int)$baris_stat['jumlah_total'];
    }
}

// daftar pesanan sesuai filter 
$filter = $_GET['status'] ?? 'semua';
if (!in_array($filter, $status_valid, true)) {
    $filter = 'semua';
}

$sql_dasar = 'SELECT pesanan.*, pengguna.nama AS nama_pemesan, pengguna.username
              FROM pesanan JOIN pengguna ON pesanan.pengguna_id = pengguna.id';
if ($filter === 'semua') {
    $daftar_pesanan = $db->query($sql_dasar . ' ORDER BY pesanan.id DESC')->fetch_all(MYSQLI_ASSOC);
} else {
    $stmt = $db->prepare($sql_dasar . ' WHERE pesanan.status = ? ORDER BY pesanan.id DESC');
    $stmt->bind_param('s', $filter);
    $stmt->execute();
    $daftar_pesanan = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

foreach ($daftar_pesanan as $i => $pesanan) {
    $daftar_pesanan[$i]['item'] = ambilItemPesanan($db, (int)$pesanan['id']);
}

$judul_halaman = 'Kelola pesanan';
$total_semua   = array_sum($statistik);
require_once __DIR__ . '/layout.php';
kepalaHalaman($judul_halaman);
?>
    <main class="wadah pesanan-halaman">
        <a href="daftar.php" class="kembali">Kembali ke katalog</a>

        <div class="halaman-kepala">
            <h1 class="judul-form">Kelola pesanan</h1>
            <p class="lead">Pantau pesanan masuk, kirim, atau batalkan. Pesanan biasanya diselesaikan pembeli; admin bisa menyelesaikan jika pembeli lupa.</p>
        </div>

        <dl class="stat-baris">
            <div class="stat stat-diproses"><dt>Diproses</dt><dd><?= $statistik['diproses'] ?></dd></div>
            <div class="stat stat-dikirim"><dt>Dikirim</dt><dd><?= $statistik['dikirim'] ?></dd></div>
            <div class="stat stat-selesai"><dt>Selesai</dt><dd><?= $statistik['selesai'] ?></dd></div>
            <div class="stat stat-dibatalkan"><dt>Dibatalkan</dt><dd><?= $statistik['dibatalkan'] ?></dd></div>
            <div class="stat stat-pendapatan"><dt>Pendapatan (pesanan selesai)</dt><dd><?= rupiah($pendapatan) ?></dd></div>
        </dl>

        <nav class="chips chips-filter" aria-label="Filter status pesanan">
            <?php foreach ($status_valid as $sv): ?>
                <a class="chip" href="kelola_pesanan.php<?= $sv === 'semua' ? '' : '?status=' . $sv ?>"
                   <?= ($filter === $sv) ? 'aria-current="page"' : '' ?>>
                    <?= $sv === 'semua' ? 'Semua' : e(LABEL_STATUS[$sv]) ?>
                    <span class="chip-jml"><?= $sv === 'semua' ? $total_semua : $statistik[$sv] ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (empty($daftar_pesanan)): ?>
            <div class="kosong">
                <h2>Tidak ada pesanan</h2>
                <p>Belum ada pesanan dengan status ini.</p>
            </div>
        <?php else: ?>
            <div class="pesanan-daftar">
                <?php foreach ($daftar_pesanan as $ps) { tampilkanKartuPesanan($ps, true, $filter); } ?>
            </div>
        <?php endif; ?>
    </main>
<?php kakiHalaman(); ?>