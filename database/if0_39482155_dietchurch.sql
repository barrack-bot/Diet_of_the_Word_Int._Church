-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql301.byetcluster.com
-- Generation Time: Aug 02, 2025 at 01:35 PM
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
  `role` enum('super_admin','admin','editor','author','subscriber') DEFAULT 'subscriber',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `full_name`, `email`, `password`, `role`, `created_at`, `profile_image`, `status`, `last_login`, `last_ip`, `updated_at`) VALUES
(3, '', '', '', '', 'barrack@gmail.com', '$2y$10$KYenqbbMUmcjwapJ/KlGr.eMaLcckedTOH0ooEld0GQb1Tgwcgh4a', '', '2025-07-27 17:29:43', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(4, 'barrrkc', 'barrrkc', 'barrrkc', 'barrrkc', 'erick@gmail.com', '$2y$10$kfIGZ23OtJxiQSf0rd5Rney0YRLHm82mOPeMNp6DPfzo7KXjs4JX2', '', '2025-07-27 17:52:11', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(5, 'brandon', 'brandon', 'brandon', 'brandon', 'brandon@gmail.com', '$2y$10$StI8GnwTrn2BohI1RzEpv.GfeiPdtd/icvgrpS6Ii9tDXm/wrTsf.', '', '2025-07-27 17:55:45', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(6, 'junior', 'Junior', 'Junior', 'Junior', 'junior@gmail.com', '$2y$10$Y/ljulmca8S/Vded0kATneNYAiqss/Gpiv8ah0HgeLj/uAs8JWII6', '', '2025-07-27 18:10:32', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(7, NULL, NULL, NULL, 'barrrkc', 'me@gmail.com', '$2y$10$3VxWyTdc8H2qrnoBzgLazeqLNdbqEDGlCMzkm.aiyqr7yOet1mX9W', '', '2025-07-27 18:43:07', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(8, NULL, NULL, NULL, 'brandon', 'super@admin.com', '$2y$10$7mPU9TcOpxYwNsIW9l.DI.466Qtn.E.i4IUq8kZxibXrQFAS1Vm1C', '', '2025-07-27 18:43:27', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(9, NULL, NULL, NULL, 'Eng. Barrack', 'barrackbarry2023@gmail.com', '$2y$10$2i8lh/KcgQvmi61J7Xs5vuT7Xz7o7SS5PNEx0vyRWLHlQKvaPwM0S', 'super_admin', '2025-07-27 19:09:50', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(10, NULL, NULL, NULL, 'Teddy Oluoch', 'oluochteddyochieng@gmail.com', '$2y$10$uzTiqzAfuUDeRZCR34lIoe47Q/JFJIJRodU0y2awxhUN2Mn7yEe4O', '', '2025-07-28 16:48:27', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51'),
(11, NULL, NULL, NULL, 'Kevo', 'kevo@gmail.com', '$2y$10$KqBD6wYFDcOGLuV3wjarIO2uo1a0hUSwAY9QMjNOjJAEJKHKjHY0u', '', '2025-07-31 13:16:45', NULL, 'active', NULL, NULL, '2025-08-02 17:33:51');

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

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ministries`
--
ALTER TABLE `ministries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sermons`
--
ALTER TABLE `sermons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
