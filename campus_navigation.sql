-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2026 at 10:55 AM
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
-- Database: `campus_navigation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','super_admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$O7OAuX60owrAxFVGS72bWu.ZXoTukOYS/dRw2gAw33fhWghm6YJly', 'admin', '2026-04-11 17:31:13');

-- --------------------------------------------------------

--
-- Table structure for table `buildings`
--

CREATE TABLE `buildings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `building_type` enum('academic','administrative','library','laboratory','cafeteria','other') DEFAULT 'academic',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buildings`
--

INSERT INTO `buildings` (`id`, `name`, `description`, `latitude`, `longitude`, `building_type`, `created_at`, `updated_at`) VALUES
(1, 'Main Administration Block', 'Main administrative offices and reception', -3.41304065, 36.71113193, 'administrative', '2026-04-11 17:31:13', '2026-04-11 18:35:30'),
(2, 'Library Building', 'Central library with study spaces', -3.41347707, 36.71198756, 'library', '2026-04-11 17:31:13', '2026-04-11 18:33:46'),
(3, 'Lecture Theatre', 'Lecture Theatre 1 & 2', -3.41434457, 36.71121240, 'academic', '2026-04-11 17:31:13', '2026-04-11 18:22:08'),
(5, 'Computer Laboratory', 'IT and computer science labs', -3.41464980, 36.71232820, 'laboratory', '2026-04-11 17:31:13', '2026-04-11 18:19:32'),
(8, 'Cafeteria', 'Student cafeteria and dining hall', -3.41342352, 36.70995712, 'cafeteria', '2026-04-11 17:31:13', '2026-04-11 18:17:14'),
(11, 'Main Gate', 'Iaa Entrance', -3.41307813, 36.70676529, 'other', '2026-04-11 18:37:00', '2026-04-11 18:37:00'),
(12, 'Extension building', 'Class Room Building', -3.41525222, 36.71038628, 'academic', '2026-04-11 18:43:57', '2026-04-11 18:43:57'),
(13, 'Postgraduate building', 'Classroom building', -3.41378230, 36.70913100, 'academic', '2026-04-11 18:46:33', '2026-04-11 18:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `chat_logs`
--

CREATE TABLE `chat_logs` (
  `id` int(11) NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `role` enum('user','bot') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_logs`
--

INSERT INTO `chat_logs` (`id`, `session_id`, `role`, `message`, `created_at`) VALUES
(1, '', 'user', 'hello', '2026-07-06 05:11:57'),
(2, '', 'bot', '🎓 Good morning! I\'m your IAA Campus AI. Ask me about buildings, classrooms, cafeteria, library, or anything about campus life!', '2026-07-06 05:11:57'),
(3, '', 'user', 'hello', '2026-07-06 05:18:32'),
(4, '', 'bot', '👋 Good morning! I\'m **IAA Campus Assistant**, your smart guide to the Institute of Accountancy Arusha. How can I help you today?', '2026-07-06 05:18:32'),
(5, 'iaa-chat-1783315481290-0bpvgnx', 'user', 'what buildings are on campus', '2026-07-06 05:25:09'),
(6, 'iaa-chat-1783315481290-0bpvgnx', 'bot', '🏫 **IAA Campus Facilities:**\n\n🍽️ **Cafeteria:**\n  • Cafeteria\n\n🔬 **Laboratory:**\n  • Computer Laboratory\n\n🎓 **Academic:**\n  • Extension building\n  • Lecture Theatre\n  • Postgraduate building\n\n📚 **Library:**\n  • Library Building\n\n🏢 **Administrative:**\n  • Main Administration Block\n\n🏛️ **Other:**\n  • Main Gate\n\nAsk me about any specific facility for more details!', '2026-07-06 05:25:09');

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` int(11) NOT NULL,
  `building_id` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `floor` int(11) DEFAULT 1,
  `capacity` int(11) DEFAULT 0,
  `room_type` enum('lecture_hall','classroom','lab','seminar_room','office','other') DEFAULT 'classroom',
  `department` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `building_id`, `room_number`, `floor`, `capacity`, `room_type`, `department`, `created_at`, `updated_at`) VALUES
(1, 3, 'LHA-101', 1, 200, 'lecture_hall', 'General', '2026-04-11 17:31:13', '2026-04-11 17:31:13'),
(2, 3, 'LHA-102', 1, 50, 'classroom', 'Mathematics', '2026-04-11 17:31:13', '2026-04-11 17:31:13'),
(5, 5, 'CL-301', 3, 30, 'lab', 'IT', '2026-04-11 17:31:13', '2026-04-11 17:31:13'),
(6, 5, 'CL-302', 3, 30, 'lab', 'Computer Science', '2026-04-11 17:31:13', '2026-04-11 17:31:13'),
(13, 13, 'PGB1', 1, 100, 'classroom', '', '2026-07-06 04:49:45', '2026-07-06 04:49:58');

-- --------------------------------------------------------

--
-- Table structure for table `navigation_logs`
--

CREATE TABLE `navigation_logs` (
  `id` int(11) NOT NULL,
  `start_lat` decimal(10,8) DEFAULT NULL,
  `start_lng` decimal(11,8) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `destination_type` enum('building','classroom','other') DEFAULT NULL,
  `route_distance` decimal(8,2) DEFAULT NULL,
  `estimated_time` int(11) DEFAULT NULL,
  `user_ip` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `navigation_logs`
--

INSERT INTO `navigation_logs` (`id`, `start_lat`, `start_lng`, `destination`, `destination_type`, `route_distance`, `estimated_time`, `user_ip`, `user_agent`, `timestamp`) VALUES
(8, -3.37162840, 36.68686000, 'Cafeteria', 'building', 6665.10, 4799, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 09:59:56'),
(9, -3.37162840, 36.68686000, 'CL-301 - Computer Laboratory', 'classroom', 7055.10, 5080, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 10:47:08'),
(10, -3.37162840, 36.68686000, 'Extension building', 'building', 7037.90, 5067, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 10:58:25'),
(11, -3.37162840, 36.68686000, 'Extension building', 'building', 7037.90, 5067, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 10:58:47'),
(12, -3.37162840, 36.68686000, 'Extension building', 'building', 7037.90, 5067, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 10:58:49'),
(13, -3.37162840, 36.68686000, 'Cafeteria', 'building', 6665.10, 4799, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 11:06:07'),
(14, -3.37166173, 36.68681285, 'Cafeteria', 'building', 6710.70, 4832, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-18 15:35:36'),
(15, -3.37162840, 36.68686000, 'Cafeteria', 'building', 6665.10, 4799, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-25 12:23:56'),
(16, -3.37162840, 36.68686000, 'Cafeteria', 'building', 6665.10, 4799, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-25 12:27:30'),
(17, -3.37162840, 36.68686000, 'CL-301 - Computer Laboratory', 'classroom', 7055.10, 5080, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 07:49:59'),
(18, -3.37133187, 36.68369302, 'CL-301 - Computer Laboratory', 'classroom', 7498.50, 5399, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-17 14:39:39'),
(19, -3.41304065, 36.71113193, 'Extension building', 'building', 499.50, 360, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-07-08 09:27:21');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_name` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_name`, `setting_value`, `setting_description`, `updated_at`) VALUES
(1, 'campus_center_lat', '-3.41282913', 'Campus center latitude', '2026-04-11 18:54:55'),
(2, 'campus_center_lng', '36.70878768', 'Campus center longitude', '2026-04-11 18:54:55'),
(3, 'default_zoom', '16', 'Default map zoom level', '2026-04-11 17:31:13'),
(4, 'openroute_api_key', 'eyJvcmciOiI1YjNjZTM1OTc4NTExMTAwMDFjZjYyNDgiLCJpZCI6IjBjNGQwNTk3MjAyNzRmY2M5ZDNhYjlhMDAxYjI1MGUwIiwiaCI6Im11cm11cjY0In0=', 'OpenRouteService API key', '2026-04-11 19:50:32'),
(5, 'mapbox_api_key', '', 'Mapbox API key (optional)', '2026-04-11 17:31:13'),
(6, 'system_name', 'IAA Smart Campus Navigation', 'System name', '2026-04-11 17:31:13'),
(7, 'institution_name', 'Institute of Accountancy Arusha', 'Institution name', '2026-04-11 17:31:13'),
(8, 'voice_navigation_enabled', '1', 'Enable voice navigation', '2026-04-11 17:31:13'),
(9, 'tracking_enabled', '1', 'Enable real-time tracking', '2026-04-11 17:31:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `buildings`
--
ALTER TABLE `buildings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_buildings_coords` (`latitude`,`longitude`);

--
-- Indexes for table `chat_logs`
--
ALTER TABLE `chat_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session` (`session_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_classrooms_building` (`building_id`),
  ADD KEY `idx_classrooms_room` (`room_number`);

--
-- Indexes for table `navigation_logs`
--
ALTER TABLE `navigation_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_timestamp` (`timestamp`),
  ADD KEY `idx_destination` (`destination`),
  ADD KEY `idx_navigation_logs_timestamp` (`timestamp`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_name` (`setting_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `buildings`
--
ALTER TABLE `buildings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `chat_logs`
--
ALTER TABLE `chat_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `navigation_logs`
--
ALTER TABLE `navigation_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD CONSTRAINT `classrooms_ibfk_1` FOREIGN KEY (`building_id`) REFERENCES `buildings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
