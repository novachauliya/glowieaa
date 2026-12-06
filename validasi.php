<?php
// ambil nilai teks dari $_POST dengan aman (kalau bukan teks, dianggap kosong)
function postTeks($kunci) {
    $nilai = $_POST[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function validasiTeks($input, $min, $max) {
    $panjang = mb_strlen(trim($input));
    return ($panjang >= $min && $panjang <= $max);
}

function validasiAngka($input, $min, $max) {
    if (!is_numeric($input)) return false;
    $angka = (int)$input;
    return ($angka >= $min && $angka <= $max);
}

function validasiPilihan($input, $daftar_putih) {
    return in_array($input, $daftar_putih, true);
}

function validasiProduk($nama_produk, $kategori, $sub_kategori, $harga, $deskripsi, $stok) {
    $error = [];

    if (!validasiTeks($nama_produk, 3, 150)) {
        $error[] = 'Nama produk harus 3 hingga 150 karakter.';
    }
    if (!validasiPilihan($kategori, DAFTAR_KATEGORI)) {
        $error[] = 'Kategori tidak valid.';
    }
    // sub-kategori harus ada di dalam daftar milik kategori yang dipilih
    if (!isset(DAFTAR_SUB_PER_KATEGORI[$kategori]) || !validasiPilihan($sub_kategori, DAFTAR_SUB_PER_KATEGORI[$kategori])) {
        $error[] = 'Sub-kategori tidak valid untuk kategori yang dipilih.';
    }
    if (!validasiAngka($harga, 1000, 10000000)) {
        $error[] = 'Harga minimal Rp 1.000 (maksimal Rp 10.000.000).';
    }
    if (trim($deskripsi) === '') {
        $error[] = 'Deskripsi produk wajib diisi.';
    }
    if (!validasiAngka($stok, 0, 9999)) {
        $error[] = 'Stok harus berupa angka 0 sampai 9.999.';
    }

    return $error;
}

// cek file gambar yang diupload: ukuran, ekstensi, dan isinya beneran gambar
// hasilnya string pesan error, kalau kosong berarti file aman
function cekGambarUpload($berkas) {
    if ($berkas['error'] !== UPLOAD_ERR_OK) {
        return 'Gambar gagal diunggah. Coba pilih file lain.';
    }
    if ($berkas['size'] > 2 * 1024 * 1024) {
        return 'Ukuran gambar maksimal 2 MB.';
    }
    $ekstensi = strtolower(pathinfo($berkas['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
    }
    if (@getimagesize($berkas['tmp_name']) === false) {
        return 'File yang dipilih bukan gambar yang valid.';
    }
    return '';
}

function simpanGambarUpload($berkas) {
    $ekstensi = strtolower(pathinfo($berkas['name'], PATHINFO_EXTENSION));
    $nama     = 'produk_' . bin2hex(random_bytes(6)) . '.' . $ekstensi;
    if (!move_uploaded_file($berkas['tmp_name'], __DIR__ . '/image/' . $nama)) {
        return false;
    }
    return $nama;
}