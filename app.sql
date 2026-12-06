-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2026 pada 06.46
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_glowieaa3`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `pesanan_id` int(10) UNSIGNED NOT NULL,
  `produk_id` int(10) UNSIGNED DEFAULT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `nama_produk`, `harga`, `jumlah`, `subtotal`) VALUES
(1, 1, 17, 'Hada Labo Shirojyun Ultimate Whitening Face Wash', 42000, 1, 42000),
(2, 1, 23, 'Anua Peach 70 Niacin Serum', 98000, 1, 98000),
(3, 2, NULL, 'Azarine Calm My Acne Sunscreen Moisturiser', 42000, 1, 42000),
(4, 2, 3, 'Finally Found You! Hyd-Rice-ing & Brightening Essence Booster', 79000, 1, 79000),
(5, 3, 14, 'Glad2Glow Peach Retinol Brightening Micellar Water', 45000, 1, 45000),
(6, 3, 23, 'Anua Peach 70 Niacin Serum', 98000, 1, 98000),
(7, 4, 44, 'Azzura Compact Powder All Day Matte Finish', 38000, 1, 38000),
(8, 4, 53, 'Dazzle Me 24/7 Cover Cushion', 59000, 1, 59000),
(9, 4, 36, 'Barenbliss Roll To Volume Mascara (Pink Edition)', 69000, 1, 69000),
(10, 4, 40, 'Dazzle Me Get a Grip! Makeup Setting Spray', 42000, 1, 42000),
(11, 5, 19, 'COSRX Low pH Good Morning Gel Cleanser', 95000, 1, 95000),
(12, 6, NULL, 'Wardah Perfect Bright Bright + Oil Control Creamy Foam', 28000, 1, 28000),
(13, 7, 42, 'Hanasui Perfect Fit Powder Foundation', 45000, 1, 45000),
(14, 8, 51, 'Skintific Cover All Perfect Cushion', 98000, 1, 98000),
(15, 8, 47, 'PIXY Airy Blur-Fit Loose Powder', 42000, 1, 42000),
(16, 9, 9, 'Glad2Glow Pomegranate 5% Niacinamide Brightening Moisturizer (Mini)', 45000, 1, 45000),
(17, 9, 22, 'SKIN1004 Madagascar Centella Ampoule', 92000, 1, 92000),
(18, 10, 3, 'Finally Found You! Hyd-Rice-ing & Brightening Essence Booster', 79000, 1, 79000),
(19, 10, 28, 'SKIN1004 Madagascar Centella Hyalu-Cica Water-Fit Sun Serum', 96000, 1, 96000),
(20, 11, 19, 'COSRX Low pH Good Morning Gel Cleanser', 95000, 1, 95000),
(21, 12, 20, 'SKIN1004 Madagascar Centella Poremizing Deep Cleansing Foam', 89000, 1, 89000),
(22, 13, 21, 'Facetology Real Oat Triple Care Facial Gel Cleanser', 75000, 1, 75000),
(23, 14, 8, 'Glad2Glow Pomegranate Niacinamide Brightening Moisturizer', 65000, 1, 65000),
(24, 15, 64, 'Emina Water UV Gel SPF 50 PA++++', 40000, 1, 40000),
(25, 16, 8, 'Glad2Glow Pomegranate Niacinamide Brightening Moisturizer', 65000, 1, 65000),
(26, 16, 23, 'Anua Peach 70 Niacin Serum', 98000, 1, 98000),
(27, 17, 36, 'Barenbliss Roll To Volume Mascara (Pink Edition)', 69000, 1, 69000),
(28, 18, 21, 'Facetology Real Oat Triple Care Facial Gel Cleanser', 75000, 1, 75000),
(29, 19, 23, 'Anua Peach 70 Niacin Serum', 98000, 1, 98000),
(30, 20, 56, 'Peripera Pure Blushed Sunshine Cheek', 75000, 1, 75000),
(31, 21, 20, 'SKIN1004 Madagascar Centella Poremizing Deep Cleansing Foam', 89000, 1, 89000),
(32, 22, 13, 'Emina Low pH Micellar Water Hyalu Bright & Smooth', 38000, 1, 38000),
(33, 23, 17, 'Hada Labo Shirojyun Ultimate Whitening Face Wash', 42000, 1, 42000),
(34, 24, 40, 'Dazzle Me Get a Grip! Makeup Setting Spray', 42000, 1, 42000),
(35, 25, 32, 'Dazzle Me Lock & Pop Mascara', 45000, 1, 45000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `peran` enum('admin','anggota') NOT NULL DEFAULT 'anggota',
  `hash_sandi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `nama`, `peran`, `hash_sandi`) VALUES
(1, 'admin', 'admin glowieaa', 'admin', '$2y$10$qzXLK6QvoZksTEmGA/H9UOid91kYkzxrAjShmxNXmtSP9d48SsugS'),
(2, 'liyaa', 'liya', 'anggota', '$2y$10$vOZrvacztBNHUKBAL5MP0eLx1OTP378uYkVOOgY1IpqssQpLoauKW'),
(3, 'chava', 'chava', 'anggota', '$2y$10$8RiLsfNB6Ws/v/9vydCHfOlUToCxp2Xg1uyOZRYarmlVVzkSQwFtm'),
(4, 'abel', 'abelie', 'anggota', '$2y$10$vjXmE1Lt9cYHK1AnSyy0Ou2HHSuC.F/WZD9vmnDUcgpOX9sQ8uDCy'),
(5, 'bibble', 'bibble bee', 'anggota', '$2y$10$tzs7Pysmj74oYgMt57UsX.3h7N4YzhPxU8zD0b45EGOTsWtnk3y/C'),
(6, 'Najel', 'Najel Kai', 'anggota', '$2y$10$gUq11cUgVf1E/CePNbrjnuHuA4VwJ//wv5ee0M8Aa/cVYAUql2qlu'),
(7, 'Chauliyaa', 'Nova Chauliya', 'anggota', '$2y$10$0y9qjwj5DC5PybchrI.e2eek/M72.RNhHpO2dnDWfkGoWE08M.0KS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `pengguna_id` int(10) UNSIGNED NOT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `metode_bayar` enum('transfer','ewallet','cod') NOT NULL DEFAULT 'transfer',
  `nama_penerima` varchar(100) NOT NULL DEFAULT '',
  `no_hp` varchar(20) NOT NULL DEFAULT '',
  `alamat` text DEFAULT NULL,
  `estimasi_tiba` date DEFAULT NULL,
  `diterima_pada` datetime DEFAULT NULL,
  `status` enum('diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'diproses',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `pengguna_id`, `total`, `metode_bayar`, `nama_penerima`, `no_hp`, `alamat`, `estimasi_tiba`, `diterima_pada`, `status`, `created_at`) VALUES
(1, 3, 140000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-14 12:01:27'),
(2, 3, 121000, 'transfer', '', '', NULL, NULL, NULL, 'dibatalkan', '2026-11-14 12:05:45'),
(3, 2, 143000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-14 13:51:31'),
(4, 4, 208000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-15 15:59:24'),
(5, 2, 95000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-15 16:03:14'),
(6, 2, 28000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-15 16:05:27'),
(7, 2, 45000, 'transfer', '', '', NULL, NULL, NULL, 'dibatalkan', '2026-11-15 16:09:47'),
(8, 2, 140000, 'ewallet', '', '', NULL, NULL, NULL, 'selesai', '2026-11-15 16:24:39'),
(9, 5, 137000, 'transfer', '', '', NULL, NULL, NULL, 'selesai', '2026-11-15 16:29:03'),
(10, 6, 175000, 'ewallet', 'Najel Kai', '08334583905', 'Jl. Blater No. 19, Kalimanah, Purbalingga, Jawa Tengah', NULL, NULL, 'selesai', '2026-11-15 16:55:15'),
(11, 3, 95000, 'cod', 'chava', '08956723465', 'Jl. Malioboro No. 02, Yogyakarta', NULL, NULL, 'dibatalkan', '2026-11-15 17:24:01'),
(12, 3, 89000, 'ewallet', 'chava', '08956723465', 'Jl. Malioboro No. 02, Yogyakarta', NULL, NULL, 'selesai', '2026-11-15 17:24:56'),
(13, 2, 75000, 'transfer', 'liya', '0812345678', 'Perum Red Prem, No.31, Surabaya', NULL, NULL, 'selesai', '2026-11-15 17:39:04'),
(14, 2, 65000, 'ewallet', 'liya', '0812345678', 'Perum Red Prem, No.31, Surabaya', NULL, NULL, 'selesai', '2026-11-15 17:41:01'),
(15, 2, 40000, 'ewallet', 'liya', '0812345678', 'Perum Red Prem, No.31, Surabaya', '2026-11-19', NULL, 'selesai', '2026-11-16 00:46:36'),
(16, 5, 163000, 'transfer', 'bibble bee', '087864359021', 'Jl. Jati Indah No. 10, Jakarta Barat', '2026-11-19', NULL, 'selesai', '2026-11-16 00:55:40'),
(17, 5, 69000, 'ewallet', 'bibble bee', '087864359021', 'Jl. Jati Indah No. 10, Jakarta Barat', '2026-11-19', '2026-11-16 08:03:06', 'selesai', '2026-11-16 01:02:22'),
(18, 2, 75000, 'ewallet', 'liya', '0812345678', 'Perum Red Prem, No.31, Surabaya', '2026-11-23', '2026-11-20 19:59:28', 'selesai', '2026-11-20 12:58:54'),
(19, 2, 98000, 'transfer', 'liya', '0812345678', 'Perum Red Prem, No.31, Surabaya', '2026-12-01', NULL, 'dikirim', '2026-11-28 02:43:00'),
(20, 7, 75000, 'ewallet', 'Nova Chauliya', '080987654321', 'Kalimanah,  Purbalingga', '2026-12-01', '2026-11-28 11:12:19', 'selesai', '2026-11-28 04:02:57'),
(21, 7, 89000, 'cod', 'Nova Chauliya', '080987654321', 'Kalimanah, Purbalingga', '2026-12-03', '2026-11-30 12:00:55', 'selesai', '2026-11-30 05:00:16'),
(22, 7, 38000, 'transfer', 'Nova Chauliya', '080987654321', 'Kalimanah, Purbalingga', '2026-12-03', NULL, 'dikirim', '2026-11-30 05:01:26'),
(23, 7, 42000, 'transfer', 'Nova Chauliya', '080987654321', 'Kalimanah, Purbalingga', NULL, NULL, 'dibatalkan', '2026-11-30 05:08:49'),
(24, 7, 42000, 'ewallet', 'Nova Chauliya', '080987654321', 'Kalimanah, Purbalingga', NULL, NULL, 'dibatalkan', '2026-11-30 05:12:15'),
(25, 7, 45000, 'cod', 'Nova Chauliya', '080987654321', 'Kalimanah, Purbalingga', '2026-12-03', NULL, 'dikirim', '2026-11-30 05:12:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(10) UNSIGNED NOT NULL,
  `pengguna_id` int(10) UNSIGNED NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` enum('Skincare','Makeup') NOT NULL,
  `sub_kategori` varchar(50) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `pengguna_id`, `nama_produk`, `kategori`, `sub_kategori`, `harga`, `deskripsi`, `stok`, `gambar`, `created_at`) VALUES
(1, 1, 'Azarine Moisture Rich Hydrating Toner', 'Skincare', 'Toner', 65000, 'Toner dengan kandungan Aquaxyl, Hyaluronic Acid, dan Panthenol untuk melembapkan, menenangkan, serta melindungi skin barrier.', 12, 'tonerazarine.jpeg', '2026-11-14 11:58:24'),
(2, 1, 'Skintific 4D Hyaluronic Acid Barrier Essence Toner', 'Skincare', 'Toner', 89000, 'Essence toner berteknologi 4D Hyaluronic Acid untuk hidrasi intensif, memperbaiki skin barrier yang rusak, dan menenangkan kulit.', 0, 'tonerskintific.jpeg', '2026-11-14 11:58:24'),
(3, 1, 'Finally Found You! Hyd-Rice-ing & Brightening Essence Booster', 'Skincare', 'Toner', 79000, 'Essence booster pencerah dengan ekstrak beras untuk menghidrasi secara mendalam dan membuat kulit tampak glowing natural.', 4, 'tonerffy.jpeg', '2026-11-14 11:58:24'),
(4, 1, 'Anua Rice 70+ Ceramide Glow Milky Toner', 'Skincare', 'Toner', 95000, 'Milky toner dengan 70% ekstrak air dedak beras dan ceramide untuk menutrisi kulit kering dan memberikan efek kilau sehat seketika.', 18, 'toneranua70.jpeg', '2026-11-14 11:58:24'),
(5, 1, 'Anua Heartleaf 77 Soothing Toner', 'Skincare', 'Toner', 92000, 'Toner legendaris dengan 77% ekstrak Heartleaf (Houttuynia Cordata) yang sangat ampuh menenangkan kulit kemerahan dan beruntusan.', 0, 'toneranua77.jpeg', '2026-11-14 11:58:24'),
(6, 1, 'SKIN1004 Madagascar Centella Toning Toner', 'Skincare', 'Toner', 85000, 'Toner eksfoliasi lembut dengan ekstrak murni Centella Asiatica dari Madagascar dan PHA untuk mengangkat sel kulit mati tanpa iritasi.', 25, 'toner1004.jpeg', '2026-11-14 11:58:24'),
(7, 1, 'Skintific MSH Niacinamide Brightening Moisture Gel (Pump)', 'Skincare', 'Moisturizer', 95000, 'Moisturizer dengan tekstur gel ringan yang dilengkapi MSH Niacinamide dan 5X Ceramide untuk mencerahkan dan merawat skin barrier.', 20, 'moistskintific.jpeg', '2026-11-14 11:58:24'),
(8, 1, 'Glad2Glow Pomegranate Niacinamide Brightening Moisturizer', 'Skincare', 'Moisturizer', 65000, 'Moisturizer dengan ekstrak Pomegranate dan Niacinamide untuk membantu mencerahkan kulit kusam sekaligus melembapkan.', 13, 'moistg2g.jpeg', '2026-11-14 11:58:24'),
(9, 1, 'Glad2Glow Pomegranate 5% Niacinamide Brightening Moisturizer (Mini)', 'Skincare', 'Moisturizer', 45000, 'Ukuran travel-friendly dari moisturizer pencerah Glad2Glow untuk kulit glowing praktis di mana saja.', 24, 'moistg2gkecilpink.jpeg', '2026-11-14 11:58:24'),
(11, 1, 'Skintific MSH Niacinamide Brightening Moisture Gel (Jar 30g)', 'Skincare', 'Moisturizer', 78000, 'Moisturizer pencerah kemasan jar ukuran 30g dengan kandungan aktif untuk menyamarkan noda hitam dan mencerahkan warna kulit.', 10, 'moistskintifickecil.jpeg', '2026-11-14 11:58:24'),
(12, 1, 'Glad2Glow Centella Allantoin Soothing Gel Moisturizer', 'Skincare', 'Moisturizer', 62000, 'Moisturizer soothing gel dengan Centella Asiatica dan Allantoin, sangat cocok untuk meredakan kulit sensitif, meradang, dan berjerawat.', 18, 'moistg2gijo.jpeg', '2026-11-14 11:58:24'),
(13, 1, 'Emina Low pH Micellar Water Hyalu Bright & Smooth', 'Skincare', 'Micellar Water', 38000, 'Micellar water dengan pH seimbang, diperkaya ekstrak Hyaluronic Acid dan Alpha Arbutin untuk membersihkan makeup sekaligus mencerahkan kulit.', 24, 'mwemina.jpeg', '2026-11-14 11:58:24'),
(14, 1, 'Glad2Glow Peach Retinol Brightening Micellar Water', 'Skincare', 'Micellar Water', 45000, 'Pembersih makeup harian dengan ekstrak buah peach dan kandungan pencerah untuk mengangkat kotoran secara maksimal tanpa membuat kulit kering.', 0, 'mwg2g.jpeg', '2026-11-14 11:58:24'),
(15, 1, 'NPURE Acne Power Clear Micellar Water', 'Skincare', 'Micellar Water', 69000, 'Micellar water khusus kulit berjerawat dengan kandungan Organic Centella Asiatica dan Salicylic Acid untuk membersihkan sekaligus merawat kulit berjerawat.', 15, 'mwnpure.jpeg', '2026-11-14 11:58:24'),
(17, 1, 'Hada Labo Shirojyun Ultimate Whitening Face Wash', 'Skincare', 'Face Wash', 42000, 'Sabun pembersih wajah dengan Arbutin dan Vitamin C untuk mengangkat kotoran sekaligus mencerahkan warna kulit secara merata.', 24, 'fwhadalabo.jpeg', '2026-11-14 11:58:24'),
(18, 1, 'Scora Salicylic Acid Gentle Low pH Cleanser', 'Skincare', 'Face Wash', 49000, 'Cleanser lembut dengan kandungan Salicylic Acid ber-pH seimbang untuk membersihkan pori-pori, menenangkan kemerahan, dan merawat kulit berjerawat.', 0, 'fwscora.jpeg', '2026-11-14 11:58:24'),
(19, 1, 'COSRX Low pH Good Morning Gel Cleanser', 'Skincare', 'Face Wash', 95000, 'Gel cleanser legendaris yang bersifat mild acidic, sangat efektif membersihkan kulit sensitif dan mempertahankan kelembapan alami kulit.', 14, 'fwcosrx.jpeg', '2026-11-14 11:58:24'),
(20, 1, 'SKIN1004 Madagascar Centella Poremizing Deep Cleansing Foam', 'Skincare', 'Face Wash', 89000, 'Pembersih wajah mendalam dengan ekstrak murni Centella Asiatica dari Madagascar dan Pink Salt untuk membersihkan pori serta menenangkan kulit.', 16, 'fw1004.jpeg', '2026-11-14 11:58:24'),
(21, 1, 'Facetology Real Oat Triple Care Facial Gel Cleanser', 'Skincare', 'Face Wash', 75000, 'Gel cleanser dengan ekstrak Oat untuk merawat skin barrier, menenangkan kulit sensitif, dan membersihkan tanpa membuat kulit terasa tertarik.', 20, 'fwfacetology.jpeg', '2026-11-14 11:58:24'),
(22, 1, 'SKIN1004 Madagascar Centella Ampoule', 'Skincare', 'Serum', 92000, 'Ampoule murni dengan 100% ekstrak Centella Asiatica dari Madagascar untuk menenangkan kulit iritasi, memperbaiki skin barrier, dan menghidrasi secara optimal.', 19, 'serumampoule.jpeg', '2026-11-14 11:58:24'),
(23, 1, 'Anua Peach 70 Niacin Serum', 'Skincare', 'Serum', 98000, 'Serum pencerah dengan 70% ekstrak buah persik dan Niacinamide untuk mengatasi kulit kusam, meratakan warna kulit, dan memberikan efek glass skin.', 11, 'serumanua.jpeg', '2026-11-14 11:58:24'),
(24, 1, 'Hanasui Vitamin C + Collagen Serum', 'Skincare', 'Serum', 26000, 'Serum pencerah ekonomis dengan kombinasi Vitamin C dan Collagen untuk meningkatkan elastisitas kulit dan mencerahkan wajah kusam.', 35, 'serumhanasui.jpeg', '2026-11-14 11:58:24'),
(25, 1, 'Innisfree Green Tea Enzyme Vitamin C Brightening Serum', 'Skincare', 'Serum', 99000, 'Serum pencerah ganda dengan ekstrak green tea enzyme dan vitamin C untuk menyamarkan noda hitam serta menghaluskan tekstur kulit.', 10, 'seruminnisfree.jpeg', '2026-11-14 11:58:24'),
(26, 1, 'NPURE CICA Biome Acne Serum Essence', 'Skincare', 'Serum', 79000, 'Serum essence khusus kulit berjerawat dengan formula CICA Biome untuk merawat keseimbangan mikrobioma kulit dan menenangkan kemerahan.', 18, 'serumnpure.jpeg', '2026-11-14 11:58:24'),
(27, 1, 'Skintific 10% Niacinamide Brightening Serum', 'Skincare', 'Serum', 95000, 'Serum dengan kandungan 10% Niacinamide grade tinggi yang diperkaya Alpha Arbutin dan Ceramide untuk mencerahkan kilat serta memudarkan bekas jerawat.', 25, 'serumskintific.jpeg', '2026-11-14 11:58:24'),
(28, 1, 'SKIN1004 Madagascar Centella Hyalu-Cica Water-Fit Sun Serum', 'Skincare', 'Sunscreen', 96000, 'Sunscreen berbentuk serum dengan SPF50+ PA++++, memadukan Hyaluronic Acid dan Centella Asiatica untuk perlindungan maksimal sekaligus menenangkan kulit.', 21, 'ss1004.jpeg', '2026-11-14 11:58:24'),
(29, 1, 'Anessa Perfect UV Sunscreen Skincare Milk', 'Skincare', 'Sunscreen', 99000, 'Sunscreen milk andalan dengan teknologi perlindungan cuaca panas dan keringat, dilengkapi skincare ingredients agar kulit tetap lembap.', 12, 'ssannesa.jpeg', '2026-11-14 11:58:24'),
(31, 1, 'Facetology Triple Care Sunscreen', 'Skincare', 'Sunscreen', 79000, 'Hybrid sunscreen dengan SPF 40 PA+++ yang memberikan perlindungan terhadap UV A, UV B, dan Blue Light, sekaligus mencerahkan dan menenangkan kulit.', 28, 'ssfacetology.jpeg', '2026-11-14 11:58:24'),
(32, 1, 'Dazzle Me Lock & Pop Mascara', 'Makeup', 'Maskara', 45000, 'Maskara dengan warna hitam pekat dan formula tahan lama untuk melentikkan serta memberi volume pada bulu mata seketika.', 19, 'maskaradazzleme.jpeg', '2026-11-14 11:58:24'),
(33, 1, 'Barenbliss Roll To Volume Mascara', 'Makeup', 'Maskara', 69000, 'Maskara dengan serat brush inovatif untuk bulu mata yang tampak lebih panjang, lentik natural, dan anti-luntur seharian.', 15, 'maskarabnb.jpeg', '2026-11-14 11:58:24'),
(34, 1, 'O.TWO.O Gold Mascara Waterproof', 'Makeup', 'Maskara', 48000, 'Maskara waterproof berformula ringan yang memberikan efek cetar, menebalkan, dan membuat bulu mata lentik tanpa gumpalan.', 25, 'maskaraotwoo.jpeg', '2026-11-14 11:58:24'),
(35, 1, 'Maybelline The Hypercurl Mascara', 'Makeup', 'Maskara', 75000, 'Maskara legendaris yang tahan air hingga 24 jam untuk bulu mata super lentik dan tebal alami sepanjang hari.', 30, 'maskaramakeover.jpeg', '2026-11-14 11:58:24'),
(36, 1, 'Barenbliss Roll To Volume Mascara (Pink Edition)', 'Makeup', 'Maskara', 69000, 'Edisi spesial maskara barenbliss dengan kemasan pink manis untuk hasil akhir bulu mata lentik bervolume maksimal.', 16, 'maskarabnb2.jpeg', '2026-11-14 11:58:24'),
(37, 1, 'Sea Makeup Stayput Prime & Set Acne Setting Spray', 'Makeup', 'Setting Spray', 65000, 'Setting spray khusus kulit berjerawat untuk mengunci makeup agar tahan lama sekaligus merawat kulit yang meradang.', 20, 'setsprayseamakeup.jpeg', '2026-11-14 11:58:24'),
(38, 1, 'Luxcrime Glow-Getter Dewy Setting Spray', 'Makeup', 'Setting Spray', 79000, 'Setting spray dengan hasil akhir dewy glowing, menjaga kelembapan kulit dan membuat makeup menempel sempurna seharian.', 15, 'setsprayluxcrime.jpeg', '2026-11-14 11:58:24'),
(39, 1, 'Make Over Powerstay Fix & Matte Setting Spray', 'Makeup', 'Setting Spray', 89000, 'Setting spray dengan formula oil control tinggi untuk menjaga makeup bebas kilap dan tahan hingga berjam-jam.', 12, 'setspraymakeover.jpeg', '2026-11-14 11:58:24'),
(40, 1, 'Dazzle Me Get a Grip! Makeup Setting Spray', 'Makeup', 'Setting Spray', 42000, 'Setting spray ringan dengan formula pengunci makeup yang tahan lama serta mengontrol minyak berlebih di wajah.', 24, 'setspraydazzleme.jpeg', '2026-11-14 11:58:24'),
(41, 1, 'Studio Tropik DreamSetter Pollution Protection Setting Spray', 'Makeup', 'Setting Spray', 95000, 'Setting spray andalan yang mengunci riasan sekaligus melindungi kulit dari polusi debu dan kotoran sehari-hari.', 18, 'setspraystudiotropik.jpeg', '2026-11-14 11:58:24'),
(42, 1, 'Hanasui Perfect Fit Powder Foundation', 'Makeup', 'Compact Powder', 45000, 'Kombinasi foundation dan bedak padat dengan hasil akhir natural, menyamarkan pori-pori, dan terasa ringan di wajah.', 25, 'bphanasui.jpeg', '2026-11-14 11:58:24'),
(43, 1, 'Glad2Glow Powder Foundation', 'Makeup', 'Compact Powder', 52000, 'Bedak padat dengan coverage medium-to-full yang praktis, mengontrol minyak, dan membuat kulit tampak halus mulus.', 20, 'bpg2g.jpeg', '2026-11-14 11:58:24'),
(44, 1, 'Azzura Compact Powder All Day Matte Finish', 'Makeup', 'Compact Powder', 38000, 'Bedak padat dengan kandungan Amazonian Clay & Hyaluronic Acid, memberikan hasil akhir matte seharian tanpa membuat kulit kering.', 29, 'bpazzura.jpeg', '2026-11-14 11:58:24'),
(45, 1, 'OMG Coverlast Compact Powder', 'Makeup', 'Compact Powder', 29000, 'Bedak padat tahan lama dengan oil control formula yang menjaga riasan tetap segar dan bebas kilap sepanjang hari.', 35, 'bpomg.jpeg', '2026-11-14 11:58:24'),
(46, 1, 'Luxcrime Blur & Cover Compact Powder', 'Makeup', 'Compact Powder', 89000, 'Bedak padat mewah berformula blur effect untuk menyamarkan ketidaksempurnaan wajah dan pori-pori seketika.', 15, 'bpluxcrime.jpeg', '2026-11-14 11:58:24'),
(47, 1, 'PIXY Airy Blur-Fit Loose Powder', 'Makeup', 'Loose Powder', 42000, 'Bedak tabur ringan dengan teknologi blur-fit untuk menyamarkan pori-pori dan memberikan hasil akhir halus seperti filter.', 21, 'lppixy.jpeg', '2026-11-14 11:58:24'),
(48, 1, 'Dazzle Me Better Than Filter Loose Powder', 'Makeup', 'Loose Powder', 39000, 'Bedak tabur transparan yang mengontrol minyak berlebih, mengunci makeup, dan membuat wajah tampak mulus alami.', 28, 'lpdazzleme.jpeg', '2026-11-14 11:58:24'),
(49, 1, 'Barenbliss Soul-Matte Loose Powder', 'Makeup', 'Loose Powder', 69000, 'Bedak tabur aroma buah yang halus dengan formula matte natural untuk mengontrol sebum dan menjaga riasan tetap fresh.', 18, 'lpbnb.jpeg', '2026-11-14 11:58:24'),
(50, 1, 'Azzura Loose Powder', 'Makeup', 'Loose Powder', 35000, 'Bedak tabur ringan untuk sehari-hari, mengontrol kilap wajah, dan membuat kulit terasa lembut sepanjang hari.', 25, 'lpazzura.jpeg', '2026-11-14 11:58:24'),
(51, 1, 'Skintific Cover All Perfect Cushion', 'Makeup', 'Cushion', 98000, 'Cushion dengan coverage tinggi berteknologi 3D Peptide and Ceramide, menutup noda sempurna dan tahan lama.', 17, 'cushionskintific.jpeg', '2026-11-14 11:58:24'),
(52, 1, 'Somethinc Copy Paste Breathable Mesh Cushion', 'Makeup', 'Cushion', 95000, 'Cushion lokal berpori mikro yang ringan di kulit, memberikan hasil akhir flawless seharian tanpa menyumbat pori.', 15, 'cushionsomethinc.jpeg', '2026-11-14 11:58:24'),
(53, 1, 'Dazzle Me 24/7 Cover Cushion', 'Makeup', 'Cushion', 59000, 'Cushion ringan untuk samarkan noda hitam dan kemerahan dengan hasil natural glowing tahan seharian.', 24, 'cushiondazzleme.jpeg', '2026-11-14 11:58:24'),
(54, 1, 'Wardah Colorfit Perfect Glow Cushion', 'Makeup', 'Cushion', 85000, 'Cushion glowing dengan SkinMatch Technology yang menyatu sempurna dengan warna kulit serta melembapkan.', 20, 'cushionwardah.jpeg', '2026-11-14 11:58:24'),
(55, 1, 'Glad2Glow Perfect Cover Cushion', 'Makeup', 'Cushion', 68000, 'Cushion berformula ringan dengan high coverage untuk menutupi ketidaksempurnaan wajah seketika.', 22, 'cushiong2g.jpeg', '2026-11-14 11:58:24'),
(56, 1, 'Peripera Pure Blushed Sunshine Cheek', 'Makeup', 'Blush', 75000, 'Blush on powder dengan warna pastel lembut yang memberikan rona pipi segar merona ala idola K-Pop.', 19, 'blushperipera.jpeg', '2026-11-14 11:58:24'),
(57, 1, 'Barenbliss Moist Mochi Paste Powder Blush', 'Makeup', 'Blush', 62000, 'Blush on bertekstur unik seperti mochi yang mudah dibaurkan dan memberikan efek pipi merona natural sepanjang hari.', 25, 'blushbnb.jpeg', '2026-11-14 11:58:24'),
(58, 1, 'Rare Beauty Soft Pinch Liquid Blush', 'Makeup', 'Blush', 99000, 'Liquid blush mewah berpigmentasi tinggi, memberikan rona segar tahan lama hanya dengan satu titik aplikator.', 10, 'blushrarebeauty.jpeg', '2026-11-14 11:58:24'),
(59, 1, 'Pixi On-the-Glow Blush', 'Makeup', 'Blush', 89000, 'Blush on berbentuk stick praktis yang melembapkan kulit sekaligus memberikan warna pipi glowing sehat seketika.', 14, 'blushpixy.jpeg', '2026-11-14 11:58:24'),
(60, 1, 'Sea Makeup Ace Flush Liquid Blush', 'Makeup', 'Blush', 55000, 'Liquid blush ringan khusus kulit berminyak dan berjerawat, mudah diratakan dan tidak menggeser base makeup.', 30, 'blushseamakeup.jpeg', '2026-11-14 11:58:24'),
(61, 1, 'Skintific 12% AHA BHA PHA LHA Peeling Solution', 'Skincare', 'Serum', 85000, 'Serum eksfoliasi intensif untuk mengangkat sel kulit mati, membersihkan pori-pori tersumbat, dan meratakan tekstur wajah secara menyeluruh namun tetap aman dan nyaman untuk skin barrier.', 0, 'produk_b53653bc9293.jpeg', '2026-11-15 14:29:26'),
(62, 1, 'Skintific Bright Fit Serum Sunscreen SPF 50 PA++++', 'Skincare', 'Sunscreen', 55000, 'Serum sunscreen bertekstur ringan yang diperkaya dengan Niacinamide,  Alpha Arbutin, dan TXA. Efektif melindungi kulit dari sinar UV sekaligus membantu mencerahkan dan meratakan warna kulit.', 10, 'produk_d4c5a2310f05.jpeg', '2026-11-15 17:18:21'),
(63, 1, 'Wardah UV Shield Acne Calming Sunscreen Moisturizer SPF 35 PA+++', 'Skincare', 'Sunscreen', 35000, 'Tabir surya sekaligus pelembap yang diformulasikan khusus untuk kulit berjerawat dan kemerahan. Mengandung Salicylic Acid, Panthenol, serta Allantoin untuk menenangkan kulit berjerawat.', 15, 'produk_e9573a1c16aa.jpeg', '2026-11-15 17:20:55'),
(64, 1, 'Emina Water UV Gel SPF 50 PA++++', 'Skincare', 'Sunscreen', 40000, 'Gel perlindungan matahari dengan formula yang ringan di kulit. Diperkaya dengan kandungan SymWhite 377+ yang membantu mencerahkan sekaligus melindungi kulit dari paparan sinar matahari.', 16, 'produk_9ce855bde3b0.jpeg', '2026-11-15 17:21:46'),
(65, 1, 'Sunscreen Wardah', 'Skincare', 'Sunscreen', 50000, 'physical sunscreen wardah terbaru dengan spf 50 PA+++', 10, 'default.jpg', '2026-11-28 04:19:46');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`);

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
