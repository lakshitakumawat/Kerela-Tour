-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2026 at 03:27 PM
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
-- Database: `kerala_tours`
--

-- --------------------------------------------------------

--
-- Table structure for table `analytics_clicks`
--

CREATE TABLE `analytics_clicks` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` varchar(32) NOT NULL,
  `page_url` varchar(500) NOT NULL,
  `x_percent` decimal(5,2) DEFAULT NULL,
  `y_percent` decimal(5,2) DEFAULT NULL,
  `element_tag` varchar(50) DEFAULT NULL,
  `element_text` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `analytics_page_views`
--

CREATE TABLE `analytics_page_views` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` varchar(32) NOT NULL,
  `visitor_id` varchar(32) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `page_url` varchar(500) NOT NULL,
  `page_title` varchar(300) DEFAULT NULL,
  `time_on_page` int(10) UNSIGNED DEFAULT NULL,
  `is_entry` tinyint(1) NOT NULL DEFAULT 0,
  `is_exit` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analytics_page_views`
--

INSERT INTO `analytics_page_views` (`id`, `session_id`, `visitor_id`, `user_id`, `page_url`, `page_title`, `time_on_page`, `is_entry`, `is_exit`, `created_at`) VALUES
(1, 'e4a830bceb98aa72356fffafc19c4ed6', 'eb2f721676d4058910c36dc00d8aa484', 2, '/kerala/public/index.php/admin/login', NULL, 62, 1, 0, '2026-04-19 08:48:44'),
(2, '9b3fab352573577ca49d6006c94f4fa2', 'eb2f721676d4058910c36dc00d8aa484', NULL, '/kerala/public/index.php/', NULL, 2, 1, 0, '2026-04-19 08:50:52'),
(3, '5e8f01c87381797633d77587926ad1cc', 'eb2f721676d4058910c36dc00d8aa484', NULL, '/kerala/public/index.php/admin/login', NULL, 5, 1, 0, '2026-04-19 12:22:21'),
(4, '032b0ddde5277e6991b1d1b6574e17ae', '8ee93a5cf209015a7a528953ad65c086', NULL, '/kerala/public/index.php/', NULL, 34, 1, 0, '2026-04-19 13:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `analytics_sessions`
--

CREATE TABLE `analytics_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` varchar(32) NOT NULL,
  `visitor_id` varchar(32) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `duration` int(10) UNSIGNED DEFAULT NULL,
  `is_bounce` tinyint(1) NOT NULL DEFAULT 1,
  `entry_page` varchar(500) DEFAULT NULL,
  `exit_page` varchar(500) DEFAULT NULL,
  `page_count` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `traffic_source` enum('direct','organic','referral','social','email','paid') NOT NULL DEFAULT 'direct',
  `referrer_url` varchar(500) DEFAULT NULL,
  `utm_source` varchar(100) DEFAULT NULL,
  `utm_medium` varchar(100) DEFAULT NULL,
  `utm_campaign` varchar(100) DEFAULT NULL,
  `utm_term` varchar(100) DEFAULT NULL,
  `utm_content` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analytics_sessions`
--

INSERT INTO `analytics_sessions` (`id`, `session_id`, `visitor_id`, `user_id`, `start_time`, `end_time`, `duration`, `is_bounce`, `entry_page`, `exit_page`, `page_count`, `traffic_source`, `referrer_url`, `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `created_at`) VALUES
(1, 'e4a830bceb98aa72356fffafc19c4ed6', 'eb2f721676d4058910c36dc00d8aa484', 2, '2026-04-19 08:48:44', NULL, NULL, 1, '/kerala/public/index.php/admin/login', '/kerala/public/index.php/admin/login', 1, 'direct', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 08:48:44'),
(2, '9b3fab352573577ca49d6006c94f4fa2', 'eb2f721676d4058910c36dc00d8aa484', NULL, '2026-04-19 08:50:52', NULL, NULL, 1, '/kerala/public/index.php/', '/kerala/public/index.php/', 1, 'referral', 'http://localhost/kerala/public/', NULL, NULL, NULL, NULL, NULL, '2026-04-19 08:50:52'),
(3, '5e8f01c87381797633d77587926ad1cc', 'eb2f721676d4058910c36dc00d8aa484', NULL, '2026-04-19 12:22:21', NULL, NULL, 1, '/kerala/public/index.php/admin/login', '/kerala/public/index.php/admin/login', 1, 'direct', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 12:22:21'),
(4, '032b0ddde5277e6991b1d1b6574e17ae', '8ee93a5cf209015a7a528953ad65c086', NULL, '2026-04-19 13:00:30', NULL, NULL, 1, '/kerala/public/index.php/', '/kerala/public/index.php/', 1, 'referral', 'http://localhost/kerala/public/', NULL, NULL, NULL, NULL, NULL, '2026-04-19 13:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `analytics_visitors`
--

CREATE TABLE `analytics_visitors` (
  `id` int(10) UNSIGNED NOT NULL,
  `visitor_id` varchar(32) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `device_type` enum('desktop','mobile','tablet') NOT NULL DEFAULT 'desktop',
  `browser` varchar(50) DEFAULT NULL,
  `os` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `language` varchar(20) DEFAULT NULL,
  `first_visit` datetime NOT NULL,
  `last_visit` datetime NOT NULL,
  `total_visits` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analytics_visitors`
--

INSERT INTO `analytics_visitors` (`id`, `visitor_id`, `ip_address`, `country`, `region`, `city`, `device_type`, `browser`, `os`, `user_agent`, `language`, `first_visit`, `last_visit`, `total_visits`) VALUES
(1, 'eb2f721676d4058910c36dc00d8aa484', '::1', NULL, NULL, NULL, 'desktop', 'Chrome', 'Windows 10/11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'en-US', '2026-04-19 08:48:44', '2026-04-19 13:00:08', 133),
(2, '8ee93a5cf209015a7a528953ad65c086', '::1', NULL, NULL, NULL, 'desktop', 'Chrome', 'Windows 10/11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'en-US', '2026-04-19 13:00:30', '2026-04-19 13:25:40', 35);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `package_id` int(11) UNSIGNED NOT NULL,
  `booking_date` date NOT NULL,
  `persons` int(11) DEFAULT 1,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `special_req` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL DEFAULT 'cash',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `package_id`, `booking_date`, `persons`, `total_amount`, `special_req`, `status`, `payment_method`, `created_at`, `updated_at`) VALUES
(1, 2, 2, '2026-04-23', 1, 0.00, NULL, 'cancelled', 'cash', '2026-04-19 08:58:53', '2026-04-19 12:44:43'),
(2, 2, 2, '2026-04-21', 1, 0.00, NULL, 'cancelled', 'cash', '2026-04-19 13:11:55', '2026-04-19 13:19:41'),
(3, 2, 11, '2026-04-30', 12, 90000.00, '', 'cancelled', 'cash', '2026-04-19 13:20:47', '2026-04-19 13:25:35');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-04-19-075051', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1776585074, 1),
(2, '2026-04-19-075059', 'App\\Database\\Migrations\\CreatePackagesTable', 'default', 'App', 1776585074, 1),
(3, '2026-04-19-075106', 'App\\Database\\Migrations\\CreateBookingsTable', 'default', 'App', 1776585074, 1),
(4, '2026-04-19-120000', 'App\\Database\\Migrations\\CreateAnalyticsTables', 'default', 'App', 1776588460, 2),
(5, '2026-04-19-180000', 'App\\Database\\Migrations\\AddPersonsToBookings', 'default', 'App', 1776604399, 3);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) UNSIGNED NOT NULL,
  `location` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `location`, `title`, `description`, `price`, `duration`, `images`, `created_at`, `updated_at`) VALUES
(1, 'Munnar', 'Munnar Tea Plantation Tour', 'Explore the lush tea plantations, misty hills, and serene landscapes of Munnar. Visit Eravikulam National Park and enjoy a peaceful retreat.', 5000.00, '3 Days / 2 Nights', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(2, 'Munnar', 'Munnar Wildlife and Adventure', 'A thrilling adventure through Munnar\'s wildlife sanctuaries, trekking, and boating in the backwaters.', 7000.00, '4 Days / 3 Nights', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(3, 'Munnar', 'Munnar Cultural Experience', 'Immerse in the local culture, visit spice plantations, and enjoy traditional Kerala cuisine.', 4500.00, '2 Days / 1 Night', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(4, 'Alleppey', 'Alleppey Backwater Cruise', 'Sail through the serene backwaters of Alleppey on a traditional houseboat, enjoying the scenic beauty and local delicacies.', 6000.00, '2 Days / 1 Night', '[\"https:\\/\\/images.unsplash.com\\/photo-1593693397690-362cb966e48e\",\"https:\\/\\/images.unsplash.com\\/photo-1558618666-fcd25c85cd64\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(5, 'Alleppey', 'Alleppey Beach and Village Tour', 'Relax on the beautiful beaches, visit local villages, and experience the coastal life of Alleppey.', 3500.00, '1 Day', '[\"https:\\/\\/images.unsplash.com\\/photo-1593693397690-362cb966e48e\",\"https:\\/\\/images.unsplash.com\\/photo-1558618666-fcd25c85cd64\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(6, 'Wayanad', 'Wayanad Wildlife Safari', 'Explore the wildlife in Muthanga Wildlife Sanctuary, trek through forests, and visit ancient caves.', 5500.00, '3 Days / 2 Nights', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(7, 'Wayanad', 'Wayanad Hill Station Retreat', 'A relaxing stay in the hills, visiting waterfalls, coffee plantations, and enjoying the cool climate.', 4800.00, '2 Days / 1 Night', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(8, 'Kochi', 'Kochi Historical Tour', 'Discover the rich history of Kochi, visiting Fort Kochi, Chinese Fishing Nets, and colonial architecture.', 4000.00, '2 Days / 1 Night', '[\"https:\\/\\/images.unsplash.com\\/photo-1593693397690-362cb966e48e\",\"https:\\/\\/images.unsplash.com\\/photo-1558618666-fcd25c85cd64\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(9, 'Kochi', 'Kochi Cultural and Culinary Experience', 'Experience the vibrant culture, visit spice markets, and enjoy authentic Kerala cuisine.', 4500.00, '1 Day', '[\"https:\\/\\/images.unsplash.com\\/photo-1593693397690-362cb966e48e\",\"https:\\/\\/images.unsplash.com\\/photo-1558618666-fcd25c85cd64\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(10, 'Kovalam', 'Kovalam Beach Relaxation', 'Relax on the pristine beaches of Kovalam, enjoy water sports, and unwind in luxury resorts.', 6500.00, '3 Days / 2 Nights', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36'),
(11, 'Kovalam', 'Kovalam Adventure Package', 'Thrilling adventures including surfing, scuba diving, and exploring nearby attractions.', 7500.00, '4 Days / 3 Nights', '[\"https:\\/\\/images.unsplash.com\\/photo-1506905925346-21bda4d32df4\",\"https:\\/\\/images.unsplash.com\\/photo-1551632811-561732d1e306\"]', '2026-04-19 07:51:36', '2026-04-19 07:51:36');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `address`, `profile_image`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@kerala.com', '$2y$10$nFxBUXWYV2/Sx52lajwlFe/.raDyVtPUOrKA4JBkwGpdfqkhIVwaG', '1234567890', 'Kerala', NULL, 'admin', '2026-04-19 07:51:46', '2026-04-19 07:51:46'),
(2, 'Guddu Kumar Ji', 'guddu2747@gmail.com', '$2y$10$vW/ubzBKhs7MzQKT9pI5OOga5Rloq6ISHiLP8gxssRoNkPlqTUb2G', '9799699692', 'Paota', 'uploads/profiles/1776602999_2ab45f52feb5f0f639ef.jpg', 'admin', '2026-04-19 08:46:00', '2026-04-19 12:49:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `analytics_clicks`
--
ALTER TABLE `analytics_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `page_url` (`page_url`);

--
-- Indexes for table `analytics_page_views`
--
ALTER TABLE `analytics_page_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `visitor_id` (`visitor_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `analytics_sessions`
--
ALTER TABLE `analytics_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `visitor_id` (`visitor_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `analytics_visitors`
--
ALTER TABLE `analytics_visitors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visitor_id` (`visitor_id`),
  ADD KEY `last_visit` (`last_visit`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_package_id_foreign` (`package_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `analytics_clicks`
--
ALTER TABLE `analytics_clicks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `analytics_page_views`
--
ALTER TABLE `analytics_page_views`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `analytics_sessions`
--
ALTER TABLE `analytics_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `analytics_visitors`
--
ALTER TABLE `analytics_visitors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
