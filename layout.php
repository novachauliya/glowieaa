<?php

// penanda tautan navigasi yang sedang dibuka
function penandaNav($file) {
    return ($file === basename($_SERVER['SCRIPT_NAME'])) ? ' aria-current="page"' : '';
}

function kepalaHalaman($judul) {
    $flash         = ambilFlash();
    $inisial       = mb_strtoupper(mb_substr($_SESSION['nama'] ?? '?', 0, 1));
    $jml_keranjang = jumlahItemKeranjang();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Glowieaa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="wadah topbar-isi">
            <a class="merek" href="daftar.php">glowieaa</a>
            <div class="topbar-kanan">
                <?php if (adalahAnggota()): ?>
                    <a href="pesanan.php" class="tautan-nav"<?= penandaNav('pesanan.php') ?>>Pesanan saya</a>
                    <a href="keranjang.php" class="tombol tombol-utama tombol-kecil">
                        Keranjang<?php if ($jml_keranjang > 0): ?> <span class="lencana-keranjang"><?= $jml_keranjang ?></span><?php endif; ?>
                    </a>
                <?php elseif (adalahAdmin()): ?>
                    <a href="kelola_pesanan.php" class="tautan-nav"<?= penandaNav('kelola_pesanan.php') ?>>Kelola pesanan</a>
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
<?php
}

function kakiHalaman() {
?>
    <script src="assets/app.js"></script>
</body>
</html>
<?php
}
