-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2025 at 07:27 AM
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
-- Database: `sinko_ppic`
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
(4, '2025_09_11_094452_create_personal_access_tokens_table', 1),
(5, '2025_09_12_140713_add_role_to_users_table', 1),
(6, '2025_09_13_085148_create_products_table', 1),
(7, '2025_09_13_085149_create_production_plans_table', 1),
(8, '2025_09_13_085151_create_production_orders_table', 1),
(9, '2025_09_13_085153_create_production_logs_table', 1),
(10, '2025_09_13_085154_create_production_results_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 3, 'auth_token', '95c8162e9d22d73343391b6ec2e67421d12e086938e8f9eceeb09532ec72d7d5', '[\"*\"]', '2025-09-13 20:50:04', NULL, '2025-09-13 20:49:42', '2025-09-13 20:50:04'),
(2, 'App\\Models\\User', 1, 'auth_token', 'ce945d1621a29b445a5890da6c90e15ce2f6ce6478d673c18a18d4ea02eb6e24', '[\"*\"]', '2025-09-13 20:50:14', NULL, '2025-09-13 20:50:13', '2025-09-13 20:50:14'),
(3, 'App\\Models\\User', 2, 'auth_token', '774719086c80ec6b16e21ff1ae48ea69b050c9d0f5152ee72d53a2baf1d1ff17', '[\"*\"]', '2025-09-13 20:50:53', NULL, '2025-09-13 20:50:36', '2025-09-13 20:50:53'),
(4, 'App\\Models\\User', 3, 'auth_token', 'eb7c976d9b1f956c796e3b35197e7025e35cb6200c824c8fc2bb5d50a7aefbb6', '[\"*\"]', '2025-09-13 20:54:49', NULL, '2025-09-13 20:51:01', '2025-09-13 20:54:49'),
(5, 'App\\Models\\User', 1, 'auth_token', '97a6f45b04d391c789c7e065de60a64e0140b90d797f86b05b3e5c41c21a9813', '[\"*\"]', '2025-09-13 20:55:23', NULL, '2025-09-13 20:54:57', '2025-09-13 20:55:23'),
(6, 'App\\Models\\User', 3, 'auth_token', '9f928883779753dde823638cf46ac1ac084dbd0f3992062e9bd5ad5f22dd6442', '[\"*\"]', '2025-09-13 20:55:30', NULL, '2025-09-13 20:55:29', '2025-09-13 20:55:30'),
(7, 'App\\Models\\User', 2, 'auth_token', '4746adef3640aa78503789275b4a38c885e3e96647ba1d12fb6e66eee456b206', '[\"*\"]', '2025-09-13 20:55:53', NULL, '2025-09-13 20:55:43', '2025-09-13 20:55:53'),
(8, 'App\\Models\\User', 3, 'auth_token', '0febc632e2ee48a5fb66ae605e3490d72e66902fc22a56bba292128d54851a4c', '[\"*\"]', '2025-09-13 20:58:43', NULL, '2025-09-13 20:56:24', '2025-09-13 20:58:43'),
(9, 'App\\Models\\User', 1, 'auth_token', '271c85b4c0e78d814e15e7ed6e744a16f346a1eeccf420b939ec04db89bea2d8', '[\"*\"]', '2025-09-13 20:59:51', NULL, '2025-09-13 20:59:33', '2025-09-13 20:59:51'),
(10, 'App\\Models\\User', 1, 'auth_token', '5e7d3aa15ef8a7ef78e21da0204df6a8c48292936e2858a6fe7f18967917a005', '[\"*\"]', '2025-09-13 21:00:03', NULL, '2025-09-13 20:59:57', '2025-09-13 21:00:03'),
(11, 'App\\Models\\User', 2, 'auth_token', '37a0e01dcff461fbb5ac0e09b33b3d7a77920dc88f65ac8aaaabf0cfcb303882', '[\"*\"]', '2025-09-13 21:00:19', NULL, '2025-09-13 21:00:10', '2025-09-13 21:00:19'),
(12, 'App\\Models\\User', 4, 'auth_token', '8e59bc65382ff7524cc5aa0c5d011fb7868cddb230f9e527944596f3ef3e9043', '[\"*\"]', '2025-09-13 21:07:26', NULL, '2025-09-13 21:00:26', '2025-09-13 21:07:26'),
(13, 'App\\Models\\User', 2, 'auth_token', '9d3a5a217701717c7178a42554db4bf174f75e43254c5bf9a49c9916e42da370', '[\"*\"]', '2025-09-13 21:07:35', NULL, '2025-09-13 21:07:33', '2025-09-13 21:07:35'),
(14, 'App\\Models\\User', 4, 'auth_token', 'b63baf98d68dc6d583ddc2c101b18ee0c8672e1563fa6a041b8bd54682cdcb1a', '[\"*\"]', '2025-09-13 21:09:50', NULL, '2025-09-13 21:07:42', '2025-09-13 21:09:50'),
(15, 'App\\Models\\User', 1, 'auth_token', '2e5841996e5697c3b98d3fd59f8240172b3a90adfcd3e1ef7c09496bb25e094b', '[\"*\"]', '2025-09-13 21:13:55', NULL, '2025-09-13 21:10:13', '2025-09-13 21:13:55'),
(16, 'App\\Models\\User', 3, 'auth_token', '553245250b1824f3bf6d11aaba078b1fc9c276046de5df1431d6c21fe7321aae', '[\"*\"]', '2025-09-13 21:14:00', NULL, '2025-09-13 21:13:59', '2025-09-13 21:14:00'),
(17, 'App\\Models\\User', 1, 'auth_token', 'f90117eebc90e3bd81e897b9470eda68bd8a127b4f76217f2e6dcbbefb5b098a', '[\"*\"]', '2025-09-13 21:25:01', NULL, '2025-09-13 21:17:16', '2025-09-13 21:25:01'),
(18, 'App\\Models\\User', 1, 'auth_token', 'e441b8f000bb84a79fde3861d3d4abdc1c216dd445d28c441752ac209649281b', '[\"*\"]', '2025-09-13 21:32:23', NULL, '2025-09-13 21:25:20', '2025-09-13 21:32:23'),
(19, 'App\\Models\\User', 1, 'auth_token', '3908b9c0b82e2bf8bbd262c570779a17f480a94f87f0f7bf9a6566ae006833eb', '[\"*\"]', '2025-09-13 21:32:38', NULL, '2025-09-13 21:32:37', '2025-09-13 21:32:38'),
(20, 'App\\Models\\User', 2, 'auth_token', 'ba0af8694503c4f9baf31298902ef08505e31d7dba2882c7f50b75c22dec8bd4', '[\"*\"]', '2025-09-13 21:39:04', NULL, '2025-09-13 21:33:40', '2025-09-13 21:39:04'),
(21, 'App\\Models\\User', 1, 'auth_token', 'e34140692b4f897cd3153f0ebe7ffc9be3c4f25cd101c323b0f46e1d4e36fba0', '[\"*\"]', '2025-09-13 21:39:19', NULL, '2025-09-13 21:39:14', '2025-09-13 21:39:19'),
(22, 'App\\Models\\User', 2, 'auth_token', '4bb347278ad0d8634450f85f08ef73245c8d06b367a4f263cad5b8247a550c90', '[\"*\"]', '2025-09-13 21:42:39', NULL, '2025-09-13 21:39:25', '2025-09-13 21:42:39'),
(23, 'App\\Models\\User', 1, 'auth_token', '25eec930ca921c53aa1afdbbcb7784120b63b3e2a16160a4f7fb54cdf7bacd54', '[\"*\"]', '2025-09-13 21:43:25', NULL, '2025-09-13 21:42:51', '2025-09-13 21:43:25'),
(24, 'App\\Models\\User', 2, 'auth_token', 'd9e312c269e965763a24eaf99ee6b23d17df2c43edd185719505e9f29d53a252', '[\"*\"]', '2025-09-13 21:43:42', NULL, '2025-09-13 21:43:31', '2025-09-13 21:43:42'),
(25, 'App\\Models\\User', 3, 'auth_token', '7c4d3060d66ad2043ca1d02cbf9a032d0c5b37469effae5ac65f008f650ce2b6', '[\"*\"]', '2025-09-13 22:15:20', NULL, '2025-09-13 21:44:00', '2025-09-13 22:15:20'),
(26, 'App\\Models\\User', 1, 'auth_token', 'f77289619dede68cfa3d3b420180253ab05906d7bc256fb48cf097043eef7fa0', '[\"*\"]', '2025-09-13 22:16:06', NULL, '2025-09-13 22:15:32', '2025-09-13 22:16:06'),
(27, 'App\\Models\\User', 3, 'auth_token', '801b282019940630b3eb077656d4033f328175271735a8ef1904c35cb986d6c7', '[\"*\"]', '2025-09-13 22:18:47', NULL, '2025-09-13 22:18:47', '2025-09-13 22:18:47');

-- --------------------------------------------------------

--
-- Table structure for table `production_logs`
--

CREATE TABLE `production_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `production_order_id` bigint(20) UNSIGNED NOT NULL,
  `action` enum('status_changed','quantity_updated','notes_added','assigned','started','completed') NOT NULL,
  `old_value` varchar(255) DEFAULT NULL,
  `new_value` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `changed_by` bigint(20) UNSIGNED NOT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_logs`
--

INSERT INTO `production_logs` (`id`, `production_order_id`, `action`, `old_value`, `new_value`, `description`, `changed_by`, `changed_at`, `created_at`, `updated_at`) VALUES
(6, 4, 'assigned', NULL, 'Auto-created from approved plan', 'Production order automatically created from approved PPIC plan', 2, '2025-09-13 20:53:50', '2025-09-13 20:53:50', '2025-09-13 20:53:50'),
(7, 5, 'assigned', NULL, 'Auto-created from approved plan', 'Production order automatically created from approved PPIC plan', 2, '2025-09-13 20:55:49', '2025-09-13 20:55:49', '2025-09-13 20:55:49'),
(8, 5, 'started', 'waiting', 'in_progress', NULL, 3, '2025-09-13 20:56:29', '2025-09-13 20:56:29', '2025-09-13 20:56:29'),
(9, 5, 'completed', 'in_progress', 'completed', 'Production completed', 3, '2025-09-13 20:56:40', '2025-09-13 20:56:40', '2025-09-13 20:56:40'),
(10, 4, 'started', 'waiting', 'in_progress', NULL, 3, '2025-09-13 20:56:47', '2025-09-13 20:56:47', '2025-09-13 20:56:47'),
(11, 4, 'completed', 'in_progress', 'completed', 'Production completed', 3, '2025-09-13 20:57:19', '2025-09-13 20:57:19', '2025-09-13 20:57:19'),
(12, 6, 'assigned', NULL, 'Auto-created from approved plan', 'Production order automatically created from approved PPIC plan', 2, '2025-09-13 21:00:17', '2025-09-13 21:00:17', '2025-09-13 21:00:17'),
(13, 6, 'started', 'waiting', 'in_progress', NULL, 4, '2025-09-13 21:00:31', '2025-09-13 21:00:31', '2025-09-13 21:00:31'),
(14, 6, 'completed', 'in_progress', 'completed', 'Production completed', 4, '2025-09-13 21:00:39', '2025-09-13 21:00:39', '2025-09-13 21:00:39'),
(15, 7, 'assigned', NULL, 'Auto-created from approved plan', 'Production order automatically created from approved PPIC plan', 2, '2025-09-13 21:05:43', '2025-09-13 21:05:43', '2025-09-13 21:05:43'),
(16, 7, 'started', 'waiting', 'in_progress', NULL, 4, '2025-09-13 21:07:24', '2025-09-13 21:07:24', '2025-09-13 21:07:24'),
(17, 7, 'completed', 'in_progress', 'completed', 'Production completed', 4, '2025-09-13 21:07:46', '2025-09-13 21:07:46', '2025-09-13 21:07:46'),
(18, 8, 'assigned', NULL, 'Auto-created from approved plan', 'Production order automatically created from approved PPIC plan', 2, '2025-09-13 21:43:40', '2025-09-13 21:43:40', '2025-09-13 21:43:40'),
(19, 8, 'started', 'waiting', 'in_progress', NULL, 3, '2025-09-13 21:45:58', '2025-09-13 21:45:58', '2025-09-13 21:45:58'),
(20, 8, 'completed', 'in_progress', 'completed', 'Production completed', 3, '2025-09-13 21:51:50', '2025-09-13 21:51:50', '2025-09-13 21:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `production_orders`
--

CREATE TABLE `production_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `production_plan_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('waiting','in_progress','completed') NOT NULL DEFAULT 'waiting',
  `actual_quantity` int(11) NOT NULL DEFAULT 0,
  `rejected_quantity` int(11) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_orders`
--

INSERT INTO `production_orders` (`id`, `order_number`, `production_plan_id`, `product_id`, `quantity`, `start_date`, `end_date`, `status`, `actual_quantity`, `rejected_quantity`, `notes`, `assigned_to`, `assigned_by`, `assigned_at`, `started_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(4, 'ORDER-20250914-BI9JWH', 4, 1, 750, '2025-09-15', '2025-09-22', 'completed', 0, 0, NULL, NULL, 2, '2025-09-13 20:53:50', '2025-09-13 20:56:47', '2025-09-13 20:57:19', '2025-09-13 20:53:50', '2025-09-13 20:57:19'),
(5, 'ORDER-20250914-7HCRPP', 5, 2, 34343434, '2025-09-23', '2025-09-25', 'completed', 0, 0, NULL, NULL, 2, '2025-09-13 20:55:49', '2025-09-13 20:56:29', '2025-09-13 20:56:40', '2025-09-13 20:55:49', '2025-09-13 20:56:40'),
(6, 'ORDER-20250914-ZVDBUC', 6, 1, 34242, '2025-09-24', '2025-10-03', 'completed', 0, 0, NULL, NULL, 2, '2025-09-13 21:00:17', '2025-09-13 21:00:31', '2025-09-13 21:00:39', '2025-09-13 21:00:17', '2025-09-13 21:00:39'),
(7, 'ORDER-20250914-O4SFUL', 8, 1, 750, '2025-09-15', '2025-09-22', 'completed', 0, 0, NULL, NULL, 2, '2025-09-13 21:05:43', '2025-09-13 21:07:24', '2025-09-13 21:07:46', '2025-09-13 21:05:43', '2025-09-13 21:07:46'),
(8, 'ORDER-20250914-HMC7RE', 10, 4, 32424, '2025-09-18', '2025-09-24', 'completed', 0, 0, NULL, NULL, 2, '2025-09-13 21:43:40', '2025-09-13 21:45:58', '2025-09-13 21:51:50', '2025-09-13 21:43:40', '2025-09-13 21:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `production_plans`
--

CREATE TABLE `production_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plan_number` varchar(255) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `working_days_limit` int(11) NOT NULL DEFAULT 7,
  `status` enum('draft','pending','approved','rejected','completed') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_plans`
--

INSERT INTO `production_plans` (`id`, `plan_number`, `product_id`, `quantity`, `start_date`, `end_date`, `working_days_limit`, `status`, `notes`, `created_by`, `approved_by`, `approved_at`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(3, 'PP-20250910-003', 3, 1200, '2025-09-17', '2025-09-29', 7, 'approved', 'Produksi washer untuk proyek C', 1, 2, '2025-09-13 20:50:48', NULL, '2025-09-13 20:48:48', '2025-09-13 20:50:48'),
(4, 'PP-20250914-NEW001', 1, 750, '2025-09-15', '2025-09-22', 7, 'approved', 'Rencana produksi baru untuk test auto-create order', 1, 2, '2025-09-13 20:53:50', NULL, '2025-09-13 20:53:50', '2025-09-13 20:53:50'),
(5, 'PP-PEU7XESY', 2, 34343434, '2025-09-23', '2025-09-25', 7, 'approved', NULL, 1, 2, '2025-09-13 20:55:49', NULL, '2025-09-13 20:55:14', '2025-09-13 20:55:49'),
(6, 'PP-JGQBATLQ', 1, 34242, '2025-09-24', '2025-10-03', 7, 'approved', NULL, 1, 2, '2025-09-13 21:00:17', NULL, '2025-09-13 20:59:49', '2025-09-13 21:00:17'),
(8, 'PP-20250914-NEW002', 1, 750, '2025-09-15', '2025-09-22', 7, 'approved', 'Rencana produksi baru untuk test auto-create order', 1, 2, '2025-09-13 21:05:43', NULL, '2025-09-13 21:05:43', '2025-09-13 21:05:43'),
(10, 'PP-URDJBFCF', 4, 32424, '2025-09-18', '2025-09-24', 7, 'approved', NULL, 1, 2, '2025-09-13 21:43:40', NULL, '2025-09-13 21:43:16', '2025-09-13 21:43:40');

-- --------------------------------------------------------

--
-- Table structure for table `production_results`
--

CREATE TABLE `production_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `production_order_id` bigint(20) UNSIGNED NOT NULL,
  `actual_quantity` int(11) NOT NULL,
  `rejected_quantity` int(11) NOT NULL,
  `good_quantity` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_results`
--

INSERT INTO `production_results` (`id`, `production_order_id`, `actual_quantity`, `rejected_quantity`, `good_quantity`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(4, 5, 34343434, 0, 34343434, NULL, 3, '2025-09-13 20:56:40', '2025-09-13 20:56:40'),
(5, 4, 750, 1, 749, NULL, 3, '2025-09-13 20:57:19', '2025-09-13 20:57:19'),
(6, 6, 34242, 0, 34242, NULL, 4, '2025-09-13 21:00:39', '2025-09-13 21:00:39'),
(7, 7, 750, 0, 750, NULL, 4, '2025-09-13 21:07:46', '2025-09-13 21:07:46'),
(8, 8, 32424, 1, 32423, NULL, 3, '2025-09-13 21:51:50', '2025-09-13 21:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `description`, `unit`, `price`, `stock`, `min_stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PRD001', 'Bolt M8 x 20mm', 'Bolt stainless steel M8 x 20mm', 'pcs', 2500.00, 0, 100, 0, '2025-09-13 20:48:48', '2025-09-13 21:36:05'),
(2, 'PRD002', 'Nut M8', 'Nut stainless steel M8', 'pcs', 1500.00, 0, 200, 1, '2025-09-13 20:48:48', '2025-09-13 20:48:48'),
(3, 'PRD003', 'Washer M8', 'Washer stainless steel M8', 'pcs', 800.00, 0, 300, 1, '2025-09-13 20:48:48', '2025-09-13 20:48:48'),
(4, '1231', 'Baju', NULL, 'pcs', 34243.00, 3, 1, 1, '2025-09-13 21:36:59', '2025-09-13 21:36:59');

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
  `role` varchar(255) NOT NULL DEFAULT 'produksi',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Staff PPIC', 'ppic@sinko.com', 'ppic', NULL, '$2y$12$5k/JFlg0N1n3hoFAl2hO9utyNFqIDi29yBD7AjBraB63km3ECNLiK', NULL, '2025-09-13 20:48:48', '2025-09-13 20:48:48'),
(2, 'Manager Produksi', 'manager@sinko.com', 'manager', NULL, '$2y$12$3POpsNwC.GKmuIxy.dIP0.W4ZY3LjtS9OfpBkMpebgX6teq0Lq6d2', NULL, '2025-09-13 20:48:48', '2025-09-13 20:48:48'),
(3, 'Staff Produksi', 'produksi@sinko.com', 'produksi', NULL, '$2y$12$afyEn2rAIiaQZhgv2uNTv.CRXsQyTy.4X2l1x0KlKIi4b3Ceb0K2W', NULL, '2025-09-13 20:48:48', '2025-09-13 20:48:48'),
(4, 'Erna', 'a@sinko.com', 'produksi', NULL, '$2y$12$afyEn2rAIiaQZhgv2uNTv.CRXsQyTy.4X2l1x0KlKIi4b3Ceb0K2W', NULL, '2025-09-13 20:48:48', '2025-09-13 20:48:48');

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `production_logs`
--
ALTER TABLE `production_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `production_logs_production_order_id_foreign` (`production_order_id`),
  ADD KEY `production_logs_changed_by_foreign` (`changed_by`);

--
-- Indexes for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_orders_order_number_unique` (`order_number`),
  ADD KEY `production_orders_production_plan_id_foreign` (`production_plan_id`),
  ADD KEY `production_orders_product_id_foreign` (`product_id`),
  ADD KEY `production_orders_assigned_to_foreign` (`assigned_to`),
  ADD KEY `production_orders_assigned_by_foreign` (`assigned_by`);

--
-- Indexes for table `production_plans`
--
ALTER TABLE `production_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_plans_plan_number_unique` (`plan_number`),
  ADD KEY `production_plans_product_id_foreign` (`product_id`),
  ADD KEY `production_plans_created_by_foreign` (`created_by`),
  ADD KEY `production_plans_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `production_results`
--
ALTER TABLE `production_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `production_results_production_order_id_foreign` (`production_order_id`),
  ADD KEY `production_results_created_by_foreign` (`created_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`);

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `production_logs`
--
ALTER TABLE `production_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `production_orders`
--
ALTER TABLE `production_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `production_plans`
--
ALTER TABLE `production_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `production_results`
--
ALTER TABLE `production_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `production_logs`
--
ALTER TABLE `production_logs`
  ADD CONSTRAINT `production_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_logs_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD CONSTRAINT `production_orders_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `production_orders_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `production_orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_orders_production_plan_id_foreign` FOREIGN KEY (`production_plan_id`) REFERENCES `production_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_plans`
--
ALTER TABLE `production_plans`
  ADD CONSTRAINT `production_plans_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `production_plans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_plans_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_results`
--
ALTER TABLE `production_results`
  ADD CONSTRAINT `production_results_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_results_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
