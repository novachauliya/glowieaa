<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/sesi.php';

if (isset($_SESSION['id'])) {
    header('Location: daftar.php');
    exit;
}

$error = '';

// cookie "ingat username": kalau ada, isi kolom username otomatis
$username_cookie = $_COOKIE['glow_username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $sandi    = $_POST['sandi'] ?? '';
    $ingat    = isset($_POST['ingat']);

    // ambil data pengguna dari database berdasarkan username pakai prepared statement
    $stmt = $db->prepare('SELECT id, nama, peran, hash_sandi FROM pengguna WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $pengguna = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // cek apakah user ketemu dan verifikasi kecocokan hash sandinya
    if ($pengguna === null || !password_verify($sandi, $pengguna['hash_sandi'])) {
        $error = 'Username atau sandi salah.';
    } else {
        // kalau bener, buat sesi baru yang aman dan lempar ke halaman katalog
        session_regenerate_id(true);
        $_SESSION['id']       = $pengguna['id'];
        $_SESSION['username'] = $username;
        $_SESSION['nama']     = $pengguna['nama'];
        $_SESSION['peran']    = $pengguna['peran'];

        // simpan atau hapus cookie username sesuai centang "Ingat username saya"
        $opsi_cookie = ['path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
        if ($ingat) {
            setcookie('glow_username', $username, $opsi_cookie + ['expires' => time() + 14 * 24 * 60 * 60]);
        } else {
            setcookie('glow_username', '', $opsi_cookie + ['expires' => time() - 3600]);
        }

        header('Location: daftar.php');
        exit;
    }
}

$nilai_username = $_POST['username'] ?? $username_cookie;
$centang_ingat  = ($_SERVER['REQUEST_METHOD'] === 'POST') ? isset($_POST['ingat']) : ($username_cookie !== '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Glowieaa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
    <main class="auth-form">
        <div class="auth-kotak">
            <a class="merek auth-merek" href="login.php">glowieaa</a>
            <p class="lead">Masuk untuk melihat katalog glowieaa.</p>

            <!-- menampilkan pesan error jika login gagal -->
            <?php if (!empty($error)): ?>
                <div class="pesan pesan-galat" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="" method="POST" class="form-auth">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="kontrol" required autocomplete="username"
                           value="<?= e($nilai_username) ?>">
                </div>
                <div class="field">
                    <label for="sandi">Sandi</label>
                    <div class="sandi-baris">
                        <input type="password" id="sandi" name="sandi" class="kontrol" required autocomplete="current-password">
                        <button type="button" class="tautan-tombol" data-toggle-sandi="sandi" aria-pressed="false">Tampilkan</button>
                    </div>
                </div>
                <label class="centang">
                    <input type="checkbox" name="ingat" value="1"<?= $centang_ingat ? ' checked' : '' ?>>
                    Ingat username saya
                </label>
                <button type="submit" class="tombol tombol-utama tombol-penuh">Masuk</button>
            </form>
            <p class="auth-alih">
                Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
            </p>
        </div>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>
