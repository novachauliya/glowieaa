<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';
require_once __DIR__ . '/validasi.php';

$pesan_error = '';
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = postTeks('username');
    $nama     = postTeks('nama');
    $sandi    = is_string($_POST['sandi'] ?? '') ? ($_POST['sandi'] ?? '') : '';
    $peran    = 'anggota'; // default peran pendaftaran umum adalah anggota

    // validasi input data di sisi server
    if (!validasiTeks($username, 3, 30)) {
        $pesan_error = 'Username harus 3–30 karakter.';
    } elseif (!validasiTeks($nama, 3, 100)) {
        $pesan_error = 'Nama lengkap harus 3–100 karakter.';
    } elseif (strlen($sandi) < 6) {
        $pesan_error = 'Sandi minimal harus 6 karakter.';
    } else {
        $hash_sandi = password_hash($sandi, PASSWORD_DEFAULT);

        try {
            $stmt = $db->prepare('INSERT INTO pengguna (username, nama, peran, hash_sandi) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $username, $nama, $peran, $hash_sandi);
            $stmt->execute();
            $stmt->close();

            $sukses = true;
        } catch (mysqli_sql_exception $ex) {
            // menangkap error khusus jika username sudah dipakai orang lain (kode error MySQL 1062)
            if ($ex->getCode() === 1062) {
                $pesan_error = 'Username "' . $username . '" sudah digunakan. Silakan pilih username lain.';
            } else {
                error_log('[Registrasi Error] ' . $ex->getMessage());
                $pesan_error = 'Terjadi kesalahan pada sistem. Coba beberapa saat lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Glowieaa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
    <main class="auth-form">
        <div class="auth-kotak">
            <a class="merek auth-merek" href="login.php">glowieaa</a>
            <p class="lead">Daftar untuk melihat seluruh katalog.</p>

            <?php if ($pesan_error !== ''): ?>
                <div class="pesan pesan-galat" role="alert"><?= e($pesan_error) ?></div>
            <?php endif; ?>

            <?php if ($sukses): ?>
                <div class="pesan pesan-sukses" role="status">
                    Akun berhasil dibuat. <a href="login.php">Masuk sekarang</a>.
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="form-auth">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="kontrol" required minlength="3" maxlength="30" autocomplete="username"
                           value="<?= $sukses ? '' : e($_POST['username'] ?? '') ?>">
                    <span class="bantuan">3 sampai 30 karakter.</span>
                </div>
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" class="kontrol" required minlength="3" maxlength="100" autocomplete="name"
                           value="<?= $sukses ? '' : e($_POST['nama'] ?? '') ?>">
                </div>
                <div class="field">
                    <label for="sandi">Sandi</label>
                    <div class="sandi-baris">
                        <input type="password" id="sandi" name="sandi" class="kontrol" required minlength="6" autocomplete="new-password">
                        <button type="button" class="tautan-tombol" data-toggle-sandi="sandi" aria-pressed="false">Tampilkan</button>
                    </div>
                    <span class="bantuan">Minimal 6 karakter.</span>
                </div>
                <button type="submit" class="tombol tombol-utama tombol-penuh">Daftar sekarang</button>
            </form>
            <p class="auth-alih">
                Sudah punya akun? <a href="login.php">Masuk</a>
            </p>
        </div>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>