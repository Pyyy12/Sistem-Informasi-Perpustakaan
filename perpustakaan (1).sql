-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2025 at 05:44 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `no_anggota` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Mahasiswa','Dosen','Dosen Luar','Non Aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Mahasiswa',
  `no_identitas` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`no_anggota`, `nama`, `alamat`, `no_telp`, `status`, `no_identitas`, `created_at`, `updated_at`) VALUES
(1, 'upi', 'jlnnnn', '144', 'Dosen', '12345', '2025-12-13 18:46:44', '2025-12-13 18:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `no_document` bigint UNSIGNED NOT NULL,
  `kode_panggil` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_pararel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul_lain` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis_badan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pertanggungjawaban` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pertanggungjawaban_pararel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `badan_lain` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `konferensi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penerbit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_penerbit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `edisi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seri` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subyek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahasa_teks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_dokumen` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_dokumen` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buku_sumbangan` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tidak',
  `deskripsi_fisik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resensi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_umum` text COLLATE utf8mb4_unicode_ci,
  `catatan_isi` text COLLATE utf8mb4_unicode_ci,
  `tanggal_ketik` date DEFAULT NULL,
  `dokumentalis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_dokumen` int UNSIGNED NOT NULL DEFAULT '0',
  `jumlah_tersedia` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`no_document`, `kode_panggil`, `judul`, `judul_pararel`, `judul_lain`, `penulis`, `penulis_badan`, `pertanggungjawaban`, `pertanggungjawaban_pararel`, `badan_lain`, `konferensi`, `nama_penerbit`, `lokasi_penerbit`, `tahun_terbit`, `edisi`, `seri`, `kategori`, `subyek`, `bahasa_teks`, `media_dokumen`, `jenis_dokumen`, `lokasi_dokumen`, `buku_sumbangan`, `deskripsi_fisik`, `resensi`, `catatan_umum`, `catatan_isi`, `tanggal_ketik`, `dokumentalis`, `jumlah_dokumen`, `jumlah_tersedia`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Upin Ipin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 3, 0, '2025-12-13 18:56:00', '2025-12-13 21:01:57'),
(2, 'BUK-001', 'Palangkaraya', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 2, 0, '2025-12-13 19:36:39', '2025-12-13 22:17:15'),
(3, 'BUK-002', 'Palang', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 6, 0, '2025-12-13 19:38:40', '2025-12-13 22:15:56'),
(4, NULL, 'dsadada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-12-13 21:21:12', '2025-12-13 21:21:52'),
(5, NULL, 'Palangss', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 20, 0, '2025-12-13 21:54:51', '2025-12-13 21:58:40'),
(6, NULL, 'dsadadaTT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-12-13 22:23:47', '2025-12-13 22:23:47'),
(7, NULL, 'HAHAHAH', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Tidak', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-12-13 22:25:18', '2025-12-13 22:25:18');

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_peminjaman` bigint UNSIGNED NOT NULL,
  `no_document` bigint UNSIGNED NOT NULL,
  `jumlah_pinjam` int UNSIGNED NOT NULL DEFAULT '1',
  `status_item` enum('Dipinjam','Dikembalikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dipinjam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id_peminjaman`, `no_document`, `jumlah_pinjam`, `status_item`, `created_at`, `updated_at`) VALUES
(2, 3, 1, 'Dikembalikan', '2025-12-13 20:55:33', '2025-12-13 20:55:33'),
(3, 2, 1, 'Dikembalikan', '2025-12-13 21:00:11', '2025-12-13 21:00:11'),
(4, 1, 1, 'Dipinjam', '2025-12-13 21:01:57', '2025-12-13 21:01:57'),
(5, 4, 1, 'Dipinjam', '2025-12-13 21:21:52', '2025-12-13 21:21:52'),
(6, 5, 1, 'Dipinjam', '2025-12-13 21:55:19', '2025-12-13 21:55:19');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_13_162809_create_anggota_table', 1),
(6, '2025_12_13_162813_create_buku_table', 1),
(7, '2025_12_13_162817_create_peminjaman_table', 1),
(8, '2025_12_13_162829_create_detail_peminjaman_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` bigint UNSIGNED NOT NULL,
  `no_anggota` bigint UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `no_anggota`, `tanggal_pinjam`, `tanggal_kembali`, `created_at`, `updated_at`) VALUES
(2, 1, '2025-12-14', NULL, '2025-12-13 20:55:33', '2025-12-13 20:55:33'),
(3, 1, '2025-12-14', NULL, '2025-12-13 21:00:11', '2025-12-13 21:00:11'),
(4, 1, '2025-12-14', NULL, '2025-12-13 21:01:57', '2025-12-13 21:01:57'),
(5, 1, '2025-12-14', '2025-12-21', '2025-12-13 21:21:52', '2025-12-13 21:21:52'),
(6, 1, '2025-12-14', '2025-12-21', '2025-12-13 21:55:19', '2025-12-13 21:55:19');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Nama Pengguna Contoh', 'contoh@email.com', NULL, '$2y$10$XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', NULL, '2025-12-13 22:00:00', '2025-12-13 22:00:00'),
(2, 'Nama Pengguna Baru', 'baru@email.com', NULL, '$2y$10$R9.d/QpA0gXhHw.0.jB91O9vLw5sR9yLpI.2w4z.Gz3x8jT8kQ8vS', NULL, NULL, NULL),
(4, 'Nama Pengguna Baru', 'adri@email.com', NULL, '12345678', NULL, NULL, NULL),
(5, 'Test User', 'test@user.com', NULL, '$2y$12$LVubOosVhDfqXz7xnrhzbehEqWyOF5VWRWQ5U4JZ2iuozNNSrLMCa', NULL, '2025-12-13 10:37:05', '2025-12-13 10:37:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`no_anggota`),
  ADD UNIQUE KEY `anggota_no_telp_unique` (`no_telp`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`no_document`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD UNIQUE KEY `detail_peminjaman_id_peminjaman_no_document_unique` (`id_peminjaman`,`no_document`),
  ADD KEY `detail_peminjaman_no_document_foreign` (`no_document`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `peminjaman_no_anggota_foreign` (`no_anggota`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `no_anggota` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `no_document` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_id_peminjaman_foreign` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_no_document_foreign` FOREIGN KEY (`no_document`) REFERENCES `buku` (`no_document`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_no_anggota_foreign` FOREIGN KEY (`no_anggota`) REFERENCES `anggota` (`no_anggota`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
