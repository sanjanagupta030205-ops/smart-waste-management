-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2026 at 07:40 PM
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
-- Database: `smart_waste_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `message`, `created_at`) VALUES
(1, 1, 'The waste collection system is easy to use.', '2026-07-20 16:13:21'),
(2, 2, 'Rating: 5\r\nMessage: The waste collection service is very useful.', '2026-07-21 13:01:20'),
(3, 2, 'The waste collection service very useful and easy to use.', '2026-07-22 15:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'sanjana gupta', 'sanjanagupta030205@gmail.com', '$2y$10$2XfwkHmmVxvGdGaIplOucu8pTVgTyNwEC9T.jlVZd7H3RDbzuJRq.', 'user', '2026-07-20 14:48:40'),
(2, 'Admin', 'admin@gmail.com', '$2y$10$XxKOO43dKyksaJL5Onn6f.lx/bxtD1uOTyzX1t36LAwwdRc9oCkri', 'admin', '2026-07-20 15:40:49'),
(3, ' Test User', 'testuser@gmail.com', '$2y$10$7iK2TJ7CmxfRGDF/i5ANHOT7w3oftY3VB8Vl7k/t7gfG0xdSvKb5.', 'user', '2026-07-21 01:19:01'),
(5, 'Demo User', 'demouser@gmail.com', '$2y$10$FBRTwKkawpkuC7893NeV9..rEjfsLX9MXuR9UVFpGP526F8JFss7y', 'user', '2026-07-22 15:03:53'),
(7, 'Waste Collector', 'collector2@gmail.com', '$2y$10$7gvpNeqOIlKGvZNiMzQdHeElihGifgst9als3ZlV0UdUwXOpeNLQK', 'collector', '2026-07-23 01:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `waste_requests`
--

CREATE TABLE `waste_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `waste_type` varchar(100) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `request_date` date NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `collector_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `waste_requests`
--

INSERT INTO `waste_requests` (`id`, `user_id`, `waste_type`, `quantity`, `address`, `description`, `location`, `request_date`, `status`, `created_at`, `collector_id`) VALUES
(4, 3, 'Plastic Waste', '5kg', 'handewadi road ,xyz school ,holkarwadi', NULL, '', '2026-07-21', 'Collected', '2026-07-21 04:59:38', 7),
(5, 3, 'Plastic waste', '5kg', 'handewadi road ,xyz school ,holkarwadi', 'Plastic waste for collection ', '', '2026-07-22', 'Collected', '2026-07-22 01:42:36', 7),
(6, 1, 'Plastic waste', '10kg', 'pachora, jalgaon, mm clg ', 'auto mobile waste', '', '2026-07-22', 'Collected', '2026-07-22 05:05:04', 7),
(7, 1, 'E-waste', '2kg', 'handewadi road,xyz school,holkarwadi', 'Electronic waste for collection', '', '2026-07-22', 'Collected', '2026-07-22 13:19:18', NULL),
(8, 2, 'Plastic waste', '5kg', 'Handewadi road , pune', 'Plastic waste for collection ', '', '2026-07-22', 'Collected', '2026-07-22 15:25:58', 7),
(9, 1, 'Glass Waste', '11kg', 'my road , near my place ,my home', 'glass waste', '', '2026-07-23', 'Collected', '2026-07-23 17:06:30', 7),
(10, 1, 'Plastic waste', '12kg', 'road,school,my home', 'plastic waste', '', '2026-07-23', 'Collected', '2026-07-23 17:07:48', 7),
(11, 1, 'E-waste', '13kg', 'road ,collage,building', 'E-waste', '', '2026-07-23', 'Collected', '2026-07-23 17:08:46', 7),
(12, 1, 'paper waste', '50kg', 'Dhayari road, reliance mall, DSK', 'paper waste', '', '2026-07-24', 'Collected', '2026-07-24 05:02:31', 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `waste_requests`
--
ALTER TABLE `waste_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `waste_requests`
--
ALTER TABLE `waste_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
