-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 05:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 'Produk A', 'hfuyg', 500000.00, 4, '2025-10-30 15:38:15', '2025-10-30 15:38:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('INACTIVE','ACTIVE') DEFAULT 'INACTIVE',
  `activation_code` varchar(64) DEFAULT NULL,
  `reset_code` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `status`, `activation_code`, `reset_code`, `created_at`) VALUES
(1, 'Akmal', 'akmal.1@gmail.com', '$2y$10$Peq8ULEyjY81wryU/3H8jONrY501fGMRtxLM/YTroUNmwpy61h.OK', 'ACTIVE', NULL, NULL, '2025-10-30 15:24:13'),
(2, 'Akmal ganteng', 'akmal.9b@gmail.com', '$2y$10$rlp/Q2dKKK6sNjZcogLhbOcoy856Sk/v6ONnMQoX58XsBMvnKmck.', 'INACTIVE', '2e1f147a0dd253ad204e75d180175773d98fcc6256d57c3d781d6fae8652b590', NULL, '2025-10-30 15:31:12'),
(3, 'Akmal lol', 'akmal.93b@gmail.com', '$2y$10$awORyiaiKjovxNKw0e4cZuk/yAzL.cBBYhaulymtwE.mI2cdktRTy', 'ACTIVE', NULL, NULL, '2025-10-30 15:31:58'),
(4, 'produk z', 'akmalwidadulizzat@gmail.com', '$2y$10$hD8JdSxHaj1UV.jhzHoPuu.8inZZPlpRnwX2w.0URuBa0TQathrTW', 'ACTIVE', NULL, NULL, '2025-10-30 16:00:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
