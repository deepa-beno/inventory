-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2025 at 06:48 PM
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
-- Database: `ati_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`) VALUES
(1, 'furniture'),
(2, 'Electronic Device'),
(6, 'Mother Board '),
(7, 'Sports Items'),
(8, 'Cables');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) DEFAULT NULL,
  `serial_no` varchar(50) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `use_status` varchar(50) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `item_name`, `serial_no`, `purchase_date`, `purchase_price`, `quantity`, `use_status`, `location`, `remarks`, `category_id`) VALUES
(1, 'Keyboard', 'ETRU12345890', '2025-03-10', 10000.00, 6, 'In Use', 'store 1', 'it\'s not working', 2),
(2, 'Desktop Monitor', 'ESF12579086', '2025-05-14', 25000.00, 4, 'In Use', 'store 2', 'It\'s working', 2),
(3, 'Basket Ball', 'ERF1234576O9', '2025-06-12', 2000.00, 2, 'In Use', 'Store 2', 'Broken', 7),
(4, 'Network Cable 3M', 'RJ45', '2025-05-13', 5000.00, 6, 'In Use', 'store 1', 'It\'s working', 8),
(5, 'Computer Table', 'ATI/053', '2025-06-03', 56660.00, 30, 'In Use', 'Building 2', 'In use', 1),
(6, 'Write Board with Stand', 'HP12226796', '2025-06-04', 9800.00, 5, 'In Use', 'Building 2', 'In Use', 1),
(7, 'Desktop Monitor(old)', 'HP 3CQ81812S5', '2025-07-10', 30000.00, 30, 'In Use', 'Store 2', 'In Use', 2),
(8, 'Lecture Chair', 'ATI/32', '2025-07-01', 25000.00, 10, 'In Use', 'Building 1', 'It\'s use', 1),
(9, 'Lecture Chair', 'ATI/32', '2025-07-06', 23000.00, 5, 'In Use', 'Building 1', 'IT\'S USE', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'ATI', '5555');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
