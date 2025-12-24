-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 08:59 AM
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
-- Database: `3website`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `nama_barang`, `jumlah`, `created_at`, `updated_at`) VALUES
(1, 'Laptop', 4, '2025-10-28 21:59:11', '2025-11-13 06:34:31'),
(2, 'Printer', 6, '2025-10-29 20:37:32', '2025-11-13 06:34:31'),
(4, 'Barang 1', 5, '2025-11-06 02:10:40', '2025-11-09 15:24:37'),
(5, 'Kabel HDMI', 10, '2025-11-13 06:48:02', '2025-11-13 06:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('3website-cache-54321|127.0.0.1', 'i:1;', 1763020483),
('3website-cache-54321|127.0.0.1:timer', 'i:1763020483;', 1763020483),
('3website-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:7:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"arsip view all\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:4;i:1;i:5;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:17:\"arsip view public\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:4;i:1;i:6;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"arsip create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:4;i:1;i:5;i:2;i:6;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"arsip delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:4;i:1;i:5;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:18:\"arsip manage trash\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:4;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:18:\"arsip manage users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:4;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:18:\"arsip manage types\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:4;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:11:\"admin-arsip\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:14:\"co-admin-arsip\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:10:\"user-arsip\";s:1:\"c\";s:3:\"web\";}}}', 1763092588);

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
-- Table structure for table `detail_peminjamans`
--

CREATE TABLE `detail_peminjamans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_barang_history` varchar(255) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_peminjamans`
--

INSERT INTO `detail_peminjamans` (`id`, `peminjaman_id`, `barang_id`, `nama_barang_history`, `jumlah_pinjam`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Laptop', 4, '2025-10-29 22:15:30', '2025-10-29 22:15:30'),
(2, 1, 2, 'Printer', 5, '2025-10-29 22:15:30', '2025-10-29 22:15:30'),
(3, 2, NULL, 'Barang 1', 2, '2025-11-04 18:23:10', '2025-11-04 18:23:10'),
(4, 3, 2, 'Printer', 2, '2025-11-06 06:39:01', '2025-11-06 06:39:01'),
(5, 3, 1, 'Laptop', 1, '2025-11-06 06:39:01', '2025-11-06 06:39:01'),
(6, 4, 4, 'Barang 1', 1, '2025-11-09 13:28:01', '2025-11-09 13:28:01'),
(7, 5, 1, 'Laptop', 1, '2025-11-09 13:29:09', '2025-11-09 13:29:09'),
(8, 6, 2, 'Printer', 1, '2025-11-09 13:29:46', '2025-11-09 13:29:46'),
(9, 7, 4, 'Barang 1', 1, '2025-11-09 13:30:26', '2025-11-09 13:30:26'),
(10, 8, 1, 'Laptop', 1, '2025-11-09 13:32:45', '2025-11-09 13:32:45'),
(11, 9, 2, 'Printer', 1, '2025-11-09 13:33:32', '2025-11-09 13:33:32'),
(12, 10, 4, 'Barang 1', 1, '2025-11-09 13:34:03', '2025-11-09 13:34:03'),
(13, 11, 2, 'Printer', 1, '2025-11-09 13:35:10', '2025-11-09 13:35:10'),
(14, 12, 2, 'Printer', 1, '2025-11-09 13:36:14', '2025-11-09 13:36:14'),
(15, 13, 4, 'Barang 1', 1, '2025-11-09 13:36:56', '2025-11-09 13:36:56'),
(16, 14, 1, 'Laptop', 1, '2025-11-09 13:37:35', '2025-11-09 13:37:35'),
(17, 15, 4, 'Barang 1', 1, '2025-11-09 13:38:04', '2025-11-09 13:38:04'),
(18, 16, 1, 'Laptop', 1, '2025-11-09 13:41:00', '2025-11-09 13:41:00'),
(19, 17, 2, 'Printer', 1, '2025-11-09 15:22:52', '2025-11-09 15:22:52'),
(20, 18, 1, 'Laptop', 1, '2025-11-09 15:23:13', '2025-11-09 15:23:13'),
(21, 19, 4, 'Barang 1', 1, '2025-11-09 15:23:52', '2025-11-09 15:23:52'),
(22, 20, 1, 'Laptop', 1, '2025-11-09 15:24:11', '2025-11-09 15:24:11'),
(23, 21, 2, 'Printer', 1, '2025-11-09 15:24:53', '2025-11-09 15:24:53'),
(24, 22, 1, 'Laptop', 1, '2025-11-09 15:25:10', '2025-11-09 15:25:10'),
(25, 23, 1, 'Laptop', 3, '2025-11-12 07:29:34', '2025-11-12 07:29:34'),
(26, 23, 2, 'Printer', 4, '2025-11-12 07:29:34', '2025-11-12 07:29:34'),
(27, 24, 1, 'Laptop', 6, '2025-11-13 06:34:31', '2025-11-13 06:34:31'),
(28, 24, 2, 'Printer', 3, '2025-11-13 06:34:31', '2025-11-13 06:34:31');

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `letter_types`
--

CREATE TABLE `letter_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `letter_types`
--

INSERT INTO `letter_types` (`id`, `code`, `name`, `is_default`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'ND', 'Nota Dinas', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(2, 'SPRIN', 'Surat Perintah', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(3, 'ST', 'Surat Telegram', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(4, 'Bratel', 'Berita Telepon', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(5, 'SE', 'Surat Edaran', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(6, 'SKep', 'Surat Keputusan', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(7, 'Kep', 'Keputusan', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(8, 'K', 'Konfidensial', 1, '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(19, 'BR', 'Baru', 0, '2025-11-04 00:06:34', '2025-11-04 00:35:27', '2025-11-04 00:35:27'),
(20, 'N', 'Nanda', 0, '2025-11-04 00:42:19', '2025-11-13 07:20:35', '2025-11-13 07:20:35');

-- --------------------------------------------------------

--
-- Table structure for table `mails`
--

CREATE TABLE `mails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `classification_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_classification_name` varchar(255) DEFAULT NULL,
  `letter_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_letter_type_name` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `number` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `direction` enum('incoming','outgoing') NOT NULL,
  `sender` varchar(255) DEFAULT NULL,
  `recipient` varchar(255) DEFAULT NULL,
  `mail_date` date NOT NULL,
  `is_important` tinyint(1) NOT NULL DEFAULT 0,
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mails`
--

INSERT INTO `mails` (`id`, `classification_id`, `deleted_classification_name`, `letter_type_id`, `deleted_letter_type_name`, `user_id`, `number`, `title`, `direction`, `sender`, `recipient`, `mail_date`, `is_important`, `is_hidden`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 1, NULL, 2, NULL, 2, '003/S/001', 'TEST 3', 'incoming', NULL, NULL, '2025-10-23', 0, 0, '2025-10-29 06:54:23', '2025-10-29 06:54:23', NULL),
(5, 2, NULL, 5, NULL, 8, '001/B/01', 'TEST 1.1', 'incoming', 'wijaya', 'nanda', '2025-10-31', 0, 0, '2025-10-29 17:22:11', '2025-11-11 05:36:54', NULL),
(7, 1, NULL, NULL, 'Baru', 2, 't', 't', 'incoming', NULL, NULL, '2025-11-04', 0, 0, '2025-11-04 00:06:42', '2025-11-04 00:35:27', NULL),
(8, NULL, 'Wow', NULL, NULL, 2, '001/B/002', 'T', 'incoming', NULL, NULL, '2025-11-04', 0, 0, '2025-11-04 00:37:03', '2025-11-04 00:37:25', NULL),
(9, NULL, NULL, NULL, NULL, 2, 'k', 'i', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:12:42', '2025-11-11 05:29:33', NULL),
(10, NULL, NULL, NULL, NULL, 2, 'o', 'O', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:13:17', '2025-11-06 02:13:17', NULL),
(11, NULL, NULL, NULL, NULL, 2, 'z', 'a', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:14:02', '2025-11-06 02:14:02', NULL),
(12, NULL, NULL, NULL, NULL, 2, 'w', 'w', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:14:28', '2025-11-06 02:14:28', NULL),
(13, NULL, NULL, NULL, NULL, 2, 'y', 'x', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:15:19', '2025-11-06 02:15:19', NULL),
(14, NULL, NULL, NULL, NULL, 2, 'q', 'q', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:15:43', '2025-11-06 02:15:43', NULL),
(15, NULL, NULL, NULL, NULL, 2, '3', 'e', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:16:12', '2025-11-06 02:16:12', NULL),
(16, NULL, NULL, NULL, NULL, 2, 'r', 'r', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:16:36', '2025-11-06 02:16:36', NULL),
(17, NULL, NULL, NULL, NULL, 2, 'u', 'u', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:16:51', '2025-11-06 02:16:51', NULL),
(18, NULL, NULL, NULL, NULL, 2, 'p', 'p', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:17:11', '2025-11-06 02:17:11', NULL),
(19, NULL, NULL, NULL, NULL, 2, 'g', 'g', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:17:34', '2025-11-06 02:17:34', NULL),
(20, NULL, NULL, NULL, NULL, 2, 'h', 'h', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:17:49', '2025-11-06 02:17:49', NULL),
(21, NULL, NULL, NULL, NULL, 2, 'v', 'v', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:29:29', '2025-11-06 02:29:29', NULL),
(22, NULL, NULL, NULL, NULL, 2, 'j', 'j', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:29:58', '2025-11-06 02:29:58', NULL),
(23, NULL, NULL, NULL, NULL, 2, 'l', 'l', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:30:22', '2025-11-06 02:30:22', NULL),
(24, NULL, NULL, NULL, NULL, 2, 'f', 'f', 'incoming', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:30:57', '2025-11-06 02:30:57', NULL),
(25, NULL, NULL, NULL, NULL, 2, 'm', 'm', 'outgoing', NULL, NULL, '2025-11-06', 0, 0, '2025-11-06 02:31:23', '2025-11-06 02:31:23', NULL),
(26, 3, NULL, NULL, 'Nanda', 2, 'S', 'S', 'outgoing', NULL, NULL, '2025-11-10', 0, 0, '2025-11-10 01:44:30', '2025-11-13 07:20:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mail_attachments`
--

CREATE TABLE `mail_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail_id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mail_attachments`
--

INSERT INTO `mail_attachments` (`id`, `mail_id`, `filename`, `original_filename`, `mime_type`, `file_size`, `created_at`, `updated_at`) VALUES
(1, 3, 'private/arsip/mails/3/k41apeOM00BAifH9tnud08yPgqoPaqcfcwyH6gdB.docx', 'Template Proposal TA - Copy (AutoRecovered).docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 73379, '2025-10-29 06:54:25', '2025-10-29 06:54:25'),
(3, 5, 'private/arsip/mails/5/ykPURJA8S8JqUfcs1G9GUdJJiwwv83eOGA6eqWSp.pdf', 'hasil-plagiarisme-Proposal TA_Wijaya Ananda_40622100040.pdf', 'application/pdf', 1256460, '2025-10-29 17:22:13', '2025-10-29 17:22:13'),
(5, 7, 'private/arsip/mails/7/wm1g3Ct2D9tfkRs3uDhMjXXntabMSp9Jfgr2V236.png', 'V7J90gSzuL8RRpVNoNYL.png', 'image/png', 44657, '2025-11-04 00:06:44', '2025-11-04 00:06:44'),
(6, 26, 'private/arsip/mails/26/vL1rpOY6whYMsHPZvyPDirrgBHmKmSWnFHCUDNGt.pdf', 'PANDUAN_01_SERVICE_BARANG.pdf', 'application/pdf', 5076549, '2025-11-10 01:44:32', '2025-11-10 01:44:32');

-- --------------------------------------------------------

--
-- Table structure for table `mail_classifications`
--

CREATE TABLE `mail_classifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `access_level` enum('public','restricted') NOT NULL DEFAULT 'public',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mail_classifications`
--

INSERT INTO `mail_classifications` (`id`, `code`, `name`, `is_default`, `access_level`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'B', 'Biasa', 1, 'public', '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(2, 'R', 'Rahasia', 1, 'restricted', '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(3, 'SR', 'Sangat Rahasia', 1, 'restricted', '2025-10-22 23:41:13', '2025-10-22 23:41:13', NULL),
(19, 'Unclassified', 'Unclassified', 1, 'public', '2025-10-29 19:23:43', '2025-10-29 19:23:43', NULL),
(21, 'W', 'Wow', 0, 'public', '2025-11-04 00:36:46', '2025-11-04 00:37:25', '2025-11-04 00:37:25'),
(22, 'D', 'Damn', 0, 'restricted', '2025-11-04 00:40:59', '2025-11-13 07:15:55', '2025-11-13 07:15:55');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_05_235511_create_permission_tables', 1),
(5, '2025_10_06_021403_add_nrp_and_pangkat_to_users_table', 1),
(6, '2025_10_06_052219_create_barangs_table', 1),
(7, '2025_10_06_052407_create_peminjaman_table', 1),
(8, '2025_10_06_052443_create_detail_peminjaman_table', 1),
(9, '2025_10_07_084826_add_confirmation_columns_to_peminjamans_table', 1),
(10, '2025_10_08_032419_add_nama_barang_history_to_detail_peminjamans_table', 1),
(11, '2025_10_09_061900_create_services_table', 1),
(12, '2025_10_09_061903_add_nip_to_users_table', 1),
(13, '2025_10_20_024412_create_arsip_surat_tables', 1),
(14, '2025_10_20_042630_make_email_nullable_in_users_table', 1),
(15, '2025_10_30_014942_add_access_level_to_mail_classifications_table', 2),
(16, '2025_10_30_021846_update_mail_classifications_remove_confidential_level', 3),
(17, '2025_11_04_141500_update_mails_nullable_foreign_keys', 4);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 10),
(1, 'App\\Models\\User', 11),
(1, 'App\\Models\\User', 13),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 10),
(3, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 8),
(6, 'App\\Models\\User', 14);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjamans`
--

CREATE TABLE `peminjamans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'dipinjam',
  `user_confirmed_return` tinyint(1) NOT NULL DEFAULT 0,
  `admin_confirmed_return` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjamans`
--

INSERT INTO `peminjamans` (`id`, `user_id`, `tanggal_peminjaman`, `tanggal_pengembalian`, `status`, `user_confirmed_return`, `admin_confirmed_return`, `created_at`, `updated_at`) VALUES
(1, 10, '2025-10-31', '2025-11-03', 'dikembalikan', 0, 1, '2025-10-29 22:15:30', '2025-11-02 19:38:49'),
(2, 10, '2025-11-12', '2025-11-05', 'dikembalikan', 0, 1, '2025-11-04 18:23:10', '2025-11-04 18:31:40'),
(3, 11, '2025-11-01', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-06 06:39:01', '2025-11-09 13:28:30'),
(4, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:28:01', '2025-11-09 13:28:47'),
(5, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:29:09', '2025-11-09 13:29:26'),
(6, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:29:46', '2025-11-09 13:30:07'),
(7, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:30:26', '2025-11-09 13:30:38'),
(8, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:32:45', '2025-11-09 13:33:10'),
(9, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:33:32', '2025-11-09 13:33:43'),
(10, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:34:03', '2025-11-09 13:34:46'),
(11, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:35:10', '2025-11-09 13:35:35'),
(12, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:36:14', '2025-11-09 13:36:24'),
(13, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:36:56', '2025-11-09 13:37:19'),
(14, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:37:35', '2025-11-09 13:37:47'),
(15, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:38:04', '2025-11-09 13:38:16'),
(16, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 13:41:00', '2025-11-09 13:41:12'),
(17, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 15:22:52', '2025-11-09 15:23:26'),
(18, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 15:23:13', '2025-11-09 15:23:32'),
(19, 10, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 15:23:52', '2025-11-09 15:24:37'),
(20, 11, '2025-11-09', '2025-11-09', 'dikembalikan', 0, 1, '2025-11-09 15:24:11', '2025-11-09 15:24:33'),
(21, 10, '2025-11-09', NULL, 'dipinjam', 0, 0, '2025-11-09 15:24:53', '2025-11-09 15:24:53'),
(22, 11, '2025-11-09', '2025-11-12', 'dikembalikan', 0, 1, '2025-11-09 15:25:10', '2025-11-12 07:24:08'),
(23, 11, '2025-11-16', '2025-11-13', 'dikembalikan', 0, 1, '2025-11-12 07:29:34', '2025-11-13 04:19:32'),
(24, 13, '2025-11-28', NULL, 'dipinjam', 0, 0, '2025-11-13 06:34:31', '2025-11-13 06:34:31');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'arsip view all', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(2, 'arsip view public', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(3, 'arsip create', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(4, 'arsip delete', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(5, 'arsip manage trash', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(6, 'arsip manage users', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13'),
(7, 'arsip manage types', 'web', '2025-10-22 23:41:13', '2025-10-22 23:41:13');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'peminjam', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(2, 'admin-peminjaman', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(3, 'admin-service', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(4, 'admin-arsip', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(5, 'co-admin-arsip', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(6, 'user-arsip', 'web', '2025-10-22 22:00:13', '2025-10-22 22:00:13');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 4),
(1, 5),
(2, 4),
(2, 6),
(3, 4),
(3, 5),
(3, 6),
(4, 4),
(4, 5),
(5, 4),
(6, 4),
(7, 4);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `registration_number` varchar(255) NOT NULL,
  `description_damage` text DEFAULT NULL,
  `damage_photo_path` varchar(255) DEFAULT NULL,
  `description_repair` text DEFAULT NULL,
  `repaired_photo_path` varchar(255) DEFAULT NULL,
  `status` enum('repairing','repaired') NOT NULL DEFAULT 'repairing',
  `started_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `finished_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `item_name`, `registration_number`, `description_damage`, `damage_photo_path`, `description_repair`, `repaired_photo_path`, `status`, `started_at`, `finished_at`, `created_at`, `updated_at`) VALUES
(2, 'Barang 1', '12345', 'cvbnm', 'services/mUSniw5ISPmHgdJ67AJvtRvt0mK9LudYJHdu4I7R.png', NULL, 'services/3Sv2ibZUuBlBCFQWB0y1zI3KeDZa4mjkcELLO8Lv.jpg', 'repaired', '2025-10-29 20:42:45', '2025-10-29 22:20:33', '2025-10-29 20:42:45', '2025-11-04 20:54:46'),
(3, 'Barang 2', '678910', NULL, 'services/cPjFxirsqDp3iVlrI83VCubrdRJWAsL8dk3B3Em0.jpg', NULL, NULL, 'repairing', '2025-11-04 20:55:11', NULL, '2025-11-04 20:55:11', '2025-11-04 20:55:53'),
(4, 'Barang 3', '098765', NULL, 'services/oYRRoqNCrzyyn7yVicJTIeBBDcNyP2nINa8byafX.jpg', NULL, 'services/Dv0TjRksSrwtI1KhS8Tw5vM5gYsfAMQOwuppRVbA.png', 'repaired', '2025-11-04 20:56:28', '2025-11-04 20:56:42', '2025-11-04 20:56:28', '2025-11-04 20:56:42'),
(6, 'Alat 1', '246810', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:22:58', NULL, '2025-11-05 07:22:58', '2025-11-05 07:23:18'),
(7, 'Alat 2', '108642', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:29:47', NULL, '2025-11-05 07:29:47', '2025-11-05 07:29:47'),
(8, 'Alat 3', '000111', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:30:27', NULL, '2025-11-05 07:30:27', '2025-11-05 07:30:27'),
(9, 'Properti 1', '111222', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:32:08', NULL, '2025-11-05 07:32:08', '2025-11-05 07:32:08'),
(10, 'Properti 2', '333444', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:33:02', NULL, '2025-11-05 07:33:02', '2025-11-05 07:33:02'),
(11, 'Properti 3', '555666', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:33:52', NULL, '2025-11-05 07:33:52', '2025-11-05 07:33:52'),
(12, 'Properti 4', '777888', NULL, NULL, NULL, NULL, 'repairing', '2025-11-05 07:34:14', NULL, '2025-11-05 07:34:14', '2025-11-05 07:34:14'),
(13, 'Properti 5', '212121', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 01:32:13', NULL, '2025-11-06 01:32:13', '2025-11-06 01:32:13'),
(14, 'Alat 4', '221122', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 01:32:37', NULL, '2025-11-06 01:32:37', '2025-11-06 01:32:37'),
(15, 'Alat 5', '787878', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 01:32:53', NULL, '2025-11-06 01:32:53', '2025-11-06 01:32:53'),
(16, 'Barang 4', '454545', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 01:33:16', NULL, '2025-11-06 01:33:16', '2025-11-06 01:33:16'),
(17, 'Barang 5', '090909', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 01:33:42', NULL, '2025-11-06 01:33:42', '2025-11-06 01:33:42'),
(19, 'Barang 6', '353535', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 02:34:16', NULL, '2025-11-06 02:34:16', '2025-11-06 02:34:16'),
(20, 'Barang 7', '77777', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 02:34:27', NULL, '2025-11-06 02:34:27', '2025-11-06 02:34:27'),
(21, 'Barang 8', '88888', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 02:34:41', NULL, '2025-11-06 02:34:41', '2025-11-06 02:34:41'),
(22, 'Barang 9', '99999', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 02:35:08', NULL, '2025-11-06 02:35:08', '2025-11-06 02:35:08'),
(23, 'Barang 10', '101010', NULL, NULL, NULL, NULL, 'repairing', '2025-11-06 02:35:25', NULL, '2025-11-06 02:35:25', '2025-11-06 02:35:25'),
(24, 'Kabel', '0987890', 'Kabel terkelupas', 'services/xnX0dQoxEpkOYj23O8cfft7rVdzJVDERzcoaAk1S.jpg', NULL, 'services/8YxgOdsMEcTJriikBW53ssGNT6oRuXYz2V84NVwG.png', 'repaired', '2025-11-06 02:36:06', '2025-11-13 06:18:39', '2025-11-06 02:36:06', '2025-11-13 06:18:39'),
(25, 'PC del', 'ftr6t7uyh', 'tidak nyala, power suplai mati', 'services/iAK1LG5RJffsK7IA5yLsirZANMs5C51VpqXwhys7.jpg', 'kondisi bagus & aman terkendali', 'services/STquXxuYCJ6bIgqHTrBC22P4PgU9MhKoslu45oCL.jpg', 'repaired', '2025-11-13 06:23:25', '2025-11-13 06:24:37', '2025-11-13 06:23:25', '2025-11-13 06:24:37');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7Dk6g4zhcgIJID7GQzAWzckOHqrpnrDLQtw77ORr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSkpaQVBRb0FlUkJhdlJJZU5Pem5kaElzNWM5WEhJYzc4UVdNRnhKUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1763013957),
('jxkEJW8F9cW0CX3mHOiGJpvrzR1YltP88otwvA4Y', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRGlITjlIM1lBWUpGVDlsdXFhV2NJNGtnWVpsZktYZ2FpRUxWamE5eiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcnNpcC9tYWlscyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjg7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzYzMDIwNDM3O319', 1763020538),
('Mbwn1R2ec5aouBN2Cp3BXNHS3O3xJLBlJ8DiueXR', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoid05mVHFOZlpaMTExbTRHcjVpdGdCVkhRdnp1dGZZcjBBYXFOWHk4WiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcnNpcC9tYWlscyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzYzMDE5MjcwO319', 1763020615);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `nrp` varchar(255) DEFAULT NULL,
  `pangkat` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `nrp`, `pangkat`, `email`, `nip`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Service', NULL, NULL, 'service@admin.com', '12345678', NULL, '$2y$12$qhO5xFp7jJfNm5zYWbIB8.2pIDfJu0vuslrQrbnc/4bO1L9qU5lCq', NULL, '2025-10-22 22:00:13', '2025-10-22 22:00:13'),
(2, 'Admin Arsip1', '10001', NULL, NULL, NULL, NULL, '$2y$12$N5A7uDNlUxY5BAKbghNyle44KzRHtj5qg7rHqE/HdOodrctXTJ5jy', NULL, '2025-10-22 22:09:02', '2025-10-29 20:15:16'),
(6, 'admin1 peminjam', '1234567', 'Admin Tester', 'admin1@gmail.com', NULL, NULL, '$2y$12$WOYLWlkjXXhmyZHQA9jAne4bVDOZF5JAFqCyisa3eq4D1YnHr5IOK', NULL, '2025-10-28 21:58:11', '2025-10-28 21:58:11'),
(7, 'user arsip1', '54321', NULL, NULL, NULL, NULL, '$2y$12$c3dJZvvTaE7dfLcJuUDW8OTUsk9K5Q.NB8/pL2QKO0zl9XWGxkiYW', NULL, '2025-10-29 00:29:31', '2025-10-29 00:29:31'),
(8, 'user arsip2', '12345', NULL, NULL, NULL, NULL, '$2y$12$pkFnj15kCbdwTy0dibUlTeH12Q5wnd0465PqXgefq4E0Oi/VUKy8W', NULL, '2025-10-29 09:13:24', '2025-10-29 09:13:24'),
(10, 'user1 peminjaman', '10987654321', 'User Tester', 'user1@gmail.com', NULL, NULL, '$2y$12$uQYha6Usqa2YFT8FOL5pK./2DxKyrtZU4iyATOcSdIWlYsC.jTc9m', NULL, '2025-10-29 20:26:47', '2025-10-29 20:26:47'),
(11, 'Ananda Wijaya', '040404', 'Peminjam Tester', 'walddan1993@gmail.com', NULL, NULL, '$2y$12$/xzx4zpYm3jTP/Ee5GqL1.Q/TNPRtKewz4Axkcew1/oCsI0wu6Owu', NULL, '2025-11-06 06:37:48', '2025-11-06 06:37:48'),
(13, 'Nanda', '12345678909876543210', 'Tester 2', 'bisamasuk77@gmail.com', NULL, NULL, '$2y$12$ezy.FpOL5oiCWbe8T7T22.T6shAMXYAVGCbrKjqTCNbWwkSjwXpk.', NULL, '2025-11-13 06:29:02', '2025-11-13 06:29:02'),
(14, 'nanda', '123456789098765432100', NULL, NULL, NULL, NULL, '$2y$12$5gdzxlipbYRA0TM6mu2wP.SnwI0iDX4qU/6p9ic9YwwCFVvaap1xS', NULL, '2025-11-13 07:39:34', '2025-11-13 07:39:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `detail_peminjamans`
--
ALTER TABLE `detail_peminjamans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_peminjamans_peminjaman_id_foreign` (`peminjaman_id`),
  ADD KEY `detail_peminjamans_barang_id_foreign` (`barang_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `letter_types`
--
ALTER TABLE `letter_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `letter_types_code_unique` (`code`);

--
-- Indexes for table `mails`
--
ALTER TABLE `mails`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mails_number_unique` (`number`),
  ADD KEY `mails_user_id_foreign` (`user_id`),
  ADD KEY `mails_classification_id_foreign` (`classification_id`),
  ADD KEY `mails_letter_type_id_foreign` (`letter_type_id`);

--
-- Indexes for table `mail_attachments`
--
ALTER TABLE `mail_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mail_attachments_mail_id_foreign` (`mail_id`);

--
-- Indexes for table `mail_classifications`
--
ALTER TABLE `mail_classifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail_classifications_code_unique` (`code`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjamans`
--
ALTER TABLE `peminjamans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjamans_user_id_foreign` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_registration_number_index` (`registration_number`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nrp_unique` (`nrp`),
  ADD UNIQUE KEY `users_nip_unique` (`nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detail_peminjamans`
--
ALTER TABLE `detail_peminjamans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `letter_types`
--
ALTER TABLE `letter_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `mails`
--
ALTER TABLE `mails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `mail_attachments`
--
ALTER TABLE `mail_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mail_classifications`
--
ALTER TABLE `mail_classifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `peminjamans`
--
ALTER TABLE `peminjamans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_peminjamans`
--
ALTER TABLE `detail_peminjamans`
  ADD CONSTRAINT `detail_peminjamans_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `detail_peminjamans_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjamans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mails`
--
ALTER TABLE `mails`
  ADD CONSTRAINT `mails_classification_id_foreign` FOREIGN KEY (`classification_id`) REFERENCES `mail_classifications` (`id`),
  ADD CONSTRAINT `mails_letter_type_id_foreign` FOREIGN KEY (`letter_type_id`) REFERENCES `letter_types` (`id`),
  ADD CONSTRAINT `mails_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mail_attachments`
--
ALTER TABLE `mail_attachments`
  ADD CONSTRAINT `mail_attachments_mail_id_foreign` FOREIGN KEY (`mail_id`) REFERENCES `mails` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjamans`
--
ALTER TABLE `peminjamans`
  ADD CONSTRAINT `peminjamans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
