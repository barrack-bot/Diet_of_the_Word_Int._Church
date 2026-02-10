-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql301.byetcluster.com
-- Generation Time: Aug 05, 2025 at 09:32 AM
-- Server version: 11.4.7-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_39482155_dietchurch`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `donor_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `location`, `created_at`) VALUES
(1, 'Youth Worship Night', 'A powerful night of worship, praise, and prayer led by the youth worship team. Open to all members and visitors.', '2025-08-10', '18:00:00', 'Main Church Auditorium', '2025-08-05 05:01:06'),
(2, 'Sunday School Teachers’ Training', 'Training session for all Sunday school instructors to prepare for the new curriculum and share best teaching practices.', '2025-08-17', '14:00:00', 'Children’s Ministry Hall', '2025-08-05 05:01:06');

-- --------------------------------------------------------

--
-- Table structure for table `ministries`
--

CREATE TABLE `ministries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'view_dashboard', 'Can view the admin dashboard', '2025-08-02 17:37:35'),
(2, 'manage_users', 'Can manage users (create, edit, delete)', '2025-08-02 17:37:35'),
(3, 'manage_roles', 'Can manage roles and permissions', '2025-08-02 17:37:35'),
(4, 'manage_settings', 'Can manage system settings', '2025-08-02 17:37:35'),
(5, 'view_reports', 'Can view system reports', '2025-08-02 17:37:35'),
(6, 'manage_content', 'Can manage all content', '2025-08-02 17:37:35'),
(7, 'manage_own_content', 'Can manage own content only', '2025-08-02 17:37:35'),
(8, 'view_activity_logs', 'Can view activity logs', '2025-08-02 17:37:35');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'super_admin', 'Full access to all features and settings', '2025-08-02 17:37:35'),
(2, 'admin', 'Administrative access with most permissions', '2025-08-02 17:37:35'),
(3, 'editor', 'Can create and edit content', '2025-08-02 17:37:35'),
(4, 'author', 'Can create and edit their own content', '2025-08-02 17:37:35'),
(5, 'subscriber', 'Basic access with limited permissions', '2025-08-02 17:37:35');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES
(1, 1, '2025-08-02 17:37:35'),
(1, 2, '2025-08-02 17:37:35'),
(1, 3, '2025-08-02 17:37:35'),
(1, 4, '2025-08-02 17:37:35'),
(1, 5, '2025-08-02 17:37:35'),
(1, 6, '2025-08-02 17:37:35'),
(1, 7, '2025-08-02 17:37:35'),
(1, 8, '2025-08-02 17:37:35');

-- --------------------------------------------------------

--
-- Table structure for table `sermons`
--

CREATE TABLE `sermons` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `preacher_name` varchar(100) DEFAULT NULL,
  `ministry` varchar(100) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('member','instructor','bishop','admin') NOT NULL DEFAULT 'member',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','pending','inactive') NOT NULL DEFAULT 'pending',
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `full_name`, `email`, `password`, `role`, `created_at`, `profile_image`, `status`, `last_login`, `last_ip`, `updated_at`) VALUES
(5, 'brandon', 'brandon', 'brandon', 'brandon', 'brandon@gmail.com', '$2y$10$StI8GnwTrn2BohI1RzEpv.GfeiPdtd/icvgrpS6Ii9tDXm/wrTsf.', 'instructor', '2025-07-27 17:55:45', NULL, 'active', NULL, NULL, '2025-08-05 13:12:50'),
(6, 'junior', 'Junior', 'Junior', 'Junior', 'junior@gmail.com', '$2y$10$Y/ljulmca8S/Vded0kATneNYAiqss/Gpiv8ah0HgeLj/uAs8JWII6', 'member', '2025-07-27 18:10:32', NULL, 'active', NULL, NULL, '2025-08-05 13:07:01'),
(8, 'brandon8', 'brandon', '', 'brandon', 'super@admin.com', '$2y$10$7mPU9TcOpxYwNsIW9l.DI.466Qtn.E.i4IUq8kZxibXrQFAS1Vm1C', 'member', '2025-07-27 18:43:27', NULL, 'active', NULL, NULL, '2025-08-05 13:07:01'),
(9, 'eng.barrack9', 'Eng.', 'Barrack', 'Eng. Barrack', 'barrackbarry2023@gmail.com', '$2y$10$2i8lh/KcgQvmi61J7Xs5vuT7Xz7o7SS5PNEx0vyRWLHlQKvaPwM0S', 'admin', '2025-07-27 19:09:50', NULL, 'active', NULL, NULL, '2025-08-05 13:07:55'),
(10, 'teddyoluoch10', 'Teddy', 'Oluoch', 'Teddy Oluoch', 'oluochteddyochieng@gmail.com', '$2y$10$uzTiqzAfuUDeRZCR34lIoe47Q/JFJIJRodU0y2awxhUN2Mn7yEe4O', 'bishop', '2025-07-28 16:48:27', NULL, 'active', NULL, NULL, '2025-08-05 13:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `users_backup`
--

CREATE TABLE `users_backup` (
  `id` int(11) NOT NULL DEFAULT 0,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','bishop','instructor','sub_admin','student') DEFAULT 'student',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_backup`
--

INSERT INTO `users_backup` (`id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(3, '', 'barrack@gmail.com', '$2y$10$KYenqbbMUmcjwapJ/KlGr.eMaLcckedTOH0ooEld0GQb1Tgwcgh4a', '', '2025-07-27 17:29:43'),
(4, 'barrrkc', 'erick@gmail.com', '$2y$10$kfIGZ23OtJxiQSf0rd5Rney0YRLHm82mOPeMNp6DPfzo7KXjs4JX2', '', '2025-07-27 17:52:11'),
(5, 'brandon', 'brandon@gmail.com', '$2y$10$StI8GnwTrn2BohI1RzEpv.GfeiPdtd/icvgrpS6Ii9tDXm/wrTsf.', '', '2025-07-27 17:55:45'),
(6, 'Junior', 'junior@gmail.com', '$2y$10$Y/ljulmca8S/Vded0kATneNYAiqss/Gpiv8ah0HgeLj/uAs8JWII6', '', '2025-07-27 18:10:32'),
(7, 'barrrkc', 'me@gmail.com', '$2y$10$3VxWyTdc8H2qrnoBzgLazeqLNdbqEDGlCMzkm.aiyqr7yOet1mX9W', '', '2025-07-27 18:43:07'),
(8, 'brandon', 'super@admin.com', '$2y$10$7mPU9TcOpxYwNsIW9l.DI.466Qtn.E.i4IUq8kZxibXrQFAS1Vm1C', '', '2025-07-27 18:43:27'),
(9, 'Eng. Barrack', 'barrackbarry2023@gmail.com', '$2y$10$2i8lh/KcgQvmi61J7Xs5vuT7Xz7o7SS5PNEx0vyRWLHlQKvaPwM0S', 'super_admin', '2025-07-27 19:09:50'),
(10, 'Teddy Oluoch', 'oluochteddyochieng@gmail.com', '$2y$10$uzTiqzAfuUDeRZCR34lIoe47Q/JFJIJRodU0y2awxhUN2Mn7yEe4O', '', '2025-07-28 16:48:27'),
(11, 'Kevo', 'kevo@gmail.com', '$2y$10$KqBD6wYFDcOGLuV3wjarIO2uo1a0hUSwAY9QMjNOjJAEJKHKjHY0u', '', '2025-07-31 13:16:45');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` char(40) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_user` (`user_id`),
  ADD KEY `idx_activity_logs_created` (`created_at`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_donation_method` (`method`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_date` (`event_date`);

--
-- Indexes for table `ministries`
--
ALTER TABLE `ministries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `sermons`
--
ALTER TABLE `sermons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_user_role` (`role`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_sessions_user` (`user_id`),
  ADD KEY `idx_user_sessions_last_activity` (`last_activity`),
  ADD KEY `idx_user_sessions_expires` (`expires_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ministries`
--
ALTER TABLE `ministries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sermons`
--
ALTER TABLE `sermons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
