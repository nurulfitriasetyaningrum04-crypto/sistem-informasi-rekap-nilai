-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 12, 2026 at 08:40 PM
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
-- Database: `db_siakad_nilai`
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
-- Table structure for table `dosens`
--

CREATE TABLE `dosens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosens`
--

INSERT INTO `dosens` (`id`, `nip`, `nama`, `prodi`, `created_at`, `updated_at`) VALUES
(1, '190302101', 'Ahmad Fauzi, M.Kom.', 'D3 Teknik Informatika', '2026-03-12 17:56:31', '2026-07-07 06:06:53'),
(2, '190302102', 'Dwi Kurniawan, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-03-12 17:15:31', '2026-07-07 06:14:01'),
(3, '190302133', 'Bagus Saptono, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-03-13 13:33:16', '2026-07-07 07:05:28'),
(4, '190302132', 'Indra Permana, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-05-02 06:09:31', '2026-07-07 07:02:06'),
(5, '190302103', 'Rizky Pratama, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(6, '190302104', 'Andi Saputra, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(7, '190302105', 'Muhammad Iqbal, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(8, '190302106', 'Bayu Nugroho, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(9, '190302107', 'Arif Hidayat, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(10, '190302108', 'Fajar Setiawan, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(11, '190302109', 'Eko Prasetyo, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(12, '190302110', 'Rudi Hartono, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(13, '190302111', 'Yoga Prakoso, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(14, '190302112', 'Doni Saputro, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(15, '190302113', 'Hendra Wijaya, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(16, '190302114', 'Wahyu Nugraha, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(17, '190302115', 'Budi Santoso, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 13:53:14'),
(18, '190302116', 'Yudi Kurniawan, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(19, '190302117', 'Ardiansyah, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(20, '190302118', 'Reza Maulana, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(21, '190302119', 'Feri Setiawan, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(22, '190302120', 'Teguh Prakoso, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(23, '190302121', 'Agus Salim, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(24, '190302122', 'Dimas Saputra, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(25, '190302123', 'Ilham Ramadhan, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(26, '190302124', 'Arif Rahman, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(27, '190302125', 'Hadi Susanto, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(28, '190302126', 'Satria Wibowo, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(29, '190302127', 'Yogi Firmansyah, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(30, '190302128', 'Denny Kurniawan, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(31, '190302129', 'Asep Gunawan, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(32, '190302130', 'Lukman Hakim, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(33, '190302131', 'Rahmat Hidayat, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:16:08', '2026-07-07 06:16:08'),
(34, '190302315', 'Firman Asharudin, S.Kom., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 07:03:11'),
(35, '190302209', 'Azis Catur Laksono, S.Kom., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 07:06:18'),
(36, '190302134', 'Rangga Saputra, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(37, '190302135', 'Fikri Maulana, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(38, '190302136', 'Dian Prasetyo, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(39, '190302137', 'Rendy Firmansyah, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(40, '190302138', 'Hendra Gunawan, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(41, '190302139', 'Ari Wibowo, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(42, '190302140', 'Dimas Nugroho, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(43, '190302141', 'Rizal Akbar, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(44, '190302142', 'Taufik Hidayat, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(45, '190302143', 'Yusuf Maulana, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(46, '190302144', 'Aldi Prasetya, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(47, '190302145', 'Rama Kurniawan, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(48, '190302146', 'Gilang Ramadhan, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(49, '190302147', 'Rifki Saputra, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(50, '190302148', 'Agung Setiawan, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(51, '190302149', 'Bambang Suryadi, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(52, '190302150', 'Mochammad Fajar, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(53, '190302151', 'Yanuar Prabowo, S.Si., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(54, '190302152', 'Hafidz Ramadhan, M.T.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(55, '190302153', 'Surya Nugraha, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(56, '190302154', 'Fadli Kurniawan, M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(57, '190302155', 'Akbar Maulana, M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(58, '190302156', 'Rizki Aditya, S.Kom., M.Cs.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(59, '190302157', 'Nanda Pratama, S.Kom., M.Eng.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12'),
(60, '190302158', 'Galih Saputra, S.T., M.Kom.', 'D3 Teknik Informatika', '2026-07-07 06:22:12', '2026-07-07 06:22:12');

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
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `mata_kuliah_id` bigint(20) UNSIGNED NOT NULL,
  `dosen_id` bigint(20) UNSIGNED NOT NULL,
  `semester` int(11) NOT NULL DEFAULT 1,
  `tahun_ajaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `mata_kuliah_id`, `dosen_id`, `semester`, `tahun_ajaran`, `created_at`, `updated_at`) VALUES
(2, '23D3TI01', 1, 1, 1, NULL, '2026-03-12 17:12:20', '2026-07-07 09:22:35'),
(3, '23D3TI02', 2, 2, 1, NULL, '2026-03-12 17:17:05', '2026-07-07 09:22:15'),
(4, '24D3TI03', 3, 3, 1, NULL, '2026-03-13 14:42:31', '2026-07-07 09:21:19'),
(5, '23D3TI01', 31, 31, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(6, '24D3TI02', 18, 18, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(7, '23D3TI03', 45, 45, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(8, '24D3TI01', 8, 8, 1, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(9, '23D3TI02', 54, 54, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(10, '24D3TI03', 14, 14, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(11, '23D3TI01', 22, 22, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(12, '24D3TI02', 37, 37, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(13, '23D3TI03', 27, 27, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(14, '24D3TI01', 11, 11, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(15, '23D3TI02', 52, 52, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(16, '24D3TI03', 5, 5, 1, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(17, '23D3TI01', 41, 41, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(18, '24D3TI02', 29, 29, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(19, '23D3TI03', 16, 16, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(20, '24D3TI01', 56, 56, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(21, '23D3TI02', 25, 25, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(22, '24D3TI03', 40, 40, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(23, '23D3TI01', 9, 9, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(24, '24D3TI02', 58, 58, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(25, '23D3TI03', 35, 35, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(26, '24D3TI01', 4, 4, 1, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(27, '23D3TI02', 49, 49, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(28, '24D3TI03', 19, 19, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(29, '23D3TI01', 33, 33, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(30, '24D3TI02', 10, 10, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(31, '23D3TI03', 59, 59, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(32, '24D3TI01', 24, 24, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(33, '23D3TI02', 43, 43, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(34, '24D3TI03', 15, 15, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(35, '23D3TI01', 50, 50, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(36, '24D3TI02', 28, 28, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(37, '23D3TI03', 7, 7, 1, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(38, '24D3TI01', 55, 55, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(39, '23D3TI02', 30, 30, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(40, '24D3TI03', 13, 13, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(41, '23D3TI01', 46, 46, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(42, '24D3TI02', 20, 20, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(43, '23D3TI03', 39, 39, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(44, '24D3TI01', 17, 17, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(45, '23D3TI02', 57, 57, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(46, '24D3TI03', 26, 26, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(47, '23D3TI01', 42, 42, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(48, '24D3TI02', 6, 6, 1, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(49, '23D3TI03', 51, 51, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(50, '24D3TI01', 21, 21, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(51, '23D3TI02', 34, 34, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(52, '24D3TI03', 12, 12, 2, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(53, '23D3TI01', 44, 44, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(54, '24D3TI02', 23, 23, 3, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(55, '23D3TI03', 53, 53, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(56, '24D3TI01', 32, 32, 4, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(57, '23D3TI02', 47, 47, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(58, '24D3TI03', 36, 36, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(59, '23D3TI01', 38, 38, 5, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(60, '24D3TI02', 55, 55, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24'),
(61, '23D3TI03', 60, 60, 6, '2025/2026', '2026-07-07 09:26:24', '2026-07-07 09:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nim` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `angkatan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `dosen_wali_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswas`
--

INSERT INTO `mahasiswas` (`id`, `user_id`, `nim`, `nama`, `prodi`, `angkatan`, `created_at`, `updated_at`, `dosen_wali_id`) VALUES
(1, 3, '23.01.5104', 'Nurul Fitria Setyaninngrum', 'D3 Teknik Informatika', '2023', '2026-03-12 17:03:42', '2026-03-12 17:03:42', 1),
(2, 4, '23.01.5069', 'Nida Hanifah Kumar', 'D3 Teknik Informatika', '2023', '2026-03-12 17:14:06', '2026-04-30 02:30:15', 11),
(3, NULL, '24.01.9876', 'Rina Putri', 'D3 Teknik Informatika', '2024', '2026-03-13 12:03:41', '2026-03-13 12:03:41', 18),
(5, NULL, '23.01.5105', 'Andi Pratama', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(6, NULL, '23.01.5106', 'Ahmad Fauzan', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(7, NULL, '23.01.5107', 'Siti Aisyah', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(8, NULL, '23.01.5108', 'Muhammad Rizky', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(9, NULL, '23.01.5109', 'Dinda Maharani', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(10, NULL, '23.01.5110', 'Fajar Nugroho', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(11, NULL, '23.01.5111', 'Intan Permata', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(12, NULL, '23.01.5112', 'Bagus Saputra', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(13, NULL, '23.01.5113', 'Rina Oktaviani', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(14, NULL, '23.01.5114', 'Aldi Pratama', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(15, NULL, '23.01.5115', 'Nabila Putri', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(16, NULL, '23.01.5116', 'Yoga Saputra', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(17, NULL, '23.01.5117', 'Dewi Lestari', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(18, NULL, '23.01.5118', 'Rizki Ramadhan', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(19, NULL, '23.01.5119', 'Putri Maharani', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(20, NULL, '23.01.5120', 'Arif Hidayat', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(21, NULL, '23.01.5121', 'Nur Aini', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(22, NULL, '23.01.5122', 'Galih Prakoso', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(23, NULL, '23.01.5123', 'Laila Khairunnisa', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(24, NULL, '23.01.5124', 'Bima Kurniawan', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(25, NULL, '23.01.5125', 'Yuni Kartika', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(26, NULL, '23.01.5126', 'Iqbal Maulana', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(27, NULL, '23.01.5127', 'Aulia Rahma', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(28, NULL, '23.01.5128', 'Hendra Wijaya', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(29, NULL, '23.01.5129', 'Maya Sari', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(30, NULL, '23.01.5130', 'Farhan Akbar', 'D3 Teknik Informatika', '2023', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(31, NULL, '24.01.5101', 'Aditya Pratama', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(32, NULL, '24.01.5102', 'Anisa Rahmawati', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(33, NULL, '24.01.5103', 'Bayu Saputra', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(34, NULL, '24.01.5104', 'Cahyo Nugroho', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(35, NULL, '24.01.5105', 'Dewi Anggraini', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(36, NULL, '24.01.5106', 'Eko Prasetyo', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(37, NULL, '24.01.5107', 'Fani Oktavia', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(38, NULL, '24.01.5108', 'Galang Ramadhan', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(39, NULL, '24.01.5109', 'Hani Kurniasih', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(40, NULL, '24.01.5110', 'Ilham Maulana', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(41, NULL, '24.01.5111', 'Jihan Safitri', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(42, NULL, '24.01.5112', 'Kevin Saputra', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(43, NULL, '24.01.5113', 'Lutfi Hidayat', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(44, NULL, '24.01.5114', 'Mega Puspitasari', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(45, NULL, '24.01.5115', 'Nanda Wijaya', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(46, NULL, '24.01.5116', 'Olivia Maharani', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(47, NULL, '24.01.5117', 'Prasetyo Adi', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(48, NULL, '24.01.5118', 'Qonita Aulia', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(49, NULL, '24.01.5119', 'Rafi Akbar', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(50, NULL, '24.01.5120', 'Salsa Nur Azizah', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(51, NULL, '24.01.5121', 'Tegar Firmansyah', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(52, NULL, '24.01.5122', 'Ulfa Nabila', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(53, NULL, '24.01.5123', 'Vino Saputro', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(54, NULL, '24.01.5124', 'Wahyu Hidayat', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(55, NULL, '24.01.5125', 'Xavier Prakoso', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(56, NULL, '24.01.5126', 'Yolanda Putri', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(57, NULL, '24.01.5127', 'Zidan Ramadhan', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(58, NULL, '24.01.5128', 'Alvina Putri', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(59, NULL, '24.01.5129', 'Bintang Maulana', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(60, NULL, '24.01.5130', 'Cindy Lestari', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL),
(61, NULL, '24.01.5131', 'Dimas Saputra', 'D3 Teknik Informatika', '2024', '2026-07-07 08:19:31', '2026-07-07 08:19:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliahs`
--

CREATE TABLE `mata_kuliahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_mk` varchar(255) NOT NULL,
  `nama_mk` varchar(255) NOT NULL,
  `sks` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliahs`
--

INSERT INTO `mata_kuliahs` (`id`, `kode_mk`, `nama_mk`, `sks`, `created_at`, `updated_at`) VALUES
(1, 'DT115', 'Manajemen Proyek TI', 2, '2026-03-12 17:09:05', '2026-03-12 17:09:05'),
(2, 'DT108', 'Pemrograman Berorientasi Objek', 4, '2026-03-12 17:16:31', '2026-03-12 17:16:31'),
(3, 'DT119', 'Internet of Things', 4, '2026-03-13 14:42:00', '2026-04-26 03:57:16'),
(4, 'DT101', 'Algoritma dan Pemrograman', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(5, 'DT102', 'Struktur Data', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(6, 'DT103', 'Basis Data', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(7, 'DT104', 'Sistem Operasi', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(8, 'DT105', 'Jaringan Komputer', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(9, 'DT106', 'Pemrograman Web', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(10, 'DT107', 'Pemrograman Mobile', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(11, 'DT109', 'Rekayasa Perangkat Lunak', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(12, 'DT110', 'Analisis Sistem', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(13, 'DT111', 'Interaksi Manusia dan Komputer', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(14, 'DT112', 'Kecerdasan Buatan', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(15, 'DT113', 'Machine Learning', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(16, 'DT114', 'Data Mining', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(17, 'DT116', 'Cloud Computing', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(18, 'DT117', 'Cyber Security', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(19, 'DT118', 'Big Data Fundamental', 4, '2026-07-07 08:24:45', '2026-07-10 12:51:38'),
(20, 'DT120', 'DevOps', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(21, 'DT121', 'Administrasi Basis Data', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(22, 'DT122', 'Komputasi Paralel', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(23, 'DT123', 'Statistika', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(24, 'DT124', 'Matematika Diskrit', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(25, 'DT125', 'Aljabar Linier', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(26, 'DT126', 'Pemrograman Python', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(27, 'DT127', 'Pemrograman Java', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(28, 'DT128', 'Pemrograman PHP', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(29, 'DT129', 'Framework Laravel', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(30, 'DT130', 'Framework Flutter', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(31, 'DT131', 'API Development', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(32, 'DT132', 'UI/UX Design', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(33, 'DT133', 'Computer Vision', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(34, 'DT134', 'Business Intelligence', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(35, 'DT135', 'Data Warehouse', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(36, 'DT136', 'IoT Lanjut', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(37, 'DT137', 'Keamanan Informasi', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(38, 'DT138', 'Virtualisasi', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(39, 'DT139', 'Linux Server', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(40, 'DT140', 'Mikrokontroler', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(41, 'DT141', 'Pengolahan Citra', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(42, 'DT142', 'Multimedia', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(43, 'DT143', 'Grafika Komputer', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(44, 'DT144', 'Etika Profesi', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(45, 'DT145', 'Kewirausahaan', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(46, 'DT146', 'Metodologi Penelitian', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(47, 'DT147', 'Project Management', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(48, 'DT148', 'Testing Perangkat Lunak', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(49, 'DT149', 'Pemeliharaan Sistem', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(50, 'DT150', 'Komunikasi Data', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(51, 'DT151', 'Arsitektur Komputer', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(52, 'DT152', 'Pemrograman', 4, '2026-07-07 08:24:45', '2026-07-10 12:52:15'),
(53, 'DT153', 'Pemrograman Go', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(54, 'DT154', 'Data Science', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(55, 'DT155', 'Deep Learning', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(56, 'DT156', 'Blockchain', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(57, 'DT157', 'Sistem Terdistribusi', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(58, 'DT158', 'Web Service', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(59, 'DT159', 'Enterprise System', 2, '2026-07-07 08:24:45', '2026-07-07 08:24:45'),
(60, 'DT160', 'Project Akhir', 4, '2026-07-07 08:24:45', '2026-07-07 08:24:45');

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_03_12_123202_create_admins_table', 1),
(4, '2026_03_12_123203_create_dosens_table', 1),
(5, '2026_03_12_123204_create_mahasiswas_table', 1),
(6, '2026_03_12_123206_create_mata_kuliahs_table', 1),
(7, '2026_03_12_123207_create_kelas_table', 1),
(8, '2026_03_12_123209_create_nilais_table', 1),
(9, '2026_03_12_174413_add_responsi_to_nilais_table', 1),
(10, '2026_03_13_031545_add_status_to_nilais_table', 1),
(11, '2026_03_13_140909_add_user_id_to_mahasiswas_table', 2),
(12, '2026_03_13_170057_add_semester_to_kelas_table', 3),
(13, '2026_04_10_132942_add_dosen_wali_id_to_mahasiswas', 4),
(14, '2026_05_03_114120_add_tahun_ajaran_to_kelas', 5);

-- --------------------------------------------------------

--
-- Table structure for table `nilais`
--

CREATE TABLE `nilais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mahasiswa_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `nilai_tugas` double NOT NULL,
  `responsi1` int(11) DEFAULT NULL,
  `responsi2` int(11) DEFAULT NULL,
  `nilai_kuis` double DEFAULT NULL,
  `nilai_uts` double NOT NULL,
  `nilai_uas` double NOT NULL,
  `nilai_akhir` double NOT NULL,
  `grade` varchar(2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'terbuka',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilais`
--

INSERT INTO `nilais` (`id`, `mahasiswa_id`, `kelas_id`, `nilai_tugas`, `responsi1`, `responsi2`, `nilai_kuis`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `grade`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 85, 100, 90, 100, 100, 100, 96.5, 'A', 'terbuka', '2026-03-12 19:43:12', '2026-06-11 05:48:22'),
(2, 2, 2, 35, 55, 70, 80, 34, 90, 58.45, 'C', 'terbuka', '2026-03-13 02:05:40', '2026-06-11 05:48:22'),
(3, 3, 4, 56, 70, 40, 70, 80, 90, 74.7, 'B', 'terbuka', '2026-03-14 00:54:11', '2026-06-11 05:48:22'),
(4, 2, 4, 90, 80, 70, 80, 60, 50, 66.5, 'C', 'terbuka', '2026-04-08 01:28:22', '2026-06-11 05:48:22'),
(5, 1, 2, 80, 60, 40, 100, 95, 80, 83.5, 'B', 'terbuka', '2026-04-08 06:55:34', '2026-06-11 05:48:22'),
(6, 1, 4, 30, 60, 75, 50, 80, 90, 68.75, 'C', 'terbuka', '2026-04-26 02:34:34', '2026-06-11 05:48:22'),
(7, 3, 3, 80, 70, 60, 87, 85, 95, 85.2, 'A', 'terbuka', '2026-05-01 10:18:58', '2026-06-11 05:48:22'),
(8, 5, 5, 85, 80, 82, 88, 84, 90, 85.7, 'A', 'terbuka', NULL, NULL),
(9, 6, 6, 78, 75, 80, 82, 79, 85, 80.1, 'B', 'terbuka', NULL, NULL),
(10, 7, 7, 90, 88, 85, 92, 89, 94, 90.2, 'A', 'terbuka', NULL, NULL),
(11, 8, 8, 70, 72, 68, 75, 74, 78, 73.2, 'B', 'terbuka', NULL, NULL),
(12, 9, 9, 88, 86, 84, 90, 87, 92, 88.4, 'A', 'terbuka', NULL, NULL),
(13, 10, 10, 65, 68, 70, 72, 69, 75, 69.8, 'C', 'terbuka', NULL, NULL),
(14, 11, 11, 92, 90, 88, 94, 91, 96, 92.5, 'A', 'terbuka', NULL, NULL),
(15, 12, 12, 76, 74, 72, 78, 77, 80, 76.7, 'B', 'terbuka', NULL, NULL),
(16, 13, 13, 84, 82, 80, 86, 85, 88, 84.8, 'A', 'terbuka', NULL, NULL),
(17, 14, 14, 73, 70, 75, 76, 74, 79, 74.6, 'B', 'terbuka', NULL, NULL),
(18, 15, 15, 95, 92, 90, 96, 94, 98, 94.8, 'A', 'terbuka', NULL, NULL),
(19, 16, 16, 68, 70, 65, 72, 71, 74, 70.2, 'C', 'terbuka', NULL, NULL),
(20, 17, 17, 82, 80, 78, 84, 83, 87, 82.9, 'B', 'terbuka', NULL, NULL),
(21, 18, 18, 87, 85, 83, 89, 88, 91, 87.6, 'A', 'terbuka', NULL, NULL),
(22, 19, 19, 75, 72, 70, 78, 76, 81, 75.9, 'B', 'terbuka', NULL, NULL),
(23, 20, 20, 91, 89, 87, 93, 92, 95, 91.8, 'A', 'terbuka', NULL, NULL),
(24, 21, 21, 80, 78, 76, 82, 81, 85, 80.8, 'B', 'terbuka', NULL, NULL),
(25, 22, 22, 69, 67, 70, 72, 70, 74, 70, 'C', 'terbuka', NULL, NULL),
(26, 23, 23, 86, 84, 82, 88, 87, 90, 86.9, 'A', 'terbuka', NULL, NULL),
(27, 24, 24, 74, 76, 72, 78, 75, 80, 75.6, 'B', 'terbuka', NULL, NULL),
(28, 25, 25, 89, 87, 85, 91, 90, 93, 89.7, 'A', 'terbuka', NULL, NULL),
(29, 26, 26, 71, 69, 67, 74, 72, 77, 71.9, 'B', 'terbuka', NULL, NULL),
(30, 27, 27, 83, 81, 79, 85, 84, 88, 83.8, 'B', 'terbuka', NULL, NULL),
(31, 28, 28, 94, 92, 90, 95, 93, 97, 94, 'A', 'terbuka', NULL, NULL),
(32, 29, 29, 77, 75, 73, 80, 78, 83, 77.8, 'B', 'terbuka', NULL, NULL),
(33, 30, 30, 85, 83, 81, 87, 86, 89, 85.8, 'A', 'terbuka', NULL, NULL),
(34, 31, 31, 72, 70, 68, 75, 73, 78, 72.7, 'B', 'terbuka', NULL, NULL),
(35, 32, 32, 90, 88, 86, 92, 91, 94, 90.8, 'A', 'terbuka', NULL, NULL),
(36, 33, 33, 66, 68, 65, 70, 69, 73, 68.5, 'C', 'terbuka', NULL, NULL),
(37, 34, 34, 88, 86, 84, 90, 89, 92, 88.5, 'A', 'terbuka', NULL, NULL),
(38, 35, 35, 79, 77, 75, 81, 80, 84, 79.8, 'B', 'terbuka', NULL, NULL),
(39, 36, 36, 93, 91, 89, 95, 94, 97, 93.6, 'A', 'terbuka', NULL, NULL),
(40, 37, 37, 70, 68, 66, 73, 71, 76, 70.8, 'C', 'terbuka', NULL, NULL),
(41, 38, 38, 84, 82, 80, 86, 85, 89, 84.9, 'A', 'terbuka', NULL, NULL),
(42, 39, 39, 76, 74, 72, 79, 77, 82, 76.8, 'B', 'terbuka', NULL, NULL),
(43, 40, 40, 87, 85, 83, 89, 88, 91, 87.7, 'A', 'terbuka', NULL, NULL),
(44, 41, 41, 73, 71, 69, 76, 74, 79, 73.8, 'B', 'terbuka', NULL, NULL),
(45, 42, 42, 91, 89, 87, 93, 92, 95, 91.7, 'A', 'terbuka', NULL, NULL),
(46, 43, 43, 67, 65, 68, 70, 69, 73, 68.4, 'C', 'terbuka', NULL, NULL),
(47, 44, 44, 82, 80, 78, 84, 83, 87, 82.8, 'B', 'terbuka', NULL, NULL),
(48, 45, 45, 89, 87, 85, 91, 90, 94, 89.9, 'A', 'terbuka', NULL, NULL),
(49, 46, 46, 75, 73, 71, 78, 76, 81, 75.7, 'B', 'terbuka', NULL, NULL),
(50, 47, 47, 92, 90, 88, 94, 93, 96, 92.7, 'A', 'terbuka', NULL, NULL),
(51, 48, 48, 69, 67, 65, 72, 70, 75, 69.7, 'C', 'terbuka', NULL, NULL),
(52, 49, 49, 86, 84, 82, 88, 87, 90, 86.8, 'A', 'terbuka', NULL, NULL),
(53, 50, 50, 78, 76, 74, 80, 79, 83, 78.9, 'B', 'terbuka', NULL, NULL),
(54, 51, 51, 94, 92, 90, 96, 95, 98, 94.7, 'A', 'terbuka', NULL, NULL),
(55, 52, 52, 71, 69, 67, 74, 72, 77, 72, 'B', 'terbuka', NULL, NULL),
(56, 53, 53, 85, 83, 81, 87, 86, 89, 85.9, 'A', 'terbuka', NULL, NULL),
(57, 54, 54, 74, 72, 70, 77, 75, 80, 74.8, 'B', 'terbuka', NULL, NULL),
(58, 55, 55, 90, 88, 86, 92, 91, 94, 90.9, 'A', 'terbuka', NULL, NULL),
(59, 56, 56, 77, 75, 73, 79, 78, 82, 77.9, 'B', 'terbuka', NULL, NULL),
(60, 57, 57, 88, 86, 84, 90, 89, 92, 88.6, 'A', 'terbuka', NULL, NULL);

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
('9iv1MCcrofiM3fNwmu7PWIWkJlpCQaHBhXCFxcKh', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZjB4ZHUzVGxmQVFCRlVBclNXaHlWUDYxbHAxeGdyNzRCRG9TQWFtcyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rvc2VuL3Jla2FwLW5pbGFpP3BhZ2U9MSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vZG9zZW4iO3M6NToicm91dGUiO3M6MTc6ImFkbWluLmRvc2VuLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1783701429),
('gtIidAsAMATFA3i2rgiaxpNrEnUC0rAAkIQmA3Bd', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSWEzY2w1R0t3b1VHaFlJSU53bVRmaDR1bWF2anRPeGY0VUEwNVJHYiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL21haGFzaXN3YSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vZG9zZW4/cGFnZT0xIjtzOjU6InJvdXRlIjtzOjE3OiJhZG1pbi5kb3Nlbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1783702410),
('Ho4R3HKPk2Im1RzmZrX7hlrV7p4kwkMkgBzDnEUo', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMHgwZ1JOYTdhQlFoVFE1TGJMUmlNT1Z4WGd2dm1tWVNTa3VUVEo4NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kb3Nlbi9yZWthcC1uaWxhaT9wYWdlPTUiO3M6NToicm91dGUiO3M6MTE6ImRvc2VuLnJla2FwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1783692258),
('jj1HDE2ryR61jsEpf5ap8lBDtMmXj8Hlk7FmfWOS', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWk00RWh3eEdYV1pKUEJlbUpxRHd5c2xOMnpEUWR3NldoeWtkTnJQTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9tYWhhc2lzd2EiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLm1haGFzaXN3YS5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1783693055);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso, M.Kom.', '190302115', 'budisantoso@dosens.amikom.ac.id', '2026-03-12 17:56:31', '$2y$12$UY/XgPB.iS5u.Lko.ylCo.aVfM/4iNspJcIuZgENKI8sdxQPtAhwu', 'dosen', 'XXT5DyR8LTtuhgVYnmkZm7zuH4rHE0H2xwqvot9xnHBc9FNrTLByLCWFUFSK', '2026-03-12 17:53:31', NULL),
(2, 'Firman Asharudin, S.Kom., M.Kom.', '190302315', 'firmanasharudin@amikom.ac.id', '2026-03-12 17:01:31', '$2y$12$g2x9iFso1vIaG/tkMaCrGedUJAKo178KDxaEFR7bYQbXUIvXM4rrG', 'admin', 'JdQY3tYRHRkRagVcGhMvduZR6puO5aBVU6yYkTBLQ1E3NPi7bBPlA7b7z3SP', '2026-03-12 17:53:31', '2026-05-05 12:59:17'),
(3, 'Nurul Fitria Setyaningrum', '23.01.5104', 'nurul04@students.amikom.ac.id', '2026-03-13 13:22:19', '$2y$12$3t2puVnF2F.ehzj8/TQSiOVhBgicXg7CMfFJ..Rsi3Hh3X.7GdtFC', 'mahasiswa', NULL, '2026-03-13 13:22:19', '2026-03-13 06:25:41'),
(4, 'Gina Maharani', '23.01.7777', 'ginamaharani@gmail.com', '2026-03-16 04:26:26', '12345678', 'mahasiswa', NULL, '2026-03-16 04:26:26', '2026-03-16 04:26:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `dosens`
--
ALTER TABLE `dosens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dosens_nip_unique` (`nip`);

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
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_mata_kuliah_id_foreign` (`mata_kuliah_id`),
  ADD KEY `kelas_dosen_id_foreign` (`dosen_id`);

--
-- Indexes for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahasiswas_nim_unique` (`nim`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `mahasiswas_dosen_wali_id_foreign` (`dosen_wali_id`);

--
-- Indexes for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mata_kuliahs_kode_mk_unique` (`kode_mk`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilais`
--
ALTER TABLE `nilais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nilais_mahasiswa_id_kelas_id_unique` (`mahasiswa_id`,`kelas_id`),
  ADD KEY `nilais_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dosens`
--
ALTER TABLE `dosens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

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
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `nilais`
--
ALTER TABLE `nilais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosens` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_mata_kuliah_id_foreign` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliahs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mahasiswas_dosen_wali_id_foreign` FOREIGN KEY (`dosen_wali_id`) REFERENCES `dosens` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `nilais`
--
ALTER TABLE `nilais`
  ADD CONSTRAINT `nilais_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
