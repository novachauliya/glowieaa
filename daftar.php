<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';

wajibLogin();

// tarik data produk dari database digabung dengan tabel pengguna yang menginput
$sql = "SELECT produk.*, pengguna.nama AS nama_penginput 
        FROM produk 
        JOIN pengguna ON produk.pengguna_id = pengguna.id 
        ORDER BY produk.kategori, produk.sub_kategori, produk.created_at DESC";
$hasil = $db->query($sql);
$daftar_produk = $hasil->fetch_all(MYSQLI_ASSOC);

// pisahkan data produk ke dalam array bertingkat berdasarkan kategori & sub-kategori
$katalog_terstruktur = [];
$jumlah_ready = 0;
foreach ($daftar_produk as $p) {
    $kat = !empty($p['kategori']) ? $p['kategori'] : 'Lainnya';
    $sub = !empty($p['sub_kategori']) ? $p['sub_kategori'] : 'Umum';
    $katalog_terstruktur[$kat][$sub][] = $p;
    if ($p['stok'] > 0) {
        $jumlah_ready++;
    }
}

// cookie: produk terakhir yang dibuka di detail.php (diset oleh PHP)
$produk_terakhir = null;
$id_terakhir = (int)($_COOKIE['glow_terakhir'] ?? 0);
if ($id_terakhir > 0) {
    foreach ($daftar_produk as $p) {
        if ((int)$p['id'] === $id_terakhir) {
            $produk_terakhir = $p;
            break;
        }
    }
}

$admin = adalahAnggota() ? false : adalahAdmin();

// khusus admin: hitung pesanan yang masih menunggu diproses
$pesanan_menunggu = 0;
if ($admin) {
    $hasil_menunggu = $db->query("SELECT COUNT(*) AS jml FROM pesanan WHERE status = 'diproses'");
    $pesanan_menunggu = (int)$hasil_menunggu->fetch_assoc()['jml'];
}
$judul_halaman = 'Katalog';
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
    <main class="wadah" id="katalog">
        <div class="kepala-halaman">
            <div>
                <h1>Katalog produk</h1>
                <p class="lead">
                    <?= count($daftar_produk) ?> produk skincare dan makeup,
                    <?= $jumlah_ready ?> di antaranya siap dibeli.
                </p>
            </div>
            <?php if ($produk_terakhir !== null): ?>
                <a class="terakhir" href="detail.php?id=<?= (int)$produk_terakhir['id'] ?>">
                    <small>Terakhir kamu lihat</small>
                    <strong><?= e($produk_terakhir['nama_produk']) ?></strong>
                </a>
            <?php endif; ?>
        </div>

        <?php if ($admin): ?>
            <a class="info-pesanan" href="kelola_pesanan.php<?= $pesanan_menunggu > 0 ? '?status=diproses' : '' ?>">
                <strong>
                    <?= $pesanan_menunggu > 0 ? $pesanan_menunggu . ' pesanan menunggu diproses' : 'Belum ada pesanan yang menunggu' ?>
                </strong>
                <span>Lihat siapa yang membeli dan apa isi pesanannya</span>
            </a>
        <?php endif; ?>

        <?php if (empty($daftar_produk)): ?>
            <div class="kosong">
                <h2>Belum ada produk</h2>
                <p>
                    <?php if ($admin): ?>
                        Mulai isi katalog dengan <a href="tambah.php">menambah produk pertama</a>.
                    <?php else: ?>
                        Admin belum menambahkan produk. Cek lagi nanti.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>

            <!-- pencarian, filter kategori, dan pilihan tampilan (diproses JavaScript) -->
            <div class="alat">
                <div class="alat-baris">
                    <div class="cari">
                        <label for="cari" class="sr-only">Cari produk</label>
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" id="cari" class="kontrol" placeholder="Cari produk, misalnya toner" autocomplete="off">
                    </div>
                </div>
                <div class="chips" id="chip-kategori" role="group" aria-label="Filter kategori">
                    <button type="button" class="chip" data-kat="" aria-pressed="true">Semua</button>
                    <?php foreach (array_keys($katalog_terstruktur) as $nama_kat): ?>
                        <button type="button" class="chip" data-kat="<?= e($nama_kat) ?>" aria-pressed="false"><?= e($nama_kat) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="chips" id="chip-sub" role="group" aria-label="Filter jenis produk" hidden></div>
                <p class="info-hasil" id="hasil-info" aria-live="polite"></p>
            </div>

            <div id="kosong-filter" class="kosong" hidden>
                <h2>Tidak ada yang cocok</h2>
                <p>Coba kata kunci lain, atau <button type="button" class="tautan-tombol" id="reset-filter">tampilkan semua produk</button>.</p>
            </div>

            <!-- looping tampilan katalog terstruktur berdasarkan kategori lalu sub-kategori -->
            <div id="daftar-katalog">
                <?php foreach ($katalog_terstruktur as $kategori_utama => $sub_kategori_list): ?>
                    <?php
                        $total_kategori = 0;
                        foreach ($sub_kategori_list as $items_sub) {
                            $total_kategori += count($items_sub);
                        }
                    ?>
                    <section class="bagian">
                        <h2 class="bagian-judul">
                            <?= e($kategori_utama) ?>
                            <small><?= $total_kategori ?> produk</small>
                        </h2>

                        <?php foreach ($sub_kategori_list as $sub_kategori => $items): ?>
                            <div class="subgrup">
                                <h3 class="subgrup-judul">
                                    <?= e($sub_kategori) ?>
                                    <span class="hitung"><?= count($items) ?></span>
                                </h3>

                                <div class="grid">
                                    <?php foreach ($items as $p): ?>
                                        <?php
                                            $habis = ((int)$p['stok'] <= 0);
                                            $gambar = urlGambar($p['gambar']);
                                            $kelas_warna = ($p['kategori'] === 'Skincare') ? 'warna-skincare' : 'warna-makeup';
                                            $kata_kunci = mb_strtolower($p['nama_produk'] . ' ' . $p['sub_kategori'] . ' ' . $p['kategori']);
                                        ?>
                                        <article id="produk-<?= (int)$p['id'] ?>" class="kartu<?= $habis ? ' habis' : '' ?>"
                                                 data-cari="<?= e($kata_kunci) ?>"
                                                 data-kat="<?= e($kategori_utama) ?>"
                                                 data-sub="<?= e($sub_kategori) ?>">
                                            <a class="kartu-gambar <?= $kelas_warna ?>" href="detail.php?id=<?= (int)$p['id'] ?>" tabindex="-1" aria-hidden="true">
                                                <?php if ($gambar !== null): ?>
                                                    <img src="<?= e($gambar) ?>" alt="" loading="lazy">
                                                <?php else: ?>
                                                    <span class="tanpa-gambar"><?= e(mb_strtoupper(mb_substr($p['nama_produk'], 0, 1))) ?></span>
                                                <?php endif; ?>
                                                <?php if ($habis): ?>
                                                    <span class="lencana lencana-habis">Stok habis</span>
                                                <?php endif; ?>
                                            </a>
                                            <div class="kartu-isi">
                                                <h4 class="kartu-nama">
                                                    <!-- tautan mengarah ke halaman detail dengan membawa parameter ID produk -->
                                                    <a href="detail.php?id=<?= (int)$p['id'] ?>"><?= e($p['nama_produk']) ?></a>
                                                </h4>
                                                <p class="kartu-harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                                                <p class="kartu-oleh">Ditambahkan oleh <?= e($p['nama_penginput']) ?></p>

                                                <!-- tombol ubah dan hapus hanya muncul untuk admin -->
                                                <?php if ($admin): ?>
                                                    <div class="kartu-aksi">
                                                        <a href="edit.php?id=<?= (int)$p['id'] ?>" class="aksi-teks">Edit</a>
                                                        <button type="button" class="aksi-teks aksi-hapus"
                                                                data-hapus-id="<?= (int)$p['id'] ?>"
                                                                data-hapus-nama="<?= e($p['nama_produk']) ?>">Hapus</button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
    <script src="assets/app.js"></script>
</body>
</html>
