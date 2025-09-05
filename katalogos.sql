-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2025 at 03:34 PM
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
-- Database: `katalogos`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `firstname`, `lastname`, `phone`, `email`, `photo`, `user_id`) VALUES
(1, 'John', 'Doe', NULL, 'john.doe@example.com', NULL, 4),
(2, 'Jane', 'Smith', NULL, 'jane.smith@example.com', NULL, 4),
(3, 'Emily', 'Johnson', NULL, 'emily.johnson@example.com', NULL, 4),
(4, 'Michael', 'Brown', NULL, 'michael.brown@example.com', NULL, 4),
(5, 'Sarah', 'Davis', NULL, 'sarah.davis@example.com', NULL, 4),
(6, 'William', 'Miller', NULL, 'william.miller@example.com', NULL, 4),
(7, 'Olivia', 'Wilson', NULL, 'olivia.wilson@example.com', NULL, 4),
(8, 'James', 'Moore', NULL, 'james.moore@example.com', NULL, 4),
(9, 'Sophia', 'Taylor', NULL, 'sophia.taylor@example.com', NULL, 4),
(10, 'Alexander', 'Anderson', NULL, 'alexander.anderson@example.com', NULL, 4),
(24, 'George', 'Sagiakos', '', 'sagiakos@gmail.com', 'contact_1749648743_2651.png', 4),
(25, 'Marino', 'Cepele', '6974745990', 'marino4fun@gmail.com', 'contact_1749648769_3357.jpg', 4),
(26, 'stauros', 'gitersos', '', 'stauros@gmail.com', 'contact_1749648824_1601.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `pfp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `pfp`) VALUES
(1, 'mario', 'something@gmail.com', '$2y$10$7BTCax14KrtM3U444VOSn.ItOBPRFu6PZnUzz6VBhZTjJqrUhV.1W', 'pfp_1749534526_1956.png'),
(2, 'hey', 'hey@gmail.com', '$2y$10$GAPZezuHAZcoY99XC9EWuuFp9ZwVeb9ZS1PorrhpzZPFUSgTL9E5G', 'pfp_1749534796_6870.png'),
(3, 'hey2', 'hey@hey.hey', '$2y$10$JECcTcDp7aSk5MvGb9D3zeTxZA6jZBLJBNvUhc2zT5qzzpQnGn3kC', 'pfp_1749535034_6262.png'),
(4, 'kakalis', 'fwtiskakalis@gmail.com', '$2y$10$l1Ve4PMKaFzyHBYi0VWCx.bEZh47LfQS9gqSmJJL0Lcshrkxw5hni', 'pfp_1749535819_8428.png'),
(5, 'heyo', 'heyo@gmail.com', '$2y$10$6tMjN7Q91mJBebmIHe5O1ufXRysTRwla8XtZN4gfLbBsYgcNfwgse', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
