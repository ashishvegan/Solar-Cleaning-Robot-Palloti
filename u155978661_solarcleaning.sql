-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 02, 2025 at 03:51 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u155978661_solarcleaning`
--

-- --------------------------------------------------------

--
-- Table structure for table `cleaning_schedules`
--

CREATE TABLE `cleaning_schedules` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cleaning_schedules`
--

INSERT INTO `cleaning_schedules` (`id`, `user_id`, `scheduled_at`, `created_at`) VALUES
(6, 1, '2025-12-02 07:53:00', '2025-12-02 02:23:27'),
(8, 1, '2025-12-02 08:00:00', '2025-12-02 02:30:48'),
(9, 1, '2025-12-02 08:23:00', '2025-12-02 02:52:39'),
(16, 1, '2025-12-02 09:12:00', '2025-12-02 03:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `data`
--

CREATE TABLE `data` (
  `id` int(11) NOT NULL,
  `battery_percent` int(11) DEFAULT NULL,
  `motor_status` varchar(50) DEFAULT NULL,
  `cleaning_status` varchar(100) DEFAULT NULL,
  `battery_voltage` float DEFAULT NULL,
  `recorded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data`
--

INSERT INTO `data` (`id`, `battery_percent`, `motor_status`, `cleaning_status`, `battery_voltage`, `recorded_at`) VALUES
(1, 45, 'ON', 'Running', 12.5, '2025-12-02 00:40:45'),
(2, 42, 'ON', 'Running', 12, '2025-12-02 00:43:19'),
(3, 85, 'ON', 'Running', 3.21, '2025-12-02 02:14:33'),
(4, 85, 'OFF', 'Stop', 22.7, '2025-12-02 02:14:54'),
(5, 85, 'ON', 'Running', 21.52, '2025-12-02 02:15:05'),
(6, 85, 'OFF', 'Stop', 21.26, '2025-12-02 02:15:27'),
(7, 85, 'ON', 'Running', 17.61, '2025-12-02 02:17:38'),
(8, 85, 'OFF', 'Stop', 16.76, '2025-12-02 02:18:00'),
(9, 85, 'ON', 'Running', 17.08, '2025-12-02 02:18:11'),
(10, 85, 'OFF', 'Stop', 15.96, '2025-12-02 02:18:34'),
(11, 85, 'ON', 'Running', 16.44, '2025-12-02 02:18:44'),
(12, 85, 'OFF', 'Stop', 15.48, '2025-12-02 02:19:06'),
(13, 89, 'ON', 'Running', 14.94, '2025-12-02 07:52:31'),
(14, 87, 'OFF', 'Stop', 14.16, '2025-12-02 07:52:53'),
(15, 85, 'ON', 'Running', 14.42, '2025-12-02 07:53:31'),
(16, 84, 'OFF', 'Stop', 13.52, '2025-12-02 07:53:53'),
(17, 82, 'ON', 'Running', 12.35, '2025-12-02 08:00:52'),
(18, 81, 'OFF', 'Stop', 11.63, '2025-12-02 08:01:12'),
(19, 79, 'ON', 'Running', 3.38, '2025-12-02 08:22:41'),
(20, 77, 'OFF', 'Stop', 3.35, '2025-12-02 08:23:01'),
(21, 75, 'ON', 'Running', 3.3, '2025-12-02 08:23:06'),
(22, 73, 'ON', 'Running', 7.92, '2025-12-02 08:33:49'),
(23, 72, 'ON', 'Running', 3.2, '2025-12-02 08:38:07'),
(24, 71, 'OFF', 'Stop', 3.25, '2025-12-02 08:38:27'),
(25, 70, 'ON', 'Running', 3.28, '2025-12-02 08:38:32'),
(26, 69, 'OFF', 'Stop', 3.08, '2025-12-02 08:38:54'),
(27, 68, 'ON', 'Running', 3.16, '2025-12-02 08:38:58'),
(28, 66, 'OFF', 'Stop', 3.17, '2025-12-02 08:39:20'),
(29, 64, 'ON', 'Running', 9.7, '2025-12-02 08:42:38'),
(30, 63, 'OFF', 'Stop', 8.35, '2025-12-02 08:43:00'),
(31, 62, 'ON', 'Running', 9.44, '2025-12-02 08:43:05'),
(32, 60, 'OFF', 'Stop', 7.99, '2025-12-02 08:43:24'),
(33, 58, 'ON', 'Running', 9.28, '2025-12-02 08:43:28'),
(34, 56, 'OFF', 'Stop', 7.93, '2025-12-02 08:43:49'),
(35, 54, 'ON', 'Running', 9.3, '2025-12-02 08:43:54'),
(36, 52, 'ON', 'Running', 3.14, '2025-12-02 08:45:51'),
(37, 50, 'ON', 'Running', 3.08, '2025-12-02 09:11:19'),
(38, 49, 'OFF', 'Stop', 9.88, '2025-12-02 09:11:39'),
(39, 47, 'ON', 'Running', 3.1, '2025-12-02 09:11:44'),
(40, 45, 'OFF', 'Stop', 3.15, '2025-12-02 09:12:06'),
(41, 44, 'ON', 'Running', 3.16, '2025-12-02 09:12:11'),
(42, 43, 'OFF', 'Stop', 3.15, '2025-12-02 09:12:32'),
(43, 42, 'ON', 'Running', 3.13, '2025-12-02 09:12:37'),
(44, 41, 'OFF', 'Stop', 3.16, '2025-12-02 09:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_sha1` char(40) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_sha1`, `created_at`) VALUES
(1, 'Ashish', 'ashishveganwork@gmail.com', '8cb2237d0679ca88db6464eac60da96345513964', '2025-12-01 19:15:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cleaning_schedules`
--
ALTER TABLE `cleaning_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `data`
--
ALTER TABLE `data`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `cleaning_schedules`
--
ALTER TABLE `cleaning_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `data`
--
ALTER TABLE `data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cleaning_schedules`
--
ALTER TABLE `cleaning_schedules`
  ADD CONSTRAINT `cleaning_schedules_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
