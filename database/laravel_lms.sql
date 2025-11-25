-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 01:58 PM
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
-- Database: `laravel_lms`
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
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `numeric_value` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `numeric_value`, `created_at`, `updated_at`) VALUES
(1, 'Class 1', '1', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(2, 'Class 2', '2', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(3, 'Class 3', '3', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(4, 'Class 4', '4', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(5, 'Class 5', '5', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(6, 'Class 6', '6', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(7, 'Class 7', '7', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(8, 'Class 8', '8', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(9, 'Class 9', '9', '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(10, 'Class 10', '10', '2025-11-25 00:37:00', '2025-11-25 00:37:00');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(4, '2025_11_25_045211_create_class_models_table', 1),
(5, '2025_11_25_045350_create_sections_table', 1),
(6, '2025_11_25_045600_create_students_table', 1),
(7, '2025_11_25_045826_create_personal_access_tokens_table', 2),
(8, '2025_11_25_050618_create_permission_tables', 3),
(9, '2025_11_25_053130_create_departments_table', 4),
(10, '2025_11_25_053134_create_designations_table', 4),
(12, '2025_11_25_053138_create_staff_table', 5),
(13, '2025_11_25_062532_add_extended_fields_to_students_table', 6);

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
(2, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(4, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 8),
(4, 'App\\Models\\User', 9),
(4, 'App\\Models\\User', 10),
(4, 'App\\Models\\User', 11),
(4, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 13),
(4, 'App\\Models\\User', 14),
(4, 'App\\Models\\User', 15),
(4, 'App\\Models\\User', 16);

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
(1, 'super-admin', 'api', '2025-11-24 23:51:11', '2025-11-24 23:51:11'),
(2, 'admin', 'api', '2025-11-24 23:51:11', '2025-11-24 23:51:11'),
(3, 'staff', 'api', '2025-11-24 23:51:11', '2025-11-24 23:51:11'),
(4, 'student', 'api', '2025-11-24 23:51:11', '2025-11-24 23:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `name`, `class_id`, `created_at`, `updated_at`) VALUES
(1, 'A', 1, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(2, 'B', 1, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(3, 'C', 1, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(4, 'D', 1, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(5, 'A', 2, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(6, 'B', 2, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(7, 'C', 2, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(8, 'D', 2, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(9, 'A', 3, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(10, 'B', 3, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(11, 'C', 3, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(12, 'D', 3, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(13, 'A', 4, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(14, 'B', 4, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(15, 'C', 4, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(16, 'D', 4, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(17, 'A', 5, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(18, 'B', 5, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(19, 'C', 5, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(20, 'D', 5, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(21, 'A', 6, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(22, 'B', 6, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(23, 'C', 6, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(24, 'D', 6, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(25, 'A', 7, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(26, 'B', 7, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(27, 'C', 7, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(28, 'D', 7, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(29, 'A', 8, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(30, 'B', 8, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(31, 'C', 8, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(32, 'D', 8, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(33, 'A', 9, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(34, 'B', 9, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(35, 'C', 9, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(36, 'D', 9, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(37, 'A', 10, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(38, 'B', 10, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(39, 'C', 10, '2025-11-25 00:37:00', '2025-11-25 00:37:00'),
(40, 'D', 10, '2025-11-25 00:37:00', '2025-11-25 00:37:00');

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
('4lpXQ08GhRFZ2GyN3iOdMvaxrLHu6bP2fGZovOb9', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSFlhMWcwa0g5MHF0UkEyQkNabWVzajdweFBCYlRycnBOZ2oxQ09TRSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vbG9jYWxob3N0OjgwMDEiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1764075333),
('KL5y23RzODudZrH0AFVspQe8S3SncJlOCUADY10h', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicW50NzVXUEhSaE5kTjl3TEpxdWhnbWxFUlNHazdDaFZUM2toTmRBYiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvc3R1ZGVudHMiO3M6NToicm91dGUiO3M6MTQ6InN0dWRlbnRzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1764073734);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `designation_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_joining` date NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `mother_name` varchar(255) NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `session` varchar(255) DEFAULT NULL,
  `admission_no` varchar(255) NOT NULL,
  `roll_no` varchar(255) DEFAULT NULL,
  `enrollment_no` varchar(255) DEFAULT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `father_name`, `mother_name`, `gender`, `contact_no`, `photo`, `date_of_birth`, `session`, `admission_no`, `roll_no`, `enrollment_no`, `class_id`, `section_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '', '', 'male', '', NULL, NULL, NULL, 'STU001', NULL, NULL, 6, 14, 'active', '2025-11-25 00:41:50', '2025-11-25 00:41:50'),
(2, 3, '', '', 'male', '', NULL, NULL, NULL, 'STU002', NULL, NULL, 9, 26, 'active', '2025-11-25 00:41:50', '2025-11-25 00:41:50'),
(3, 4, '', '', 'male', '', NULL, NULL, NULL, 'STU003', NULL, NULL, 4, 34, 'active', '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(4, 5, '', '', 'male', '', NULL, NULL, NULL, 'STU004', NULL, NULL, 4, 7, 'active', '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(5, 6, '', '', 'male', '', NULL, NULL, NULL, 'STU005', NULL, NULL, 2, 36, 'active', '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(6, 7, '', '', 'male', '', NULL, NULL, NULL, 'STU006', NULL, NULL, 9, 32, 'active', '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(7, 8, '', '', 'male', '', NULL, NULL, NULL, 'STU007', NULL, NULL, 4, 33, 'active', '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(8, 9, '', '', 'male', '', NULL, NULL, NULL, 'STU008', NULL, NULL, 4, 3, 'active', '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(9, 10, '', '', 'male', '', NULL, NULL, NULL, 'STU009', NULL, NULL, 4, 23, 'active', '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(10, 11, '', '', 'male', '', NULL, NULL, NULL, 'STU010', NULL, NULL, 10, 35, 'active', '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(11, 12, '', '', 'male', '', NULL, NULL, NULL, 'STU011', NULL, NULL, 7, 27, 'active', '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(12, 13, '', '', 'male', '', NULL, NULL, NULL, 'STU012', NULL, NULL, 5, 16, 'active', '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(13, 14, '', '', 'male', '', NULL, NULL, NULL, 'STU013', NULL, NULL, 1, 29, 'active', '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(14, 15, '', '', 'male', '', NULL, NULL, NULL, 'STU014', NULL, NULL, 9, 39, 'active', '2025-11-25 00:41:54', '2025-11-25 00:41:54'),
(15, 16, '', '', 'male', '', NULL, NULL, NULL, 'STU015', NULL, NULL, 5, 6, 'active', '2025-11-25 00:41:54', '2025-11-25 00:41:54');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@school.com', NULL, '$2y$12$iGX.tSdkH3q4qpnBxcPuSe0HWsUmUVjf.W/vXM5ZB6b7HSHH9tJcG', NULL, '2025-11-25 00:09:13', '2025-11-25 00:09:13'),
(2, 'Alice Johnson', 'alice.johnson@school.com', NULL, '$2y$12$f5ZtoJMBSEN01GwM4dMKJOOHzQjxyeKLOrRyhub7SeGdQ7Jh8pJMS', NULL, '2025-11-25 00:41:50', '2025-11-25 00:41:50'),
(3, 'Bob Smith', 'bob.smith@school.com', NULL, '$2y$12$LFpik3zAr9.XgK1rZREOBuXg/NjHie4bLP9PZgo1Rs9qQjnDT0.Gi', NULL, '2025-11-25 00:41:50', '2025-11-25 00:41:50'),
(4, 'Charlie Brown', 'charlie.brown@school.com', NULL, '$2y$12$XXELnZ6njpnV1Wsvfzrve.T1y.LgQa9INFsgb9NeYJpUzBsYCk2my', NULL, '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(5, 'Diana Prince', 'diana.prince@school.com', NULL, '$2y$12$n2JvJl2Qh57E0frcR/ZvxuIxpRnHCAjkUpl2ybpKnZzTCRgdfzOka', NULL, '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(6, 'Ethan Hunt', 'ethan.hunt@school.com', NULL, '$2y$12$ksi6dHWyS9SPir7/PG0xLeatoK4MQaGYkjkIDo6uliz3ZzxP03bva', NULL, '2025-11-25 00:41:51', '2025-11-25 00:41:51'),
(7, 'Fiona Gallagher', 'fiona.gallagher@school.com', NULL, '$2y$12$4AzA3GydhRL84HlAKsP0werLcCvnXLpypIoNmr4UWvTkr0ppHSvAy', NULL, '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(8, 'George Wilson', 'george.wilson@school.com', NULL, '$2y$12$FTLu4jPKxewg2tjXn5C8DuvOeSJW/9UGPhnTUST9bOUCBVMvflckG', NULL, '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(9, 'Hannah Montana', 'hannah.montana@school.com', NULL, '$2y$12$ZYmi8ko5CpOfoFweyE/RWutfbDpvJhD.I6p2oZHDN6k3PdkdHH1jW', NULL, '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(10, 'Ian Malcolm', 'ian.malcolm@school.com', NULL, '$2y$12$tXz3ykMvR7YWvmEoVLmPRuUuE7.RoOBUm25cfzd52m8Wov82J.Fzq', NULL, '2025-11-25 00:41:52', '2025-11-25 00:41:52'),
(11, 'Jessica Jones', 'jessica.jones@school.com', NULL, '$2y$12$v4uUskNqfAjwyRaZRkNvle16aw4LG0SchtlP1oqeFxPasP.mcgy6K', NULL, '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(12, 'Kevin Hart', 'kevin.hart@school.com', NULL, '$2y$12$xmiM5g7J/yFq.gj0CeCZcu6OMKW6huaogJY0G0noSn4urdw0I8Q7q', NULL, '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(13, 'Laura Palmer', 'laura.palmer@school.com', NULL, '$2y$12$g.r0COktTXlkNDiGNDby..IC3pPq5Oi0ha3GMMdTgaimUB0dNVkJu', NULL, '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(14, 'Michael Scott', 'michael.scott@school.com', NULL, '$2y$12$2tWaJQCV7cL3mUl0r90qaeQSsqNHaioimewnENfVrsgGpuze/B1dO', NULL, '2025-11-25 00:41:53', '2025-11-25 00:41:53'),
(15, 'Nina Williams', 'nina.williams@school.com', NULL, '$2y$12$Ss9YaAn5Mz5K88ekJ02Rv.4WGyHPlZzEitN6SRyxEQt8xiE4C5akm', NULL, '2025-11-25 00:41:54', '2025-11-25 00:41:54'),
(16, 'Oliver Queen', 'oliver.queen@school.com', NULL, '$2y$12$x0mnhqi0IzT2ebAFs.EJo.H/TNZ8NG5eb6wOoOKD.rgfTWuKpxRSW', NULL, '2025-11-25 00:41:54', '2025-11-25 00:41:54');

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
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `classes_name_unique` (`name`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `designations_name_unique` (`name`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sections_class_id_foreign` (`class_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `staff_employee_id_unique` (`employee_id`),
  ADD KEY `staff_department_id_foreign` (`department_id`),
  ADD KEY `staff_designation_id_foreign` (`designation_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `students_admission_no_unique` (`admission_no`),
  ADD UNIQUE KEY `students_roll_no_unique` (`roll_no`),
  ADD UNIQUE KEY `students_enrollment_no_unique` (`enrollment_no`),
  ADD KEY `students_class_id_foreign` (`class_id`),
  ADD KEY `students_section_id_foreign` (`section_id`);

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
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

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

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_designation_id_foreign` FOREIGN KEY (`designation_id`) REFERENCES `designations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
