<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/pesanan_fungsi.php';

// isian alamat dari checkout yang gagal validasi dipakai lagi supaya tidak perlu mengetik ulang
$isi_alamat = $_SESSION['isi_alamat'] ?? null;
unset($_SESSION['isi_alamat']);

wajibAnggota();

// isi keranjang disimpan di sesi: [id_produk => jumlah]
if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// proses aksi dari form (tambah, ubah, hapus, kosongkan) 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();

    $aksi   = $_POST['aksi'] ?? '';
    $id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
    if ($jumlah === false || $jumlah === null) {
        $jumlah = 1;
    }
    $tujuan = 'keranjang.php';

    if ($aksi === 'kosongkan') {
        $_SESSION['keranjang'] = [];
        setFlash('sukses', 'Keranjang dikosongkan.');

    } elseif ($id === false || $id === null || $id <= 0) {
        setFlash('galat', 'Produk tidak valid.');

    } elseif ($aksi === 'hapus') {
        unset($_SESSION['keranjang'][$id]);
        setFlash('sukses', 'Produk dihapus dari keranjang.');

    } elseif ($aksi === 'tambah' || $aksi === 'ubah') {
        // cek produk dan stok terbaru dari database
        $stmt = $db->prepare('SELECT nama_produk, stok FROM produk WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $produk = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($produk === null) {
            unset($_SESSION['keranjang'][$id]);
            setFlash('galat', 'Produk tidak ditemukan. Mungkin sudah dihapus.');
        } elseif ((int)$produk['stok'] <= 0) {
            unset($_SESSION['keranjang'][$id]);
            setFlash('galat', '"' . $produk['nama_produk'] . '" sedang habis.');
        } else {
            $stok     = (int)$produk['stok'];
            $sekarang = (int)($_SESSION['keranjang'][$id] ?? 0);
            $baru = ($aksi === 'tambah') ? $sekarang + max(1, $jumlah) : $jumlah;

            if ($baru <= 0) {
                unset($_SESSION['keranjang'][$id]);
                setFlash('sukses', 'Produk dihapus dari keranjang.');
            } else {
                $disesuaikan = false;
                if ($baru > $stok) {
                    $baru = $stok;
                    $disesuaikan = true;
                }
                $_SESSION['keranjang'][$id] = $baru;

                if ($aksi === 'tambah') {
                    $pesan = '"' . $produk['nama_produk'] . '" ditambahkan ke keranjang.';
                } else {
                    $pesan = 'Jumlah diperbarui.';
                }
                if ($disesuaikan) {
                    $pesan .= ' Jumlah disesuaikan dengan stok yang tersedia (' . $stok . ').';
                }
                setFlash('sukses', $pesan);
            }
        }

        // setelah menambah, user dikembalikan ke halaman asalnya
        if ($aksi === 'tambah') {
            $asal = $_POST['kembali'] ?? '';
            if ($asal === 'detail') {
                $tujuan = 'detail.php?id=' . $id;
            } else {
                $tujuan = 'daftar.php#produk-' . $id;
            }
        }
    } else {
        setFlash('galat', 'Aksi tidak dikenal.');
    }

    header('Location: ' . $tujuan);
    exit;
}

// ambil isi keranjang dari database untuk ditampilkan 
$item = [];
$total = 0;
$jumlah_barang = 0;
$ada_masalah = false;   // true kalau ada produk yang stoknya kurang dari jumlah di keranjang
$ada_dihapus = false;   // true kalau ada produk di keranjang yang sudah dihapus admin

foreach ($_SESSION['keranjang'] as $id_produk => $jumlah_item) {
    $id_produk = (int)$id_produk;
    $stmt = $db->prepare('SELECT id, nama_produk, kategori, harga, stok, gambar FROM produk WHERE id = ?');
    $stmt->bind_param('i', $id_produk);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($p === null) {
        unset($_SESSION['keranjang'][$id_produk]);
        $ada_dihapus = true;
        continue;
    }

    $p['jumlah']     = (int)$jumlah_item;
    $p['subtotal']   = (int)$p['harga'] * $p['jumlah'];
    $p['bermasalah'] = ($p['jumlah'] > (int)$p['stok']);
    if ($p['bermasalah']) {
        $ada_masalah = true;
    }
    $total         += $p['subtotal'];
    $jumlah_barang += $p['jumlah'];
    $item[] = $p;
}

$judul_halaman = 'Keranjang';
$flash = ambilFlash();
$inisial = mb_strtoupper(mb_substr($_SESSION['nama'] ?? '?', 0, 1));
$jml_keranjang = jumlahItemKeranjang();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman ?? 'Katalog') ?> - Glowieaa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="wadah topbar-isi">
            <a class="merek" href="daftar.php">glowieaa</a>
            <div class="topbar-kanan">
                <?php if (adalahAnggota()): ?>
                    <a href="pesanan.php" class="tautan-nav">Pesanan saya</a>
                    <a href="keranjang.php" class="tombol tombol-utama tombol-kecil">
                        Keranjang<?php if ($jml_keranjang > 0): ?> <span class="lencana-keranjang"><?= $jml_keranjang ?></span><?php endif; ?>
                    </a>
                <?php elseif (adalahAdmin()): ?>
                    <a href="kelola_pesanan.php" class="tautan-nav">Kelola pesanan</a>
                    <a href="tambah.php" class="tombol tombol-utama tombol-kecil">Tambah produk</a>
                <?php endif; ?>
                <span class="pengguna">
                    <span class="avatar" aria-hidden="true"><?= e($inisial) ?></span>
                    <span class="pengguna-teks">
                        <strong><?= e($_SESSION['nama']) ?></strong>
                        <small><?= e($_SESSION['peran']) ?></small>
                    </span>
                </span>
                <a href="logout.php" class="tombol tombol-garis tombol-kecil">Keluar</a>
            </div>
        </div>
    </header>

    <?php if ($flash !== null): ?>
        <div class="toast toast-<?= e($flash['tipe']) ?>" role="status" data-toast>
            <?= e($flash['pesan']) ?>
        </div>
    <?php endif; ?>
    <main class="wadah keranjang">
        <?php
        function kepalaKeranjang($ada_dihapus, $ada_masalah) { ?>
            <a href="daftar.php" class="kembali">Lanjut belanja</a>
            <h1 class="judul-form">Keranjang belanja</h1>
            <?php if ($ada_dihapus): ?>
                <div class="pesan pesan-galat" role="alert">Satu produk di keranjangmu sudah dihapus admin, jadi dikeluarkan dari keranjang.</div>
            <?php endif; ?>
            <?php if ($ada_masalah): ?>
                <div class="pesan pesan-galat" role="alert">Stok beberapa produk berkurang. Sesuaikan jumlahnya atau hapus produk yang habis sebelum checkout.</div>
            <?php endif; ?>
        <?php }
        if (empty($item)) { kepalaKeranjang($ada_dihapus, false); }
        ?>

        <?php if (empty($item)): ?>
            <div class="kosong">
                <h2>Keranjang masih kosong</h2>
                <p>Pilih produk di <a href="daftar.php">katalog</a>, lalu tambahkan ke keranjang.</p>
            </div>
        <?php else: ?>
            <div class="keranjang-grid">
                <div class="keranjang-kiri">
                    <?php kepalaKeranjang($ada_dihapus, $ada_masalah); ?>
                    <div class="keranjang-daftar">
                    <?php foreach ($item as $p): ?>
                        <?php
                            $gambar = urlGambar($p['gambar']);
                            $kelas_warna = ($p['kategori'] === 'Skincare') ? 'warna-skincare' : 'warna-makeup';
                            $stok_maks = max(1, (int)$p['stok']);
                        ?>
                        <div class="baris-keranjang<?= $p['bermasalah'] ? ' bermasalah' : '' ?>">
                            <a class="kartu-gambar <?= $kelas_warna ?>" href="detail.php?id=<?= (int)$p['id'] ?>" tabindex="-1" aria-hidden="true">
                                <?php if ($gambar !== null): ?>
                                    <img src="<?= e($gambar) ?>" alt="">
                                <?php else: ?>
                                    <span class="tanpa-gambar"><?= e(mb_strtoupper(mb_substr($p['nama_produk'], 0, 1))) ?></span>
                                <?php endif; ?>
                            </a>

                            <div class="baris-info">
                                <a class="baris-nama" href="detail.php?id=<?= (int)$p['id'] ?>"><?= e($p['nama_produk']) ?></a>
                                <p class="baris-harga"><?= rupiah($p['harga']) ?></p>
                                <?php if ($p['bermasalah']): ?>
                                    <p class="peringatan">
                                        <?= ((int)$p['stok'] <= 0) ? 'Stok habis, hapus dari keranjang.' : 'Stok tersisa ' . (int)$p['stok'] . '.' ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <form method="POST" class="jumlah-form">
                                <?= inputCsrf() ?>
                                <input type="hidden" name="aksi" value="ubah">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <label class="sr-only" for="jumlah-<?= (int)$p['id'] ?>">Jumlah <?= e($p['nama_produk']) ?></label>
                                <input type="number" id="jumlah-<?= (int)$p['id'] ?>" name="jumlah" class="kontrol kontrol-angka"
                                       min="0" max="<?= $stok_maks ?>" value="<?= (int)$p['jumlah'] ?>" required>
                                <button type="submit" class="tombol tombol-garis tombol-kecil">Ubah</button>
                            </form>

                            <p class="baris-subtotal"><?= rupiah($p['subtotal']) ?></p>

                            <form method="POST" class="baris-hapus">
                                <?= inputCsrf() ?>
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="aksi-teks aksi-hapus">Hapus</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>

                <aside class="ringkasan">
                    <h2>Checkout</h2>
                    <dl>
                        <div><dt>Jumlah barang</dt><dd><?= $jumlah_barang ?></dd></div>
                        <div class="ringkasan-total"><dt>Total</dt><dd><?= rupiah($total) ?></dd></div>
                    </dl>
                    <form method="POST" action="checkout.php" class="form-bayar">
                        <?= inputCsrf() ?>
                        <fieldset class="alamat">
                            <legend>Alamat pengiriman</legend>
                            <input type="text" name="nama_penerima" class="kontrol" placeholder="Nama penerima" required minlength="3" maxlength="100"
                                   value="<?= e($isi_alamat['nama_penerima'] ?? $_SESSION['nama']) ?>" autocomplete="name">
                            <input type="tel" name="no_hp" class="kontrol" placeholder="No. HP, misal 081234567890" required maxlength="20"
                                   value="<?= e($isi_alamat['no_hp'] ?? '') ?>" autocomplete="tel">
                            <textarea name="alamat" class="kontrol" rows="3" placeholder="Alamat lengkap (jalan, nomor, kecamatan, kota)" required minlength="10" maxlength="300"
                                      autocomplete="street-address"><?= e($isi_alamat['alamat'] ?? '') ?></textarea>
                        </fieldset>
                        <fieldset class="metode">
                            <legend>Metode pembayaran</legend>
                            <?php foreach (LABEL_METODE as $kode => $label): ?>
                                <label class="metode-opsi">
                                    <input type="radio" name="metode_bayar" value="<?= e($kode) ?>"<?= $kode === 'transfer' ? ' checked' : '' ?>>
                                    <span><?= e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>
                        <button type="submit" class="tombol tombol-utama tombol-penuh"<?= $ada_masalah ? ' disabled' : '' ?>>Bayar &amp; checkout</button>
                    </form>
                    <p class="ringkasan-catatan">Pesananmu akan diproses oleh admin setelah bayar & checkout.</p>
                    <form method="POST" data-konfirmasi="Kosongkan semua isi keranjang?">
                        <?= inputCsrf() ?>
                        <input type="hidden" name="aksi" value="kosongkan">
                        <button type="submit" class="tautan-tombol">Kosongkan keranjang</button>
                    </form>
                </aside>
            </div>
        <?php endif; ?>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>