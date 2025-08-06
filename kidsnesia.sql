-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2025 at 06:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kidsnesia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'kidsnesia', 'kidsnesia', 'kidsnesia');

-- --------------------------------------------------------

--
-- Table structure for table `email_verifications`
--

CREATE TABLE `email_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `token_verifikasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id_event` bigint(20) UNSIGNED NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `harga_event` int(11) NOT NULL,
  `jadwal_event` date NOT NULL,
  `foto_event` varchar(255) NOT NULL,
  `deskripsi_event` text NOT NULL,
  `kuota` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id_event`, `nama_event`, `harga_event`, `jadwal_event`, `foto_event`, `deskripsi_event`, `kuota`) VALUES
(1, '3d Digital Printing', 50000, '2025-04-01', '6832f5cdd4c9f.png', 'Belajar membuat karakter maskot 3D sesuai dengan pilihan daerah favoritmu', 20),
(2, 'Aku Cinta Indonesia', 75000, '2025-03-20', '6832f75b7c931.png', 'Lestarikan budaya leluhur dengan mengenal pakaian adat, rumah adat, alat musik tradisional, dan menjelajahi Indonesia dengan VR (Virtual Reality)', 20),
(3, 'Foto Studio', 75000, '2025-04-15', '6832fe7b4a53c.png', 'Abadikan momen spesial buah hati dengan sesi foto studio menggunakan pakaian adat dari 38 provinsi di Indonesia.', 20);

-- --------------------------------------------------------

--
-- Table structure for table `merchandise`
--

CREATE TABLE `merchandise` (
  `id_merchandise` bigint(20) UNSIGNED NOT NULL,
  `nama_merchandise` varchar(255) DEFAULT NULL,
  `harga_merchandise` int(11) DEFAULT NULL,
  `foto_merchandise` varchar(255) DEFAULT NULL,
  `deskripsi_merchandise` text DEFAULT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merchandise`
--

INSERT INTO `merchandise` (`id_merchandise`, `nama_merchandise`, `harga_merchandise`, `foto_merchandise`, `deskripsi_merchandise`, `stok`) VALUES
(1, 'Cap Pink', 20000, '6833117e8313c.jpg', 'Topi kasual warna pink lucu', 12),
(2, 'Cap Biru', 20000, '683312182da05.jpg', 'Topi kasual warna biru netral', 15);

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
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_05_24_163701_create_pelanggans_table', 1),
(3, '2025_05_25_074115_add_foto_profil_to_pelanggan_table', 2),
(4, '2025_05_25_091713_create_event_table', 3),
(5, '2025_05_25_092005_create_merchandise_table', 3),
(6, '2025_05_31_125502_add_email_verified_at_to_pelanggan_table', 4),
(7, '2025_05_31_125707_create_email_verifications_table', 5),
(8, '2025_05_31_125839_create_email_verifications_table', 6),
(9, '2025_05_31_141607_create_email_verifications_table', 7),
(10, '2025_05_31_145447_create_password_resets_table', 8),
(11, '2025_05_31_161657_add_token_reset_to_password_resets_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `token_reset` varchar(255) DEFAULT NULL,
  `otp` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `no_hp_pelanggan` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `token_expired_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email`, `password`, `nama_pelanggan`, `no_hp_pelanggan`, `token`, `token_expired_at`, `email_verified_at`, `foto_profil`) VALUES
(1, 'tes@gmail.com', '$2y$10$ptxYk3Cdrw0mK1Xn3wQT9uXn8dtR6xOzkJOuuPUA.v8S/fYPb4HHO', 'Tes Aja', '081234567890', 'feN01pCldEItCZW9eEbXA0CnXLKupXwH5mqnnZjYxV7wmHtKSMUfSDm09yS1', '2025-05-24 11:46:30', NULL, NULL),
(2, 'budi@example.com', '$2y$10$IHjajlRoxsZsohJ5K9TpgO6eeFJJp/p8NonUe1D8LW8gz6PxAJbFK', 'Budi Santoso', '08123456789', 'INhgPYE7R35n5P32H15nctykZtJTae1LQtxOkWPaP68YEceTc2ibBgHWdfxK', '2025-06-23 10:40:28', NULL, NULL),
(3, 'hannafachlany@gmail.com', '$2y$10$ET4z1OuJiu5Ys.UyjQXFwuqXz1HzHeUTWtlp3TpG.nUtbEwCR.JUS', 'Hanna', '08123456789', 'xe3S8GPclZNYtpasFJhsWeBCliKwOmJyoUwpQKLhLQJP3qwvyeVty8nG1Zkn', '2025-06-24 21:53:34', NULL, '6833f4ac61ba2.png'),
(7, 'krumpyayee@gmail.com', '$2y$10$eDQzp4Gt3qPX1EhtMr07lOLBMugdKZTDXpfkG5/FM0RBCnfi3wuXS', 'krumpyayee', '081234567890', '1I1Shm7pQX7Q7Ecy9TCkpDOLiWVUu2SciS2fwU15rNrF4b91mZwNuQ3B1ZOB', '2025-06-30 07:23:46', '2025-05-31 07:19:07', NULL);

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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `email_verifications`
--
ALTER TABLE `email_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_verifications_email_index` (`email`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id_event`);

--
-- Indexes for table `merchandise`
--
ALTER TABLE `merchandise`
  ADD PRIMARY KEY (`id_merchandise`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `pelanggan_email_unique` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_verifications`
--
ALTER TABLE `email_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id_event` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `merchandise`
--
ALTER TABLE `merchandise`
  MODIFY `id_merchandise` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
