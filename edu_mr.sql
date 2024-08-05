-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 05, 2024 at 12:30 PM
-- Server version: 11.2.2-MariaDB
-- PHP Version: 8.1.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `edu_moest`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_monitors`
--

CREATE TABLE `user_monitors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `monitorable_id` bigint(20) UNSIGNED NOT NULL,
  `monitorable_type` varchar(191) NOT NULL,
  `user_id` char(36) NOT NULL,
  `parameters` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_monitors`
--

INSERT INTO `user_monitors` (`id`, `monitorable_id`, `monitorable_type`, `user_id`, `parameters`, `created_at`, `updated_at`) VALUES
(1, 1, 'App\\Models\\LessonNote', 'db0602da-a7d3-4ea1-8ff0-8de23f7a69ab', '{\"joined\":true,\"engagement\":0}', '2023-04-13 20:25:09', '2023-04-13 20:25:09'),
(2, 1, 'App\\Models\\LessonNote', '43a95e37-84dd-4df9-bdd9-d77442909551', '{\"joined\":true,\"engagement\":0}', '2023-05-01 23:53:32', '2023-05-01 23:53:32'),
(3, 3, 'App\\Models\\LessonNote', '58dd834d-9395-4304-8047-86b9118ae40c', '{\"joined\":true,\"engagement\":1}', '2023-05-05 19:24:08', '2023-05-05 19:52:54'),
(4, 3, 'App\\Models\\LessonNote', 'cbaf8ecc-bf98-4e2b-a4ed-75789085c8e9', '{\"joined\":true,\"engagement\":1}', '2023-05-25 13:05:54', '2023-05-25 14:58:50'),
(5, 69, 'App\\Models\\LessonNote', '223e2dc3-fd59-4627-8f23-4886225ca139', '{\"joined\":true,\"engagement\":0}', '2023-08-31 10:58:37', '2023-08-31 10:58:37'),
(6, 288, 'App\\Models\\LessonNote', 'cb02840c-ccb9-49fd-8dd0-96555c97885b', '{\"joined\":true,\"engagement\":0}', '2023-09-04 05:17:09', '2023-09-04 05:17:09');

-- --------------------------------------------------------

--
-- Table structure for table `user_ratings`
--

CREATE TABLE `user_ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` char(36) NOT NULL,
  `rating_id` bigint(20) UNSIGNED NOT NULL,
  `score` varchar(191) NOT NULL,
  `ratingable_id` bigint(20) UNSIGNED NOT NULL,
  `ratingable_type` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_ratings`
--

INSERT INTO `user_ratings` (`id`, `user_id`, `rating_id`, `score`, `ratingable_id`, `ratingable_type`, `created_at`, `updated_at`) VALUES
(1, '233f6363-7ad5-4d4c-802a-b78201028396', 3, '5', 2, 'App\\Models\\LessonNote', '2023-04-13 01:24:40', '2023-04-13 01:24:40'),
(2, '233f6363-7ad5-4d4c-802a-b78201028396', 4, '5', 2, 'App\\Models\\LessonNote', '2023-04-13 01:24:40', '2023-04-13 01:24:40');

-- --------------------------------------------------------

--
-- Table structure for table `user_types`
--

CREATE TABLE `user_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_types`
--

INSERT INTO `user_types` (`id`, `user_type_name`, `created_at`, `updated_at`) VALUES
(1, 'Ministry Staff', '2021-10-19 14:54:43', NULL),
(2, 'School Management', '2021-10-19 14:54:43', NULL),
(3, 'Teachers', '2021-10-19 14:54:43', NULL),
(4, 'Student', '2021-10-19 14:54:43', NULL),
(5, 'Parent', '2021-10-19 14:54:43', NULL),
(6, 'Agent', '2021-10-19 14:54:43', NULL),
(7, 'Prospective Teachers', '2021-10-19 14:54:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `weeks`
--

CREATE TABLE `weeks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `week_name` varchar(191) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `weeks`
--

INSERT INTO `weeks` (`id`, `week_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Week 1', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(2, 'Week 2', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(3, 'Week 3', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(4, 'Week 4', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(5, 'Week 5', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(6, 'Week 6', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(7, 'Week 7', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(8, 'Week 8', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(9, 'Week 9', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(10, 'Week 10', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(11, 'Week 11', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(12, 'Week 12', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(13, 'Week 13', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(14, 'Week 14', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43'),
(15, 'Week 15', 'active', '2021-10-19 14:54:43', '2021-10-19 14:54:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_monitors`
--
ALTER TABLE `user_monitors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_monitors_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_ratings`
--
ALTER TABLE `user_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_ratings_user_id_foreign` (`user_id`),
  ADD KEY `user_ratings_rating_id_foreign` (`rating_id`);

--
-- Indexes for table `user_types`
--
ALTER TABLE `user_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `weeks`
--
ALTER TABLE `weeks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_monitors`
--
ALTER TABLE `user_monitors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_ratings`
--
ALTER TABLE `user_ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_types`
--
ALTER TABLE `user_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `weeks`
--
ALTER TABLE `weeks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
