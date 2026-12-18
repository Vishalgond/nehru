-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2024 at 09:11 AM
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
-- Database: `sell_product`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(10) NOT NULL,
  `village` text NOT NULL,
  `city` text NOT NULL,
  `district` text NOT NULL,
  `state` text NOT NULL,
  `pin` varchar(100) NOT NULL,
  `userid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `village`, `city`, `district`, `state`, `pin`, `userid`) VALUES
(1, 'In ea minim ab fuga', 'Voluptate eveniet q', 'Ea in hic dolorum li', 'Maxime in voluptas p', 'Qui est ut placeat ', 2);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `response` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `comment`, `response`) VALUES
(1, 'Pamela Gonzalez', 'tesu@mailinator.com', 'Ut sed eligendi at a', 'this is test');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(10) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `category`, `image`) VALUES
(4, 'Chairs', 'f4.jpeg'),
(8, 'Sofas', 'fl-1.jpeg'),
(10, 'Tables', 'sc1.png'),
(15, 'Beds', '111.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `id` int(10) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `model_year` varchar(20) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `seller_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`id`, `product_name`, `price`, `model`, `model_year`, `brand`, `category`, `image`, `description`, `seller_id`) VALUES
(9, 'Chair', '320', '2023', '2023', 'Curve', 'Chairs', '60.png', 'this is chair', 3),
(10, 'tables', '449', '2023', '2023', 'Giro LR', 'Tables', '74.png', 'this is  table', 3),
(11, 'sofas', '2,100', '2023', '2023', 'can', 'Sofas', '88.png', 'this is sofas', 3),
(12, 'Chair', '440', '2023', '2023', 'soft edge', 'Chairs', '69.png', 'this is chair', 3),
(17, 'Tables', '2000', 'simple', '2020', 'Bitta', 'Tables', '73.png', 'this is table', 3),
(18, 'Chair', '2,100', 'Albert', '2019', 'Albert', 'Chairs', '68.png', 'this is chair', 3),
(19, 'Bed', '2000', 'Navona', '2018', 'Navona', 'Beds', '112.jpeg', 'this is bed', 3),
(20, 'Sofa', '1000', 'Can', '2023', 'can', 'Sofas', '83.png', 'this is sofa', 3),
(21, 'Chair', '449', 'Albert', '2018', 'Albert', 'Chairs', '61.png', 'this is chair', 3),
(22, 'Chair', '320', 'Navona', '2023', 'Navona', 'Chairs', '64.png', 'this is chair', 3),
(23, 'Chair', '2000', 'simple', '2018', 'simple', 'Chairs', '62.png', 'this is chair', 3),
(24, 'Sofa', '2000', 'Albert', '2019', 'Albert', 'Sofas', '86.png', 'this is sofa\r\n', 3),
(25, 'Sofa', '2,100', 'Navona', '2023', 'Navona', 'Sofas', '90.png', 'this is sofa', 3),
(26, 'Table', '2000', 'Albert', '2018', 'Albert', 'Tables', '72.png', 'this is table', 3),
(27, 'Table', '2000', 'Navona', '2019', 'Navona', 'Tables', '79.png', 'this is table', 3),
(28, 'Bed', '1000', 'Double bed', '2018', 'Navona', 'Beds', '119.jpeg', 'this is bed', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password`, `type`) VALUES
(2, 'seller', '809098654', 'seller@gmail.com', '12345', 'seller'),
(3, 'admin', '6465656978', 'admin@gmail.com', '12345', 'admin'),
(5, 'buyer', '1234568909', 'buyer@gmail.com', '12345', 'buyer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
