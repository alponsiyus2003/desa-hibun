-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Jan 2026 pada 13.23
-- Versi server: 10.4.25-MariaDB
-- Versi PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `desa_hibun`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `agama_desa`
--

CREATE TABLE `agama_desa` (
  `id` int(11) NOT NULL,
  `desa` varchar(100) NOT NULL,
  `agama` varchar(50) NOT NULL,
  `laki_laki` int(11) DEFAULT 0,
  `perempuan` int(11) DEFAULT 0,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diupdate_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `agama_desa`
--

INSERT INTO `agama_desa` (`id`, `desa`, `agama`, `laki_laki`, `perempuan`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(31, 'PANCAROBA', 'Katolik', 10, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21'),
(32, 'SANGKU', 'Katolik', 0, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21'),
(33, 'TAPAH', 'Katolik', 0, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21'),
(34, 'CANGKOK MANIS', 'Katolik', 0, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21'),
(35, 'PANCAMAJU', 'Katolik', 0, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21'),
(36, 'SAIRI', 'Katolik', 0, 0, 'Heryanto Kawisen', '2025-10-27 10:07:21', '2025-10-27 10:07:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `apbdes`
--

CREATE TABLE `apbdes` (
  `id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `pendapatan` decimal(20,2) DEFAULT NULL,
  `belanja` decimal(20,2) DEFAULT NULL,
  `penerimaan` decimal(20,2) DEFAULT NULL,
  `pengeluaran` decimal(20,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `apbdes`
--

INSERT INTO `apbdes` (`id`, `tahun`, `pendapatan`, `belanja`, `penerimaan`, `pengeluaran`) VALUES
(1, 2025, '800000.00', '200000.00', '90000.00', '400000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `apbdesa`
--

CREATE TABLE `apbdesa` (
  `id_apbdesa` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `pendapatan` bigint(20) NOT NULL,
  `pembiayaan` bigint(20) NOT NULL,
  `total_pendapatan` bigint(20) NOT NULL,
  `dana_desa` bigint(20) NOT NULL,
  `alokasi_dana_desa` bigint(20) NOT NULL,
  `bhprd` bigint(20) NOT NULL,
  `total_belanja` bigint(20) NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_pada` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `apbdesa`
--

INSERT INTO `apbdesa` (`id_apbdesa`, `tahun`, `pendapatan`, `pembiayaan`, `total_pendapatan`, `dana_desa`, `alokasi_dana_desa`, `bhprd`, `total_belanja`, `lampiran`, `dibuat_oleh`, `dibuat_pada`, `update_pada`) VALUES
(15, 2022, 20000000000, 100000000, 20100000000, 1500000000, 120000000, 270000000, 1890000000, '1750121941_contoh_apbdesa.pdf', NULL, '2025-09-30 07:16:29', NULL),
(16, 2024, 2780000000, 2570000000, 5350000000, 220000000, 200000000, 123000000, 543000000, '1751507110_contoh_apbdesa.pdf', NULL, '2025-09-30 07:16:29', NULL),
(19, 2025, 850000000, 150000000, 1000000000, 400000000, 350000000, 250000000, 1000000000, '1751948603_apbdesa_2025.pdf', NULL, '2025-09-30 07:16:29', NULL),
(20, 2027, 100000000, 300000000, 400000000, 300000000, 100000000, 100000000, 500000000, '1759217761_contoh_apbdesa.pdf', 'Heryanto Kawisen', '2025-09-30 07:36:01', '2025-09-30 07:54:05'),
(22, 2029, 0, 0, 0, 0, 0, 0, 0, NULL, 'Heryanto Kawisen', '2026-01-18 16:01:52', '2026-01-18 16:01:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `belanja`
--

CREATE TABLE `belanja` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi_penjual` varchar(255) DEFAULT 'Desa Pancaroba',
  `ketersediaan_stok` enum('Stok Tersedia','Stok Terbatas','Pre-Order','Habis') DEFAULT 'Stok Tersedia',
  `nama_penjual` varchar(255) DEFAULT NULL,
  `kontak_wa` varchar(20) DEFAULT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `update_pada` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `belanja`
--

INSERT INTO `belanja` (`id`, `nama`, `slug`, `image`, `harga`, `deskripsi`, `lokasi_penjual`, `ketersediaan_stok`, `nama_penjual`, `kontak_wa`, `dibuat_oleh`, `update_pada`, `created_at`) VALUES
(2, '3 Dare Tradisional Serundeng', '3-dare-tradisional-serundeng', 'serundeng.jpg', 20000, 'Serundeng Original memiliki cita rasa klasik yang tak lekang oleh waktu. Dibuat dengan kombinasi kelapa parut sangrai dan bumbu pilihan. ﻿Hasilnya memiliki cita rasa gurih yang mencerminkan esensi masakan Indonesia.', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:30:01', '2025-05-28 07:58:09'),
(4, 'Sambal Ikan Seluang', 'sambal-ikan-seluang', 'img_683bc5c687cf83.74781502.jpeg', 19000, 'Sambal Ikan Seluang adalah hidangan khas Kalimantan Barat yang menggunakan ikan seluang, sejenis ikan kecil air tawar yang banyak ditemukan di daerah tersebut. Ikan seluang digoreng garing hingga renyah, lalu disajikan dengan sambal pedas berbumbu khas.', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:29:47', '2025-06-01 10:15:18'),
(5, 'Gulai Ayam', 'gulai-ayam', 'img_683bc660582cc4.81739962.jpeg', 21000, 'Gulai Ayam – Lezat, Gurih, dan Kaya Rempah\r\n\r\nNikmati kelezatan Gulai Ayam khas Nusantara, sajian istimewa dari potongan ayam empuk yang dimasak perlahan dengan santan kental dan rempah pilihan. Perpaduan kunyit, lengkuas, serai, dan cabai menciptakan kuah kuning yang harum, gurih, dan penuh rasa.\r\n\r\nCocok disajikan dengan nasi putih hangat, lontong, atau ketupat. Rasanya yang lezat dan menggugah selera membuat setiap suapan membawa kehangatan dan kenikmatan masakan rumahan yang otentik.', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:29:17', '2025-06-01 10:17:52'),
(6, 'Rendang Ayamku', 'rendang-ayamku', 'img_683bc6a571ac43.40249141.jpg', 18500, 'Rendang Ayam – Rempah Kaya, Rasa Juara\r\n\r\nLezatnya Rendang Ayam khas Nusantara hadir dengan cita rasa autentik yang kaya rempah dan menggoda selera. Ayam pilihan dimasak perlahan bersama santan dan bumbu khas seperti serai, lengkuas, cabai, kunyit, dan daun jeruk, hingga meresap sempurna dan beraroma harum.\r\n\r\nTekstur ayam yang empuk dipadukan dengan kuah rendang yang kental dan gurih menciptakan rasa yang nikmat, pedas, dan penuh kehangatan. Cocok disantap dengan nasi hangat kapan saja, di rumah atau saat jamuan istimewa.', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:28:52', '2025-06-01 10:19:01'),
(8, 'Tikar Bambu', 'tikar-bambu', 'img_686de862888644.65334435.jpg', 60000, 'Tikar anyaman bambu (tikar) kami menghadirkan kehangatan alam ke ruangan Anda. Ditenun secara manual dengan teknik turun-temurun, tikar ini tidak hanya kuat dan fleksibel, tetapi juga membawa nuansa tradisional yang autentik. Ideal untuk alas duduk, dekorasi lantai, atau alas piknik.', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:28:39', '2025-07-09 10:56:18'),
(9, 'Mangkuk Bambu', 'mangkuk-bambu', 'img_686de8a899a160.18754952.jpg', 20000, 'Mangkuk anyaman bambu kami adalah perpaduan sempurna antara fungsi dan seni kerajinan tradisional. Dibuat dengan tangan oleh pengrajin lokal, setiap mangkuk memiliki tekstur unik dari anyaman bambu alami yang kuat dan tahan lama. Cocok untuk menyajikan buah, camilan, atau sebagai dekorasi rumah bernuansa rustic.\r\n\r\n', 'Desa Pancaroba', 'Stok Tersedia', 'bapak alpon', '082150245843', NULL, '2025-11-12 09:28:29', '2025-07-09 10:57:28'),
(16, 'mangkuk', 'mangkuk ', 'img_6913ef3fbc2e93.35081871.png', 12000, 'jsjsnjnnnasn', 'ajjdkdkskks', 'Stok Tersedia', 'bapak alpon', '082150245843', 'Heryanto Kawisen', '2025-11-12 09:26:32', '2025-11-12 09:21:51'),
(17, 'aaaaaaa', 'nxnbsbnsbns', 'img_691d6cf7933b95.41891866.jpg', 12000, 'hjjjj', 'Desa Pancaroba', 'Stok Tersedia', 'alpon', '082150245843', 'Heryanto Kawisen', NULL, '2025-11-19 14:08:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `update_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `nama`, `slug`, `image`, `deskripsi`, `dibuat_oleh`, `created_at`, `update_pada`) VALUES
(5, 'Jembatan Gantung Desa Pancaroba Menggerakkan Potensi Wisata', 'jembatan-gantung-desa-pancaroba-menggerakkan-potensi-wisata', 'img_683651a002c891.91725186.jpg', 'Pembangunan jembatan gantung di Desa Pancaroba telah mempermudah mobilitas masyarakat dan meningkatkan potensi pertanian serta pariwisata lokal. Bupati Kubu Raya menyatakan bahwa jembatan ini tidak hanya memfasilitasi pertanian tetapi juga dapat menggerakkan potensi wisata desa.', NULL, '2025-05-28 06:58:24', NULL),
(7, 'Kegiatan Peningkatan Kapasitas', 'kegiatan-peningkatan-kapasitas', 'img_68365379ed7e51.75768299.jpg', 'Pada Rabu, 14 Mei 2025, Camat Sungai Ambawang, Jurin, secara resmi membuka dan memfasilitasi kegiatan tes tertulis bagi calon perangkat desa di Desa Pancaroba dan Desa Ampera. Kegiatan ini merupakan bagian dari proses seleksi untuk mengisi posisi perangkat desa yang kosong, dengan tujuan meningkatkan kualitas pelayanan publik di tingkat desa.\r\n\r\nTes tertulis ini dirancang untuk mengukur pemahaman calon perangkat desa terhadap berbagai aspek pemerintahan desa, termasuk peraturan perundang-undangan, tata kelola pemerintahan, dan pelayanan kepada masyarakat. Materi ujian mencakup topik-topik seperti struktur pemerintahan desa, tugas dan fungsi perangkat desa, serta prinsip-prinsip good governance. \r\nPemerintah Desa Bungko\r\n\r\nPelaksanaan tes ini menunjukkan komitmen pemerintah Kecamatan Sungai Ambawang dalam meningkatkan kapasitas dan profesionalisme aparatur desa. Dengan seleksi yang transparan dan kompetitif, diharapkan perangkat desa yang terpilih mampu menjalankan tugasnya dengan efektif dan efisien, serta memberikan pelayanan terbaik kepada masyarakat.', NULL, '2025-05-14 08:58:24', NULL),
(9, 'Pemerintahan Pontianak Melakukan Program Perhutanan Sosial', 'pemerintahan-pontianak-melakukan-program-perhutanan-sosial', 'img_686c7c8b160a81.77466349.jpg', 'Pemerintah Provinsi Kalimantan Barat melalui Dinas Lingkungan Hidup dan Kehutanan melakukan evaluasi program perhutanan sosial dan memberikan fasilitas kepada masyarakat Kabupaten Kapuas Hulu untuk mengelola hutan desa secara berkelanjutan. Evaluasi tersebut merupakan bagian dari program “Rimba Pakai Kemuka Ari,” yang telah berjalan selama dua tahun, dari Juni 2022 hingga Mei 2047.\r\n\r\nPj Gubernur Kalbar, Harisson, yang hadir dalam evaluasi di Pontianak pada Kamis, menyatakan bahwa program perhutanan sosial telah memberikan peluang bagi masyarakat untuk memanfaatkan hutan guna peningkatan ekonomi sambil menjaga kelestarian hutan sebagai sumber pendapatan yang berkelanjutan. Program ini memungkinkan masyarakat yang tinggal di sekitar kawasan hutan untuk mengelola hutan melalui lima skema: Hutan Desa, Hutan Kemasyarakatan, Hutan Tanaman Rakyat, Hutan Adat, dan Kemitraan Kehutanan.', NULL, '2025-07-08 09:03:55', NULL),
(10, 'Menyelamatkan Indonesia Dari jeretan Narkoba', 'menyelamatkan-indonesia-dari-jeretan-narkoba', 'img_686c7d28e3fbc1.71211525.png', 'KASUS narkoba yang terulang kembali menangkap tiga pria diduga mengedarkan narkotika jenis sabu-sabu, polda menyita 220 gram jenis sabu-sabu. Ketiga orang sudah ditangkap dalam operasi yang digelar di tepi jalan km 31,Desa pancaroba, kecamatan ambawang, kabupaten kubu raya pada rabu 5/3/2025 ungkap kepala bidang humas polda kalbar komisaris besar, Bayu suseno (Jpnn.com).\r\n\r\nPenangkapan ini terjadi setelah tim subdit II dan tim IT ditres, narkoba polda kalbar mendapatkan informasi adanya transaksi narkoba di lokasi tersebut, disamping itu tim juga menyelesaikan penyelidikan dan pemantauan di lapangan. Ketiga tersangka melakukan transaksi dan tim berhasil melakukan penyergapan pada tanggal 6/3/2025, dari barang bukti ada dua bungkus plastik berwarna cokelat yang berisi narkotika jenis sabu-sabu seberat 220 gram, dari hasil penyitaan tersangka ada unit telepon genggam dan satu unit mobil Toyota avanza berwarna hitam diduga untuk operasional peredaran narkotika.', NULL, '2025-07-08 09:06:33', NULL),
(11, 'Legislator DPRD Sekadau Imbau Masyarakat Cegah Stunting', 'legislator-dprd-sekadau-imbau-masyarakat-cegah-stunting', 'img_686c7db2daff17.17253331.jpeg', 'Anggota DPRD Sekadau Yuhilda Harahap mengajak masyarakat bersama mencegah stunting.\r\n\r\n“Mungkin sebagian masyarakat belum memahami istilah yang disebut stunting. Stunting adalah masalah kurang gizi kronis yang disebabkan oleh kurangnya asupan gizi dalam waktu yang cukup lama, sehingga mengakibatkan gangguan pertumbuhan pada anak yakni tinggi badan anak lebih rendah atau pendek (kerdil) dari standar usianya,” ungkap Yuhilda Harahap, Senin (5/6/2023).\r\n\r\n\r\n“Kondisi tubuh anak yang pendek seringkali dikatakan sebagai faktor keturunan (genetik) dari kedua orang tuanya, sehingga masyarakat banyak yang hanya menerima tanpa melakukan sesuatu untuk mencegahnya,” ungkap dia.Padahal seperti diketahui, genetika merupakan faktor determinan kesehatan yang paling kecil pengaruhnya bila dibandingkan dengan faktor perilaku, lingkungan (sosial, ekonomi, budaya, politik), dan pelayanan kesehatan.\r\n“Dengan kata lain, stunting merupakan masalah yang sebenarnya bisa dicegah,” ujarnya.\r\n\r\n\r\nMenurut Yuhilda, salah satu yang harus diketahui oleh masyarakat untuk mencegah stunting ialah sadar pentingnya gizi seimbang.\r\n\r\n“Tentu ini sangat penting yang kita ketahui masyarakat luas gizi seimbang, stok pangan nasional harus terjaga, sampai basis terkecil, desa misalnya agar tetap terjamin. Jangan sampai ada yang tidak punya stok beras,” ungkapnya.\r\n\r\nSelain itu, dampak lain yang disebabkan kekurangan gizi ialah, masyarakat mudah terserang penyakit, karena daya tahan tubuh yang kurang.', NULL, '2025-07-08 09:08:51', NULL),
(16, 'nx,mssjjhshjsjhjs', 'nxmssjjhshjsjhjs', 'img_68de22a25ca069.24689528.png', 'nas,nsanksanksankla', 'Heryanto Kawisen', '2025-10-02 13:58:42', NULL),
(17, 'miki', 'miki', 'img_68de22d3dcc630.41140910.jpg', 'bsxmbbsxbsbbsabbsb', 'Heryanto Kawisen', '2025-10-02 13:59:21', '2025-10-02 13:59:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_pemakaman`
--

CREATE TABLE `buku_pemakaman` (
  `id` int(11) NOT NULL,
  `nama_tempat_pemakaman` varchar(200) NOT NULL,
  `bulan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nama_lengkap` varchar(200) NOT NULL,
  `tempat_tanggal_meninggal` varchar(200) NOT NULL,
  `tanggal_pemakaman` date NOT NULL,
  `nama_pelapor` varchar(200) NOT NULL,
  `nik_pelapor` varchar(50) NOT NULL,
  `kontak_pelapor` varchar(100) NOT NULL,
  `dibuat_oleh` varchar(100) NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `buku_pemakaman`
--

INSERT INTO `buku_pemakaman` (`id`, `nama_tempat_pemakaman`, `bulan`, `alamat`, `nik`, `nama_lengkap`, `tempat_tanggal_meninggal`, `tanggal_pemakaman`, `nama_pelapor`, `nik_pelapor`, `kontak_pelapor`, `dibuat_oleh`, `lampiran`, `dibuat_pada`) VALUES
(1, 'TP Santo Yohanes, TP Santo Pius X ', 'maret', 'Desa Pancaroba ', '12345678', 'Agustinus Stefanus', 'Desa Jawa Tengah', '2025-12-01', 'adri', '757575', '78758887', 'Heryanto Kawisen', '1757387674_BUKU POKOK PEMAKAMAN DESA PANCAROBA.pdf', '2025-09-09 10:14:34'),
(2, '   mmmm', 'zz', 'zz', 'zz', 'zz', 'Rumah Almarhum, 1 juni 2025', '2222-01-02', 'qqq', 'qqq', '12344444', 'Heryanto Kawisen', '1768838532_Lap.PKL Pelagia.pdf', '2026-01-19 23:02:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `rt` varchar(10) DEFAULT NULL,
  `rw` varchar(10) DEFAULT NULL,
  `dusun` varchar(100) DEFAULT NULL,
  `category` enum('umum','sosial','keamanan','kesehatan','kebersihan','permintaan') NOT NULL,
  `complaint_text` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `complaint_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `complaints`
--

INSERT INTO `complaints` (`id`, `name`, `phone`, `rt`, `rw`, `dusun`, `category`, `complaint_text`, `attachment_path`, `created_at`, `complaint_time`) VALUES
(52, 'lila lola', '0821371160', '2', '2', 'sangku', 'umum', 'sagjasgjgajsgjagja', '../uploads/complaint/lampiran_68de2eb99e0d1.jpg', '2025-10-02 07:50:17', '2025-10-02 14:50:17'),
(53, 'ndnsnksn', '082150245843', '1', '1', 'pancaroba', 'sosial', 'sssasddasdass', '../uploads/complaint/lampiran_69267d02ef7ad.jpg', '2025-11-26 04:07:30', '2025-11-26 11:07:30'),
(54, 'heryanto kawisen', '0813222222', '20', '20', 'sangku', 'sosial', 'nnwdwln', NULL, '2025-11-26 04:09:09', '2025-11-26 11:09:09'),
(55, 'heryanto kawisen', '0813222222', '2', '80', 'sangku', 'keamanan', 'bsbdsdknd', '../uploads/complaint/lampiran_692680c34576f.png', '2025-11-26 04:23:31', '2025-11-26 11:23:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `disabilitas`
--

CREATE TABLE `disabilitas` (
  `id` int(11) NOT NULL,
  `jenis_cacat` varchar(100) NOT NULL,
  `pancaroba_l` int(11) DEFAULT 0,
  `pancaroba_p` int(11) DEFAULT 0,
  `sangku_l` int(11) DEFAULT 0,
  `sangku_p` int(11) DEFAULT 0,
  `tapah_l` int(11) DEFAULT 0,
  `tapah_p` int(11) DEFAULT 0,
  `cangkok_manis_l` int(11) DEFAULT 0,
  `cangkok_manis_p` int(11) DEFAULT 0,
  `pancamaju_l` int(11) DEFAULT 0,
  `pancamaju_p` int(11) DEFAULT 0,
  `sairi_l` int(11) DEFAULT 0,
  `sairi_p` int(11) DEFAULT 0,
  `jumlah_l` int(11) DEFAULT 0,
  `jumlah_p` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diupdate_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `disabilitas`
--

INSERT INTO `disabilitas` (`id`, `jenis_cacat`, `pancaroba_l`, `pancaroba_p`, `sangku_l`, `sangku_p`, `tapah_l`, `tapah_p`, `cangkok_manis_l`, `cangkok_manis_p`, `pancamaju_l`, `pancamaju_p`, `sairi_l`, `sairi_p`, `jumlah_l`, `jumlah_p`, `total`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(1, 'Tuna Rungu', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 2, 2, 'Heryanto Kawisen', '2025-10-22 07:30:28', '2025-10-22 07:30:28'),
(2, 'Tuna Wicara ', 0, 2, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 4, 4, 'Heryanto Kawisen', '2025-10-22 07:33:23', '2025-10-22 07:33:23'),
(3, 'Tuna Netra', 1, 0, 0, 0, 0, 0, 1, 0, 1, 0, 0, 0, 3, 0, 3, 'Heryanto Kawisen', '2025-10-22 07:34:57', '2025-10-22 07:34:57'),
(4, 'Lumpuh', 0, 2, 3, 1, 2, 0, 0, 0, 1, 2, 0, 0, 6, 5, 11, 'Heryanto Kawisen', '2025-10-22 07:35:46', '2025-10-22 07:35:46'),
(5, 'Sumbing', 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 2, 0, 2, 'Heryanto Kawisen', '2025-10-22 07:37:20', '2025-10-22 07:37:20'),
(6, 'Invalid Lainya ', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, 1, 'Heryanto Kawisen', '2025-10-22 07:37:43', '2025-10-22 07:37:43'),
(7, 'Idiot', 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 'Heryanto Kawisen', '2025-10-22 07:38:14', '2025-10-22 07:38:14'),
(8, 'Gila', 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 2, 'Heryanto Kawisen', '2025-10-22 07:38:34', '2025-10-22 07:38:34'),
(9, 'Stress', 0, 0, 2, 0, 1, 1, 1, 0, 0, 0, 0, 0, 4, 1, 5, 'Heryanto Kawisen', '2025-10-22 07:39:36', '2025-10-22 07:39:36'),
(10, 'Disabilitas', 4, 0, 2, 1, 0, 0, 0, 0, 0, 0, 0, 0, 6, 1, 7, 'Heryanto Kawisen', '2025-10-22 07:40:41', '2025-10-22 07:40:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dusun`
--

CREATE TABLE `dusun` (
  `id_dusun` int(11) NOT NULL,
  `nama_dusun` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `dibuat_oleh` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `dusun`
--

INSERT INTO `dusun` (`id_dusun`, `nama_dusun`, `created_at`, `dibuat_oleh`) VALUES
(11, 'sairi', '2025-09-17 10:22:10', 'Heryanto Kawisen'),
(12, 'cangkok manis', '2025-09-17 10:22:18', 'Heryanto Kawisen'),
(13, 'panca maju', '2025-09-17 10:22:45', 'Heryanto Kawisen'),
(14, 'tapah', '2025-09-17 10:23:00', 'Heryanto Kawisen'),
(15, 'sangku', '2025-09-17 10:23:07', 'Heryanto Kawisen'),
(16, 'pancaroba ', '2025-09-17 10:23:15', 'Heryanto Kawisen');

-- --------------------------------------------------------

--
-- Struktur dari tabel `etnis`
--

CREATE TABLE `etnis` (
  `id` int(11) NOT NULL,
  `nama_etnis` varchar(100) NOT NULL,
  `pancaroba_l` int(11) DEFAULT 0,
  `pancaroba_p` int(11) DEFAULT 0,
  `sangku_l` int(11) DEFAULT 0,
  `sangku_p` int(11) DEFAULT 0,
  `tapah_l` int(11) DEFAULT 0,
  `tapah_p` int(11) DEFAULT 0,
  `pancamaju_l` int(11) DEFAULT 0,
  `pancamaju_p` int(11) DEFAULT 0,
  `cangkok_manis_l` int(11) DEFAULT 0,
  `cangkok_manis_p` int(11) DEFAULT 0,
  `sairi_l` int(11) DEFAULT 0,
  `sairi_p` int(11) DEFAULT 0,
  `jumlah_l` int(11) DEFAULT 0,
  `jumlah_p` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diupdate_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `etnis`
--

INSERT INTO `etnis` (`id`, `nama_etnis`, `pancaroba_l`, `pancaroba_p`, `sangku_l`, `sangku_p`, `tapah_l`, `tapah_p`, `pancamaju_l`, `pancamaju_p`, `cangkok_manis_l`, `cangkok_manis_p`, `sairi_l`, `sairi_p`, `jumlah_l`, `jumlah_p`, `total`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(1, 'Dayak', 496, 464, 473, 496, 423, 377, 0, 0, 158, 157, 243, 220, 1793, 1714, 3507, 'Heryanto Kawisen', '2025-10-22 06:55:55', '2025-10-22 06:55:55'),
(2, 'Madura', 0, 0, 0, 0, 0, 0, 394, 380, 0, 0, 0, 1, 394, 381, 775, 'Heryanto Kawisen', '2025-10-22 06:56:51', '2025-10-22 06:56:51'),
(3, 'Jawa', 2, 1, 3, 4, 2, 0, 8, 0, 2, 1, 10, 7, 27, 13, 40, 'Heryanto Kawisen', '2025-10-22 06:58:48', '2025-10-22 06:58:48'),
(4, 'Tionghoa', 22, 16, 9, 2, 30, 21, 0, 0, 2, 0, 26, 16, 89, 55, 144, 'Heryanto Kawisen', '2025-10-22 07:00:25', '2025-10-22 07:00:25'),
(5, 'Batak', 0, 0, 1, 0, 4, 3, 0, 0, 0, 0, 1, 0, 6, 3, 9, 'Heryanto Kawisen', '2025-10-22 07:01:15', '2025-10-22 07:01:15'),
(6, 'Melayu', 15, 12, 4, 0, 10, 8, 0, 0, 3, 2, 0, 0, 32, 22, 54, 'Heryanto Kawisen', '2025-10-22 07:02:31', '2025-10-22 07:02:31'),
(7, 'Bugis', 0, 0, 1, 0, 1, 0, 0, 0, 2, 0, 1, 0, 5, 0, 5, 'Heryanto Kawisen', '2025-10-22 07:03:40', '2025-10-22 07:03:40'),
(8, 'NTT', 2, 0, 5, 0, 1, 2, 0, 0, 0, 0, 1, 0, 9, 2, 11, 'Heryanto Kawisen', '2025-10-22 07:04:51', '2025-10-22 07:04:51'),
(9, 'Manado', 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 'Heryanto Kawisen', '2025-10-22 07:05:13', '2025-10-22 07:05:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `footer`
--

CREATE TABLE `footer` (
  `id` int(11) NOT NULL,
  `nama_desa` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `link_kecamatan` varchar(255) DEFAULT NULL,
  `link_kabupaten` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `footer`
--

INSERT INTO `footer` (`id`, `nama_desa`, `alamat`, `telepon`, `email`, `logo`, `link_kecamatan`, `link_kabupaten`, `facebook`, `instagram`, `twitter`, `created_at`, `dibuat_oleh`, `updated_at`, `updated_by`) VALUES
(16, 'Desa Pancaroba Kabupaten Kubu Raya ', ' kecamatan Sungai Ambawang, Kabupaten Kubu Raya, Kalimantan Barat, Indonesia.', '082150245843', 'heryantokawisen2003@gmail.com', 'logo_1764231916.png', 'https://www.instagram.com/heryanto_kawisen/?igsh=MXJjZHM4cnQ5bGc4dw%3D%3D#', 'https://www.instagram.com/heryanto_kawisen/?igsh=MXJjZHM4cnQ5bGc4dw%3D%3D#', 'https://www.instagram.com/heryanto_kawisen/?igsh=MXJjZHM4cnQ5bGc4dw%3D%3D#', 'https://www.instagram.com/heryanto_kawisen/?igsh=MXJjZHM4cnQ5bGc4dw%3D%3D#', 'https://www.instagram.com/heryanto_kawisen/?igsh=MXJjZHM4cnQ5bGc4dw%3D%3D#', '2025-11-25 07:48:18', '26', '2026-01-14 14:41:10', 26);

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `judul`, `foto`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(4, 'Desa Pancaroba', 'desapancaroba.jpg', NULL, '2025-07-03 01:20:11', NULL),
(6, 'Kegiatan Peningkatan Fasilitas', 'img_68365379ed7e51.75768299.jpg', NULL, '2025-07-08 02:29:15', NULL),
(7, 'Kegiatan Peningkatan Fasilitas', '497675108_689517404030130_6374.jpg', NULL, '2025-07-08 02:29:58', NULL),
(8, 'Kegiatan Peningkatan Fasilitas', '499686497_695643666750837_4236.jpg', NULL, '2025-07-08 02:30:11', NULL),
(9, 'Kegiatan Peningkatan Fasilitas', '499672333_693998283582042_4186.jpg', NULL, '2025-07-08 02:30:30', NULL),
(10, 'Kegiatan Peningkatan Fasilitas', '499672333_693998283582042_4186.jpg', NULL, '2025-07-08 02:31:38', NULL),
(11, 'Desa Pancaroba ', 'unnamed.jpg', NULL, '2025-07-08 02:32:03', '2025-10-02 08:18:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri_desa`
--

CREATE TABLE `galeri_desa` (
  `id_galeri` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `infografis`
--

CREATE TABLE `infografis` (
  `id` int(11) NOT NULL,
  `tahun` varchar(10) NOT NULL,
  `jumlah_rt_rw` int(11) NOT NULL,
  `dusun` varchar(100) NOT NULL,
  `jumlah_kk` int(11) NOT NULL,
  `jumlah_jiwa` int(11) NOT NULL,
  `total_rumah` int(11) NOT NULL,
  `total_kk` int(11) NOT NULL,
  `total_jiwa` int(11) NOT NULL,
  `jumlah_laki` int(11) NOT NULL,
  `jumlah_perempuan` int(11) NOT NULL,
  `jumlah_jiwa2` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `diupdate_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `infografis`
--

INSERT INTO `infografis` (`id`, `tahun`, `jumlah_rt_rw`, `dusun`, `jumlah_kk`, `jumlah_jiwa`, `total_rumah`, `total_kk`, `total_jiwa`, `jumlah_laki`, `jumlah_perempuan`, `jumlah_jiwa2`, `created_at`, `lampiran`, `dibuat_oleh`, `diupdate_pada`) VALUES
(8, '2027', 7, '200', 0, 0, 0, 0, 0, 0, 0, 0, '2026-01-18 20:03:24', 'infografis_20260118_140324_4f27be77_Lap.PKL_Pelagia-2.pdf', 'Heryanto Kawisen', '2026-01-18 20:03:42'),
(9, '2028', 0, '800', 0, 0, 0, 0, 0, 0, 0, 0, '2026-01-18 20:04:14', NULL, 'Heryanto Kawisen', '2026-01-18 20:04:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi_desa`
--

CREATE TABLE `informasi_desa` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jam_operasional` varchar(100) NOT NULL,
  `layanan` text DEFAULT NULL,
  `dibuat_oleh` varchar(100) NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diupdate_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `informasi_desa`
--

INSERT INTO `informasi_desa` (`id`, `judul`, `deskripsi`, `alamat`, `jam_operasional`, `layanan`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(1, 'Informasi Desa Pancaroba', 'Desa Pancaroba, yang terletak di Kecamatan Sungai Ambawang, Kabupaten Kubu Raya, adalah desa yang berkomitmen untuk membangun kehidupan masyarakat yang aman, jujur, berwawasan, dan berkesinambungan. Melalui kerja sama yang harmonis antara pemerintah desa, tokoh masyarakat, dan seluruh elemen warga, Desa Pancaroba bertekad untuk menjalankan pemerintahan yang adil dan transparan, meningkatkan kualitas sumber daya manusia, memperkuat pelayanan publik, serta menjaga kerukunan antarumat beragama demi kemajuan bersama.', 'Jl. Trans Kalimantan, Desa Pancaroba, Kec. Sungai Ambawang, Kabupaten Kubu Raya, Kalimantan Barat', 'Setiap hari Senin-Jumat pukul 08.00 - 12.00 WIB', '- Wirausaha Desa\r\n- Berita Terkini dan terupdate\r\n- Layanan Bantuan Sosial\r\n', 'Heryanto Kawisen', '2025-10-06 07:07:18', '2025-10-06 07:22:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar`
--

CREATE TABLE `komentar` (
  `id` int(11) NOT NULL,
  `berita_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `isi` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `komentar`
--

INSERT INTO `komentar` (`id`, `berita_id`, `nama`, `isi`, `ip_address`, `lokasi`, `created_at`) VALUES
(1, 5, 'Alpon Siyus', 'wow mantap', NULL, NULL, '2025-05-29 14:47:10'),
(2, 5, 'Susilo', 'Jaya lah Panca Roba', NULL, NULL, '2025-05-29 14:57:23'),
(3, 7, 'animous', 'bagus sekali', NULL, NULL, '2025-05-29 17:21:24'),
(4, 5, 'Susilo', 'bagus banget', NULL, NULL, '2025-05-31 16:45:44'),
(18, 17, 'Kawisen', 'Bsnssb', NULL, 'Tidak diketahui', '2026-01-14 21:14:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lembaga_pendidikan`
--

CREATE TABLE `lembaga_pendidikan` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `jumlah_murid` int(11) DEFAULT 0,
  `tenaga_pengajar` int(11) DEFAULT 0,
  `pns` int(11) DEFAULT 0,
  `honorer` int(11) DEFAULT 0,
  `kepemilikan` varchar(50) DEFAULT '-',
  `terdaftar` varchar(50) DEFAULT '-',
  `akreditasi` varchar(50) DEFAULT '-',
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `lembaga_pendidikan`
--

INSERT INTO `lembaga_pendidikan` (`id`, `nama_sekolah`, `jumlah_murid`, `tenaga_pengajar`, `pns`, `honorer`, `kepemilikan`, `terdaftar`, `akreditasi`, `dibuat_oleh`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'PAUD ', 16, 4, 0, 4, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 04:14:15', '2025-11-19 04:14:15'),
(2, 'TK ST. BRIGITA', 38, 3, 0, 3, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 04:15:01', '2025-11-19 04:15:01'),
(3, 'TK ST. URSULA', 34, 3, 0, 0, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 04:20:18', '2025-11-19 04:20:18'),
(4, 'SDN 18 PANCAROBA ', 89, 10, 7, 3, 'Pemerintah', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 04:21:12', '2025-11-19 04:21:12'),
(5, 'SDN 15 PANCAROBA ', 163, 9, 5, 4, 'Pemerintah', 'Terdaftar', 'Akreditasi B', 'Heryanto Kawisen', '2025-11-19 05:56:07', '2025-11-19 05:56:07'),
(6, 'SDS SILOAM V TAPAH', 43, 7, 0, 7, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 05:58:21', '2025-11-19 05:58:21'),
(7, 'SD ST. URSULA PANCAROBA', 163, 7, 0, 0, 'Swasta', 'Terdaftar', 'Akreditasi C', 'Heryanto Kawisen', '2025-11-19 05:59:49', '2025-11-19 05:59:49'),
(8, 'SMPN 4 PANCAROBA', 316, 17, 14, 12, 'Pemerintah', 'Terdaftar', 'Akreditasi B', 'Heryanto Kawisen', '2025-11-19 06:00:45', '2025-11-19 06:00:45'),
(9, 'SMAN 2 PANCAROBA', 389, 33, 21, 14, 'Pemerintah', 'Terdaftar', 'Akreditasi B+', 'Heryanto Kawisen', '2025-11-19 06:02:33', '2025-11-19 06:02:33'),
(10, 'RAUDHATUL ATHFAL', 0, 0, 0, 0, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 06:03:09', '2025-11-19 06:03:09'),
(11, 'IBTIDAYAH', 73, 10, 0, 10, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 06:05:00', '2025-11-19 06:05:00'),
(12, 'TSANAWIYAH', 22, 7, 1, 6, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 06:06:08', '2025-11-19 06:06:08'),
(13, 'ALIYAH', 6, 4, 0, 4, 'Swasta', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 06:06:38', '2025-11-19 06:06:38'),
(14, 'PONPES', 0, 0, 0, 0, '-', 'Terdaftar', '-', 'Heryanto Kawisen', '2025-11-19 06:06:57', '2025-11-19 06:06:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `listing_peta`
--

CREATE TABLE `listing_peta` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_peta` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibuat_oleh` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `diperbarui_oleh` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `listing_peta`
--

INSERT INTO `listing_peta` (`id`, `judul`, `link_peta`, `keterangan`, `dibuat_pada`, `dibuat_oleh`, `diperbarui_pada`, `diperbarui_oleh`, `status`) VALUES
(2, 'Peta Desa Pancaroba ', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127674.17601891047!2d109.62217905326482!3d0.022938649290964293!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fd564ebb8b0c03%3A0xf8088ba6613adf01!2sPancaroba%2C%20Kec.%20Sungai%20Ambawang%2C%20Kabupaten%20Kubu%20Raya%2C%20Kalimantan%20Barat!5e0!3m2!1sid!2sid!4v1762844445106!5m2!1sid!2sid', 'Desa Pancaroba terletak di wilayah Desa Pancaroba, Kecamatan Sungai Ambawang, Kabupaten Kubu Raya, Kalimantan Barat dengan batas-batas sebagai berikut:\r\n\r\nSebelah Utara: Desa Kuala Mandor A\r\nSebelah Selatan: Desa Lingga dan Desa Teluk Bakung\r\nSebelah Timur: Desa Teluk Bakung\r\nSebelah Barat: Desa Lingga\r\n', '2025-11-11 06:36:26', 'Heryanto Kawisen', '2025-11-11 07:05:03', 'Heryanto Kawisen', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mata_pencaharian`
--

CREATE TABLE `mata_pencaharian` (
  `id` int(11) NOT NULL,
  `nama_mata_pencaharian` varchar(100) NOT NULL,
  `pancaroba` int(11) DEFAULT 0,
  `sangku` int(11) DEFAULT 0,
  `tapah` int(11) DEFAULT 0,
  `pancamaju` int(11) DEFAULT 0,
  `cangkok_manis` int(11) DEFAULT 0,
  `sairi` int(11) DEFAULT 0,
  `jumlah` int(11) DEFAULT 0,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diupdate_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `mata_pencaharian`
--

INSERT INTO `mata_pencaharian` (`id`, `nama_mata_pencaharian`, `pancaroba`, `sangku`, `tapah`, `pancamaju`, `cangkok_manis`, `sairi`, `jumlah`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(1, 'Petani', 260, 216, 397, 754, 78, 0, 1705, 'Heryanto Kawisen', '2025-10-22 04:12:33', '2025-10-22 04:12:33'),
(2, 'Buruh Tani ', 315, 403, 0, 3, 0, 56, 777, 'Heryanto Kawisen', '2025-10-22 04:13:18', '2025-10-22 04:13:18'),
(3, 'Buruh/swasta', 393, 267, 134, 0, 75, 116, 985, 'Heryanto Kawisen', '2025-10-22 04:14:06', '2025-10-22 04:14:06'),
(4, 'PNS', 11, 9, 4, 1, 4, 3, 32, 'Heryanto Kawisen', '2025-10-22 04:15:52', '2025-10-22 04:15:52'),
(5, 'TNI/Polri', 2, 1, 0, 0, 1, 0, 4, 'Heryanto Kawisen', '2025-10-22 04:16:29', '2025-10-22 04:16:29'),
(6, 'Pengrajin', 0, 4, 0, 0, 0, 0, 4, 'Heryanto Kawisen', '2025-10-22 04:16:54', '2025-10-22 04:16:54'),
(7, 'Peternak', 0, 1, 0, 0, 0, 0, 1, 'Heryanto Kawisen', '2025-10-22 04:17:20', '2025-10-22 04:17:20'),
(8, 'Montir', 5, 3, 5, 0, 1, 0, 14, 'Heryanto Kawisen', '2025-10-22 04:19:19', '2025-10-22 04:19:19'),
(9, 'Wiraswasta ', 20, 84, 76, 0, 0, 26, 206, 'Heryanto Kawisen', '2025-10-22 04:19:55', '2025-10-22 04:21:39'),
(10, 'Honorer', 25, 5, 9, 24, 3, 13, 79, 'Heryanto Kawisen', '2025-10-22 04:20:39', '2025-10-22 04:20:39'),
(11, 'Dokter ', 0, 5, 0, 0, 0, 0, 5, 'Heryanto Kawisen', '2025-10-22 04:22:13', '2025-10-22 04:22:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mutasi_antar`
--

CREATE TABLE `mutasi_antar` (
  `id` int(11) NOT NULL,
  `jenis_mutasi` varchar(50) NOT NULL,
  `pindah_lk` int(11) DEFAULT 0,
  `pindah_pr` int(11) DEFAULT 0,
  `pindah_total` int(11) GENERATED ALWAYS AS (`pindah_lk` + `pindah_pr`) STORED,
  `datang_lk` int(11) DEFAULT 0,
  `datang_pr` int(11) DEFAULT 0,
  `datang_total` int(11) GENERATED ALWAYS AS (`datang_lk` + `datang_pr`) STORED,
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `mutasi_antar`
--

INSERT INTO `mutasi_antar` (`id`, `jenis_mutasi`, `pindah_lk`, `pindah_pr`, `datang_lk`, `datang_pr`, `lampiran`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(2, 'Kecamatan', 6, 7, 0, 0, NULL, 'Heryanto Kawisen', '2025-09-17 15:31:36', '2025-09-30 10:12:40'),
(3, 'Kabupaten ', 12, 8, 3, 4, NULL, 'Heryanto Kawisen', '2025-09-17 15:32:14', '2025-09-17 15:32:14'),
(4, 'Provinsi', 0, 0, 0, 1, NULL, 'Heryanto Kawisen', '2025-09-17 15:32:43', '2025-09-17 15:32:43'),
(5, 'Negara', 0, 0, 0, 0, NULL, 'Heryanto Kawisen', '2025-09-17 15:32:56', '2025-09-17 15:32:56'),
(6, 'Desa', 20, 9, 0, 0, 'lampiran_1758098508.xlsx', 'Heryanto Kawisen', '2025-09-17 15:41:48', '2025-09-17 15:41:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `nama_pendidikan` varchar(100) NOT NULL,
  `pancaroba` int(11) DEFAULT 0,
  `sangku` int(11) DEFAULT 0,
  `tapah` int(11) DEFAULT 0,
  `pancamaju` int(11) DEFAULT 0,
  `cangkok_manis` int(11) DEFAULT 0,
  `sairi` int(11) DEFAULT 0,
  `jumlah` int(11) DEFAULT 0,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diupdate_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `nama_pendidikan`, `pancaroba`, `sangku`, `tapah`, `pancamaju`, `cangkok_manis`, `sairi`, `jumlah`, `dibuat_oleh`, `dibuat_pada`, `diupdate_pada`) VALUES
(1, 'Belum sekolah', 78, 70, 88, 76, 31, 109, 452, 'Heryanto Kawisen', '2025-10-22 03:21:05', '2025-10-22 03:29:02'),
(2, '7-45 tidak sekolah ', 153, 105, 83, 276, 0, 15, 632, 'Heryanto Kawisen', '2025-10-22 03:26:04', '2025-10-22 03:26:04'),
(3, 'Pernah SD/Tidak tamat', 166, 200, 35, 163, 35, 52, 651, 'Heryanto Kawisen', '2025-10-22 03:27:07', '2025-10-22 03:27:07'),
(4, 'Tamat SD', 210, 255, 95, 87, 45, 119, 811, 'Heryanto Kawisen', '2025-10-22 03:28:34', '2025-10-22 03:28:34'),
(5, 'SLTP/Sederajat', 205, 260, 310, 92, 58, 86, 1011, 'Heryanto Kawisen', '2025-10-22 03:30:17', '2025-10-22 03:30:17'),
(6, 'SLTA/Sederajat', 170, 173, 239, 84, 114, 138, 918, 'Heryanto Kawisen', '2025-10-22 03:31:51', '2025-10-22 03:31:51'),
(7, 'D1', 0, 7, 0, 0, 0, 0, 7, 'Heryanto Kawisen', '2025-10-22 03:32:56', '2025-10-22 03:32:56'),
(8, 'D2', 0, 6, 0, 0, 0, 0, 6, 'Heryanto Kawisen', '2025-10-22 03:33:16', '2025-10-22 03:33:16'),
(9, 'D3', 25, 13, 25, 0, 5, 1, 69, 'Heryanto Kawisen', '2025-10-22 03:34:11', '2025-10-22 03:34:11'),
(10, 'S1', 23, 9, 8, 4, 1, 6, 51, 'Heryanto Kawisen', '2025-10-22 03:37:10', '2025-10-22 03:37:10'),
(11, 'S2', 0, 0, 0, 0, 0, 0, 0, 'Heryanto Kawisen', '2025-10-22 03:37:29', '2025-10-22 03:37:29'),
(12, 'S3', 0, 0, 0, 0, 0, 0, 0, 'Heryanto Kawisen', '2025-10-22 03:37:38', '2025-10-22 03:37:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengunjung`
--

CREATE TABLE `pengunjung` (
  `id_pengunjung` int(11) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pengunjung`
--

INSERT INTO `pengunjung` (`id_pengunjung`, `ip_address`, `tanggal`, `waktu`) VALUES
(1, '::1', '2025-07-06', '2025-07-07 00:52:06'),
(2, '::1', '2025-07-08', '2025-07-08 06:23:49'),
(3, '::1', '2025-07-09', '2025-07-09 05:07:06'),
(4, '::1', '2025-07-10', '2025-07-10 04:59:51'),
(5, '::1', '2025-07-23', '2025-07-23 05:24:39'),
(6, '::1', '2025-07-25', '2025-07-25 08:53:38'),
(7, '::1', '2025-07-30', '2025-07-30 03:57:58'),
(8, '::1', '2025-07-31', '2025-07-31 08:23:49'),
(9, '::1', '2025-08-04', '2025-08-04 02:24:00'),
(10, '::1', '2025-08-05', '2025-08-05 14:04:07'),
(11, '127.0.0.1', '2025-08-05', '2025-08-05 14:13:48'),
(12, '::1', '2025-08-06', '2025-08-06 09:13:28'),
(13, '::1', '2025-08-07', '2025-08-07 07:47:40'),
(14, '::1', '2025-09-02', '2025-09-02 09:28:58'),
(15, '::1', '2025-09-03', '2025-09-03 09:36:37'),
(16, '::1', '2025-09-04', '2025-09-04 10:07:17'),
(17, '::1', '2025-09-08', '2025-09-08 10:36:17'),
(18, '::1', '2025-09-09', '2025-09-09 10:31:54'),
(19, '::1', '2025-09-10', '2025-09-10 09:15:14'),
(20, '::1', '2025-09-11', '2025-09-11 09:15:37'),
(21, '::1', '2025-09-15', '2025-09-15 10:55:22'),
(22, '::1', '2025-09-16', '2025-09-16 10:07:24'),
(23, '::1', '2025-09-17', '2025-09-17 10:57:35'),
(24, '::1', '2025-09-18', '2025-09-18 09:39:30'),
(25, '::1', '2025-09-19', '2025-09-19 06:10:35'),
(26, '::1', '2025-09-22', '2025-09-22 09:11:22'),
(27, '::1', '2025-09-23', '2025-09-23 08:45:29'),
(28, '::1', '2025-09-25', '2025-09-25 03:56:38'),
(29, '::1', '2025-09-29', '2025-09-29 05:28:14'),
(30, '::1', '2025-09-30', '2025-09-30 10:26:16'),
(31, '::1', '2025-10-01', '2025-10-01 10:55:53'),
(32, '::1', '2025-10-02', '2025-10-02 10:29:45'),
(33, '::1', '2025-10-06', '2025-10-06 09:22:35'),
(34, '::1', '2025-10-07', '2025-10-07 10:54:00'),
(35, '::1', '2025-10-08', '2025-10-08 10:18:10'),
(36, '::1', '2025-10-09', '2025-10-09 04:01:10'),
(37, '::1', '2025-10-13', '2025-10-13 08:36:00'),
(38, '::1', '2025-10-17', '2025-10-17 14:29:08'),
(39, '::1', '2025-10-18', '2025-10-18 14:34:02'),
(40, '::1', '2025-10-19', '2025-10-19 12:59:44'),
(41, '::1', '2025-10-20', '2025-10-20 13:38:52'),
(42, '::1', '2025-10-21', '2025-10-21 10:01:55'),
(43, '::1', '2025-10-22', '2025-10-22 09:10:57'),
(44, '::1', '2025-10-23', '2025-10-23 10:15:25'),
(45, '::1', '2025-10-27', '2025-10-27 02:14:54'),
(46, '::1', '2025-10-28', '2025-10-28 09:59:49'),
(47, '::1', '2025-10-29', '2025-10-29 09:37:25'),
(48, '::1', '2025-10-30', '2025-10-30 07:54:17'),
(49, '', '2025-10-30', '2025-10-30 04:48:52'),
(50, '::1', '2025-11-03', '2025-11-03 10:03:41'),
(51, '::1', '2025-11-04', '2025-11-04 08:52:10'),
(52, '::1', '2025-11-05', '2025-11-05 09:27:56'),
(53, '::1', '2025-11-06', '2025-11-06 09:02:28'),
(54, '::1', '2025-11-10', '2025-11-10 09:52:02'),
(55, '::1', '2025-11-11', '2025-11-11 09:43:27'),
(56, '::1', '2025-11-12', '2025-11-12 09:42:34'),
(57, '::1', '2025-11-13', '2025-11-13 02:46:26'),
(58, '::1', '2025-11-14', '2025-11-14 13:18:06'),
(59, '::1', '2025-11-15', '2025-11-15 12:16:13'),
(60, '::1', '2025-11-17', '2025-11-17 10:06:48'),
(61, '::1', '2025-11-18', '2025-11-18 09:47:19'),
(62, '::1', '2025-11-19', '2025-11-19 09:28:40'),
(63, '::1', '2025-11-20', '2025-11-20 08:55:32'),
(64, '::1', '2025-11-24', '2025-11-24 08:56:20'),
(65, '::1', '2025-11-25', '2025-11-25 09:55:58'),
(66, '::1', '2025-11-26', '2025-11-26 09:53:20'),
(67, '172.1.110.1', '2025-11-26', '2025-11-26 10:02:51'),
(68, '172.1.110.37', '2025-11-26', '2025-11-26 13:26:05'),
(69, '172.1.110.27', '2025-11-26', '2025-11-26 09:54:51'),
(70, '::1', '2025-11-27', '2025-11-27 09:43:28'),
(71, '172.1.110.27', '2025-11-27', '2025-11-27 15:38:32'),
(72, '172.1.110.1', '2025-11-27', '2025-11-27 09:38:32'),
(73, '::1', '2025-11-28', '2025-11-28 14:33:13'),
(74, '::1', '2025-12-01', '2025-12-01 12:34:55'),
(75, '::1', '2025-12-03', '2025-12-03 13:10:56'),
(76, '::1', '2025-12-04', '2025-12-04 07:00:43'),
(77, '192.168.18.5', '2025-12-04', '2025-12-04 08:33:47'),
(78, '::1', '2025-12-07', '2025-12-07 14:39:34'),
(79, '::1', '2025-12-08', '2025-12-08 13:24:48'),
(80, '::1', '2025-12-10', '2025-12-10 15:51:10'),
(81, '::1', '2025-12-11', '2025-12-11 13:37:10'),
(82, '::1', '2025-12-14', '2025-12-14 13:30:35'),
(83, '::1', '2025-12-15', '2025-12-15 14:48:38'),
(84, '::1', '2025-12-16', '2025-12-16 06:22:38'),
(85, '::1', '2025-12-18', '2025-12-18 13:36:23'),
(86, '::1', '2025-12-19', '2025-12-19 06:58:45'),
(87, '::1', '2025-12-21', '2025-12-21 12:31:56'),
(88, '::1', '2025-12-22', '2025-12-22 14:06:09'),
(89, '::1', '2025-12-23', '2025-12-23 14:59:08'),
(90, '::1', '2025-12-24', '2025-12-24 15:06:53'),
(91, '::1', '2025-12-25', '2025-12-25 16:05:32'),
(92, '::1', '2025-12-26', '2025-12-26 16:28:13'),
(93, '::1', '2025-12-27', '2025-12-27 15:13:12'),
(94, '::1', '2025-12-28', '2025-12-28 12:30:36'),
(95, '::1', '2025-12-29', '2025-12-29 13:20:44'),
(96, '::1', '2025-12-30', '2025-12-30 11:49:28'),
(97, '::1', '2026-01-01', '2026-01-01 14:50:55'),
(98, '::1', '2026-01-04', '2026-01-04 13:41:40'),
(99, '::1', '2026-01-13', '2026-01-13 16:15:04'),
(100, '192.168.18.5', '2026-01-13', '2026-01-13 16:15:11'),
(101, '::1', '2026-01-14', '2026-01-14 16:07:10'),
(102, '192.168.18.5', '2026-01-14', '2026-01-14 16:04:13'),
(103, '::1', '2026-01-16', '2026-01-16 19:32:16'),
(104, '192.168.18.5', '2026-01-16', '2026-01-16 14:21:38'),
(105, '10.119.134.206', '2026-01-16', '2026-01-16 19:32:26'),
(106, '::1', '2026-01-17', '2026-01-17 18:07:43'),
(107, '192.168.18.5', '2026-01-17', '2026-01-17 16:38:49'),
(108, '10.119.134.206', '2026-01-17', '2026-01-17 18:05:51'),
(109, '::1', '2026-01-18', '2026-01-18 18:36:24'),
(110, '::1', '2026-01-19', '2026-01-19 14:40:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pindah_datang`
--

CREATE TABLE `pindah_datang` (
  `id` int(11) NOT NULL,
  `dusun` varchar(100) NOT NULL,
  `awal_lk` int(11) DEFAULT NULL,
  `awal_pr` int(11) DEFAULT NULL,
  `lahir_lk` int(11) DEFAULT NULL,
  `lahir_pr` int(11) DEFAULT NULL,
  `meninggal_lk` int(11) DEFAULT NULL,
  `meninggal_pr` int(11) DEFAULT NULL,
  `pindah_lk` int(11) DEFAULT NULL,
  `pindah_pr` int(11) DEFAULT NULL,
  `datang_lk` int(11) DEFAULT NULL,
  `datang_pr` int(11) DEFAULT NULL,
  `akhir_lk` int(11) DEFAULT NULL,
  `akhir_pr` int(11) DEFAULT NULL,
  `kepala_rt_lk` int(11) DEFAULT NULL,
  `kepala_rt_pr` int(11) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_oleh` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pindah_datang`
--

INSERT INTO `pindah_datang` (`id`, `dusun`, `awal_lk`, `awal_pr`, `lahir_lk`, `lahir_pr`, `meninggal_lk`, `meninggal_pr`, `pindah_lk`, `pindah_pr`, `datang_lk`, `datang_pr`, `akhir_lk`, `akhir_pr`, `kepala_rt_lk`, `kepala_rt_pr`, `lampiran`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(16, 'Pancaroba ', 537, 493, 0, 0, 2, 2, 18, 10, 0, 1, 517, 482, 241, 38, 'lampiran_1758091229.xlsx', 'Heryanto Kawisen', '2025-09-17 06:40:29', '2025-09-17 06:59:39'),
(17, 'Sangku', 502, 494, 4, 4, 3, 1, 1, 3, 2, 1, 504, 495, 241, 42, 'lampiran_1758091346.xlsx', 'Heryanto Kawisen', '2025-09-17 06:42:26', '2025-09-17 06:59:48'),
(18, 'Tapah', 474, 411, 0, 0, 4, 3, 7, 3, 0, 1, 463, 406, 218, 36, NULL, 'Heryanto Kawisen', '2025-09-17 06:57:36', '2025-09-17 06:59:57'),
(19, 'Panca Maju', 393, 378, 3, 4, 0, 0, 5, 3, 0, 1, 390, 380, 160, 23, NULL, 'Heryanto Kawisen', '2025-09-17 06:59:22', '2025-09-17 06:59:22'),
(20, 'Cangkok Manis', 178, 166, 2, 1, 2, 0, 2, 1, 0, 0, 176, 166, 83, 13, NULL, 'Heryanto Kawisen', '2025-09-17 07:02:50', '2025-09-17 07:02:50'),
(21, 'Sairi', 278, 239, 4, 4, 0, 1, 3, 5, 2, 0, 281, 237, 122, 22, NULL, 'Heryanto Kawisen', '2025-09-17 07:04:10', '2025-09-17 07:04:10'),
(22, 'sairi ', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, NULL, 'Heryanto Kawisen', '2025-10-23 03:26:05', '2025-10-23 03:26:05'),
(23, 'pancaroba ', 1, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, NULL, 'Heryanto Kawisen', '2025-10-23 03:34:14', '2025-10-23 03:34:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_desa`
--

CREATE TABLE `profil_desa` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `sejarah_desa` text NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `galeri_kegiatan` text DEFAULT NULL COMMENT 'JSON array nama file gambar',
  `dibuat_oleh` int(11) DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `profil_desa`
--

INSERT INTO `profil_desa` (`id`, `judul`, `sejarah_desa`, `visi`, `misi`, `galeri_kegiatan`, `dibuat_oleh`, `dibuat_pada`, `diperbarui_pada`) VALUES
(3, 'Profil Desa Pancaroba', 'Desa Pancaroba adalah salah satu desa yang berada di Kesatuan Hidrologis Gambut (KHG) Sungai Kapuas - Sungai Ambawang dan secara administrasi terletak di Kecamatan Sungai Ambawang, Kabupaten Kubu Raya. Desa Pancaroba memiliki luas 3.910,5 hektar dan berbatasan langsung dengan Desa Kuala Mandor A di sebelah utara, Desa Teluk Bakung di sebelah timur, Desa Lingga dan Desa Teluk Bakung di sebelah selatan, serta Desa Lingga di sebelah barat. Desa Pancaroba memiliki enam dusun yaitu Dusun Pancaroba, Dusun Sangku, Dusun Tapah, Dusun Pancamaju, Dusun Cengkok Manis, dan Dusun Sairi.1\r\n\r\nKondisi demografis, Desa Pancaroba memiki penduduk sebanyak 4.394 jiwa yang terdiri dari 51,72 % laki -laki dan 48,28 % perempuan. Etnis penduduk Desa Pancaroba beraneka ragam yang terdiri dari Suku Dayak, Suku Madura, Suku Tionghoa, Suku Jawa, Suku Melayu, Suku Batak, dan Suku Manado. Penyebaran penduduk berdasarkan etnis tidak merata pada keenam dusun dan lima dusun didominasi oleh Suku Dayak.1\r\n\r\nPenggunaan lahan di Desa Pancaroba terdiri dari tujuh kelas penggunaan lahan utama yaitu hutan sekunder, kelapa sawit monokultur, karet monokultur, sagu, tanaman semusim, dan permukiman. Berdasarkan penggunaan lahan yang ada masyarakat cenderung berkegiatan sehari - hari yang berkaitan dengan pengelolaan lahan. Sedangkan komoditas yang dikembangkan masyarakat antara lain karet, padi, kelapa sawit, jagung, singkong, kayu mahang, lada, ayam kampung, ayam broiler, sapi, dan babi. Tetapi, dalam pelaksanaannya masih banyak kendala yang dialami masyarakat khususnya yang bekerja dibidang pertanian. Kendala - kendala tersebut antara lain harga jual karet yang murah, kurangnya pembinaan terhadap petani terutama tentang pengolahan lahan, dan kekurangan modal usaha tani.', 'Mewujudkan desa pancaroba yang aman,jujur,berwawasan,dan  berkesinambungan\r\n', 'A. Meningkatkan Kerjasama yang harmonis antar staff dan perangkat desa, Ketua Rt/Rw, perangkat adat,tokoh agama dan penegak hukum\r\n\r\nB. Meningkatkan Kerjasama pemerintahan desa dengan lembaga kemasyarakatan yang ada di Desa Pancaroba\r\n\r\nC. Menjalankan roda pemerintahan dengan jujur,adil dan merata \r\n\r\nD. Meningkatkan kemampuan dan profesionalisme Sumber Daya Manusia (SDM)\r\n\r\nE. Mengoptimalkan pelayanan kepada masyarakat,khususnya masyarakat Desa Pancaroba \r\n\r\nF. Meningkatkan kerukunan umat beragama ', '[\"galeri_1762826706_691299d27ca33.jpg\",\"galeri_1762826706_691299d27ea9e.jpg\",\"galeri_1762826706_691299d27ecb1.jpg\",\"galeri_1762826706_691299d27ee43.jpg\",\"galeri_1762826706_691299d286133.jpg\",\"galeri_1762826706_691299d286654.jpg\",\"galeri_1762828514_6912a0e21ec7b.webp\"]', 26, '2025-11-11 02:05:06', '2025-11-11 02:35:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `site_banners`
--

CREATE TABLE `site_banners` (
  `id` int(11) NOT NULL,
  `banner_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama file banner (contoh: banner-desa-2024.jpg)',
  `banner_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Path lengkap banner (contoh: uploads/banners/banner-desa-2024.jpg)',
  `banner_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Judul/deskripsi banner (opsional)',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '1 = aktif, 0 = tidak aktif',
  `created_by` int(11) NOT NULL COMMENT 'ID admin yang membuat',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Tanggal dibuat',
  `updated_by` int(11) DEFAULT NULL COMMENT 'ID admin yang mengupdate',
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp() COMMENT 'Tanggal diupdate'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel banner website desa';

--
-- Dumping data untuk tabel `site_banners`
--

INSERT INTO `site_banners` (`id`, `banner_name`, `banner_path`, `banner_title`, `is_active`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 'banner_1759890583_68e5cc97dbb3e.jpg', 'uploads/banners/banner_1759890583_68e5cc97dbb3e.jpg', 'sunset', 1, 26, '2025-10-08 09:29:43', 26, '2025-11-06 14:42:46'),
(2, 'banner_1759891173_68e5cee58e2d4.jpg', 'uploads/banners/banner_1759891173_68e5cee58e2d4.jpg', 'teratai', 1, 26, '2025-10-08 09:39:33', NULL, NULL),
(3, 'banner_1759891517_68e5d03d9876e.jpg', 'uploads/banners/banner_1759891517_68e5d03d9876e.jpg', 'perempuan', 1, 26, '2025-10-08 09:44:35', 26, '2026-01-17 00:46:16'),
(4, 'banner_1768581881_696a6af905b16.jpg', 'uploads/banners/banner_1768581881_696a6af905b16.jpg', 'sentarum', 1, 26, '2026-01-16 23:44:41', 26, '2026-01-17 00:16:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_ahliwaris`
--

CREATE TABLE `sk_ahliwaris` (
  `id` int(11) NOT NULL,
  `nomor` varchar(50) NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `tgl_die` date NOT NULL,
  `desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `keperluan_waris` varchar(200) NOT NULL,
  `tanggal_surat` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_ahliwaris`
--

INSERT INTO `sk_ahliwaris` (`id`, `nomor`, `nama_kades`, `nama_pemilik`, `tgl_die`, `desa`, `kecamatan`, `kabupaten`, `keperluan_waris`, `tanggal_surat`) VALUES
(1, 'BA/22/34/2200', 'Marulian', 'Sustrisno', '2003-02-22', 'Pancaroba', 'Sungai Ambawang', 'Kubu Raya', 'Warisan', '2025-02-22'),
(2, 'BA/22/34/2200', 'Marulian', 'Sustrisno', '2003-02-22', 'Pancaroba', 'Sungai Ambawang', 'Kubu Raya', 'Warisan', '2025-02-22'),
(3, 'BA/22/34/2200', 'Marulian', 'Sustrisno', '2024-12-22', 'Pancaroba', 'Sungai Ambawang', 'Kubu Raya', 'Harta Waris', '2025-02-22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_ahliwaris_detail`
--

CREATE TABLE `sk_ahliwaris_detail` (
  `id` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `nama_waris` varchar(100) NOT NULL,
  `t_lahir_waris` varchar(100) NOT NULL,
  `nik_waris` varchar(50) NOT NULL,
  `pekerjaan_waris` varchar(100) NOT NULL,
  `alamat_waris` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_ahliwaris_detail`
--

INSERT INTO `sk_ahliwaris_detail` (`id`, `id_surat`, `nama_waris`, `t_lahir_waris`, `nik_waris`, `pekerjaan_waris`, `alamat_waris`) VALUES
(1, 1, 'Sulisna', 'Jomang, 22 November 2000', '64594888888888888', 'Tani', 'jl Cempaka'),
(2, 2, 'Sulisna', 'Jomang, 22 November 2000', '64594888888888888', 'Tani', 'jl Cempaka'),
(3, 2, 'Sulisna', 'Jomang, 22 November 2000', '64594888888888888', 'Tani', 'jl Cempaka'),
(4, 3, 'Sulisna', 'Jomang, 22 November 2000', '64594888888888888', 'Tani', 'jl Cempaka'),
(5, 3, 'Susi', 'Jomang, 22 November 2002', '64594888888888888', 'Pegawai', 'jl Cempaka'),
(6, 3, 'Sisil', 'Jomang, 22 November 2004', '64594888888888888', 'Dokter', 'jl Cempaka');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_biasa`
--

CREATE TABLE `sk_biasa` (
  `id` int(11) NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `kepada` varchar(100) NOT NULL,
  `sifat` varchar(100) NOT NULL,
  `lampiran` varchar(100) NOT NULL,
  `hal` varchar(255) NOT NULL,
  `isi_surat` text NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `tembusan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_biasa`
--

INSERT INTO `sk_biasa` (`id`, `nomor`, `kepada`, `sifat`, `lampiran`, `hal`, `isi_surat`, `nama_kades`, `tembusan`) VALUES
(3, 'BA/22/34/2200', 'Seluruh Perangkat Desa Pancaroba', 'Rahasia', '1', '1', 'penambah lahan', 'Marulian', 'Anggaran RP 1.000.000\nAnggaran RP 1.000.000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_edaran`
--

CREATE TABLE `sk_edaran` (
  `id` int(11) NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `tanggal_edaran` date NOT NULL,
  `kepada` varchar(100) NOT NULL,
  `tentang_surat` varchar(200) NOT NULL,
  `isi_surat` text NOT NULL,
  `nama_kades` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_edaran`
--

INSERT INTO `sk_edaran` (`id`, `nomor`, `tanggal_edaran`, `kepada`, `tentang_surat`, `isi_surat`, `nama_kades`) VALUES
(1, 'BA/22/34/2200', '2025-07-31', 'Seluruh Perangkat Desa Pancaroba', 'Kegiatan Rapat', 'Rapat Penyaluran Dana Kegiatan ', 'Marulian'),
(2, 'BA/22/34/2201', '2025-07-31', 'Seluruh Perangkat Desa Pancaroba', 'Kegiatan Rapat', 'rapat', 'Marulian'),
(3, 'BA/22/34/2201', '2025-10-27', 'Camat', 'Undangan', 'xnxnnxn', 'kawisen'),
(4, '9999', '2025-12-04', 'Camat', 'Undangan', 'kkkk', 'kawisen');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_kelahiran`
--

CREATE TABLE `sk_kelahiran` (
  `id` int(11) NOT NULL,
  `nomor` varchar(50) NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `anak_ke` int(11) NOT NULL,
  `gender` enum('Laki-Laki','Perempuan') NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat_anak` text NOT NULL,
  `penolong` enum('Dukun Bayi','Dokter','Bidan') NOT NULL,
  `alamat_penolong` text NOT NULL,
  `nik_ibu` varchar(50) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `t_lahir_ibu` varchar(100) NOT NULL,
  `alamat_ibu` text NOT NULL,
  `nik_ayah` varchar(50) NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `t_lahir_ayah` varchar(100) NOT NULL,
  `alamat_ayah` text NOT NULL,
  `tanggal_surat` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_kelahiran`
--

INSERT INTO `sk_kelahiran` (`id`, `nomor`, `nama_kades`, `nama_anak`, `anak_ke`, `gender`, `kabupaten`, `tgl_lahir`, `alamat_anak`, `penolong`, `alamat_penolong`, `nik_ibu`, `nama_ibu`, `t_lahir_ibu`, `alamat_ibu`, `nik_ayah`, `nama_ayah`, `t_lahir_ayah`, `alamat_ayah`, `tanggal_surat`) VALUES
(1, 'AK/11/22/3002', 'Marulian', 'Anna Liana', 1, 'Perempuan', 'Sungai Ambawang', '2024-02-22', 'Desa Pancaroba', 'Bidan', 'Desa Pancaroba', '1112256789076266262', 'Alina Sulina', 'Sungai Ambawang, 11 November 2000', 'Desa Pancaroba', '1666666222828272727', 'Suteno Supri', 'Jompang, 22 Agustus 1997', 'Jompang', '2024-04-22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_kematian`
--

CREATE TABLE `sk_kematian` (
  `id` int(11) NOT NULL,
  `nomor` varchar(50) NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `no_kk` varchar(50) NOT NULL,
  `t_lahir` varchar(100) NOT NULL,
  `umur` int(3) NOT NULL,
  `gender` enum('Laki-Laki','Perempuan') NOT NULL,
  `agama` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `die_tanggal` date NOT NULL,
  `die_kecamatan` varchar(100) NOT NULL,
  `die_kab_kota` varchar(100) NOT NULL,
  `die_provinsi` varchar(100) NOT NULL,
  `die_sebab` varchar(200) NOT NULL,
  `die_surat_guna` varchar(200) NOT NULL,
  `tanggal_surat` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_kematian`
--

INSERT INTO `sk_kematian` (`id`, `nomor`, `nama_kades`, `nama`, `nik`, `no_kk`, `t_lahir`, `umur`, `gender`, `agama`, `status`, `pekerjaan`, `alamat`, `die_tanggal`, `die_kecamatan`, `die_kab_kota`, `die_provinsi`, `die_sebab`, `die_surat_guna`, `tanggal_surat`) VALUES
(1, 'SK/22/89/2003', 'Marulian', 'ABCD', '6281234567891002', '6281234567891002', 'Khayangan', 80, 'Laki-Laki', 'Katolik', 'Cerai Mati', 'Buruh Tani', 'jl O', '2000-02-22', 'A', 'B', 'C', 'Misterius', 'Wafat', '2013-02-22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_notulen`
--

CREATE TABLE `sk_notulen` (
  `id` int(11) NOT NULL,
  `jenis_rapat` enum('sidang','rapat') NOT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `acara` text DEFAULT NULL,
  `nama_ketua` varchar(100) DEFAULT NULL,
  `nama_sekretaris` varchar(100) DEFAULT NULL,
  `pencatat` varchar(100) DEFAULT NULL,
  `peserta` text DEFAULT NULL,
  `pembahasan` text DEFAULT NULL,
  `kesimpulan` text DEFAULT NULL,
  `nama_penjabat` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_notulen`
--

INSERT INTO `sk_notulen` (`id`, `jenis_rapat`, `hari`, `tanggal`, `acara`, `nama_ketua`, `nama_sekretaris`, `pencatat`, `peserta`, `pembahasan`, `kesimpulan`, `nama_penjabat`, `created_at`) VALUES
(1, 'rapat', 'senin', '2024-12-22', 'Kegiatan Retret\nPenyampaian', 'Sistro', 'Susi', 'Ana', 'budi\nandi\nsusanti\nsulastri', 'Kegiatan Makan gratis', 'Oke mantap', 'Sistro', '2025-07-31 05:34:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sk_undangan`
--

CREATE TABLE `sk_undangan` (
  `id` int(11) NOT NULL,
  `nomor` varchar(100) DEFAULT NULL,
  `kepada` varchar(255) DEFAULT NULL,
  `sifat` varchar(100) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `hari` varchar(50) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu_acara` varchar(100) DEFAULT NULL,
  `tempat_acara` varchar(255) DEFAULT NULL,
  `nama_acara` varchar(255) DEFAULT NULL,
  `isi_penutup_surat` text DEFAULT NULL,
  `nama_kades` varchar(100) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `tembusan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sk_undangan`
--

INSERT INTO `sk_undangan` (`id`, `nomor`, `kepada`, `sifat`, `lampiran`, `hari`, `tanggal`, `waktu_acara`, `tempat_acara`, `nama_acara`, `isi_penutup_surat`, `nama_kades`, `tanggal_surat`, `tembusan`, `created_at`) VALUES
(1, 'AK/11/22/3002', 'Seluruh Perangkat Desa Pancaroba', 'Semua', '1', 'senin', '2025-02-22', '22.00 WIB', 'rapat', 'Kegiatan', 'Dengan Ini.......', 'Marulian', '2025-07-31', 'Anggaran RP 1.000.000\nAnggaran RP 1.000.000\nAnggaran RP 1.000.000', '2025-07-31 05:12:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal_math`
--

CREATE TABLE `soal_math` (
  `id_math` int(11) NOT NULL,
  `soal` varchar(50) NOT NULL,
  `jawaban` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `soal_math`
--

INSERT INTO `soal_math` (`id_math`, `soal`, `jawaban`) VALUES
(1, '1 + 1', 2),
(2, '1 + 2', 3),
(3, '1 + 3', 4),
(4, '1 + 4', 5),
(5, '1 + 5', 6),
(6, '1 + 6', 7),
(7, '1 + 7', 8),
(8, '1 + 8', 9),
(9, '1 + 9', 10),
(10, '1 + 10', 11),
(11, '2 + 1', 3),
(12, '2 + 2', 4),
(13, '2 + 3', 5),
(14, '2 + 4', 6),
(15, '2 + 5', 7),
(16, '2 + 6', 8),
(17, '2 + 7', 9),
(18, '2 + 8', 10),
(19, '2 + 9', 11),
(20, '2 + 10', 12),
(21, '3 + 1', 4),
(22, '3 + 2', 5),
(23, '3 + 3', 6),
(24, '3 + 4', 7),
(25, '3 + 5', 8),
(26, '3 + 6', 9),
(27, '3 + 7', 10),
(28, '3 + 8', 11),
(29, '3 + 9', 12),
(30, '3 + 10', 13),
(31, '4 + 1', 5),
(32, '4 + 2', 6),
(33, '4 + 3', 7),
(34, '4 + 4', 8),
(35, '4 + 5', 9),
(36, '4 + 6', 10),
(37, '4 + 7', 11),
(38, '4 + 8', 12),
(39, '4 + 9', 13),
(40, '4 + 10', 14),
(41, '5 + 1', 6),
(42, '5 + 2', 7),
(43, '5 + 3', 8),
(44, '5 + 4', 9),
(45, '5 + 5', 10),
(46, '5 + 6', 11),
(47, '5 + 7', 12),
(48, '5 + 8', 13),
(49, '5 + 9', 14),
(50, '5 + 10', 15),
(51, '6 + 1', 7),
(52, '6 + 2', 8),
(53, '6 + 3', 9),
(54, '6 + 4', 10),
(55, '6 + 5', 11),
(56, '6 + 6', 12),
(57, '6 + 7', 13),
(58, '6 + 8', 14),
(59, '6 + 9', 15),
(60, '6 + 10', 16),
(61, '7 + 1', 8),
(62, '7 + 2', 9),
(63, '7 + 3', 10),
(64, '7 + 4', 11),
(65, '7 + 5', 12),
(66, '7 + 6', 13),
(67, '7 + 7', 14),
(68, '7 + 8', 15),
(69, '7 + 9', 16),
(70, '7 + 10', 17),
(71, '8 + 1', 9),
(72, '8 + 2', 10),
(73, '8 + 3', 11),
(74, '8 + 4', 12),
(75, '8 + 5', 13),
(76, '8 + 6', 14),
(77, '8 + 7', 15),
(78, '8 + 8', 16),
(79, '8 + 9', 17),
(80, '8 + 10', 18),
(81, '9 + 1', 10),
(82, '9 + 2', 11),
(83, '9 + 3', 12),
(84, '9 + 4', 13),
(85, '9 + 5', 14),
(86, '9 + 6', 15),
(87, '9 + 7', 16),
(88, '9 + 8', 17),
(89, '9 + 9', 18),
(90, '9 + 10', 19),
(91, '10 + 1', 11),
(92, '10 + 2', 12),
(93, '10 + 3', 13),
(94, '10 + 4', 14),
(95, '10 + 5', 15),
(96, '10 + 6', 16),
(97, '10 + 7', 17),
(98, '10 + 8', 18),
(99, '10 + 9', 19),
(100, '10 + 10', 20);

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_anggota`
--

CREATE TABLE `struktur_anggota` (
  `id_strukturanggota` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `dibuat_oleh` varchar(100) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `struktur_anggota`
--

INSERT INTO `struktur_anggota` (`id_strukturanggota`, `nama`, `jabatan`, `foto`, `dibuat_oleh`, `dibuat_pada`, `updated_at`, `created_at`) VALUES
(29, 'Marulian', 'Kepala Desa', 'kades.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 10:28:52', '2025-07-02 11:25:18'),
(30, 'Fransiskus Herdianus', 'Sekretaris Desa', 'sekdes.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(31, 'Ayu Lestari', 'Kepala Urusan Tata Usaha dan Umum', 'anggota_68dc95990eee33.56317766.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 09:44:41', '2025-07-02 11:25:18'),
(32, 'Hendrianus.S,Kom', 'Kepala Urusan Keuangan', 'kepalaurusan_keuangan.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(33, 'Daniel S Kharlin', 'Kepala Seksi dan Pemerintahan', 'kepalaseksi_pemerintahan.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(34, 'Antonius Rani', 'Kepala Seksi dan Kesejahteraan', 'kepalaseksi_kesejahteraan.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(35, 'Billie Agrie Oktada', 'Kepala Seksi dan Pelayanan', 'kepsek_pelayanan.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(36, 'Fransiskus Ukus', 'Kepala Dusun Pancaroba', 'kepaladusun_pancaroba.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(37, 'Anguan', 'Kepala Dusun Cangkok Manis', 'kepaladusun_cangkokmanis.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(38, 'Trisno Ogen', 'Kepala Dusun Sangku', 'kepaladusun_sangku.jpg', NULL, '2025-10-01 08:54:23', '2025-11-19 13:31:22', '2025-07-02 11:25:18'),
(39, 'Wida Yuana Ningsih. D', 'Kepala Dusun Tapah', 'kepaladusun_tapah.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(40, 'Sariman', 'Kepala Dusun Panca Maju', 'kepaladusun_pancamaju.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18'),
(41, 'Hendra Winata', 'Kepala Dusun Sairi', 'kepaladusun_sairi.jpg', NULL, '2025-10-01 08:54:23', '2025-10-01 08:54:23', '2025-07-02 11:25:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suratkeluar`
--

CREATE TABLE `suratkeluar` (
  `id_skr` int(11) NOT NULL,
  `no_surat` varchar(30) NOT NULL,
  `tanggal_kirim` date NOT NULL,
  `tujuan` varchar(20) NOT NULL,
  `isi_singkat` varchar(20) NOT NULL,
  `unit_pengelolaan` varchar(30) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  `atas_nama` varchar(30) NOT NULL,
  `file` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `pesan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `suratkeluar`
--

INSERT INTO `suratkeluar` (`id_skr`, `no_surat`, `tanggal_kirim`, `tujuan`, `isi_singkat`, `unit_pengelolaan`, `keterangan`, `atas_nama`, `file`, `status`, `pesan`) VALUES
(10, 'SKR0001', '2024-06-06', 'sanggau', 'sosialisasi wilayah', 'sekretaris desa', 'segera', 'suhardi', 'halaman kedua (2).docx', 'Disetujui', 'perbaiki'),
(12, 'SKR0002', '2024-10-12', 'sanggau', 'undangan rapat bupat', 'kasi pem', 'segera', 'pandrian', 'LEMBAR KOMUNIKASI (1) (2).docx', 'Disetujui', 'kjgguia'),
(16, 'SKR0006', '2024-07-11', 'sanggau', 'undangan rapat bupat', 'kasi pem', 'segera', 'dadang', 'agenda laporan masuk.jpg', 'Disetujui', ''),
(20, 'SKR0010', '2024-11-08', 'sanggau', 'mengadakan rapat ter', 'sekretaris desa', 'segera', 'BAMBANG', 'Surat Keterangan Usaha (27).pdf', 'Disetujui', ''),
(21, 'SKR0011', '2024-10-29', 'sanggau', 'sosialisasi wilayah', 'kasi pem', 'segera', 'arfi', 'Surat Keterangan Usaha (22).pdf', 'Disetujui', ''),
(22, 'SKR0012', '2024-10-29', 'desa maju karya', 'mengadakan rapat ter', 'kasi pem', 'segera', 'dadang', 'Surat Keterangan Usaha (3).pdf', 'Disetujui', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suratmasuk`
--

CREATE TABLE `suratmasuk` (
  `id_sm` int(11) NOT NULL,
  `no_surat` varchar(50) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `isi_singkat` varchar(30) NOT NULL,
  `instansi_pengiriman` varchar(20) NOT NULL,
  `unit_pengelolaan` varchar(30) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  `atas_nama` varchar(30) NOT NULL,
  `file` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `pesan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `suratmasuk`
--

INSERT INTO `suratmasuk` (`id_sm`, `no_surat`, `tanggal_surat`, `isi_singkat`, `instansi_pengiriman`, `unit_pengelolaan`, `keterangan`, `atas_nama`, `file`, `status`, `pesan`) VALUES
(14, 'SUR0003', '2024-08-20', 'undangan rapat bupati', 'Bupati Kabupaten Sin', 'Kaur Pemerintahaan', 'Rapat', 'Bupati Sanggau', 'SURAT PERNYATAAN.docx', 'Disetujui', 'mantap'),
(23, 'SUR0008', '2024-05-08', 'mengadakan rapat terbuka di de', 'kantor camat parindu', 'kasi pem', 'segera', 'andi', 'KUISIONER KANTOR DESA HIBUN.docx', 'Disetujui', 'perbiki data yang salah'),
(24, 'SUR0009', '2024-08-09', 'sosialisasi wilayah', 'kantor bupati sangga', 'sekretaris desa', 'segera', 'ardi', 'LEMBAR KONSULTASI JURNAL.docx', 'Disetujui', NULL),
(28, 'SUR0010', '2024-11-01', 'undangan rapat bupati', 'Bupati Kabupaten Sin', 'sekretaris desa', 'segera', 'dadang', 'Surat Keterangan Usaha (27).pdf', 'Disetujui', NULL),
(29, 'SUR0011', '2024-11-01', 'sosialisasi wilayah', 'rumah sakit parindu', 'kasi pem', 'segera', 'adiwidodo', 'Surat Keterangan Usaha.pdf', 'Disetujui', 'sudah bagus');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_izin`
--

CREATE TABLE `surat_izin` (
  `id` int(11) NOT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `surat_tentang` text DEFAULT NULL,
  `dasar_surat` text DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `surat_untuk` text DEFAULT NULL,
  `tgl_surat` date DEFAULT NULL,
  `nama_kades` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `surat_izin`
--

INSERT INTO `surat_izin` (`id`, `nomor_surat`, `surat_tentang`, `dasar_surat`, `nama`, `jabatan`, `alamat`, `surat_untuk`, `tgl_surat`, `nama_kades`, `created_at`) VALUES
(1, 'AS/11/12/1234', 'A', 'a . a', 'Susilo', 'Petugas', 'jl. abc', 'Kegiatan', '2025-07-31', 'Marulian', '2025-07-31 03:16:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_keterangan`
--

CREATE TABLE `surat_keterangan` (
  `id` int(11) NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `gender` enum('Laki-Laki','Perempuan') NOT NULL,
  `agama` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `keterangan` text NOT NULL,
  `desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `seorang` varchar(255) NOT NULL,
  `pergunaan_surat` text NOT NULL,
  `tanggal_surat` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `surat_keterangan`
--

INSERT INTO `surat_keterangan` (`id`, `nomor`, `nama_kades`, `nama`, `nik`, `tempat_lahir`, `gender`, `agama`, `status`, `pekerjaan`, `alamat`, `keterangan`, `desa`, `kecamatan`, `seorang`, `pergunaan_surat`, `tanggal_surat`) VALUES
(1, 'BA/22/34/2200', 'Marulian', 'Susilo', '6281234567891002', 'Jangkang', 'Laki-Laki', 'Katolik', 'Menikah', 'Karyawan', 'Jl Trans Kalimantan', 'Mengikut Kegiatan Khusus', 'Pancaroba', 'Sungai Ambawang', 'Dusun Limbai', 'Kegiatan Khusus', '0000-00-00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_perintah_tugas`
--

CREATE TABLE `surat_perintah_tugas` (
  `id` int(11) NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `dasar_surat` text NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `surat_untuk` text NOT NULL,
  `tanggal_surat` date NOT NULL,
  `nama_kades` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `surat_perintah_tugas`
--

INSERT INTO `surat_perintah_tugas` (`id`, `nomor`, `dasar_surat`, `nama`, `jabatan`, `surat_untuk`, `tanggal_surat`, `nama_kades`) VALUES
(1, 'BA/22/34/2200', 'Perintah', 'Sumiati,Sumanto', 'Se. Admin,Se. Kades', 'Kegiatan', '2025-07-31', 'Marulian');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(40) NOT NULL,
  `aktif` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `nama_lengkap`, `jenis_kelamin`, `jabatan`, `username`, `password`, `aktif`) VALUES
(23, 'Pelagia Melati', 'Perempuan', 'Admin Sektetaris', 'pelagia_staff', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'Y'),
(24, 'Rafael Agriero. F', 'Laki-laki', 'Admin Pengurus', 'rafael_staff', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'Y'),
(25, 'Alpon Siyus', 'Laki-laki', 'Admin Wakil Ketua', 'alpon_staff', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'Y'),
(26, 'Heryanto Kawisen', 'Laki-laki', 'Admin Ketua', 'kawisen_staff', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'Y'),
(27, 'Admin Utama', 'Laki-laki', 'Petugas', 'admin', '$2y$10$113YIKtxcogjmL2JPI/8deYxls.vCXziG', 'Y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `umur_penduduk`
--

CREATE TABLE `umur_penduduk` (
  `id` int(11) NOT NULL,
  `umur_label` varchar(20) NOT NULL,
  `desa` varchar(50) NOT NULL,
  `laki_laki` int(11) DEFAULT 0,
  `perempuan` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `umur_penduduk`
--

INSERT INTO `umur_penduduk` (`id`, `umur_label`, `desa`, `laki_laki`, `perempuan`, `created_at`, `created_by`, `updated_at`) VALUES
(1, '0-12 bulan', 'PANCAROBA', 2, 1, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(2, '0-12 bulan', 'SANGKU', 3, 4, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(3, '0-12 bulan', 'TAPAH', 1, 3, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(4, '0-12 bulan', 'CANGKOK MANIS', 0, 0, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(5, '0-12 bulan', 'PANCAMAJU', 5, 4, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(6, '0-12 bulan', 'SAIRI', 3, 3, '2025-09-29 07:47:42', 'kawisen_staff', '2025-09-29 09:02:58'),
(7, '1', 'PANCAROBA', 5, 5, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17'),
(8, '1', 'SANGKU', 2, 6, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17'),
(9, '1', 'TAPAH', 7, 2, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17'),
(10, '1', 'CANGKOK MANIS', 2, 1, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17'),
(11, '1', 'PANCAMAJU', 6, 3, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17'),
(12, '1', 'SAIRI', 1, 3, '2025-09-29 07:52:09', 'kawisen_staff', '2025-09-29 08:21:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `agama_desa`
--
ALTER TABLE `agama_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `apbdes`
--
ALTER TABLE `apbdes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `apbdesa`
--
ALTER TABLE `apbdesa`
  ADD PRIMARY KEY (`id_apbdesa`),
  ADD UNIQUE KEY `tahun` (`tahun`);

--
-- Indeks untuk tabel `belanja`
--
ALTER TABLE `belanja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `buku_pemakaman`
--
ALTER TABLE `buku_pemakaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `disabilitas`
--
ALTER TABLE `disabilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dusun`
--
ALTER TABLE `dusun`
  ADD PRIMARY KEY (`id_dusun`);

--
-- Indeks untuk tabel `etnis`
--
ALTER TABLE `etnis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `footer`
--
ALTER TABLE `footer`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indeks untuk tabel `galeri_desa`
--
ALTER TABLE `galeri_desa`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indeks untuk tabel `infografis`
--
ALTER TABLE `infografis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `informasi_desa`
--
ALTER TABLE `informasi_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `berita_id` (`berita_id`);

--
-- Indeks untuk tabel `lembaga_pendidikan`
--
ALTER TABLE `lembaga_pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `listing_peta`
--
ALTER TABLE `listing_peta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_dibuat_pada` (`dibuat_pada`);

--
-- Indeks untuk tabel `mata_pencaharian`
--
ALTER TABLE `mata_pencaharian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mutasi_antar`
--
ALTER TABLE `mutasi_antar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  ADD PRIMARY KEY (`id_pengunjung`);

--
-- Indeks untuk tabel `pindah_datang`
--
ALTER TABLE `pindah_datang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil_desa`
--
ALTER TABLE `profil_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `site_banners`
--
ALTER TABLE `site_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_ahliwaris`
--
ALTER TABLE `sk_ahliwaris`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_ahliwaris_detail`
--
ALTER TABLE `sk_ahliwaris_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indeks untuk tabel `sk_biasa`
--
ALTER TABLE `sk_biasa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_edaran`
--
ALTER TABLE `sk_edaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_kelahiran`
--
ALTER TABLE `sk_kelahiran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_kematian`
--
ALTER TABLE `sk_kematian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_notulen`
--
ALTER TABLE `sk_notulen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sk_undangan`
--
ALTER TABLE `sk_undangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `soal_math`
--
ALTER TABLE `soal_math`
  ADD PRIMARY KEY (`id_math`);

--
-- Indeks untuk tabel `struktur_anggota`
--
ALTER TABLE `struktur_anggota`
  ADD PRIMARY KEY (`id_strukturanggota`);

--
-- Indeks untuk tabel `suratkeluar`
--
ALTER TABLE `suratkeluar`
  ADD PRIMARY KEY (`id_skr`);

--
-- Indeks untuk tabel `suratmasuk`
--
ALTER TABLE `suratmasuk`
  ADD PRIMARY KEY (`id_sm`);

--
-- Indeks untuk tabel `surat_izin`
--
ALTER TABLE `surat_izin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `surat_keterangan`
--
ALTER TABLE `surat_keterangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `surat_perintah_tugas`
--
ALTER TABLE `surat_perintah_tugas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `umur_penduduk`
--
ALTER TABLE `umur_penduduk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `agama_desa`
--
ALTER TABLE `agama_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `apbdes`
--
ALTER TABLE `apbdes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `apbdesa`
--
ALTER TABLE `apbdesa`
  MODIFY `id_apbdesa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `belanja`
--
ALTER TABLE `belanja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `buku_pemakaman`
--
ALTER TABLE `buku_pemakaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `disabilitas`
--
ALTER TABLE `disabilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `dusun`
--
ALTER TABLE `dusun`
  MODIFY `id_dusun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `etnis`
--
ALTER TABLE `etnis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `footer`
--
ALTER TABLE `footer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `galeri_desa`
--
ALTER TABLE `galeri_desa`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `infografis`
--
ALTER TABLE `infografis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `informasi_desa`
--
ALTER TABLE `informasi_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `lembaga_pendidikan`
--
ALTER TABLE `lembaga_pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `listing_peta`
--
ALTER TABLE `listing_peta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `mata_pencaharian`
--
ALTER TABLE `mata_pencaharian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `mutasi_antar`
--
ALTER TABLE `mutasi_antar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  MODIFY `id_pengunjung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT untuk tabel `pindah_datang`
--
ALTER TABLE `pindah_datang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `profil_desa`
--
ALTER TABLE `profil_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `site_banners`
--
ALTER TABLE `site_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `sk_ahliwaris`
--
ALTER TABLE `sk_ahliwaris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `sk_ahliwaris_detail`
--
ALTER TABLE `sk_ahliwaris_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `sk_biasa`
--
ALTER TABLE `sk_biasa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `sk_edaran`
--
ALTER TABLE `sk_edaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `sk_kelahiran`
--
ALTER TABLE `sk_kelahiran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sk_kematian`
--
ALTER TABLE `sk_kematian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sk_notulen`
--
ALTER TABLE `sk_notulen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sk_undangan`
--
ALTER TABLE `sk_undangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `soal_math`
--
ALTER TABLE `soal_math`
  MODIFY `id_math` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT untuk tabel `struktur_anggota`
--
ALTER TABLE `struktur_anggota`
  MODIFY `id_strukturanggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT untuk tabel `suratkeluar`
--
ALTER TABLE `suratkeluar`
  MODIFY `id_skr` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `suratmasuk`
--
ALTER TABLE `suratmasuk`
  MODIFY `id_sm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `surat_izin`
--
ALTER TABLE `surat_izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `surat_keterangan`
--
ALTER TABLE `surat_keterangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `surat_perintah_tugas`
--
ALTER TABLE `surat_perintah_tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `umur_penduduk`
--
ALTER TABLE `umur_penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`berita_id`) REFERENCES `berita` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sk_ahliwaris_detail`
--
ALTER TABLE `sk_ahliwaris_detail`
  ADD CONSTRAINT `sk_ahliwaris_detail_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `sk_ahliwaris` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
