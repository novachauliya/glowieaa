<?php
const LABEL_STATUS = [
    'diproses'   => 'Diproses',
    'dikirim'    => 'Dikirim',
    'selesai'    => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
];

const LABEL_METODE = [
    'transfer' => 'Transfer bank',
    'ewallet'  => 'E-wallet',
    'cod'      => 'Bayar di tempat (COD)',
];

// keterangan pembayaran untuk admin: ikon, label, dan petunjuk apa yang perlu dicek
function infoPembayaran(array $ps) {
    $metode = $ps['metode_bayar'] ?? '';
    $status = $ps['status'] ?? '';
    $label  = LABEL_METODE[$metode] ?? '-';

    if ($metode === 'cod') {
        $ikon = '&#128181;';
        if ($status === 'selesai') {
            $catatan = 'Pembeli sudah membayar tunai saat barang diterima.';
        } elseif ($status === 'dibatalkan') {
            $catatan = 'Pesanan dibatalkan, tidak ada pembayaran.';
        } else {
            $catatan = 'Belum dibayar. Tagih ' . rupiah($ps['total']) . ' ke pembeli saat barang tiba.';
        }
    } else {
        $ikon = ($metode === 'ewallet') ? '&#128241;' : '&#127974;';
        $nama = ($metode === 'ewallet') ? 'e-wallet' : 'rekening bank';
        $catatan = ($status === 'dibatalkan')
            ? 'Pesanan dibatalkan. Kembalikan dana kalau pembeli sudah membayar.'
            : 'Pembeli membayar ' . rupiah($ps['total']) . ' lewat ' . $nama . '. Cek dana masuk sebelum mengirim.';
    }
    return ['ikon' => $ikon, 'label' => $label, 'metode' => $metode, 'catatan' => $catatan];
}

// ambil daftar barang di dalam satu pesanan
function ambilItemPesanan($db, $id_pesanan) {
    $stmt = $db->prepare('SELECT d.nama_produk, d.harga, d.jumlah, d.subtotal, p.gambar, p.kategori
                          FROM detail_pesanan d LEFT JOIN produk p ON p.id = d.produk_id
                          WHERE d.pesanan_id = ? ORDER BY d.id');
    $stmt->bind_param('i', $id_pesanan);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $item;
}

// batalkan pesanan yang masih "diproses" dan kembalikan stok barangnya
// $id_pemilik diisi kalau yang membatalkan adalah pembeli (supaya cuma bisa batalkan pesanan miliknya)
// $id_pemilik diisi null kalau yang membatalkan admin
// hasilnya string kosong kalau berhasil, atau pesan error kalau gagal
function batalkanPesanan($db, $id_pesanan, $id_pemilik = null) {
    $db->begin_transaction();
    try {
        // kunci baris pesanan supaya tidak bisa dibatalkan dua kali (stok dobel kembali)
        $stmt = $db->prepare('SELECT pengguna_id, status FROM pesanan WHERE id = ? FOR UPDATE');
        $stmt->bind_param('i', $id_pesanan);
        $stmt->execute();
        $pesanan = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($pesanan === null || ($id_pemilik !== null && (int)$pesanan['pengguna_id'] !== (int)$id_pemilik)) {
            $db->rollback();
            return 'Pesanan tidak ditemukan.';
        }
        if ($pesanan['status'] !== 'diproses') {
            $db->rollback();
            return 'Hanya pesanan berstatus "diproses" yang bisa dibatalkan.';
        }

        // kembalikan stok. produk yang sudah dihapus admin (produk_id NULL) dilewati
        $stmt = $db->prepare('SELECT produk_id, jumlah FROM detail_pesanan WHERE pesanan_id = ? AND produk_id IS NOT NULL');
        $stmt->bind_param('i', $id_pesanan);
        $stmt->execute();
        $daftar_item = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $stmt = $db->prepare('UPDATE produk SET stok = stok + ? WHERE id = ?');
        foreach ($daftar_item as $item) {
            $jumlah    = (int)$item['jumlah'];
            $id_produk = (int)$item['produk_id'];
            $stmt->bind_param('ii', $jumlah, $id_produk);
            $stmt->execute();
        }
        $stmt->close();

        $stmt = $db->prepare("UPDATE pesanan SET status = 'dibatalkan' WHERE id = ?");
        $stmt->bind_param('i', $id_pesanan);
        $stmt->execute();
        $stmt->close();

        $db->commit();
        return '';
    } catch (mysqli_sql_exception $ex) {
        $db->rollback();
        error_log('[Batalkan Pesanan Error] ' . $ex->getMessage());
        return 'Pesanan gagal dibatalkan. Coba lagi beberapa saat.';
    }
}

// anggota mengonfirmasi pesanannya sudah diterima: dikirim -> selesai. hanya berlaku untuk pesanan milik anggota itu sendiri
function terimaPesanan($db, $id_pesanan, $id_pengguna) {
    try {
        $stmt = $db->prepare("UPDATE pesanan SET status = 'selesai', diterima_pada = NOW() WHERE id = ? AND pengguna_id = ? AND status = 'dikirim'");
        $stmt->bind_param('ii', $id_pesanan, $id_pengguna);
        $stmt->execute();
        $berubah = $stmt->affected_rows;
        $stmt->close();
        return ($berubah === 0) ? 'Pesanan tidak ditemukan atau belum dikirim.' : '';
    } catch (mysqli_sql_exception $ex) {
        error_log('[Terima Pesanan Error] ' . $ex->getMessage());
        return 'Pesanan gagal dikonfirmasi. Coba lagi beberapa saat.';
    }
}

// admin mengirim pesanan: diproses -> dikirim, sekaligus mengisi estimasi tiba (hari ini + 3 hari)
// hasilnya string kosong kalau berhasil, atau pesan error kalau gagal
function kirimPesanan($db, $id_pesanan) {
    try {
        $stmt = $db->prepare("UPDATE pesanan SET status = 'dikirim', estimasi_tiba = DATE_ADD(CURDATE(), INTERVAL 3 DAY)
                              WHERE id = ? AND status = 'diproses'");
        $stmt->bind_param('i', $id_pesanan);
        $stmt->execute();
        $berubah = $stmt->affected_rows;
        $stmt->close();
        return ($berubah === 0) ? 'Pesanan tidak ditemukan atau statusnya sudah berubah.' : '';
    } catch (mysqli_sql_exception $ex) {
        error_log('[Kirim Pesanan Error] ' . $ex->getMessage());
        return 'Pesanan gagal ditandai dikirim. Coba lagi beberapa saat.';
    }
}

// admin menandai pesanan selesai kalau pembeli lupa menekan "Pesanan diterima": dikirim -> selesai
function selesaikanPesanan($db, $id_pesanan) {
    try {
        $stmt = $db->prepare("UPDATE pesanan SET status = 'selesai', diterima_pada = NOW() WHERE id = ? AND status = 'dikirim'");
        $stmt->bind_param('i', $id_pesanan);
        $stmt->execute();
        $berubah = $stmt->affected_rows;
        $stmt->close();
        return ($berubah === 0) ? 'Pesanan tidak ditemukan atau belum dikirim.' : '';
    } catch (mysqli_sql_exception $ex) {
        error_log('[Selesaikan Pesanan Error] ' . $ex->getMessage());
        return 'Pesanan gagal ditandai selesai. Coba lagi beberapa saat.';
    }
}

function tampilkanItemPesanan(array $it) {
    $gambar = urlGambar($it['gambar']);
    $warna  = ($it['kategori'] ?? '') === 'Makeup' ? 'warna-makeup' : 'warna-skincare';
    ?>
    <li class="item-pesanan">
        <span class="item-foto <?= $warna ?>">
            <?php if ($gambar !== null): ?>
                <img src="<?= e($gambar) ?>" alt="" loading="lazy">
            <?php else: ?>
                <b><?= e(mb_strtoupper(mb_substr($it['nama_produk'], 0, 1))) ?></b>
            <?php endif; ?>
        </span>
        <span class="item-info">
            <span class="item-nama"><?= e($it['nama_produk']) ?></span>
            <small><?= rupiah($it['harga']) ?> &times; <?= (int)$it['jumlah'] ?></small>
        </span>
        <span class="item-subtotal"><?= rupiah($it['subtotal']) ?></span>
    </li>
    <?php
}

// formulir untuk satu aksi (selesai / batal) pada satu pesanan
function formAksiPesanan($id, $aksi, $label, $kelas, $filter, $konfirmasi = '') {
    ?>
    <form method="POST"<?= $konfirmasi !== '' ? ' data-konfirmasi="' . e($konfirmasi) . '"' : '' ?>>
        <?= inputCsrf() ?>
        <input type="hidden" name="aksi" value="<?= e($aksi) ?>">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <input type="hidden" name="status" value="<?= e($filter) ?>">
        <button type="submit" class="tombol tombol-kecil <?= $kelas ?>"><?= e($label) ?></button>
    </form>
    <?php
}

// $admin = true menampilkan data pemesan dan tombol "Tandai selesai"
function tampilkanKartuPesanan(array $ps, $admin = false, $filter = 'semua') {
    $id         = (int)$ps['id'];
    $jml_barang = array_sum(array_column($ps['item'], 'jumlah'));
    ?>
    <article class="pesanan pesanan-<?= e($ps['status']) ?>">
        <header class="pesanan-kepala">
            <div class="pesanan-judul">
                <?php if ($admin): ?>
                    <h2>Pesanan #<?= $id ?></h2>
                    <p class="pesanan-tanggal"><?= e(tanggalJamIndo($ps['created_at'])) ?> &middot; <?= (int)$jml_barang ?> barang</p>
                <?php else: ?>
                    <h2><?= e(tanggalIndo($ps['created_at'])) ?></h2>
                    <p class="pesanan-tanggal">Pukul <?= e(date('H:i', strtotime($ps['created_at']))) ?> &middot; <?= (int)$jml_barang ?> barang</p>
                <?php endif; ?>
            </div>
            <span class="status status-<?= e($ps['status']) ?>"><?= e(LABEL_STATUS[$ps['status']] ?? $ps['status']) ?></span>
        </header>

        <?php if ($admin): ?>
            <p class="pemesan">
                <span class="avatar avatar-kecil" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($ps['nama_pemesan'], 0, 1))) ?></span>
                <span><strong><?= e($ps['nama_pemesan']) ?></strong> <small>@<?= e($ps['username']) ?></small></span>
            </p>
        <?php endif; ?>

        <?php if ($admin): $bayar = infoPembayaran($ps); ?>
            <div class="pesanan-bayar bayar-<?= e($bayar['metode']) ?>">
                <span class="bayar-ikon" aria-hidden="true"><?= $bayar['ikon'] ?></span>
                <div class="bayar-isi">
                    <small>Dibayar lewat</small>
                    <strong><?= e($bayar['label']) ?></strong>
                    <span class="bayar-catatan"><?= e($bayar['catatan']) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($ps['alamat'])): ?>
            <p class="pesanan-alamat">
                <b>Dikirim ke <?= e($ps['nama_penerima']) ?></b> &middot; <?= e($ps['no_hp']) ?><br>
                <?= e($ps['alamat']) ?>
            </p>
        <?php endif; ?>

        <?php if ($ps['status'] === 'dikirim' && !empty($ps['estimasi_tiba'])): ?>
            <p class="pesanan-estimasi">Estimasi tiba <strong><?= e(tanggalIndo($ps['estimasi_tiba'])) ?></strong></p>
        <?php endif; ?>

        <?php if ($ps['status'] === 'selesai' && !empty($ps['diterima_pada'])): ?>
            <p class="pesanan-diterima">Pesanan diterima pada <strong><?= e(tanggalJamIndo($ps['diterima_pada'])) ?></strong></p>
        <?php endif; ?>

        <ul class="pesanan-item">
            <?php foreach ($ps['item'] as $it) { tampilkanItemPesanan($it); } ?>
        </ul>

        <footer class="pesanan-kaki">
            <p class="pesanan-total"><span>Total &middot; <?= e(LABEL_METODE[$ps['metode_bayar'] ?? ''] ?? '-') ?></span><strong><?= rupiah($ps['total']) ?></strong></p>
            <?php if ($ps['status'] === 'dikirim'): ?>
                <div class="pesanan-aksi">
                    <?php if ($admin) {
                              echo '<span class="pesanan-info">Menunggu konfirmasi dari pembeli</span>';
                              formAksiPesanan($id, 'selesai', 'Tandai selesai', 'tombol-garis', $filter,
                                  'Tandai pesanan #' . $id . ' selesai? Lakukan ini kalau pembeli lupa mengonfirmasi.');
                          }
                          else {
                              echo '<span class="pesanan-info">Pesananmu sedang dalam pengiriman</span>';
                              formAksiPesanan($id, 'terima', 'Pesanan diterima', 'tombol-utama', $filter, 'Pesanan sudah kamu terima?');
                          } ?>
                </div>
            <?php elseif ($ps['status'] === 'diproses'): ?>
                <div class="pesanan-aksi">
                    <?php if ($admin) { formAksiPesanan($id, 'kirim', 'Kirim pesanan', 'tombol-utama', $filter); } ?>
                    <?php formAksiPesanan($id, 'batal', $admin ? 'Batalkan' : 'Batalkan pesanan', 'tombol-garis tombol-hapus-garis', $filter,
                        $admin ? 'Batalkan pesanan #' . $id . '? Stok akan dikembalikan.' : 'Batalkan pesanan ini?'); ?>
                </div>
            <?php endif; ?>
        </footer>
    </article>
    <?php
}