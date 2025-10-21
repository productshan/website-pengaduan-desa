-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2025 at 12:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webdesa`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `phone`, `email`, `message`, `created_at`, `updated_at`) VALUES
(1, 'dwa', '321321', 'khairi@gmail.com', 'dwadwa', '2025-01-03 00:57:12', '2025-01-03 00:57:12'),
(2, 'dwadwa', 'dwa', 'dwa@dwadwa', 'dwa', '2025-01-03 00:57:57', '2025-01-03 00:57:57'),
(3, 'khairi', '08974199311', 'petugas@desa.com', 'dwa', '2025-01-03 00:58:32', '2025-01-03 00:58:32'),
(4, 'dwadwa', '321321', 'khairi@gmail.com', 'wdadwa', '2025-01-03 01:12:04', '2025-01-03 01:12:04'),
(5, 'dwadwa', 'dwadwa', 'dwa@dwadwa', 'dwadwa', '2025-01-11 08:42:57', '2025-01-11 08:42:57');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(6, '2014_10_12_000000_create_users_table', 1),
(7, '2014_10_12_100000_create_password_resets_table', 1),
(8, '2019_08_19_000000_create_failed_jobs_table', 1),
(9, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(10, '2024_12_27_035006_add_role_to_users_table', 1),
(11, '2025_01_01_141455_add_phone_to_users_table', 2),
(14, '2025_01_01_141749_add_phones_to_users_table', 3),
(15, '2025_01_01_172326_create_sejarah_web_table', 3),
(16, '2025_01_01_173208_create_sejarah_table', 4),
(17, '2025_01_01_173316_add_gambar_to_sejarah_table', 5),
(18, '2025_01_01_191646_create_cache_table', 6),
(19, '2025_01_01_191711_create_sessions_table', 6),
(20, '2025_01_02_011701_create_pemerintahan_desa_table', 7),
(21, '2025_01_02_185029_create_pengaduan_table', 8),
(22, '2025_01_02_185203_add_gambar_to_pengaduan_table', 8),
(23, '2025_01_03_075319_create_contacts_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemerintahan_desas`
--

CREATE TABLE `pemerintahan_desas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemerintahan_desas`
--

INSERT INTO `pemerintahan_desas` (`id`, `nama`, `jabatan`, `gambar`, `created_at`, `updated_at`) VALUES
(5, 'Hemdi S.pd', 'Kepala Desa', 'gambar/95pdiheSImvM7fwa3T2Up1XPsCVf3DUEHhrRc0sV.jpg', '2025-01-01 18:48:43', '2025-01-11 09:17:07'),
(6, 'RUDI.M ,S.Pd.I.,M.E', 'Sekretariat Desa', 'gambar/Ku8jwnXVbxIrzYdax5SK1BmtwUMMHMjuCqAp5Y5w.jpg', '2025-01-01 18:52:26', '2025-01-01 18:52:26');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduans`
--

CREATE TABLE `pengaduans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `masyarakat_id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi` text NOT NULL,
  `status` enum('pending','proses','selesai') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sejarahs`
--

CREATE TABLE `sejarahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sejarahs`
--

INSERT INTO `sejarahs` (`id`, `judul`, `deskripsi`, `created_at`, `updated_at`, `gambar`) VALUES
(2, 'Sejarah Desan Pangestu', '<p><strong>Selamat datang di Desa Pangestu,</strong> sebuah desa yang terletak di jantung alam, penuh dengan pesona dan kekayaan budaya. Desa ini merupakan tempat yang memadukan antara kemajuan dan kearifan lokal. Dengan pemandangan alam yang memukau dan komunitas yang ramah, Desa Pangestu menjadi tempat yang ideal untuk merasakan kedamaian dan kehangatan. Sebagai desa yang terus berkembang, kami berkomitmen untuk menjaga warisan budaya yang telah ada sambil mengembangkan potensi desa ke arah yang lebih baik. Dengan berbagai program pembangunan yang fokus pada kesejahteraan masyarakat, pendidikan, dan pengelolaan lingkungan, Desa Pangestu siap menyambut masa depan dengan penuh harapan. Temukan lebih banyak informasi tentang sejarah, kegiatan, serta layanan yang ada di Desa Pangestu melalui situs web ini. Kami berharap dapat memperkenalkan lebih dalam tentang keindahan alam dan budaya kami yang unik.</p>', '2025-01-01 10:50:11', '2025-01-11 09:15:57', 'gambar/NqIEdbp1b3eXFj2ITxfazYK7EuYFNpCJMjZ4z5Ez.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `nik` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `nik`, `alamat`) VALUES
(11, 'Admin Desa', 'admin@desa.com', '2025-01-01 07:18:47', '$2y$10$DOsfktY0KEqjErTnyEpTG.bXLXBv5PDkFvEkApirWZnYpQf/X9ZwG', 'eVqgWdIjQhfuF5wYR5jQ5ksn24oEKVhoP1jJFNrxqc5awRdn3jJgozuXFwqT', '2025-01-01 07:18:47', '2025-01-11 09:10:41', 'admin', '08974199311', '1234567', 'Jl Desa Pangestu 08'),
(12, 'Petugas Desa', 'petugas@desa.com', '2025-01-01 07:18:47', '$2y$10$9HPWxXoA50i0T9WrK6cs9uBMMt5MZQ5D8f8/LMZrVCysQ0zwowqHW', 'k52qf2FBypxgqaIuyM4tYJ1w9hxkqqfThmXu10dZaBOSjX1BpBU8r1dRVNDa', '2025-01-01 07:18:47', '2025-01-11 09:27:52', 'petugas', '08217319183', '7654321', 'Jl Desa Pangestu 09'),
(13, 'Masyarakat Desa', 'masyarakat@desa.com', '2025-01-01 07:18:47', '$2y$10$O6/wVoHvHuZeVnYIjj8kW.lVFKxnuXXteQUG/uheRPVFAV.oXfcfe', 'zqPitcrQ0z', '2025-01-01 07:18:47', '2025-01-01 07:18:47', 'masyarakat', NULL, '', ''),
(37, 'Bimo Pd', 'bimo@gmail.com', NULL, '$2y$10$WSGM43Zxqv8Ofu2r/M3kNOKe4XWqSqu8hCqDu/fVKsf8nAMxVA3NO', NULL, '2025-01-11 08:56:54', '2025-01-11 08:58:39', 'petugas', '0829312321', '23132133232', 'Jl Mawarr'),
(40, 'Mbappe', 'mbappe@gmail.com', NULL, '$2y$10$Ewm/WLOa19wCI6DcCS7ZHOmCbxWLUzNWQ0Xv27UOwP3MEvyYZe6um', NULL, '2025-01-11 11:37:44', '2025-01-11 11:37:44', 'masyarakat', '08974199311', '1234567', 'dwadwadwadwa');

-- --------------------------------------------------------

--
-- Table structure for table `visimisis`
--

CREATE TABLE `visimisis` (
  `id` int(255) NOT NULL,
  `judul` text NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visimisis`
--

INSERT INTO `visimisis` (`id`, `judul`, `deskripsi`, `created_at`, `updated_at`, `gambar`) VALUES
(1, 'Visi Misi Desa Pangestu', '<h3><strong>Visi Desa Pangestu</strong></h3><p><strong>\"Menjadi Desa Mandiri, Sejahtera, dan Berkelanjutan dengan Meningkatkan Kualitas Hidup Masyarakat melalui Pembangunan yang Berbasis Kearifan Lokal dan Teknologi.\"</strong></p><p>&nbsp;</p><h3><strong>Misi Desa Pangestu</strong></h3><p><strong>Meningkatkan Kesejahteraan Masyarakat</strong></p><ul><li>Mendorong peningkatan kualitas hidup masyarakat melalui program-program pemberdayaan ekonomi, pendidikan, dan kesehatan.</li></ul><p><strong>Pengelolaan Sumber Daya Alam yang Berkelanjutan</strong></p><ul><li>Mengelola dan memanfaatkan potensi alam secara bijaksana untuk keberlanjutan lingkungan dan kesejahteraan masyarakat, termasuk dalam bidang pertanian, perikanan, dan wisata alam.</li></ul><p><strong>Pembangunan Infrastruktur yang Merata</strong></p><ul><li>Memperbaiki dan membangun infrastruktur dasar yang memadai, seperti jalan, jembatan, air bersih, dan fasilitas publik, untuk mendukung aksesibilitas dan mobilitas masyarakat.</li></ul><p><strong>Pengembangan Pendidikan dan Keterampilan Masyarakat</strong></p><ul><li>Meningkatkan kualitas pendidikan dan Pelatihan keterampilan untuk menciptakan generasi muda yang cerdas, terampil, dan siap menghadapi tantangan masa depan.</li></ul><p><strong>Meningkatkan Partisipasi Aktif Masyarakat dalam Pembangunan</strong></p><ul><li>Mendorong partisipasi aktif masyarakat dalam proses perencanaan, pelaksanaan, dan pengawasan pembangunan desa.</li></ul><p><strong>Membangun Desa yang Bersih dan Sehat</strong></p><ul><li>Mengedepankan program kebersihan, sanitasi, dan kesehatan untuk menciptakan lingkungan yang bersih, sehat, dan nyaman bagi seluruh warga desa.</li></ul><p><strong>Memperkuat Nilai-Nilai Budaya dan Tradisi Lokal</strong></p><ul><li>Melestarikan budaya, adat istiadat, dan tradisi Lokal Desa Pangestu untuk memperkuat identitas dan kebanggaan masyarakat.</li></ul>', NULL, '2025-01-11 09:15:04', 'gambar/bJuWHmxiyxeE1iHekNYV1PFzDZIne5yyU43B0LqV.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemerintahan_desas`
--
ALTER TABLE `pemerintahan_desas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `masyarakat_id` (`masyarakat_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sejarahs`
--
ALTER TABLE `sejarahs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visimisis`
--
ALTER TABLE `visimisis`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pemerintahan_desas`
--
ALTER TABLE `pemerintahan_desas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengaduans`
--
ALTER TABLE `pengaduans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sejarahs`
--
ALTER TABLE `sejarahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `visimisis`
--
ALTER TABLE `visimisis`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD CONSTRAINT `pengaduans_ibfk_1` FOREIGN KEY (`masyarakat_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
