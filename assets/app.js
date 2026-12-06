/* ==========================================================
   Glowieaa - JavaScript
   Isinya: filter & pencarian katalog (manipulasi DOM),
   dialog hapus, pratinjau gambar, dropdown
   bertingkat, tombol lihat sandi, panel beli, dan notifikasi.
   ========================================================== */
(function () {
    'use strict';

    /* ---------- katalog: cari dan filter ---------- */
    function aktifkanKatalog() {
        var area = document.getElementById('daftar-katalog');
        if (!area) { return; }

        var semuaKartu   = Array.prototype.slice.call(area.querySelectorAll('.kartu'));
        var semuaSub     = Array.prototype.slice.call(area.querySelectorAll('.subgrup'));
        var semuaBagian  = Array.prototype.slice.call(area.querySelectorAll('.bagian'));
        var kolomCari    = document.getElementById('cari');
        var infoHasil    = document.getElementById('hasil-info');
        var kosongFilter = document.getElementById('kosong-filter');
        var barisKat     = document.getElementById('chip-kategori');
        var barisSub     = document.getElementById('chip-sub');
        var tombolReset  = document.getElementById('reset-filter');

        var kategoriAktif = '';
        var subAktif = '';

        // tandai chip mana yang sedang dipilih dalam satu baris
        function tandaiChip(baris, nilaiAktif, atribut) {
            var chips = baris.querySelectorAll('.chip');
            for (var i = 0; i < chips.length; i++) {
                var cocok = (chips[i].getAttribute(atribut) === nilaiAktif);
                chips[i].setAttribute('aria-pressed', cocok ? 'true' : 'false');
            }
        }

        // tampilkan atau sembunyikan wadah kalau tidak ada kartu yang terlihat di dalamnya
        function sembunyikanKosong(daftarWadah) {
            for (var i = 0; i < daftarWadah.length; i++) {
                var adaYangTampil = daftarWadah[i].querySelector('.kartu:not([hidden])') !== null;
                daftarWadah[i].hidden = !adaYangTampil;
            }
        }

        // inti filter: cek setiap kartu terhadap kata kunci, kategori, dan jenis produk
        function terapkanFilter() {
            var kata = kolomCari.value.trim().toLowerCase();
            var jumlahTampil = 0;

            for (var i = 0; i < semuaKartu.length; i++) {
                var kartu = semuaKartu[i];
                var cocokKata = (kata === '' || kartu.getAttribute('data-cari').indexOf(kata) !== -1);
                var cocokKat  = (kategoriAktif === '' || kartu.getAttribute('data-kat') === kategoriAktif);
                var cocokSub  = (subAktif === '' || kartu.getAttribute('data-sub') === subAktif);
                var tampil = cocokKata && cocokKat && cocokSub;

                kartu.hidden = !tampil;
                if (tampil) { jumlahTampil++; }
            }

            sembunyikanKosong(semuaSub);
            sembunyikanKosong(semuaBagian);
            kosongFilter.hidden = (jumlahTampil !== 0);

            if (jumlahTampil === semuaKartu.length) {
                infoHasil.textContent = 'Menampilkan semua ' + semuaKartu.length + ' produk';
            } else {
                infoHasil.textContent = 'Menampilkan ' + jumlahTampil + ' dari ' + semuaKartu.length + ' produk';
            }
        }

        // buat chip jenis produk (Toner, Serum, dst.) sesuai kategori yang dipilih
        function buatChipSub() {
            barisSub.innerHTML = '';
            if (kategoriAktif === '') {
                barisSub.hidden = true;
                return;
            }

            var daftarSub = [];
            for (var i = 0; i < semuaKartu.length; i++) {
                var kartu = semuaKartu[i];
                var sub = kartu.getAttribute('data-sub');
                if (kartu.getAttribute('data-kat') === kategoriAktif && daftarSub.indexOf(sub) === -1) {
                    daftarSub.push(sub);
                }
            }

            var pilihan = [''].concat(daftarSub);
            for (var j = 0; j < pilihan.length; j++) {
                var chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'chip';
                chip.setAttribute('data-sub', pilihan[j]);
                chip.setAttribute('aria-pressed', pilihan[j] === subAktif ? 'true' : 'false');
                chip.textContent = (pilihan[j] === '') ? 'Semua jenis' : pilihan[j];
                barisSub.appendChild(chip);
            }
            barisSub.hidden = false;
        }

        kolomCari.addEventListener('input', terapkanFilter);

        barisKat.addEventListener('click', function (ev) {
            var chip = ev.target.closest('.chip');
            if (!chip) { return; }
            kategoriAktif = chip.getAttribute('data-kat');
            subAktif = '';
            tandaiChip(barisKat, kategoriAktif, 'data-kat');
            buatChipSub();
            terapkanFilter();
        });

        barisSub.addEventListener('click', function (ev) {
            var chip = ev.target.closest('.chip');
            if (!chip) { return; }
            subAktif = chip.getAttribute('data-sub');
            tandaiChip(barisSub, subAktif, 'data-sub');
            terapkanFilter();
        });

        tombolReset.addEventListener('click', function () {
            kolomCari.value = '';
            kategoriAktif = '';
            subAktif = '';
            tandaiChip(barisKat, '', 'data-kat');
            buatChipSub();
            terapkanFilter();
            kolomCari.focus();
        });

        terapkanFilter();
    }

    /* ---------- dialog konfirmasi hapus (admin) ---------- */
    function aktifkanDialogHapus() {
        var tombolHapus = document.querySelectorAll('[data-hapus-id]');
        var dialog = document.getElementById('dlg-hapus');
        if (!tombolHapus.length || !dialog) { return; }

        var kolomId   = document.getElementById('hapus-id');
        var teksNama  = document.getElementById('hapus-nama');
        var tombolBatal = dialog.querySelector('[data-tutup]');

        for (var i = 0; i < tombolHapus.length; i++) {
            tombolHapus[i].addEventListener('click', function () {
                kolomId.value = this.getAttribute('data-hapus-id');
                teksNama.textContent = this.getAttribute('data-hapus-nama');
                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                } else if (window.confirm('Hapus produk "' + teksNama.textContent + '"?')) {
                    dialog.querySelector('form').submit();
                }
            });
        }

        tombolBatal.addEventListener('click', function () { dialog.close(); });

        // klik area gelap di luar kotak dialog juga menutup dialog
        dialog.addEventListener('click', function (ev) {
            if (ev.target === dialog) { dialog.close(); }
        });
    }

    /* ---------- form produk: dropdown bertingkat & pratinjau gambar ---------- */
    function aktifkanFormProduk() {
        var kategori = document.getElementById('kategori');
        var sub = document.getElementById('sub_kategori');
        if (kategori && sub) {
            var sesuaikanSub = function () {
                var dipilih = kategori.value;
                for (var i = 0; i < sub.options.length; i++) {
                    var opsi = sub.options[i];
                    if (opsi.value === '') { continue; }
                    var cocok = (dipilih === '' || opsi.getAttribute('data-kat') === dipilih);
                    opsi.hidden = !cocok;
                    opsi.disabled = !cocok;
                    if (!cocok && opsi.selected) { sub.value = ''; }
                }
                // warna bingkai pratinjau ikut kategori
                var bingkai = document.getElementById('pratinjau');
                if (bingkai) {
                    bingkai.className = 'pratinjau ' + (dipilih === 'Makeup' ? 'warna-makeup' : 'warna-skincare');
                }
            };
            kategori.addEventListener('change', sesuaikanSub);
            sesuaikanSub();
        }

        var inputGambar = document.getElementById('gambar');
        var gambarPratinjau = document.getElementById('pratinjau-img');
        var teksKosong = document.getElementById('pratinjau-kosong');
        if (inputGambar && gambarPratinjau) {
            inputGambar.addEventListener('change', function () {
                var berkas = inputGambar.files[0];
                if (!berkas || berkas.type.indexOf('image/') !== 0) { return; }
                gambarPratinjau.src = URL.createObjectURL(berkas);
                gambarPratinjau.hidden = false;
                if (teksKosong) { teksKosong.hidden = true; }
            });
        }
    }

    /* ---------- tombol tampilkan / sembunyikan sandi ---------- */
    function aktifkanLihatSandi() {
        var tombol = document.querySelectorAll('[data-toggle-sandi]');
        for (var i = 0; i < tombol.length; i++) {
            tombol[i].addEventListener('click', function () {
                var kolom = document.getElementById(this.getAttribute('data-toggle-sandi'));
                var terlihat = (kolom.type === 'text');
                kolom.type = terlihat ? 'password' : 'text';
                this.textContent = terlihat ? 'Tampilkan' : 'Sembunyikan';
                this.setAttribute('aria-pressed', terlihat ? 'false' : 'true');
            });
        }
    }

    /* ---------- notifikasi hilang sendiri setelah beberapa detik ---------- */
    function aktifkanToast() {
        var daftar = document.querySelectorAll('[data-toast]');
        for (var i = 0; i < daftar.length; i++) {
            (function (toast) {
                var tutup = function () {
                    toast.classList.add('toast-keluar');
                    setTimeout(function () { toast.remove(); }, 350);
                };
                toast.addEventListener('click', tutup);
                setTimeout(tutup, 4500);
            })(daftar[i]);
        }
    }

    /* ---------- konfirmasi sebelum form tertentu dikirim (batalkan pesanan, kosongkan keranjang) ---------- */
    function aktifkanKonfirmasi() {
        var daftar = document.querySelectorAll('form[data-konfirmasi]');
        for (var i = 0; i < daftar.length; i++) {
            daftar[i].addEventListener('submit', function (ev) {
                if (!window.confirm(this.getAttribute('data-konfirmasi'))) {
                    ev.preventDefault();
                }
            });
        }
    }

    /* ---------- panel beli di detail produk: tombol +/-, subtotal langsung, status memuat ---------- */
    function aktifkanPanelBeli() {
        var form = document.querySelector('[data-beli]');
        if (!form) { return; }

        var kolom    = form.querySelector('input[name="jumlah"]');
        var subtotal = form.querySelector('[data-subtotal]');
        var harga    = parseInt(form.getAttribute('data-harga'), 10) || 0;
        var maks     = parseInt(kolom.max, 10) || 1;
        var tombolMin = form.querySelector('[data-langkah="-1"]');
        var tombolTambah = form.querySelector('[data-langkah="1"]');

        // jaga angka tetap di antara 1 dan stok, lalu perbarui subtotal dan tombol +/-
        function perbarui() {
            var n = parseInt(kolom.value, 10);
            if (isNaN(n) || n < 1) { n = 1; }
            if (n > maks) { n = maks; }
            kolom.value = n;
            subtotal.textContent = 'Rp ' + (n * harga).toLocaleString('id-ID');
            tombolMin.disabled = (n <= 1);
            tombolTambah.disabled = (n >= maks);
        }

        form.addEventListener('click', function (ev) {
            var tombol = ev.target.closest('[data-langkah]');
            if (!tombol) { return; }
            kolom.value = (parseInt(kolom.value, 10) || 1) + parseInt(tombol.getAttribute('data-langkah'), 10);
            perbarui();
        });
        kolom.addEventListener('change', perbarui);

        // setelah dikirim, tombol berubah jadi "memuat" supaya tidak terklik dua kali
        form.addEventListener('submit', function () {
            var tombol = form.querySelector('.tombol-keranjang');
            tombol.classList.add('memuat');
            tombol.querySelector('span').textContent = 'Menambahkan...';
        });

        // kalau user menekan tombol kembali, kembalikan tombol ke keadaan normal
        window.addEventListener('pageshow', function () {
            var tombol = form.querySelector('.tombol-keranjang');
            tombol.classList.remove('memuat');
            tombol.querySelector('span').textContent = 'Tambah ke keranjang';
        });

        perbarui();
    }

    aktifkanKatalog();
    aktifkanDialogHapus();
    aktifkanFormProduk();
    aktifkanLihatSandi();
    aktifkanToast();
    aktifkanKonfirmasi();
    aktifkanPanelBeli();
})();