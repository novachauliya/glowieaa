<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';

wajibLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    http_response_code(400);
    exit('ID produk tidak valid.');
}

// ambil detail data produk spesifik dari database menggunakan prepared statement
$stmt = $db->prepare('SELECT produk.*, pengguna.nama AS nama_penginput 
                       FROM produk 
                       JOIN pengguna ON produk.pengguna_id = pengguna.id 
                       WHERE produk.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

// validasi jika data produk tidak ditemukan di database
if ($produk === null) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

setcookie('glow_terakhir', (string)$produk['id'], [
    'expires'  => time() + 7 * 24 * 60 * 60,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$habis       = ((int)$produk['stok'] <= 0);
$gambar      = urlGambar($produk['gambar']);
$kelas_warna = ($produk['kategori'] === 'Skincare') ? 'warna-skincare' : 'warna-makeup';

$judul_halaman = $produk['nama_produk'];
require_once __DIR__ . '/layout.php';
kepalaHalaman($judul_halaman);
?>
    <main class="wadah detail">
        <!-- tombol navigasi kembali ke halaman katalog utama -->
        <a href="daftar.php" class="kembali">Kembali ke katalog</a>

        <div class="detail-grid">
            <!-- kotak tampilan gambar produk -->
            <div class="detail-gambar <?= $kelas_warna ?>">
                <?php if ($gambar !== null): ?>
                    <img src="<?= e($gambar) ?>" alt="<?= e($produk['nama_produk']) ?>">
                <?php else: ?>
                    <span class="tanpa-gambar"><?= e(mb_strtoupper(mb_substr($produk['nama_produk'], 0, 1))) ?></span>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <p class="jalur"><?= e($produk['kategori']) ?> / <?= e($produk['sub_kategori']) ?></p>
                <h1><?= e($produk['nama_produk']) ?></h1>
                <!-- harga dan status stok produk, sejajar -->
                <div class="harga-stok" style="display:flex;align-items:center;flex-wrap:wrap;gap:8px 16px;margin-top:14px;">
                    <p class="detail-harga" style="margin:0;">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
                    <?php if (!$habis): ?>
                        <p class="stok stok-ada" style="margin:0;white-space:nowrap;">Stok tersedia: <?= (int)$produk['stok'] ?></p>
                    <?php else: ?>
                        <p class="stok stok-habis" style="margin:0;white-space:nowrap;">Stok habis</p>
                    <?php endif; ?>
                </div>

                <h2 class="judul-kecil">Deskripsi</h2>
                <p class="deskripsi"><?= nl2br(e($produk['deskripsi'])) ?></p>

                <dl class="meta">
                    <div><dt>Ditambahkan oleh</dt><dd><?= e($produk['nama_penginput']) ?></dd></div>
                    <div><dt>Tanggal</dt><dd><?= e(tanggalIndo($produk['created_at'])) ?></dd></div>
                </dl>

                <!-- form beli hanya muncul untuk anggota (pembeli) -->
                <?php if (adalahAnggota()): ?>
                    <?php if (!$habis): ?>
                        <form method="POST" action="keranjang.php" class="beli-panel" data-beli data-harga="<?= (int)$produk['harga'] ?>">
                            <?= inputCsrf() ?>
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="id" value="<?= (int)$produk['id'] ?>">
                            <input type="hidden" name="kembali" value="detail">
                            <div class="beli-atas">
                                <label for="jumlah">Jumlah</label>
                                <span class="beli-subtotal">Subtotal <strong data-subtotal><?= rupiah($produk['harga']) ?></strong></span>
                            </div>
                            <div class="beli-baris">
                                <div class="stepper">
                                    <button type="button" data-langkah="-1" aria-label="Kurangi jumlah">&minus;</button>
                                    <input type="number" id="jumlah" name="jumlah" min="1" max="<?= (int)$produk['stok'] ?>" value="1" inputmode="numeric" required>
                                    <button type="button" data-langkah="1" aria-label="Tambah jumlah">+</button>
                                </div>
                                <button type="submit" class="tombol tombol-utama tombol-keranjang">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.6 12.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L21 8H6"/></svg>
                                    <span>Tambah ke keranjang</span>
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="aksi-admin">
                            <button type="button" class="tombol tombol-garis" disabled>Stok habis</button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (adalahAdmin()): ?>
                    <div class="aksi-admin">
                        <a href="edit.php?id=<?= (int)$produk['id'] ?>" class="tombol tombol-utama">Edit produk</a>
                        <button type="button" class="tombol tombol-garis tombol-hapus-garis"
                                data-hapus-id="<?= (int)$produk['id'] ?>"
                                data-hapus-nama="<?= e($produk['nama_produk']) ?>">Hapus produk</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <?php if (adalahAdmin()): ?>
        <dialog id="dlg-hapus" class="dialog">
            <form method="POST" action="hapus.php">
                <?= inputCsrf() ?>
                <input type="hidden" name="id" id="hapus-id" value="">
                <h2>Hapus produk ini?</h2>
                <p><strong id="hapus-nama"></strong> akan dihapus dari katalog. Tindakan ini tidak bisa dibatalkan.</p>
                <div class="dialog-aksi">
                    <button type="button" class="tombol tombol-garis" data-tutup>Batal</button>
                    <button type="submit" class="tombol tombol-bahaya">Hapus produk</button>
                </div>
            </form>
        </dialog>
    <?php endif; ?>
<?php kakiHalaman(); ?>