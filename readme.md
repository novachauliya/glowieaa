# Glowieaa

Toko online skincare dan makeup. Dibuat dengan HTML, CSS, dan JavaScript biasa (tanpa framework), PHP, dan MySQL (mysqli).

## Cara menjalankan

1. Pasang XAMPP, lalu aktifkan Apache** dan MySQL.
2. Salin folder glowieaa3 ke htdocs.
3. Buka http://localhost/phpmyadmin/, buat database kosong bernama `db_glowieaa3`, lalu pilih tab Import dan masukkan file app.sql.
   Kalau sebelumnya sudah pernah import versi lama, hapus database-nya, buat ulang, lalu import `app.sql` yang baru.
4. Buka http://localhost/glowieaa3/login.php.

## Akun uji

| Peran | Username | Sandi | Bisa apa |
| --- | --- | --- | --- |
| Admin | `admin` | `glowieaa123` | Tambah, edit, hapus produk, dan kelola pesanan |
| Anggota | `liyaa` | `liya1703` | Lihat katalog, belanja, dan lihat pesanan sendiri |

Akun admin tidak bisa belanja, dan akun anggota tidak bisa membuka halaman admin.

## Fitur

**Semua pengguna**
- Daftar akun (`registrasi.php`), masuk (`login.php`), dan keluar (`logout.php`).
- Katalog produk (`daftar.php`) dengan pencarian dan filter kategori, lalu halaman detail produk (`detail.php`).

**Anggota (pembeli)**
- Keranjang (`keranjang.php`): tambah, ubah jumlah, hapus, kosongkan. Jumlah dibatasi stok.
- Checkout (`checkout.php`): isi alamat pengiriman, pilih metode bayar (simulasi, tidak ada pembayaran sungguhan). Stok dicek ulang, pesanan disimpan, dan stok dikurangi dalam satu transaksi (dibatalkan semua kalau ada yang gagal).
- Pesanan saya (`pesanan.php`): riwayat pesanan. Pesanan "Diproses" bisa dibatalkan (stok kembali), pesanan "Dikirim" dikonfirmasi lewat tombol "Pesanan diterima".

**Admin**
- Tambah produk (`tambah.php`), edit produk (`edit.php?id=...`), dan hapus produk (`hapus.php`, ada dialog konfirmasi). Upload gambar bersifat opsional.
- Kelola pesanan (`kelola_pesanan.php`): lihat semua pesanan, filter status, kirim pesanan, tandai selesai (kalau pembeli lupa konfirmasi), atau batalkan (stok kembali).

Status pesanan: **Diproses → Dikirim → Selesai**, atau **Dibatalkan** selama masih diproses.

## Yang dipakai (sesuai ketentuan tugas)

- HTML, CSS biasa, dan JavaScript biasa, tanpa framework. Font memakai font bawaan sistem.
- Session: login, peran, isi keranjang, pesan sementara (flash), dan token CSRF.
- Cookie: `glow_username` (ingat username, 14 hari) dan `glow_terakhir` (produk terakhir dilihat, 7 hari).
- DOM: filter dan pencarian katalog, dialog hapus, pratinjau gambar, dropdown bertingkat, panel beli.
- Percabangan dan perulangan: `if/else`, `foreach`, `for`.
- Database MySQL lewat mysqli dengan prepared statement.

## Struktur file

| File | Isi |
| --- | --- |
| koneksi.php | Koneksi database dan daftar kategori |
| sesi.php | Session, proteksi halaman per peran, flash message, token CSRF, fungsi bantu |
| validasi.php | Validasi input form dan upload gambar |
| layout.php | Kepala halaman (navigasi, notifikasi) dan penutup halaman |
| login.php, registrasi.php, logout.php | Masuk, daftar, keluar |
| daftar.php, detail.php | Katalog dan detail produk |
| tambah.php, edit.php, hapus.php | Kelola produk (admin) |
| keranjang.php, checkout.php | Keranjang dan checkout |
| pesanan.php, kelola_pesanan.php | Pesanan anggota dan kelola pesanan admin |
| pesanan_fungsi.php | Fungsi pesanan (batal, kirim, selesai, terima) dan tampilan kartu pesanan |
| assets/style.css | Memuat file CSS di assets/css/ (dasar, katalog, detail, form, auth, keranjang, pesanan) |
| assets/app.js | Semua JavaScript |
| app.sql | Struktur tabel dan data awal |
| image/ | Gambar produk |