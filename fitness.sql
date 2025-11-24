-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 12:42 PM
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
-- Database: `fitness`
--
CREATE DATABASE IF NOT EXISTS `fitness` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `fitness`;

-- --------------------------------------------------------

--
-- Table structure for table `cycling_workouts`
--

CREATE TABLE `cycling_workouts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `username` varchar(100) NOT NULL,
  `start_lat` double DEFAULT 0,
  `start_lng` double DEFAULT 0,
  `end_lat` double DEFAULT 0,
  `end_lng` double DEFAULT 0,
  `distance_km` double DEFAULT 0,
  `duration_seconds` int(11) DEFAULT 0,
  `calories` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meditation`
--

CREATE TABLE `meditation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `session_label` varchar(100) DEFAULT 'Meditation',
  `duration_minutes` double DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meditation`
--

INSERT INTO `meditation` (`id`, `user_id`, `username`, `session_label`, `duration_minutes`, `created_at`) VALUES
(1, 1, 'Ammy', 'Guided Breathing', 2.83, '2025-10-30 08:31:13');

-- --------------------------------------------------------

--
-- Table structure for table `rowing_workouts`
--

CREATE TABLE `rowing_workouts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `distance_m` int(11) DEFAULT NULL,
  `planned_duration_min` int(11) DEFAULT NULL,
  `actual_duration_sec` int(11) DEFAULT NULL,
  `spm` int(11) DEFAULT NULL,
  `estimated_calories` float DEFAULT NULL,
  `actual_calories` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `rowing_workouts`
--

INSERT INTO `rowing_workouts` (`id`, `user_id`, `distance_m`, `planned_duration_min`, `actual_duration_sec`, `spm`, `estimated_calories`, `actual_calories`, `created_at`) VALUES
(1, 1, 2000, 5, 218, 30, 40.8333, 29.6722, '2025-10-30 08:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `running`
--

CREATE TABLE `running` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `username` varchar(100) NOT NULL,
  `start_lat` double DEFAULT 0,
  `start_lng` double DEFAULT 0,
  `end_lat` double DEFAULT 0,
  `end_lng` double DEFAULT 0,
  `distance_km` double DEFAULT 0,
  `duration_seconds` int(11) DEFAULT 0,
  `calories` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `strength_workouts`
--

CREATE TABLE `strength_workouts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `exercise_name` varchar(100) DEFAULT 'Strength',
  `weight` varchar(20) DEFAULT '',
  `unit` varchar(10) DEFAULT 'kg',
  `sets` int(11) DEFAULT 0,
  `reps` int(11) DEFAULT 0,
  `rest_sec` double DEFAULT 0,
  `tempo` varchar(20) DEFAULT '',
  `duration_minutes` double DEFAULT 0,
  `estimated_calories` double DEFAULT 0,
  `preset_type` varchar(50) DEFAULT 'Custom',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `strength_workouts`
--

INSERT INTO `strength_workouts` (`id`, `user_id`, `username`, `exercise_name`, `weight`, `unit`, `sets`, `reps`, `rest_sec`, `tempo`, `duration_minutes`, `estimated_calories`, `preset_type`, `created_at`) VALUES
(1, 1, 'Ammy', 'Strength', '50', 'kg', 4, 8, 120, '3', 30, 170.6, 'Volume', '2025-10-30 09:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `height` float DEFAULT NULL,
  `weight` float DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `age`, `gender`, `height`, `weight`, `password`, `created_at`) VALUES
(1, 'Am', 'My', 'Ammy', 'ammy@gmail.com', 23, 'Female', 160, 53, '$2y$10$1UpTluFkswfGWnNM1Pu06.T8C7E8ehdtDQhOOwf/8WyiDaqRNhire', '2025-10-30 07:02:52');

-- --------------------------------------------------------

--
-- Table structure for table `weightlifting`
--

CREATE TABLE `weightlifting` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `exercise_name` varchar(100) NOT NULL,
  `weight` varchar(20) DEFAULT '',
  `unit` varchar(10) DEFAULT 'kg',
  `sets` int(11) DEFAULT 0,
  `reps` int(11) DEFAULT 0,
  `rest_sec` double DEFAULT 0,
  `tempo` varchar(20) DEFAULT '',
  `warmup` varchar(50) DEFAULT '',
  `duration_minutes` double DEFAULT 0,
  `estimated_calories` double DEFAULT 0,
  `preset_type` varchar(50) DEFAULT 'Custom',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weightlifting`
--

INSERT INTO `weightlifting` (`id`, `user_id`, `exercise_name`, `weight`, `unit`, `sets`, `reps`, `rest_sec`, `tempo`, `warmup`, `duration_minutes`, `estimated_calories`, `preset_type`, `created_at`) VALUES
(1, 1, 'Barbell Back Squat', '30', 'kg', 4, 10, 90, '3', '0', 3, 3.2, 'Hypertrophy', '2025-10-30 09:24:47');

-- --------------------------------------------------------

--
-- Table structure for table `workout_history`
--

CREATE TABLE `workout_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `workout_type` enum('Running','Cycling','Yoga','Rowing','Meditation','Weightlifting') NOT NULL,
  `start_lat` double DEFAULT NULL,
  `start_lng` double DEFAULT NULL,
  `end_lat` double DEFAULT NULL,
  `end_lng` double DEFAULT NULL,
  `distance_km` double DEFAULT NULL,
  `duration_seconds` int(11) DEFAULT NULL,
  `exercise_name` varchar(100) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `unit` varchar(10) DEFAULT NULL,
  `sets` int(11) DEFAULT NULL,
  `reps` int(11) DEFAULT NULL,
  `rest_sec` double DEFAULT NULL,
  `tempo` varchar(20) DEFAULT NULL,
  `warmup` varchar(50) DEFAULT NULL,
  `pose_name` varchar(100) DEFAULT NULL,
  `session_label` varchar(100) DEFAULT NULL,
  `duration_minutes` double DEFAULT NULL,
  `estimated_calories` double DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yoga`
--

CREATE TABLE `yoga` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `pose_name` varchar(255) DEFAULT 'Yoga Pose',
  `duration_minutes` decimal(5,2) DEFAULT 10.00,
  `estimated_calories` decimal(6,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yoga`
--

INSERT INTO `yoga` (`id`, `user_id`, `username`, `pose_name`, `duration_minutes`, `estimated_calories`, `created_at`) VALUES
(1, 1, 'Ammy', 'Yoga Pose', 5.00, 20.00, '2025-10-30 13:46:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cycling_workouts`
--
ALTER TABLE `cycling_workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `meditation`
--
ALTER TABLE `meditation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rowing_workouts`
--
ALTER TABLE `rowing_workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rowing_user` (`user_id`);

--
-- Indexes for table `running`
--
ALTER TABLE `running`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `strength_workouts`
--
ALTER TABLE `strength_workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `weightlifting`
--
ALTER TABLE `weightlifting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `workout_history`
--
ALTER TABLE `workout_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `yoga`
--
ALTER TABLE `yoga`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cycling_workouts`
--
ALTER TABLE `cycling_workouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meditation`
--
ALTER TABLE `meditation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rowing_workouts`
--
ALTER TABLE `rowing_workouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `running`
--
ALTER TABLE `running`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strength_workouts`
--
ALTER TABLE `strength_workouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `weightlifting`
--
ALTER TABLE `weightlifting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workout_history`
--
ALTER TABLE `workout_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yoga`
--
ALTER TABLE `yoga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cycling_workouts`
--
ALTER TABLE `cycling_workouts`
  ADD CONSTRAINT `cycling_workouts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `meditation`
--
ALTER TABLE `meditation`
  ADD CONSTRAINT `meditation_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rowing_workouts`
--
ALTER TABLE `rowing_workouts`
  ADD CONSTRAINT `fk_rowing_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `running`
--
ALTER TABLE `running`
  ADD CONSTRAINT `running_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `strength_workouts`
--
ALTER TABLE `strength_workouts`
  ADD CONSTRAINT `strength_workouts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `weightlifting`
--
ALTER TABLE `weightlifting`
  ADD CONSTRAINT `weightlifting_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_history`
--
ALTER TABLE `workout_history`
  ADD CONSTRAINT `workout_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `yoga`
--
ALTER TABLE `yoga`
  ADD CONSTRAINT `yoga_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
