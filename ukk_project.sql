-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 07:05 AM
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
-- Database: `ukk_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat`
--

CREATE TABLE `alat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `kode_alat` varchar(255) NOT NULL,
  `nama_alat` varchar(255) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alat`
--

INSERT INTO `alat` (`id`, `kategori_id`, `kode_alat`, `nama_alat`, `stok`, `created_at`, `updated_at`) VALUES
(3, 1, '1', 'stop kontak', 51, '2026-01-26 06:28:17', '2026-03-27 17:52:22'),
(4, 2, '2', 'sapu', 40, '2026-01-26 06:28:56', '2026-03-27 17:52:11'),
(5, 3, '3', 'tablet', 30, '2026-01-26 08:01:58', '2026-03-27 17:52:43'),
(6, 2, '4', 'pel-pelan', 20, '2026-01-28 05:14:31', '2026-01-28 05:14:31'),
(7, 3, '5', 'laptop', 20, '2026-01-29 07:26:35', '2026-03-29 02:32:32'),
(8, 3, '6', 'headset', 20, '2026-03-28 15:00:25', '2026-03-28 15:00:25'),
(10, 1, '7', 'speaker', 20, '2026-03-28 15:07:10', '2026-03-28 15:07:10'),
(11, 5, '8', 'jangka', 20, '2026-03-28 15:09:16', '2026-03-28 15:09:16'),
(12, 5, '9', 'kalkulator', 20, '2026-03-28 15:09:35', '2026-03-28 15:09:35'),
(13, 5, '10', 'papan tulis', 20, '2026-03-28 15:09:51', '2026-03-28 15:09:51'),
(14, 5, '11', 'busur', 11, '2026-03-28 15:10:19', '2026-03-28 15:10:19'),
(15, 5, '12', 'penggaris', 20, '2026-03-28 15:19:14', '2026-03-28 15:19:14');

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
('aplikasi-peminjaman-alat-cache-admin@agmail.com|127.0.0.1', 'i:1;', 1774729781),
('aplikasi-peminjaman-alat-cache-admin@agmail.com|127.0.0.1:timer', 'i:1774729781;', 1774729781),
('aplikasi-peminjaman-alat-cache-admin@gmail.com|127.0.0.1:timer', 'i:1774729774;', 1774729774),
('aplikasi-peminjaman-alat-cache-sda@gmail.com|127.0.0.1', 'i:1;', 1774729328),
('aplikasi-peminjaman-alat-cache-sda@gmail.com|127.0.0.1:timer', 'i:1774729328;', 1774729328);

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
-- Table structure for table `data_peminjaman`
--

CREATE TABLE `data_peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `alat_id` bigint(20) UNSIGNED NOT NULL,
  `req_stok` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_rencana_kembali` date NOT NULL,
  `status` enum('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_peminjaman`
--

INSERT INTO `data_peminjaman` (`id`, `user_id`, `kategori_id`, `alat_id`, `req_stok`, `tanggal_pinjam`, `tanggal_rencana_kembali`, `status`, `created_at`, `updated_at`) VALUES
(27, 8, 1, 3, 5, '2026-02-02', '2026-02-02', 'selesai', '2026-02-01 20:36:47', '2026-03-28 14:03:36'),
(57, 14, 1, 3, 2, '2026-03-12', '2026-03-13', 'dipinjam', '2026-03-11 18:39:46', '2026-03-11 18:40:29'),
(58, 14, 1, 3, 2, '2026-03-12', '2026-03-13', 'dipinjam', '2026-03-11 18:39:47', '2026-03-11 18:40:24'),
(76, 8, 3, 5, 10, '2026-03-28', '2026-03-29', 'ditolak', '2026-03-28 14:00:45', '2026-03-28 14:01:50'),
(77, 8, 2, 6, 10, '2026-03-28', '2026-03-29', 'ditolak', '2026-03-28 14:01:04', '2026-03-28 14:03:12'),
(78, 8, 2, 6, 10, '2026-03-28', '2026-03-29', 'selesai', '2026-03-28 14:01:05', '2026-03-28 14:03:48'),
(79, 8, 2, 6, 10, '2026-03-28', '2026-03-29', 'selesai', '2026-03-28 14:01:05', '2026-03-29 02:24:01'),
(80, 8, 2, 4, 10, '2026-03-28', '2026-03-29', 'selesai', '2026-03-28 15:27:11', '2026-03-29 02:31:46'),
(81, 8, 5, 14, 1, '2026-03-28', '2026-03-30', 'ditolak', '2026-03-28 15:27:33', '2026-03-29 02:30:39'),
(84, 8, 5, 11, 1, '2026-03-28', '2026-03-30', 'disetujui', '2026-03-28 15:33:08', '2026-03-29 02:30:34');

-- --------------------------------------------------------

--
-- Table structure for table `data_pengembalian`
--

CREATE TABLE `data_pengembalian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `denda` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_pengembalian`
--

INSERT INTO `data_pengembalian` (`id`, `peminjaman_id`, `tanggal_kembali`, `denda`, `created_at`, `updated_at`) VALUES
(27, 27, '2026-03-29', 550000, '2026-03-28 14:03:36', '2026-03-28 14:03:36'),
(28, 78, '2026-03-29', 0, '2026-03-28 14:03:48', '2026-03-28 14:03:48'),
(38, 79, '2026-03-29', 0, '2026-03-29 02:24:01', '2026-03-29 02:24:01'),
(39, 80, '2026-03-29', 0, '2026-03-29 02:31:46', '2026-03-29 02:31:46');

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
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'elektronik', '1', '2026-01-22 04:56:35', '2026-03-28 13:10:28'),
(2, 'alat kebersihan', '2', '2026-01-25 23:17:10', '2026-03-29 02:33:07'),
(3, 'gadget', '3', '2026-01-25 23:17:59', '2026-01-25 23:17:59'),
(5, 'ATK', '4', '2026-03-28 14:59:41', '2026-03-28 14:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `aksi` varchar(255) NOT NULL,
  `tabel` varchar(255) NOT NULL,
  `data_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aksi`, `tabel`, `data_id`, `deskripsi`, `created_at`, `updated_at`) VALUES
(14, 5, 'Hapus', 'data_pengembalian', 4, 'Menghapus data pengembalian dan mengembalikan stok', '2026-01-29 07:52:46', '2026-01-29 07:52:46'),
(15, 5, 'Hapus', 'data_pengembalian', 3, 'Menghapus data pengembalian dan mengembalikan stok', '2026-01-29 07:52:49', '2026-01-29 07:52:49'),
(16, 5, 'Hapus', 'data_pengembalian', 2, 'Menghapus data pengembalian dan mengembalikan stok', '2026-01-29 07:52:52', '2026-01-29 07:52:52'),
(17, 5, 'Hapus', 'data_peminjaman', 16, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:01', '2026-01-29 07:53:01'),
(18, 5, 'Hapus', 'data_peminjaman', 15, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:04', '2026-01-29 07:53:04'),
(19, 5, 'Hapus', 'data_peminjaman', 14, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:07', '2026-01-29 07:53:07'),
(20, 5, 'Hapus', 'data_peminjaman', 13, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:10', '2026-01-29 07:53:10'),
(21, 5, 'Hapus', 'data_peminjaman', 12, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:12', '2026-01-29 07:53:12'),
(22, 5, 'Hapus', 'data_peminjaman', 11, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:15', '2026-01-29 07:53:15'),
(23, 5, 'Hapus', 'data_peminjaman', 9, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 07:53:18', '2026-01-29 07:53:18'),
(24, 8, 'Ajukan', 'data_peminjaman', 17, 'Mengajukan peminjaman alat', '2026-01-29 08:17:18', '2026-01-29 08:17:18'),
(31, 5, 'Hapus', 'data_peminjaman', 18, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-29 20:09:56', '2026-01-29 20:09:56'),
(32, 6, 'Ajukan', 'data_peminjaman', NULL, 'Mengajukan peminjaman alat', '2026-01-30 07:36:34', '2026-01-30 07:36:34'),
(33, 6, 'Ajukan', 'data_peminjaman', NULL, 'Mengajukan peminjaman alat', '2026-01-30 07:38:04', '2026-01-30 07:38:04'),
(34, 6, 'Ajukan', 'data_peminjaman', 21, 'Mengajukan peminjaman alat', '2026-01-30 20:29:24', '2026-01-30 20:29:24'),
(35, 6, 'Ajukan', 'data_peminjaman', 22, 'Mengajukan peminjaman alat', '2026-01-30 20:30:02', '2026-01-30 20:30:02'),
(36, 6, 'Ajukan', 'data_pengembalian', 7, 'Mengajukan pengembalian alat', '2026-01-30 20:31:07', '2026-01-30 20:31:07'),
(37, 6, 'Ajukan', 'data_pengembalian', 8, 'Mengajukan pengembalian alat', '2026-01-30 20:31:07', '2026-01-30 20:31:07'),
(38, 6, 'Ajukan', 'data_pengembalian', 9, 'Mengajukan pengembalian alat', '2026-01-30 20:31:21', '2026-01-30 20:31:21'),
(39, 6, 'Ajukan', 'data_peminjaman', 23, 'Mengajukan peminjaman alat', '2026-01-30 20:37:02', '2026-01-30 20:37:02'),
(40, 5, 'Hapus', 'data_peminjaman', 23, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-31 10:33:16', '2026-01-31 10:33:16'),
(41, 5, 'Hapus', 'data_peminjaman', 20, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-31 10:33:32', '2026-01-31 10:33:32'),
(42, 5, 'Hapus', 'data_peminjaman', 22, 'Menghapus data peminjaman dan mengembalikan stok', '2026-01-31 10:39:48', '2026-01-31 10:39:48'),
(44, 8, 'Ajukan', 'data_pengembalian', 11, 'Mengajukan pengembalian alat', '2026-02-01 20:37:44', '2026-02-01 20:37:44'),
(45, 5, 'Hapus', 'data_peminjaman', 17, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-01 20:38:39', '2026-02-01 20:38:39'),
(46, 5, 'Edit', 'alat', 4, 'Mengedit alat sapu', '2026-02-02 00:49:54', '2026-02-02 00:49:54'),
(47, 5, 'Hapus', 'data_peminjaman', 29, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 01:17:28', '2026-02-02 01:17:28'),
(48, 5, 'Hapus', 'data_peminjaman', 30, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 01:17:44', '2026-02-02 01:17:44'),
(49, 5, 'Edit', 'alat', 4, 'Mengedit alat sapu', '2026-02-02 01:18:00', '2026-02-02 01:18:00'),
(50, 5, 'Hapus', 'data_peminjaman', 31, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 01:35:06', '2026-02-02 01:35:06'),
(51, 5, 'Hapus', 'data_peminjaman', 32, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 01:35:12', '2026-02-02 01:35:12'),
(52, 5, 'Edit', 'alat', 3, 'Mengedit alat stop kontak', '2026-02-02 01:35:40', '2026-02-02 01:35:40'),
(53, 5, 'Ajukan', 'data_pengembalian', 12, 'Mengajukan pengembalian alat', '2026-02-02 01:43:35', '2026-02-02 01:43:35'),
(54, 5, 'Hapus', 'data_peminjaman', 34, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:39:00', '2026-02-02 17:39:00'),
(55, 5, 'Hapus', 'data_peminjaman', 33, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:39:04', '2026-02-02 17:39:04'),
(56, 5, 'Hapus', 'data_peminjaman', 28, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:39:08', '2026-02-02 17:39:08'),
(57, 5, 'Hapus', 'data_peminjaman', 24, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:39:16', '2026-02-02 17:39:16'),
(58, 5, 'Hapus', 'data_peminjaman', 21, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:39:21', '2026-02-02 17:39:21'),
(59, 5, 'Hapus', 'data_peminjaman', 35, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-02 17:47:59', '2026-02-02 17:47:59'),
(60, 5, 'Edit', 'alat', 4, 'Mengedit alat sapu', '2026-02-02 17:48:25', '2026-02-02 17:48:25'),
(70, 5, 'Hapus', 'data_peminjaman', 44, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-12 17:41:45', '2026-02-12 17:41:45'),
(71, 5, 'Hapus', 'data_peminjaman', 43, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-12 17:41:50', '2026-02-12 17:41:50'),
(72, 5, 'Hapus', 'data_peminjaman', 36, 'Menghapus data peminjaman dan mengembalikan stok', '2026-02-12 17:41:58', '2026-02-12 17:41:58'),
(77, 5, 'Edit', 'users', 7, 'Mengedit user raihan', '2026-02-25 18:16:42', '2026-02-25 18:16:42'),
(79, 5, 'Hapus', 'users', 1, 'Menghapus user exel', '2026-02-25 18:18:43', '2026-02-25 18:18:43'),
(80, 5, 'Edit', 'users', 7, 'Mengedit user raihan', '2026-02-25 18:23:22', '2026-02-25 18:23:22'),
(81, 5, 'Edit', 'users', 9, 'Mengedit user gita', '2026-02-25 18:23:43', '2026-02-25 18:23:43'),
(82, 5, 'Hapus', 'users', 10, 'Menghapus user haikal', '2026-02-25 18:26:44', '2026-02-25 18:26:44'),
(83, 5, 'Edit', 'users', 5, 'Mengedit user Admin', '2026-02-25 18:28:14', '2026-02-25 18:28:14'),
(85, 5, 'Hapus', 'data_peminjaman', 48, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-02 18:45:52', '2026-03-02 18:45:52'),
(86, 5, 'Hapus', 'data_peminjaman', 52, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-02 18:46:02', '2026-03-02 18:46:02'),
(87, 5, 'Hapus', 'users', 7, 'Menghapus user raihan', '2026-03-02 18:46:23', '2026-03-02 18:46:23'),
(88, 5, 'Hapus', 'users', 9, 'Menghapus user gita', '2026-03-02 18:46:30', '2026-03-02 18:46:30'),
(91, 5, 'Hapus', 'data_peminjaman', 66, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:41:54', '2026-03-11 18:41:54'),
(92, 5, 'Hapus', 'data_peminjaman', 65, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:31', '2026-03-11 18:42:31'),
(93, 5, 'Hapus', 'data_peminjaman', 64, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:34', '2026-03-11 18:42:34'),
(94, 5, 'Hapus', 'data_peminjaman', 63, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:37', '2026-03-11 18:42:37'),
(95, 5, 'Hapus', 'data_peminjaman', 62, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:40', '2026-03-11 18:42:40'),
(96, 5, 'Hapus', 'data_peminjaman', 61, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:44', '2026-03-11 18:42:44'),
(97, 5, 'Hapus', 'data_peminjaman', 60, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:47', '2026-03-11 18:42:47'),
(98, 5, 'Hapus', 'data_peminjaman', 59, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-11 18:42:50', '2026-03-11 18:42:50'),
(99, 5, 'Hapus', 'data_pengembalian', 23, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:31:07', '2026-03-27 17:31:07'),
(100, 5, 'Hapus', 'data_pengembalian', 19, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:32:04', '2026-03-27 17:32:04'),
(101, 5, 'Hapus', 'data_pengembalian', 5, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:33:06', '2026-03-27 17:33:06'),
(102, 5, 'Hapus', 'data_peminjaman', 25, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-27 17:36:59', '2026-03-27 17:36:59'),
(103, 5, 'Hapus', 'data_peminjaman', 26, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-27 17:37:37', '2026-03-27 17:37:37'),
(104, 5, 'Hapus', 'data_pengembalian', 22, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:42:29', '2026-03-27 17:42:29'),
(105, 5, 'Hapus', 'data_pengembalian', 18, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:42:34', '2026-03-27 17:42:34'),
(106, 5, 'Hapus', 'data_pengembalian', 16, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:43:15', '2026-03-27 17:43:15'),
(107, 5, 'Hapus', 'data_pengembalian', 21, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:43:44', '2026-03-27 17:43:44'),
(108, 5, 'Hapus', 'data_pengembalian', 17, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:43:49', '2026-03-27 17:43:49'),
(109, 5, 'Hapus', 'data_pengembalian', 15, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:43:54', '2026-03-27 17:43:54'),
(110, 5, 'Hapus', 'data_pengembalian', 14, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:44:02', '2026-03-27 17:44:02'),
(111, 5, 'Hapus', 'data_pengembalian', 11, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:44:08', '2026-03-27 17:44:08'),
(112, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-27 17:51:59', '2026-03-27 17:51:59'),
(113, 5, 'Edit', 'alat', 4, 'Mengedit alat sapu', '2026-03-27 17:52:11', '2026-03-27 17:52:11'),
(114, 5, 'Edit', 'alat', 3, 'Mengedit alat stop kontak', '2026-03-27 17:52:22', '2026-03-27 17:52:22'),
(115, 5, 'Edit', 'alat', 5, 'Mengedit alat tablet', '2026-03-27 17:52:43', '2026-03-27 17:52:43'),
(118, 5, 'Hapus', 'data_pengembalian', 25, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:54:17', '2026-03-27 17:54:17'),
(119, 5, 'Hapus', 'data_pengembalian', 24, 'Menghapus data pengembalian dan mengembalikan stok', '2026-03-27 17:54:39', '2026-03-27 17:54:39'),
(121, 5, 'Hapus', 'data_pengembalian', 26, 'Menghapus data pengembalian dan rollback stok', '2026-03-27 17:59:56', '2026-03-27 17:59:56'),
(122, 5, 'Tambah', 'users', 15, 'Menambahkan user andi', '2026-03-28 13:01:59', '2026-03-28 13:01:59'),
(123, 5, 'Tambah', 'users', 16, 'Menambahkan user nila', '2026-03-28 13:02:24', '2026-03-28 13:02:24'),
(124, 5, 'Edit', 'users', 5, 'Mengedit user Admin', '2026-03-28 13:02:40', '2026-03-28 13:02:40'),
(125, 5, 'Edit', 'users', 16, 'Mengedit user nila', '2026-03-28 13:03:08', '2026-03-28 13:03:08'),
(126, 5, 'Tambah', 'users', 17, 'Menambahkan user susi', '2026-03-28 13:03:45', '2026-03-28 13:03:45'),
(127, 5, 'Tambah', 'users', 18, 'Menambahkan user joko anwar', '2026-03-28 13:04:29', '2026-03-28 13:04:29'),
(128, 5, 'Edit', 'users', 16, 'Mengedit user nila', '2026-03-28 13:06:20', '2026-03-28 13:06:20'),
(129, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-28 13:07:01', '2026-03-28 13:07:01'),
(130, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-28 13:08:09', '2026-03-28 13:08:09'),
(131, 5, 'Hapus', 'data_peminjaman', 75, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 13:08:35', '2026-03-28 13:08:35'),
(132, 5, 'Hapus', 'data_peminjaman', 74, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 13:08:49', '2026-03-28 13:08:49'),
(133, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-28 13:09:15', '2026-03-28 13:09:15'),
(134, 5, 'Edit', 'kategori', 1, 'Mengedit kategori elektronik', '2026-03-28 13:09:44', '2026-03-28 13:09:44'),
(135, 5, 'Edit', 'kategori', 1, 'Mengedit kategori elektronik', '2026-03-28 13:10:28', '2026-03-28 13:10:28'),
(136, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-28 13:11:35', '2026-03-28 13:11:35'),
(137, 5, 'Edit', 'users', 5, 'Mengedit user Admin', '2026-03-28 13:45:12', '2026-03-28 13:45:12'),
(138, 5, 'Hapus', 'users', 17, 'Menghapus user susi', '2026-03-28 13:50:56', '2026-03-28 13:50:56'),
(139, 5, 'Edit', 'users', 5, 'Mengedit user Admin', '2026-03-28 13:51:08', '2026-03-28 13:51:08'),
(140, 8, 'Ajukan', 'data_pengembalian', 27, 'Mengajukan pengembalian alat', '2026-03-28 14:03:36', '2026-03-28 14:03:36'),
(141, 8, 'Ajukan', 'data_pengembalian', 28, 'Mengajukan pengembalian alat', '2026-03-28 14:03:48', '2026-03-28 14:03:48'),
(142, 5, 'Hapus', 'data_peminjaman', 72, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 14:04:19', '2026-03-28 14:04:19'),
(143, 5, 'Hapus', 'data_peminjaman', 71, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 14:04:24', '2026-03-28 14:04:24'),
(144, 5, 'Hapus', 'data_peminjaman', 70, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 14:04:29', '2026-03-28 14:04:29'),
(145, 5, 'Hapus', 'data_peminjaman', 69, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-28 14:04:33', '2026-03-28 14:04:33'),
(146, 5, 'Tambah', 'kategori', 5, 'Menambahkan kategori ATK', '2026-03-28 14:59:41', '2026-03-28 14:59:41'),
(147, 5, 'Tambah', 'alat', 8, 'Menambahkan alat headset', '2026-03-28 15:00:25', '2026-03-28 15:00:25'),
(148, 5, 'Tambah', 'alat', 9, 'Menambahkan alat sapu', '2026-03-28 15:03:37', '2026-03-28 15:03:37'),
(149, 5, 'Hapus', 'alat', 9, 'Menghapus alat sapu', '2026-03-28 15:03:46', '2026-03-28 15:03:46'),
(150, 5, 'Tambah', 'alat', 10, 'Menambahkan alat speaker', '2026-03-28 15:07:10', '2026-03-28 15:07:10'),
(151, 5, 'Tambah', 'alat', 11, 'Menambahkan alat jangka', '2026-03-28 15:09:16', '2026-03-28 15:09:16'),
(152, 5, 'Tambah', 'alat', 12, 'Menambahkan alat kalkulator', '2026-03-28 15:09:35', '2026-03-28 15:09:35'),
(153, 5, 'Tambah', 'alat', 13, 'Menambahkan alat papan tulis', '2026-03-28 15:09:51', '2026-03-28 15:09:51'),
(154, 5, 'Tambah', 'alat', 14, 'Menambahkan alat busur', '2026-03-28 15:10:19', '2026-03-28 15:10:19'),
(155, 5, 'Tambah', 'kategori', 6, 'Menambahkan kategori elektronik', '2026-03-28 15:10:58', '2026-03-28 15:10:58'),
(156, 5, 'Hapus', 'kategori', 6, 'Menghapus kategori elektronik', '2026-03-28 15:11:21', '2026-03-28 15:11:21'),
(157, 5, 'Tambah', 'alat', 15, 'Menambahkan alat penggaris', '2026-03-28 15:19:14', '2026-03-28 15:19:14'),
(158, 5, 'Hapus', 'data_peminjaman', 89, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:01:02', '2026-03-29 02:01:02'),
(159, 5, 'Hapus', 'data_peminjaman', 90, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:04', '2026-03-29 02:03:04'),
(160, 5, 'Hapus', 'data_peminjaman', 88, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:08', '2026-03-29 02:03:08'),
(161, 5, 'Hapus', 'data_peminjaman', 87, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:14', '2026-03-29 02:03:14'),
(162, 5, 'Hapus', 'data_peminjaman', 86, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:19', '2026-03-29 02:03:19'),
(163, 5, 'Hapus', 'data_peminjaman', 85, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:25', '2026-03-29 02:03:25'),
(164, 5, 'Hapus', 'data_peminjaman', 83, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:30', '2026-03-29 02:03:30'),
(165, 5, 'Hapus', 'data_peminjaman', 82, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:03:35', '2026-03-29 02:03:35'),
(175, 5, 'Hapus', 'data_peminjaman', 73, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:13', '2026-03-29 02:06:13'),
(176, 5, 'Hapus', 'data_peminjaman', 68, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:18', '2026-03-29 02:06:18'),
(177, 5, 'Hapus', 'data_peminjaman', 67, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:24', '2026-03-29 02:06:24'),
(178, 5, 'Hapus', 'data_peminjaman', 56, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:32', '2026-03-29 02:06:32'),
(179, 5, 'Hapus', 'data_peminjaman', 55, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:38', '2026-03-29 02:06:38'),
(180, 5, 'Hapus', 'data_peminjaman', 54, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:48', '2026-03-29 02:06:48'),
(181, 5, 'Hapus', 'data_peminjaman', 53, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:06:54', '2026-03-29 02:06:54'),
(182, 5, 'Hapus', 'data_peminjaman', 51, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:00', '2026-03-29 02:07:00'),
(183, 5, 'Hapus', 'data_peminjaman', 50, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:06', '2026-03-29 02:07:06'),
(184, 5, 'Hapus', 'data_peminjaman', 49, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:12', '2026-03-29 02:07:12'),
(185, 5, 'Hapus', 'data_peminjaman', 47, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:18', '2026-03-29 02:07:18'),
(186, 5, 'Hapus', 'data_peminjaman', 46, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:23', '2026-03-29 02:07:23'),
(187, 5, 'Hapus', 'data_peminjaman', 45, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:29', '2026-03-29 02:07:29'),
(188, 5, 'Hapus', 'data_peminjaman', 42, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:35', '2026-03-29 02:07:35'),
(189, 5, 'Hapus', 'data_peminjaman', 41, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:41', '2026-03-29 02:07:41'),
(190, 5, 'Hapus', 'data_peminjaman', 19, 'Menghapus data peminjaman dan mengembalikan stok', '2026-03-29 02:07:51', '2026-03-29 02:07:51'),
(191, 5, 'Hapus', 'users', 4, 'Menghapus user rully', '2026-03-29 02:09:19', '2026-03-29 02:09:19'),
(192, 8, 'Ajukan', 'data_pengembalian', 38, 'Mengajukan pengembalian alat', '2026-03-29 02:24:01', '2026-03-29 02:24:01'),
(193, 6, 'Setujui', 'data_peminjaman', 84, 'Mengubah status peminjaman menjadi disetujui', '2026-03-29 02:30:34', '2026-03-29 02:30:34'),
(194, 6, 'Tolak', 'data_peminjaman', 81, 'Mengubah status peminjaman menjadi ditolak', '2026-03-29 02:30:39', '2026-03-29 02:30:39'),
(195, 6, 'Dipinjam', 'data_peminjaman', 80, 'Mengubah status peminjaman menjadi dipinjam', '2026-03-29 02:30:47', '2026-03-29 02:30:47'),
(196, 8, 'Kembalikan', 'data_pengembalian', 39, 'Mengajukan pengembalian alat', '2026-03-29 02:31:46', '2026-03-29 02:31:46'),
(197, 5, 'Edit', 'alat', 7, 'Mengedit alat laptop', '2026-03-29 02:32:32', '2026-03-29 02:32:32'),
(198, 5, 'Edit', 'kategori', 2, 'Mengedit kategori alat kebersihan', '2026-03-29 02:33:07', '2026-03-29 02:33:07');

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
(4, '2026_01_20_021006_create_kategori', 1),
(5, '2026_01_22_050942_create_alat', 1),
(6, '2026_01_22_053213_create_data_peminjaman', 1),
(7, '2026_01_22_053550_create_data_peminjaman', 2),
(8, '2026_01_22_053617_create_data_pengembalian', 2),
(9, '2026_01_24_171524_add_kategori_id_to_data_peminjaman_table', 3),
(10, '2026_01_26_062923_add_stok_to_alat_table', 4),
(11, '2026_01_26_143300_add_req_stok_to_data_peminjaman_table', 5),
(12, '2026_01_26_143430_add_req_stok_to_data_peminjaman_table', 6),
(13, '2026_01_26_144703_add_req_stok_to_data_peminjaman_table', 7),
(14, '2026_01_27_011252_add_foto_to_data_pengembalian_table', 8),
(15, '2026_01_27_141951_create_log_aktivitas', 9),
(16, '2026_01_28_043257_create_log_aktivitas_table', 10),
(17, '2026_01_28_225942_create_permission_tables', 11),
(18, '2026_01_29_143410_add_is_protected_to_users_table', 12),
(19, '2026_01_29_150349_add_jenis_peminjam_to_users_table', 13);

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
(1, 'App\\Models\\User', 5),
(1, 'App\\Models\\User', 16),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 18),
(3, 'App\\Models\\User', 8),
(3, 'App\\Models\\User', 11),
(3, 'App\\Models\\User', 12),
(3, 'App\\Models\\User', 13),
(3, 'App\\Models\\User', 14),
(3, 'App\\Models\\User', 15);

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
(1, 'user.create', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(2, 'user.read', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(3, 'user.update', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(4, 'user.delete', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(5, 'alat.create', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(6, 'alat.read', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(7, 'alat.update', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(8, 'alat.delete', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(9, 'kategori.create', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(10, 'kategori.read', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(11, 'kategori.update', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(12, 'kategori.delete', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(13, 'peminjaman.create', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(14, 'peminjaman.read', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(15, 'peminjaman.update', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(16, 'peminjaman.delete', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(17, 'pengembalian.create', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(18, 'pengembalian.read', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(19, 'pengembalian.update', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(20, 'pengembalian.delete', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46');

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
(1, 'admin', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(2, 'petugas', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46'),
(3, 'peminjam', 'web', '2026-01-29 03:50:46', '2026-01-29 03:50:46');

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
(6, 2),
(6, 3),
(7, 2),
(10, 2),
(13, 3),
(14, 2),
(14, 3),
(15, 2),
(18, 2),
(18, 3),
(19, 2);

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
('BgaVnu5KxrQHbIFhpptDIq3NINeA6ObMcx7Ypcka', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSVBncEw4enJmS2R4S3Nyakk3dWNORXJ3cFRuZW15bDR0VmZ2bUVubSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9fQ==', 1774756664);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `jenis_peminjam` enum('guru','siswa','umum') DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_protected` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `jenis_peminjam`, `password`, `is_protected`, `created_at`, `updated_at`) VALUES
(5, 'Admin', 'admin@alat.test', NULL, '$2y$12$9eP4Nk9S1vW4c03TO7l4HOyqNJ3UgNK9eE18talaJZVUSxkPU.Fu2', 1, '2026-01-29 03:50:59', '2026-01-29 03:50:59'),
(6, 'Petugas', 'petugas@alat.test', NULL, '$2y$12$qcGbW2hMAbjw13l8SOZBpuLlakrg8eA0iMAVF9Ukr4lmXS6p04/VG', 0, '2026-01-29 03:54:26', '2026-01-29 03:54:26'),
(8, 'wahyu', 'wahyu@gmail.com', 'umum', '$2y$12$bh/Cbb2lCKYgo/oAoaHPl.TT7ea7MfqX6dD0JLDRa6KRkEuU0InjG', 0, '2026-01-29 08:16:59', '2026-01-29 08:16:59'),
(11, 'exel', 'exel@gmail.com', 'siswa', '$2y$12$..GMhLiKXaTK.daG2vPxFehQHWTieMI4Dbbx7Y0AUylG1XojGi2lK', 0, '2026-03-02 18:47:19', '2026-03-02 18:47:19'),
(12, 'andre', 'andre@gmail.com', 'siswa', '$2y$12$aivy7p95f..Un0HMm90jfuyMr.feyMlMFmU08zwYiI7MlxhdvZPVe', 0, '2026-03-02 18:48:45', '2026-03-02 18:48:45'),
(13, 'fajar', 'fajar@gmail.com', 'guru', '$2y$12$VTFpIBP6IRL3c.dT3ZDybOfOsFEiqMa2YbCSwBzAurKjuJC4sbpz2', 0, '2026-03-02 18:49:14', '2026-03-02 18:49:14'),
(14, 'lutfi', 'lutfi@gmail.com', 'siswa', '$2y$12$phkF0HO/9LyFNH/3MRf9WuO57bnS1SCy.LJmgZVX7q2tS1Hkc4tsS', 0, '2026-03-11 18:38:19', '2026-03-11 18:38:19'),
(15, 'andi', 'andi@gmail.com', 'umum', '$2y$12$bOkXKAw6ZcI34PLO9AwQuet.D.OkNqmuT2JOn2SYmUDfyLR6ZyfJ6', 0, '2026-03-28 13:01:59', '2026-03-28 13:01:59'),
(16, 'nila', 'nila@gmail.com', 'guru', '$2y$12$6NYQJfD6rHezOknVWc0y9eXQTgUNf//1XMuoYWTzcVvLYWkLmFXHm', 0, '2026-03-28 13:02:24', '2026-03-28 13:02:24'),
(18, 'joko anwar', 'joko@gmail.com', NULL, '$2y$12$ho38Q6vyW7E/cCX4fF5sBu/R3PqcB68/aXUikzSoQx4H5RvKsODyW', 0, '2026-03-28 13:04:29', '2026-03-28 13:04:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alat_kode_alat_unique` (`kode_alat`),
  ADD KEY `alat_kategori_id_foreign` (`kategori_id`);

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
-- Indexes for table `data_peminjaman`
--
ALTER TABLE `data_peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_peminjaman_user_id_foreign` (`user_id`),
  ADD KEY `data_peminjaman_alat_id_foreign` (`alat_id`),
  ADD KEY `data_peminjaman_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `data_pengembalian`
--
ALTER TABLE `data_pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_pengembalian_peminjaman_id_foreign` (`peminjaman_id`);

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
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `log_aktivitas_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat`
--
ALTER TABLE `alat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `data_peminjaman`
--
ALTER TABLE `data_peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `data_pengembalian`
--
ALTER TABLE `data_pengembalian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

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
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `data_peminjaman`
--
ALTER TABLE `data_peminjaman`
  ADD CONSTRAINT `data_peminjaman_alat_id_foreign` FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id`),
  ADD CONSTRAINT `data_peminjaman_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `data_peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `data_pengembalian`
--
ALTER TABLE `data_pengembalian`
  ADD CONSTRAINT `data_pengembalian_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `data_peminjaman` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
