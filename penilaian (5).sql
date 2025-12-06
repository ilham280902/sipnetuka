-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 09:23 PM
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
-- Database: `penilaian`
--

-- --------------------------------------------------------

--
-- Table structure for table `cp_mapel`
--

CREATE TABLE `cp_mapel` (
  `Id_CP` bigint(20) UNSIGNED NOT NULL,
  `Id_Mapel` bigint(20) UNSIGNED NOT NULL,
  `Kode_CP` varchar(255) DEFAULT NULL,
  `Deskripsi_CP` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cp_mapel`
--

INSERT INTO `cp_mapel` (`Id_CP`, `Id_Mapel`, `Kode_CP`, `Deskripsi_CP`, `created_at`, `updated_at`) VALUES
(1, 6, 'CP 1', 'Bilangan dan Aljabar Dasar', '2025-11-29 07:49:09', '2025-11-29 07:49:09'),
(2, 6, 'CP 2', 'Geometri dan Pengukuran', '2025-11-29 07:49:23', '2025-11-29 07:49:23'),
(3, 6, 'CP 3', 'Statistika dan Literasi Data', '2025-11-29 07:49:39', '2025-11-29 07:49:39'),
(4, 3, 'CP 1', 'Introducing Self & Others', '2025-12-01 05:10:16', '2025-12-01 05:10:16'),
(5, 3, 'CP 2', 'Describing People, Animals & Things', '2025-12-01 05:10:31', '2025-12-01 05:10:31'),
(6, 3, 'CP 3', 'Daily Activities & Routines', '2025-12-01 05:10:44', '2025-12-01 05:10:44'),
(7, 3, 'CP 4', 'Preferences & Likes/Dislikes', '2025-12-01 05:10:59', '2025-12-01 05:10:59');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `Id_Guru` bigint(20) UNSIGNED NOT NULL,
  `NIP` varchar(255) NOT NULL,
  `Nama` varchar(255) NOT NULL,
  `Jabatan` enum('Guru','Kepala Sekolah') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`Id_Guru`, `NIP`, `Nama`, `Jabatan`, `created_at`, `updated_at`) VALUES
(1, '197901052006041008', 'Teguh Sri Wardana, S.Pd.', 'Kepala Sekolah', '2025-11-25 21:23:25', '2025-11-30 23:25:30'),
(2, '5210311106', 'Ilham', 'Guru', '2025-11-25 21:23:25', '2025-11-25 21:23:25'),
(3, '197108092007012003', 'Yanthi Afgriyanthi, S.Pd.', 'Guru', '2025-11-25 21:23:25', '2025-11-30 23:47:32'),
(4, '197309081998031007', 'H. Taswan, S.Pd., M.M.Pd.', 'Guru', '2025-11-25 21:23:25', '2025-11-30 23:38:01'),
(5, '196704081989032005', 'Tini Supartini, S.Pd.Ing.', 'Guru', '2025-11-28 06:29:13', '2025-11-30 23:45:47'),
(6, '196504101995032001', 'Dra. Hj. Mariah', 'Guru', '2025-11-28 06:29:37', '2025-11-30 23:27:28'),
(7, '196408181987032007', 'Hj. Ikah Junikah, S.Pd.', 'Guru', '2025-11-28 06:33:26', '2025-11-30 23:38:58'),
(8, '196405211989031014', 'Udin Saefudin, S.Pd.', 'Guru', '2025-11-28 06:33:46', '2025-11-30 23:46:18'),
(9, '197101232000122003', 'Hj. Hariyati, S.Pd.', 'Guru', '2025-11-28 06:34:05', '2025-11-30 23:38:43'),
(10, '197006062005011005', 'Kasdiman, S.Pd.', 'Guru', '2025-11-28 06:35:43', '2025-11-30 23:40:54'),
(11, '198008152006042009', 'Endang Kurnaesih, S.Pd.', 'Guru', '2025-11-28 06:36:02', '2025-11-30 23:28:13'),
(12, '197910052006042022', 'Nurvita Dewi S., M.Pd.', 'Guru', '2025-11-28 06:36:23', '2025-11-30 23:43:04'),
(13, '197510012007012010', 'Kaswen, S.Pd.', 'Guru', '2025-11-28 06:37:15', '2025-11-30 23:41:08'),
(14, '\'197306062007011013', 'Margono, M.M.Pd.', 'Guru', '2025-11-28 06:37:29', '2025-11-30 23:41:58'),
(15, '\'197105112007012008', 'Masimih, SE.', 'Guru', '2025-11-28 06:37:48', '2025-11-30 23:42:13'),
(16, '196706222007012005', 'Dra. Syarifatun Jamilah', 'Guru', '2025-11-28 06:38:09', '2025-11-30 23:27:37'),
(17, '197305212008011003', 'Jumaska, S.Pd.', 'Guru', '2025-11-28 06:38:30', '2025-11-30 23:40:27'),
(18, '197804272008012013', 'Hj. Farijah, S.Ag.', 'Guru', '2025-11-28 06:38:47', '2025-11-30 23:38:25'),
(19, '197404102009021001', 'Arif Ruhyana, S.Pd.', 'Guru', '2025-11-28 06:39:17', '2025-11-30 23:26:12'),
(20, '198407052010012006', 'Fitri Yulyanawati, S.Pd', 'Guru', '2025-11-28 06:39:46', '2025-11-30 23:36:34'),
(21, '197603202009021001', 'Dirmana, ST.', 'Guru', '2025-11-28 06:40:01', '2025-11-30 23:26:55'),
(22, '196908262007012005', 'Ibah Caribah IR, S.Pd.', 'Guru', '2025-11-28 06:40:20', '2025-11-30 23:39:24'),
(23, '198401222011012002', 'Vina Vientiana, S.Pd.', 'Guru', '2025-11-28 06:40:38', '2025-11-30 23:46:56'),
(24, '197906232014081002', 'Masnun, S.Pd.', 'Guru', '2025-11-28 06:40:54', '2025-11-30 23:42:38'),
(25, '198407122014082001', 'Hj. Diana, S.Pd.', 'Guru', '2025-11-28 06:41:14', '2025-11-30 23:38:13'),
(26, '198404302019032012', 'Dewi Rosmalasari, S.Pd.', 'Guru', '2025-11-28 06:41:30', '2025-11-30 23:26:40'),
(27, '199112152019032016', 'Devie Astuti, S.Pd.', 'Guru', '2025-11-28 06:41:46', '2025-11-30 23:26:31'),
(28, '199211042020121013', 'Ari Lukmanul Hakim, S.Pd.I', 'Guru', '2025-11-28 06:42:05', '2025-11-30 23:25:48'),
(29, '199009172022211011', 'Yutha Kuntarto, S.Pd.', 'Guru', '2025-11-28 06:42:21', '2025-11-30 23:47:42'),
(30, '198605222023212016', 'Rani Lasnasari, S.Pd.', 'Guru', '2025-11-28 06:42:36', '2025-11-30 23:44:18'),
(31, '197609242024211001', 'Karma, S.Pd.', 'Guru', '2025-11-28 06:42:51', '2025-11-30 23:40:39'),
(32, '198306192024212001', 'Suciah, S.Kom.', 'Guru', '2025-11-28 06:43:04', '2025-11-30 23:46:06'),
(33, '198606042024212006', 'Artiah, S.Pd.', 'Guru', '2025-11-28 06:43:17', '2025-11-30 23:26:21'),
(34, '199110052024211011', 'Ibnu Ubaedillah, S.Kom.I', 'Guru', '2025-11-28 06:43:31', '2025-11-30 23:39:37'),
(35, '199708072024212004', 'Giani Darmawanti, S.Pd.', 'Guru', '2025-11-28 06:43:46', '2025-11-30 23:36:51'),
(36, '197605302025212012', 'Mainada Yetie E., S.Pd.', 'Guru', '2025-11-28 07:28:17', '2025-11-30 23:41:44'),
(37, '198605182025211028', 'Wardipah, S.Pd.', 'Guru', '2025-11-28 07:30:23', '2025-11-30 23:47:09'),
(38, '199107282025212043', 'Rina Widya Royani, M.Pd.', 'Guru', '2025-11-28 07:35:46', '2025-11-30 23:44:48'),
(39, '198908122025212038', 'Wati Dwi Astuti, S.Pd.', 'Guru', '2025-11-28 07:36:09', '2025-11-30 23:47:20'),
(40, '199406072025212151', 'Ela Nichlatuzzaidah, S.Pd', 'Guru', '2025-11-28 08:01:38', '2025-11-30 23:28:01'),
(41, '199105162025212118', 'Sanenti Supriyanti, S.Pd.', 'Guru', '2025-11-28 08:05:11', '2025-11-30 23:45:03'),
(42, '199702122025212046', 'Siti Waliyah Nur Khasanah, S.Pd.', 'Guru', '2025-11-28 08:10:19', '2025-11-30 23:45:28'),
(43, '199505162025212128', 'Rina Aniah, S.Pd.', 'Guru', '2025-11-29 06:26:48', '2025-11-30 23:44:33'),
(44, '199101242025212099', 'Nurhayati, S.Pd.', 'Guru', '2025-11-29 06:30:42', '2025-11-30 23:42:49'),
(45, '199306082025211128', 'Jaenudin, S.Pd.', 'Guru', '2025-11-30 23:13:47', '2025-11-30 23:39:47'),
(46, '199304102025211177', 'Masita, S.Pd.', 'Guru', '2025-11-30 23:14:13', '2025-11-30 23:42:26'),
(47, '199406072025211126', 'Amin Qutbi, S.Pd.', 'Guru', '2025-11-30 23:14:29', '2025-11-30 23:25:39'),
(48, '199507072025212161', 'Umi Mu minah, S.Pd.', 'Guru', '2025-11-30 23:14:48', '2025-11-30 23:46:35'),
(49, '199609202025211110', 'Jojo Suparjo, S.Pd.', 'Guru', '2025-11-30 23:15:03', '2025-11-30 23:40:12'),
(50, '197809082025212037', 'Kujaemah, SE.', 'Guru', '2025-11-30 23:17:59', '2025-11-30 23:41:25'),
(51, '198703032025212121', 'Hj. Sri Mulyanti, S.Pd.', 'Guru', '2025-11-30 23:18:38', '2025-11-30 23:39:11'),
(52, '198903272025211128', 'Janadi, S.Pd.', 'Guru', '2025-11-30 23:19:05', '2025-11-30 23:40:00'),
(53, '199712132025211025', 'Mokh Nisfie Noer Syahbana', 'Guru', '2025-12-01 04:47:17', '2025-12-01 04:48:29');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `Id_Jadwal` bigint(20) UNSIGNED NOT NULL,
  `Id_Kelas` bigint(20) UNSIGNED NOT NULL,
  `Id_Mapel` bigint(20) UNSIGNED NOT NULL,
  `Id_Guru` bigint(20) UNSIGNED NOT NULL,
  `Id_TA` bigint(20) UNSIGNED NOT NULL,
  `Hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `Jam_Mulai` time NOT NULL,
  `Jam_Selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`Id_Jadwal`, `Id_Kelas`, `Id_Mapel`, `Id_Guru`, `Id_TA`, `Hari`, `Jam_Mulai`, `Jam_Selesai`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 30, 1, 'Senin', '07:50:00', '09:10:00', '2025-11-28 07:51:14', '2025-11-28 07:51:14'),
(2, 3, 11, 32, 1, 'Senin', '07:50:00', '10:20:00', '2025-11-28 07:52:26', '2025-11-28 07:52:26'),
(3, 4, 10, 35, 1, 'Senin', '07:50:00', '10:20:00', '2025-11-28 07:53:30', '2025-11-28 07:53:30'),
(4, 24, 8, 20, 1, 'Senin', '07:50:00', '09:10:00', '2025-11-28 07:57:16', '2025-11-28 07:57:16'),
(5, 25, 5, 28, 1, 'Senin', '07:50:00', '10:20:00', '2025-11-28 07:58:49', '2025-11-28 07:58:49'),
(6, 26, 7, 36, 1, 'Senin', '07:50:00', '10:20:00', '2025-11-28 08:00:07', '2025-11-28 08:00:07'),
(7, 5, 3, 40, 1, 'Senin', '07:50:00', '09:10:00', '2025-11-28 08:02:44', '2025-11-28 08:02:44'),
(8, 6, 6, 9, 1, 'Senin', '07:50:00', '09:10:00', '2025-11-28 08:03:36', '2025-11-28 08:03:36'),
(9, 7, 3, 41, 1, 'Senin', '07:50:00', '09:10:00', '2025-11-28 08:07:41', '2025-11-28 08:07:41'),
(10, 8, 11, 42, 1, 'Senin', '07:50:00', '10:20:00', '2025-11-28 08:10:54', '2025-11-28 08:10:54'),
(11, 2, 1, 37, 1, 'Senin', '09:40:00', '11:40:00', '2025-11-28 08:12:26', '2025-11-28 08:12:26'),
(12, 2, 6, 33, 1, 'Senin', '12:30:00', '14:30:00', '2025-11-28 08:13:08', '2025-11-28 08:13:08'),
(13, 3, 2, 38, 1, 'Senin', '10:20:00', '11:40:00', '2025-11-29 06:01:13', '2025-11-29 06:01:13'),
(14, 3, 9, 40, 1, 'Senin', '12:30:00', '14:30:00', '2025-11-29 06:02:50', '2025-11-29 06:02:50'),
(15, 4, 3, 30, 1, 'Senin', '10:20:00', '11:40:00', '2025-11-29 06:12:10', '2025-11-29 06:12:10'),
(16, 4, 1, 37, 1, 'Senin', '12:30:00', '14:30:00', '2025-11-29 06:13:46', '2025-11-29 06:13:46'),
(17, 24, 2, 43, 1, 'Senin', '09:40:00', '11:00:00', '2025-11-29 06:27:50', '2025-11-29 06:27:50'),
(18, 24, 7, 44, 1, 'Senin', '11:00:00', '13:10:00', '2025-11-29 06:31:59', '2025-11-29 06:31:59'),
(19, 24, 3, 30, 1, 'Senin', '13:10:00', '14:30:00', '2025-11-29 06:33:17', '2025-11-29 06:33:17'),
(20, 2, 8, 46, 1, 'Selasa', '07:10:00', '08:30:00', '2025-12-01 04:44:52', '2025-12-01 04:44:52'),
(21, 2, 4, 53, 1, 'Selasa', '08:30:00', '11:00:00', '2025-12-01 04:48:17', '2025-12-01 04:48:17'),
(22, 2, 2, 43, 1, 'Selasa', '11:00:00', '13:10:00', '2025-12-01 04:49:38', '2025-12-01 04:49:38'),
(23, 2, 7, 24, 1, 'Selasa', '13:10:00', '14:30:00', '2025-12-01 04:50:29', '2025-12-01 04:50:29'),
(24, 2, 5, 48, 1, 'Rabu', '07:10:00', '09:10:00', '2025-12-01 04:52:19', '2025-12-01 04:52:19'),
(25, 2, 6, 33, 1, 'Rabu', '09:40:00', '11:00:00', '2025-12-01 04:53:15', '2025-12-01 04:53:15'),
(26, 2, 3, 30, 1, 'Rabu', '11:00:00', '13:10:00', '2025-12-01 04:54:01', '2025-12-01 04:54:01'),
(27, 2, 8, 46, 1, 'Rabu', '13:10:00', '14:30:00', '2025-12-01 04:55:00', '2025-12-01 04:55:00'),
(28, 2, 10, 19, 1, 'Kamis', '07:10:00', '09:10:00', '2025-12-01 04:56:40', '2025-12-01 04:56:40'),
(29, 2, 7, 24, 1, 'Kamis', '09:40:00', '11:40:00', '2025-12-01 04:57:31', '2025-12-01 04:57:31'),
(30, 2, 1, 37, 1, 'Kamis', '12:30:00', '14:30:00', '2025-12-01 04:58:42', '2025-12-01 04:58:42'),
(31, 2, 11, 32, 1, 'Jumat', '07:10:00', '09:10:00', '2025-12-01 04:59:32', '2025-12-01 04:59:32'),
(32, 2, 9, 40, 1, 'Jumat', '09:30:00', '11:30:00', '2025-12-01 05:00:15', '2025-12-01 05:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `Id_Kelas` bigint(20) UNSIGNED NOT NULL,
  `Nama_Kelas` varchar(255) NOT NULL,
  `Id_Guru` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`Id_Kelas`, `Nama_Kelas`, `Id_Guru`, `created_at`, `updated_at`) VALUES
(1, '9H', 3, NULL, NULL),
(2, '7A', 30, '2025-11-28 07:37:16', '2025-11-28 07:40:10'),
(3, '7B', 38, '2025-11-28 07:37:27', '2025-11-28 07:40:04'),
(4, '7C', 37, '2025-11-28 07:37:36', '2025-11-28 07:39:59'),
(5, '7G', 28, '2025-11-28 07:38:23', '2025-11-28 07:39:53'),
(6, '7H', 20, '2025-11-28 07:38:56', '2025-11-28 07:39:48'),
(7, '7I', 35, '2025-11-28 07:39:08', '2025-11-28 07:39:41'),
(8, '7J', 9, '2025-11-28 07:39:32', '2025-11-28 07:39:32'),
(9, '8A', 23, '2025-11-28 07:40:26', '2025-11-28 07:40:26'),
(10, '8B', 25, '2025-11-28 07:40:38', '2025-11-28 07:40:38'),
(11, '8D', 15, '2025-11-28 07:41:05', '2025-11-28 07:41:05'),
(12, '8F', 27, '2025-11-28 07:41:29', '2025-11-28 07:41:29'),
(13, '8G', 26, '2025-11-28 07:41:41', '2025-11-28 07:41:41'),
(14, '8H', 10, '2025-11-28 07:41:52', '2025-11-28 07:41:52'),
(15, '9A', 5, '2025-11-28 07:42:20', '2025-11-28 07:42:20'),
(16, '9B', 4, '2025-11-28 07:42:30', '2025-11-28 07:42:30'),
(17, '9C', 12, '2025-11-28 07:42:41', '2025-11-28 07:42:41'),
(18, '9D', 13, '2025-11-28 07:42:53', '2025-11-28 07:42:53'),
(19, '9E', 31, '2025-11-28 07:43:02', '2025-11-28 07:43:02'),
(20, '9F', 36, '2025-11-28 07:43:13', '2025-11-28 07:43:13'),
(21, '9G', 17, '2025-11-28 07:43:25', '2025-11-28 07:43:25'),
(22, '9I', 16, '2025-11-28 07:43:44', '2025-11-28 07:43:44'),
(23, '9J', 18, '2025-11-28 07:43:56', '2025-11-28 07:43:56'),
(24, '7D', 44, '2025-11-28 07:54:28', '2025-12-01 05:03:54'),
(25, '7E', 43, '2025-11-28 07:54:39', '2025-11-29 07:24:13'),
(26, '7F', 47, '2025-11-28 07:54:52', '2025-12-01 05:04:09'),
(27, '8C', 48, '2025-11-28 07:55:36', '2025-12-01 05:04:57'),
(28, '8E', 51, '2025-11-28 07:55:52', '2025-12-01 05:04:46'),
(29, '8I', 50, '2025-11-28 07:55:56', '2025-12-01 05:04:36'),
(30, '8J', 46, '2025-11-28 07:56:00', '2025-12-01 05:04:20');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `Id_Mapel` bigint(20) UNSIGNED NOT NULL,
  `Nama_Mapel` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`Id_Mapel`, `Nama_Mapel`, `created_at`, `updated_at`) VALUES
(1, 'Bahasa Indonesia', '2025-11-28 06:30:06', '2025-11-28 06:30:06'),
(2, 'Bahasa Indramayu', '2025-11-28 06:30:16', '2025-11-28 06:30:16'),
(3, 'Bahasa Inggris', '2025-11-28 06:30:30', '2025-11-28 06:30:30'),
(4, 'SBK', '2025-11-28 06:30:36', '2025-11-28 06:30:36'),
(5, 'PAI', '2025-11-28 06:30:41', '2025-11-28 06:30:41'),
(6, 'Matematika', '2025-11-28 06:31:10', '2025-11-28 06:31:10'),
(7, 'IPA', '2025-11-28 06:31:15', '2025-11-28 06:31:15'),
(8, 'IPS', '2025-11-28 06:31:19', '2025-11-28 06:31:19'),
(9, 'Pendidikan Pancasila', '2025-11-28 06:32:00', '2025-11-28 06:32:00'),
(10, 'PJOK', '2025-11-28 06:32:11', '2025-11-28 06:32:11'),
(11, 'TIK', '2025-11-28 06:32:31', '2025-11-28 06:32:31');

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
(2, '2025_10_29_133213_create_tahun_ajaran_table', 1),
(3, '2025_10_29_133244_create_guru_table', 1),
(4, '2025_10_29_133246_create_users_table', 1),
(5, '2025_10_29_133248_create_kelas_table', 1),
(6, '2025_10_29_133250_create_mapel_table', 1),
(7, '2025_11_08_161923_create_siswa_table', 1),
(8, '2025_11_08_162049_create_jadwal_table', 1),
(9, '2025_11_08_162136_create_absensi_table', 1),
(10, '2025_11_14_153802_create_cp_mapel_table', 1),
(11, '2025_11_14_153812_create_nilai_harian_table', 1),
(12, '2025_11_14_153821_create_nilai_table', 1),
(13, '2025_11_23_061719_add_status_to_tahun_ajaran_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `Id_Nilai` bigint(20) UNSIGNED NOT NULL,
  `Id_Jadwal` bigint(20) UNSIGNED NOT NULL,
  `Id_Siswa` bigint(20) UNSIGNED NOT NULL,
  `Nilai_UTS` int(11) NOT NULL,
  `Nilai_UAS` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`Id_Nilai`, `Id_Jadwal`, `Id_Siswa`, `Nilai_UTS`, `Nilai_UAS`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 83, 88, '2025-12-01 05:34:16', '2025-12-01 05:34:44'),
(2, 12, 2, 78, 84, '2025-12-01 09:37:27', '2025-12-01 09:37:27'),
(3, 12, 3, 78, 87, '2025-12-01 22:48:37', '2025-12-01 22:48:37'),
(4, 1, 3, 76, 80, '2025-12-05 05:51:10', '2025-12-05 05:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_harian`
--

CREATE TABLE `nilai_harian` (
  `Id_NH` bigint(20) UNSIGNED NOT NULL,
  `Id_Jadwal` bigint(20) UNSIGNED NOT NULL,
  `Id_Siswa` bigint(20) UNSIGNED NOT NULL,
  `Id_CP` bigint(20) UNSIGNED NOT NULL,
  `Jenis` enum('Tugas','PR','Kuis','Remedial','Ulangan Harian') NOT NULL,
  `Keterangan` varchar(255) DEFAULT NULL,
  `Nilai` int(11) NOT NULL,
  `Tanggal` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai_harian`
--

INSERT INTO `nilai_harian` (`Id_NH`, `Id_Jadwal`, `Id_Siswa`, `Id_CP`, `Jenis`, `Keterangan`, `Nilai`, `Tanggal`, `created_at`, `updated_at`) VALUES
(1, 12, 2, 1, 'Ulangan Harian', '-', 85, '2025-11-29', '2025-11-29 08:18:03', '2025-11-29 08:34:06'),
(2, 1, 2, 4, 'Ulangan Harian', '-', 84, '2025-12-01', '2025-12-01 05:15:50', '2025-12-01 05:25:50'),
(3, 12, 3, 2, 'Ulangan Harian', '-', 90, '2025-12-02', '2025-12-01 22:45:28', '2025-12-01 22:45:28'),
(4, 12, 2, 1, 'Ulangan Harian', NULL, 80, '2025-12-03', '2025-12-02 17:58:04', '2025-12-02 17:58:04'),
(5, 15, 59, 4, 'Ulangan Harian', '-', 86, '2025-12-05', '2025-12-05 05:48:46', '2025-12-05 05:48:46'),
(6, 1, 3, 4, 'Ulangan Harian', '-', 90, '2025-12-05', '2025-12-05 05:51:36', '2025-12-05 05:51:36');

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
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `Id_Siswa` bigint(20) UNSIGNED NOT NULL,
  `NIS` varchar(255) NOT NULL,
  `Nama` varchar(255) NOT NULL,
  `Gender` enum('Laki-Laki','Perempuan') NOT NULL,
  `Agama` enum('Islam','Katolik','Protestan','Hindu','Budha','Konghucu') NOT NULL,
  `Id_Kelas` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`Id_Siswa`, `NIS`, `Nama`, `Gender`, `Agama`, `Id_Kelas`, `created_at`, `updated_at`) VALUES
(1, '232407257', 'Ade Restu Priyadi', 'Laki-Laki', 'Islam', 1, '2025-11-28 06:26:52', '2025-11-29 07:27:44'),
(2, '252607001', 'Abdullah', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:27:30', '2025-11-29 07:27:30'),
(3, '252607002', 'Adesta Dwi Setiawan', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:28:42', '2025-11-29 07:28:42'),
(4, '252607003', 'Aisy Naila Husna', 'Perempuan', 'Islam', 2, '2025-11-29 07:29:15', '2025-11-29 07:29:15'),
(5, '252607004', 'Amora Bilqis', 'Perempuan', 'Islam', 2, '2025-11-29 07:29:41', '2025-11-29 07:29:41'),
(6, '252607006', 'Azis Maulana', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:30:21', '2025-11-29 07:30:21'),
(7, '252607007', 'Azka Aqilla Putra Mulyadi', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:30:50', '2025-11-29 07:30:50'),
(8, '252607008', 'Dwi Adha Sutanto', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:31:16', '2025-11-29 07:31:16'),
(9, '252607009', 'Ezza Gio Nino', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:31:44', '2025-11-29 07:31:44'),
(10, '252607010', 'Gita Maharani', 'Perempuan', 'Islam', 2, '2025-11-29 07:32:05', '2025-11-29 07:32:05'),
(11, '252607011', 'Herlina', 'Perempuan', 'Islam', 2, '2025-11-29 07:32:29', '2025-11-29 07:32:29'),
(12, '252607012', 'Irna karina Funisa', 'Perempuan', 'Islam', 2, '2025-11-29 07:32:51', '2025-11-29 07:32:51'),
(13, '252607013', 'Jessica Aprilia Poniani', 'Perempuan', 'Islam', 2, '2025-11-29 07:33:18', '2025-11-29 07:33:18'),
(14, '252607014', 'Kevin Adi Sonjaya', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:33:42', '2025-11-29 07:33:42'),
(15, '252607015', 'Maulid Arya Saputra', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:34:04', '2025-11-29 07:34:04'),
(16, '252607016', 'Muhamad Sahili', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:34:27', '2025-11-29 07:34:27'),
(17, '252607017', 'Muhamad Yusuf Nazarrudin', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:34:55', '2025-11-29 07:34:55'),
(18, '252607018', 'Mukoriyah Aulia Putri', 'Perempuan', 'Islam', 2, '2025-11-29 07:35:21', '2025-11-29 07:35:21'),
(19, '252607019', 'Nirmala Elvira hadiyanto', 'Perempuan', 'Islam', 2, '2025-11-29 07:36:01', '2025-11-29 07:36:01'),
(20, '252607020', 'Nur Aisyah Vantasyani', 'Perempuan', 'Islam', 2, '2025-11-29 07:36:36', '2025-11-29 07:36:36'),
(21, '252607021', 'Nurooh Indriyani', 'Perempuan', 'Islam', 2, '2025-11-29 07:37:02', '2025-11-29 07:37:02'),
(22, '252607022', 'Ocha Nur Fujianti', 'Perempuan', 'Islam', 2, '2025-11-29 07:37:34', '2025-11-29 07:37:34'),
(23, '252607023', 'Putri Qolisah', 'Perempuan', 'Islam', 2, '2025-11-29 07:38:05', '2025-11-29 07:38:05'),
(24, '252607024', 'Rama Apriyansyah', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:38:34', '2025-11-29 07:38:34'),
(25, '252607025', 'Rana Septiawan', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:38:57', '2025-11-29 07:38:57'),
(26, '252607026', 'Rangga Molana', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:39:22', '2025-11-29 07:39:22'),
(27, '252607027', 'Razik Akmal', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:39:42', '2025-11-29 07:39:42'),
(28, '252607028', 'Salsabila', 'Perempuan', 'Islam', 2, '2025-11-29 07:39:58', '2025-11-29 07:39:58'),
(29, '252607029', 'Sandi Pratama', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:40:18', '2025-11-29 07:40:18'),
(30, '252607030', 'Tarkiyah', 'Laki-Laki', 'Islam', 2, '2025-11-29 07:40:42', '2025-11-29 07:40:42'),
(31, '252607031', 'Wahyu Ningsih', 'Perempuan', 'Islam', 2, '2025-11-29 07:41:01', '2025-11-29 07:41:01'),
(32, '252607032', 'Zahrotun Jannah', 'Perempuan', 'Islam', 2, '2025-11-29 07:41:25', '2025-11-29 07:41:25'),
(33, '232407225', 'Anggi Mahesti', 'Perempuan', 'Islam', 21, '2025-12-01 09:06:01', '2025-12-01 09:06:01'),
(34, '242508319', 'Abdurahman', 'Laki-Laki', 'Islam', 23, '2025-12-01 09:07:43', '2025-12-01 09:08:23'),
(35, '232407289', 'Abdul Rohmat', 'Laki-Laki', 'Islam', 22, '2025-12-01 09:10:03', '2025-12-01 09:10:03'),
(36, '232407194', 'Amal Hijazi Adnan', 'Perempuan', 'Islam', 20, '2025-12-01 09:11:11', '2025-12-01 09:11:11'),
(37, '232407161', 'Ade Surya Piani', 'Perempuan', 'Islam', 19, '2025-12-01 09:11:51', '2025-12-01 09:11:51'),
(38, '232407129', 'Aa Mulyadi', 'Laki-Laki', 'Islam', 18, '2025-12-01 09:12:44', '2025-12-01 09:12:44'),
(39, '212407097', 'Afriyansyah', 'Laki-Laki', 'Islam', 17, '2025-12-01 09:13:27', '2025-12-01 09:13:27'),
(40, '212407065', 'Aldia Faridho', 'Laki-Laki', 'Islam', 16, '2025-12-01 09:14:00', '2025-12-01 09:14:00'),
(41, '212407001', 'Abdul Kohar', 'Laki-Laki', 'Islam', 15, '2025-12-01 09:14:32', '2025-12-01 09:14:32'),
(42, '242507031', 'Ade Rianty', 'Perempuan', 'Islam', 30, '2025-12-01 09:15:13', '2025-12-01 09:15:13'),
(43, '242507093', 'Adinda Silvia Fitri', 'Perempuan', 'Islam', 29, '2025-12-01 09:16:21', '2025-12-01 09:16:21'),
(44, '242507092', 'Abimanyu Putera', 'Laki-Laki', 'Islam', 14, '2025-12-01 09:16:50', '2025-12-01 09:16:50'),
(45, '242507063', 'Adi Riyanto', 'Laki-Laki', 'Islam', 13, '2025-12-01 09:17:19', '2025-12-01 09:17:19'),
(46, '242507061', 'Achmad Yazid Bachtiar', 'Laki-Laki', 'Islam', 12, '2025-12-01 09:18:05', '2025-12-01 09:18:05'),
(47, '242507152', 'Ade Maulana', 'Laki-Laki', 'Islam', 28, '2025-12-01 09:18:30', '2025-12-01 09:18:30'),
(48, '242507274', 'Aisyah Khorita', 'Perempuan', 'Islam', 11, '2025-12-01 09:19:00', '2025-12-01 09:19:00'),
(49, '242507273', 'Agustin', 'Perempuan', 'Islam', 27, '2025-12-01 09:19:36', '2025-12-01 09:19:36'),
(50, '242507123', 'Abdul Azis', 'Laki-Laki', 'Islam', 10, '2025-12-01 09:20:02', '2025-12-01 09:20:02'),
(51, '242507122', 'Abdul Alkahfi', 'Laki-Laki', 'Islam', 9, '2025-12-01 09:20:25', '2025-12-01 09:20:25'),
(52, '252607289', 'Ade Warsono', 'Laki-Laki', 'Islam', 8, '2025-12-01 09:21:04', '2025-12-01 09:21:04'),
(53, '252607257', 'Adelio Alfariano', 'Laki-Laki', 'Islam', 7, '2025-12-01 09:21:32', '2025-12-01 09:21:32'),
(54, '252607225', 'Agil Faiz Abdilah', 'Laki-Laki', 'Islam', 6, '2025-12-01 09:22:03', '2025-12-01 09:22:03'),
(55, '252607193', 'Akhmad Inara Aqif', 'Laki-Laki', 'Islam', 5, '2025-12-01 09:22:30', '2025-12-01 09:22:30'),
(56, '252607161', 'Adelia Putri Abduza', 'Perempuan', 'Islam', 26, '2025-12-01 09:22:59', '2025-12-01 09:22:59'),
(57, '252607129', 'Ainun Shidqia', 'Perempuan', 'Islam', 25, '2025-12-01 09:23:28', '2025-12-01 09:23:28'),
(58, '252607097', 'Ahmad Raditya', 'Laki-Laki', 'Islam', 24, '2025-12-01 09:23:52', '2025-12-01 09:23:52'),
(59, '252607065', 'Amelia Sofiana', 'Perempuan', 'Islam', 4, '2025-12-01 09:24:19', '2025-12-01 09:24:19'),
(60, '252607033', 'Adlan Safwan', 'Laki-Laki', 'Islam', 3, '2025-12-01 09:24:43', '2025-12-01 09:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `Id_TA` bigint(20) UNSIGNED NOT NULL,
  `Tahun` varchar(255) NOT NULL,
  `Semester` enum('Ganjil','Genap') NOT NULL,
  `status` enum('aktif','non-aktif') NOT NULL DEFAULT 'non-aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`Id_TA`, `Tahun`, `Semester`, `status`, `created_at`, `updated_at`) VALUES
(1, '2025/2026', 'Ganjil', 'aktif', '2025-11-27 01:08:30', '2025-11-27 01:08:30'),
(2, '2025/2026', 'Genap', 'non-aktif', '2025-11-27 01:08:37', '2025-11-27 01:08:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id_User` bigint(20) UNSIGNED NOT NULL,
  `Id_Guru` bigint(20) UNSIGNED NOT NULL,
  `NIP` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Guru','WaliKelas','KepalaSekolah') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id_User`, `Id_Guru`, `NIP`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 1, '197901052006041008', '$2y$10$AzgL21/vnLq1KsSVpk7w/ekSN3Z6fSHfGqD.ZniMFu7csppYY8hsu', 'KepalaSekolah', '2025-11-25 21:23:25', '2025-12-04 08:37:36'),
(2, 2, '5210311106', '$2y$10$7ApAEiahbCkESfwPHz7HHeCibNLAMbIlCBSqy4bATbCmFjlGqgGHO', 'Admin', '2025-11-25 21:23:25', '2025-12-05 05:18:13'),
(3, 3, '197108092007012003', '$2y$10$yObwqnp4rba3LIU97kzgTu7NZNnyZA4OO.QUTQkE0Jb9GjP6TWU3K', 'WaliKelas', '2025-11-25 21:23:25', '2025-11-30 23:47:32'),
(4, 4, '197309081998031007', '$2y$10$8VahPqqHqsXewvKREv8djOIyhUvJZlVBCmtuHQqz7UI30Us8FNXhG', 'WaliKelas', '2025-11-25 21:23:25', '2025-12-01 08:56:50'),
(6, 30, '198605222023212016', '$2y$10$S6QCkVu5dGvodxW8l7sZ3eOJZAkDJVRB5nN466kmdu0Ibwh.wy4a.', 'WaliKelas', '2025-11-29 07:45:12', '2025-11-30 23:44:18'),
(7, 33, '198606042024212006', '$2y$10$VVjNkZXDrtFrv/q8XMkI3et6LjNuzZQ9FfLCf3AmvI9XTGRTxTD.C', 'Guru', '2025-11-29 07:45:55', '2025-11-30 23:26:21'),
(8, 37, '198605182025211028', '$2y$10$RZK/8TMnIHndWJ0o75Jrf.UqkNOgiTyC1l46mJ3Jzo0H.oTRrgL5C', 'WaliKelas', '2025-11-29 07:46:11', '2025-12-01 08:56:34'),
(9, 9, '197101232000122003', '$2y$10$310fBOfcB9Zcvzkhdqw1i.BvN3.LMAUcQGV.nh43e.Pkad.FQu7Ea', 'WaliKelas', '2025-12-01 08:53:43', '2025-12-01 08:53:43'),
(10, 40, '199406072025212151', '$2y$10$8gvWIk7errQhvGeZa3ZuZ.xAoMuT4g/rfxyQ19MJiRxlsb.s06JWO', 'Guru', '2025-12-01 08:54:28', '2025-12-01 08:54:28'),
(11, 24, '197906232014081002', '$2y$10$VkpuDhB7YczbQZdV/Pb/BeDl4p6WVZO45sKn6OqhyUH6/YAdZ3sri', 'Guru', '2025-12-01 08:54:51', '2025-12-01 08:54:51'),
(12, 41, '199105162025212118', '$2y$10$cLKR/UEuJG3i0QNDFsoa7OPBJ1U4F09cHonTgD2jAE2met7pArFcK', 'Guru', '2025-12-01 08:56:03', '2025-12-01 08:56:03'),
(13, 36, '197605302025212012', '$2y$10$MOZr.3zUJ8rUBjlaWtejTeb8Vxi98nbznEl4CrCSVdRcEb0CJkhxm', 'WaliKelas', '2025-12-01 08:56:27', '2025-12-01 08:56:27'),
(14, 42, '199702122025212046', '$2y$10$S06.AZmGPfwFV1YmTtEWGOdB3oNlfpbNOy6rK44rUk5KNPmPGynjq', 'Guru', '2025-12-01 08:57:25', '2025-12-01 08:57:25'),
(15, 47, '199406072025211126', '$2y$10$lzHPIquu1ooV.a1YSf2vNuZtiunEZvvdVLDj3G4lt985F33wrmFTO', 'WaliKelas', '2025-12-01 08:57:49', '2025-12-01 08:57:49'),
(16, 28, '199211042020121013', '$2y$10$yIstn4oamZmJJZP/Fq/bzeCSz0EOkbOwGanUq2iXpRyM0aMGB5FZ.', 'WaliKelas', '2025-12-01 08:58:42', '2025-12-01 08:58:42'),
(17, 20, '198407052010012006', '$2y$10$1wmR1yWoTmLlIxkID/j0H.cI7iHbcEvfV0Ron1hA460ZBgEZE9vc.', 'WaliKelas', '2025-12-01 08:59:15', '2025-12-01 08:59:15'),
(18, 35, '199708072024212004', '$2y$10$/EfziIphEgpHHWwyDBCQJunh7eauNTO6tr72T0VmzBMsGFrIAu/qS', 'WaliKelas', '2025-12-01 08:59:30', '2025-12-01 08:59:30'),
(19, 32, '198306192024212001', '$2y$10$4vOcvwUpv0bN0dY3A6geR.Sqy6tzu5yf0xjS/PoYL6ms9IVsXCYiS', 'Guru', '2025-12-01 08:59:48', '2025-12-01 08:59:48'),
(20, 53, '199712132025211025', '$2y$10$BmRIUkcu33tlJNlnDwRWO.G/UmIgxYu7sMP0HS0SsaU2tMOO9Inx.', 'Guru', '2025-12-01 09:00:57', '2025-12-01 09:00:57'),
(21, 38, '199107282025212043', '$2y$10$JOUAEgCtgfWlbft7pbDV2.TvK710VhryhtxhvF4qmXTNR.5X1hJIm', 'WaliKelas', '2025-12-01 09:01:18', '2025-12-01 09:01:18'),
(22, 51, '198703032025212121', '$2y$10$uWnHY/8iNZNhSbx7pOGTA.efTj3Nt/Zdw6Za.RrxmZrPDRlPblqKi', 'WaliKelas', '2025-12-01 09:01:32', '2025-12-01 09:01:32'),
(23, 46, '199304102025211177', '$2y$10$/PJ3me2PWItw3T7yrIDRyeZUaYs1sdNdBaeSfGUx3ayn6XbIFG8qK', 'WaliKelas', '2025-12-01 09:03:07', '2025-12-01 09:03:07'),
(24, 43, '199505162025212128', '$2y$10$7D97AkOhKHzzvBjONjDpEesVSrGCXlRTUO7xdVaO5kGjfhMlqYp6G', 'WaliKelas', '2025-12-01 09:03:35', '2025-12-01 09:03:35'),
(25, 48, '199507072025212161', '$2y$10$/XHip.YCl0aKH10a47y5TOvGiyoWIg9ERtlOasjwONtA7CnCUJAAu', 'WaliKelas', '2025-12-01 09:03:52', '2025-12-01 09:03:52'),
(26, 19, '197404102009021001', '$2y$10$iqYYKaiHz.tB/wITj6JEKOn705uUShDFhWcKvjDTfg42AJ4AzPdK2', 'Guru', '2025-12-01 09:04:15', '2025-12-01 09:04:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cp_mapel`
--
ALTER TABLE `cp_mapel`
  ADD PRIMARY KEY (`Id_CP`),
  ADD KEY `cp_mapel_id_mapel_foreign` (`Id_Mapel`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`Id_Guru`),
  ADD UNIQUE KEY `guru_nip_unique` (`NIP`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`Id_Jadwal`),
  ADD KEY `jadwal_id_kelas_foreign` (`Id_Kelas`),
  ADD KEY `jadwal_id_mapel_foreign` (`Id_Mapel`),
  ADD KEY `jadwal_id_guru_foreign` (`Id_Guru`),
  ADD KEY `jadwal_id_ta_foreign` (`Id_TA`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`Id_Kelas`),
  ADD KEY `kelas_id_guru_foreign` (`Id_Guru`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`Id_Mapel`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`Id_Nilai`),
  ADD KEY `nilai_id_jadwal_foreign` (`Id_Jadwal`),
  ADD KEY `nilai_id_siswa_foreign` (`Id_Siswa`);

--
-- Indexes for table `nilai_harian`
--
ALTER TABLE `nilai_harian`
  ADD PRIMARY KEY (`Id_NH`),
  ADD KEY `nilai_harian_id_jadwal_foreign` (`Id_Jadwal`),
  ADD KEY `nilai_harian_id_siswa_foreign` (`Id_Siswa`),
  ADD KEY `nilai_harian_id_cp_foreign` (`Id_CP`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`Id_Siswa`),
  ADD UNIQUE KEY `siswa_nis_unique` (`NIS`),
  ADD KEY `siswa_id_kelas_foreign` (`Id_Kelas`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`Id_TA`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id_User`),
  ADD UNIQUE KEY `users_id_guru_unique` (`Id_Guru`),
  ADD UNIQUE KEY `users_nip_unique` (`NIP`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cp_mapel`
--
ALTER TABLE `cp_mapel`
  MODIFY `Id_CP` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `Id_Guru` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `Id_Jadwal` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `Id_Kelas` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `Id_Mapel` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `Id_Nilai` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nilai_harian`
--
ALTER TABLE `nilai_harian`
  MODIFY `Id_NH` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `Id_Siswa` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `Id_TA` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id_User` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cp_mapel`
--
ALTER TABLE `cp_mapel`
  ADD CONSTRAINT `cp_mapel_id_mapel_foreign` FOREIGN KEY (`Id_Mapel`) REFERENCES `mapel` (`Id_Mapel`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_id_guru_foreign` FOREIGN KEY (`Id_Guru`) REFERENCES `guru` (`Id_Guru`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_id_kelas_foreign` FOREIGN KEY (`Id_Kelas`) REFERENCES `kelas` (`Id_Kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_id_mapel_foreign` FOREIGN KEY (`Id_Mapel`) REFERENCES `mapel` (`Id_Mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_id_ta_foreign` FOREIGN KEY (`Id_TA`) REFERENCES `tahun_ajaran` (`Id_TA`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_id_guru_foreign` FOREIGN KEY (`Id_Guru`) REFERENCES `guru` (`Id_Guru`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_id_jadwal_foreign` FOREIGN KEY (`Id_Jadwal`) REFERENCES `jadwal` (`Id_Jadwal`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_id_siswa_foreign` FOREIGN KEY (`Id_Siswa`) REFERENCES `siswa` (`Id_Siswa`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_harian`
--
ALTER TABLE `nilai_harian`
  ADD CONSTRAINT `nilai_harian_id_cp_foreign` FOREIGN KEY (`Id_CP`) REFERENCES `cp_mapel` (`Id_CP`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_harian_id_jadwal_foreign` FOREIGN KEY (`Id_Jadwal`) REFERENCES `jadwal` (`Id_Jadwal`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_harian_id_siswa_foreign` FOREIGN KEY (`Id_Siswa`) REFERENCES `siswa` (`Id_Siswa`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_id_kelas_foreign` FOREIGN KEY (`Id_Kelas`) REFERENCES `kelas` (`Id_Kelas`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_id_guru_foreign` FOREIGN KEY (`Id_Guru`) REFERENCES `guru` (`Id_Guru`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
