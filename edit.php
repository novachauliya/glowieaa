<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/validasi.php';

wajibAdmin();

// ambil dan validasi parameter ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    http_response_code(400);
    exit('ID produk tidak valid.');
}

// ambil data produk yang mau diedit
$stmt = $db->prepare('SELECT * FROM produk WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($produk === null) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

$error = [];

// isi awal form diambil dari data produk di database
$nilai = [
    'nama_produk'  => $produk['nama_produk'],
    'kategori'     => $produk['kategori'],
    'sub_kategori' => $produk['sub_kategori'],
    'harga'        => (string)$produk['harga'],
    'stok'         => (string)$produk['stok'],
    'deskripsi'    => $produk['deskripsi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();

    // kalau form disubmit, isi form diganti dengan kiriman user
    $nilai['nama_produk']  = postTeks('nama_produk');
    $nilai['kategori']     = postTeks('kategori');
    $nilai['sub_kategori'] = postTeks('sub_kategori');
    $nilai['harga']        = postTeks('harga');
    $nilai['stok']         = postTeks('stok');
    $nilai['deskripsi']    = postTeks('deskripsi');

    $error = validasiProduk(
        $nilai['nama_produk'], $nilai['kategori'], $nilai['sub_kategori'],
        $nilai['harga'], $nilai['deskripsi'], $nilai['stok']
    );

    $ada_upload = isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE;
    if ($ada_upload) {
        $pesan_gambar = cekGambarUpload($_FILES['gambar']);
        if ($pesan_gambar !== '') {
            $error[] = $pesan_gambar;
        }
    }

    // default: pakai gambar lama. kalau ada upload baru yang valid, pakai gambar baru
    $gambar_baru = $produk['gambar'];
    if (empty($error) && $ada_upload) {
        $hasil_simpan = simpanGambarUpload($_FILES['gambar']);
        if ($hasil_simpan === false) {
            $error[] = 'Gagal mengunggah file gambar ke server.';
        } else {
            $gambar_baru = $hasil_simpan;
        }
    }

    // semua valid -> update baris produk pakai prepared statement
    if (empty($error)) {
        $harga = (int)$nilai['harga'];
        $stok  = (int)$nilai['stok'];
        try {
            $stmt = $db->prepare('UPDATE produk SET nama_produk = ?, kategori = ?, sub_kategori = ?, harga = ?, deskripsi = ?, stok = ?, gambar = ? WHERE id = ?');
            $stmt->bind_param('sssisisi', $nilai['nama_produk'], $nilai['kategori'], $nilai['sub_kategori'], $harga, $nilai['deskripsi'], $stok, $gambar_baru, $id);
            $stmt->execute();
            $stmt->close();

            // gambar lama yang sudah tidak dipakai dibersihkan dari folder image/
            if ($gambar_baru !== $produk['gambar']) {
                hapusGambarUpload($db, $produk['gambar'], $id);
            }

            setFlash('sukses', 'Produk "' . $nilai['nama_produk'] . '" berhasil diperbarui.');
            header('Location: detail.php?id=' . $id);
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log('[Edit Produk Error] ' . $ex->getMessage());
            $error[] = 'Gagal memperbarui produk di sistem.';
            // update gagal, jadi gambar baru yang sudah terlanjur diupload dibuang lagi
            if ($gambar_baru !== $produk['gambar']) {
                hapusGambarUpload($db, $gambar_baru, $id);
            }
        }
    }
}

$gambar_sekarang = urlGambar($produk['gambar']);
$teks_tombol     = 'Simpan perubahan';
$judul_halaman   = 'Edit ' . $produk['nama_produk'];
// siapkan notifikasi (flash) dan huruf inisial untuk avatar di navigasi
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
    <main class="wadah form-halaman">
        <a href="detail.php?id=<?= (int)$id ?>" class="kembali">Kembali ke detail produk</a>
        <h1 class="judul-form">Edit produk</h1>
<?php
$kelas_pratinjau = (($nilai['kategori'] ?? '') === 'Makeup') ? 'warna-makeup' : 'warna-skincare';
?>
<?php if (!empty($error)): ?>
    <div class="pesan pesan-galat" role="alert">
        <strong>Periksa lagi isian berikut:</strong>
        <ul>
            <?php foreach ($error as $pesan): ?>
                <li><?= e($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-grid">
    <?= inputCsrf() ?>

    <!-- kolom kiri: gambar produk dengan pratinjau langsung -->
    <div class="kolom-gambar">
        <div class="pratinjau <?= $kelas_pratinjau ?>" id="pratinjau">
            <img id="pratinjau-img" src="<?= e($gambar_sekarang ?? '') ?>" alt="Pratinjau gambar produk"<?= $gambar_sekarang ? '' : ' hidden' ?>>
            <span class="tanpa-gambar" id="pratinjau-kosong"<?= $gambar_sekarang ? ' hidden' : '' ?>>Belum ada gambar</span>
        </div>
        <div class="field">
            <label for="gambar">Gambar produk</label>
            <input type="file" id="gambar" name="gambar" class="kontrol kontrol-file" accept=".jpg,.jpeg,.png,.webp">
            <span class="bantuan">
                <?= $gambar_sekarang ? 'Kosongkan jika tidak ingin mengganti gambar. ' : '' ?>JPG, PNG, atau WEBP, maksimal 2 MB.
            </span>
        </div>
    </div>

    <!-- kolom kanan: data produk -->
    <div class="kolom-isian">
        <div class="field">
            <label for="nama_produk">Nama produk</label>
            <input type="text" id="nama_produk" name="nama_produk" class="kontrol" maxlength="150" required
                   value="<?= e($nilai['nama_produk'] ?? '') ?>">
        </div>

        <div class="dua-kolom">
            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="kontrol" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach (DAFTAR_KATEGORI as $kat): ?>
                        <option value="<?= e($kat) ?>"<?= (($nilai['kategori'] ?? '') === $kat) ? ' selected' : '' ?>><?= e($kat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="sub_kategori">Jenis produk</label>
                <select id="sub_kategori" name="sub_kategori" class="kontrol" required>
                    <option value="">Pilih jenis produk</option>
                    <?php foreach (DAFTAR_SUB_PER_KATEGORI as $kat => $daftar_sub): ?>
                        <?php foreach ($daftar_sub as $sub): ?>
                            <option value="<?= e($sub) ?>" data-kat="<?= e($kat) ?>"<?= (($nilai['sub_kategori'] ?? '') === $sub) ? ' selected' : '' ?>><?= e($sub) ?></option>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="dua-kolom">
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" class="kontrol" min="1000" max="10000000" step="1" required
                       value="<?= e($nilai['harga'] ?? '') ?>">
                <span class="bantuan">Minimal Rp 1.000.</span>
            </div>
            <div class="field">
                <label for="stok">Jumlah stok</label>
                <input type="number" id="stok" name="stok" class="kontrol" min="0" max="9999" step="1" required
                       value="<?= e($nilai['stok'] ?? '10') ?>">
            </div>
        </div>

        <div class="field">
            <label for="deskripsi">Deskripsi produk</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" class="kontrol" required><?= e($nilai['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="form-aksi">
            <button type="submit" class="tombol tombol-utama"><?= e($teks_tombol) ?></button>
            <a href="daftar.php" class="tombol tombol-garis">Batal</a>
        </div>
    </div>
</form>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>