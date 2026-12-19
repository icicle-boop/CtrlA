-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 01:52 PM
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
-- Database: `if0_43610801_ctrl_a`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `address_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `street` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(50) NOT NULL,
  `is_contact` tinyint(1) NOT NULL,
  `is_default` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `total_amount` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `case_id` varchar(3) NOT NULL,
  `case_name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `stock_quantity` int(11) DEFAULT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`case_id`, `case_name`, `description`, `stock_quantity`, `price`) VALUES
('100', 'King', 'desc', 1, 3099),
('60', 'Ace', 'desc', 1, 2899),
('65', 'Jack', 'desc', 1, 3299),
('75', 'Knave', 'desc', 1, 3199),
('80', 'Joker', 'desc', 1, 3499),
('96', 'Queen', 'desc', 1, 3399);

-- --------------------------------------------------------

--
-- Table structure for table `contains`
--

CREATE TABLE `contains` (
  `cart_item_id` int(11) NOT NULL,
  `case_id` varchar(3) NOT NULL,
  `keycaps_id` int(11) NOT NULL,
  `switch_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contains`
--

INSERT INTO `contains` (`cart_item_id`, `case_id`, `keycaps_id`, `switch_name`) VALUES
(9, 'ca', 1, 'Clicky'),
(10, '75', 1, 'Tactile'),
(11, '', 1, 'Silent'),
(12, '', 1, 'Clicky'),
(13, '60', 1, 'Tactile'),
(14, '100', 1, 'Tactile'),
(15, '60', 0, 'Tactile'),
(16, '75', 0, 'Linear'),
(17, '65', 1, 'Linear'),
(18, '75', 6, 'Linear'),
(19, '65', 6, 'Linear'),
(20, '65', 14, 'Linear'),
(21, '60', 15, 'Silent'),
(22, '60', 15, 'Silent'),
(23, '65', 6, 'Clicky'),
(24, '65', 6, 'Clicky'),
(25, '65', 6, 'Clicky');

-- --------------------------------------------------------

--
-- Table structure for table `delivers`
--

CREATE TABLE `delivers` (
  `delivery_id` int(11) NOT NULL,
  `address_id` int(11) NOT NULL,
  `cart_item_id` int(11) NOT NULL,
  `courier` varchar(50) NOT NULL,
  `tracking_number` int(11) NOT NULL,
  `delivery_status` varchar(50) NOT NULL,
  `shipped_date` date NOT NULL,
  `delivered_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keycaps`
--

CREATE TABLE `keycaps` (
  `keycaps_id` int(11) NOT NULL,
  `theme` varchar(50) NOT NULL,
  `profile` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `keycaps_stocks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `keycaps`
--

INSERT INTO `keycaps` (`keycaps_id`, `theme`, `profile`, `price`, `keycaps_stocks`) VALUES
(1, 'Heart', 'Cherry', 720, 1),
(2, 'Club', 'Cherry', 720, 1),
(3, 'Diamond', 'Cherry', 720, 1),
(4, 'Spade', 'Cherry', 720, 1),
(5, 'Heart', 'OEM', 0, 1),
(6, 'Club', 'OEM', 0, 1),
(7, 'Diamond', 'OEM', 0, 1),
(8, 'Spade', 'OEM', 0, 1),
(9, 'Heart', 'SA', 1590, 1),
(10, 'Club', 'SA', 1590, 1),
(11, 'Diamond', 'SA', 1590, 1),
(12, 'Spade', 'SA', 1590, 1),
(13, 'Heart', 'XDA', 430, 1),
(14, 'Club', 'XDA', 430, 1),
(15, 'Diamond', 'XDA', 430, 1),
(16, 'Spade', 'XDA', 430, 1),
(17, 'Heart', 'DSA', 430, 1),
(18, 'Club', 'DSA', 430, 1),
(19, 'Diamond', 'DSA', 430, 1),
(20, 'Spade', 'DSA', 430, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `cart_item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pays`
--

CREATE TABLE `pays` (
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_amount` int(11) NOT NULL,
  `payment_status` varchar(50) NOT NULL,
  `transaction_ref` int(11) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cart_item_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `feedback` varchar(100) NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `switch_type`
--

CREATE TABLE `switch_type` (
  `switch_name` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `switch_stocks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `switch_type`
--

INSERT INTO `switch_type` (`switch_name`, `price`, `switch_stocks`) VALUES
('Clicky', 0, 1),
('Linear', 290, 1),
('Silent', 1010, 1),
('Tactile', 580, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_account`
--

CREATE TABLE `user_account` (
  `user_id` int(11) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `l_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `create_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_account`
--

INSERT INTO `user_account` (`user_id`, `f_name`, `l_name`, `email`, `phone`, `password_hash`, `create_date`) VALUES
(2, 'ice', 'diaz', 'ice@gmail.com', '154879', '$2y$12$KD.dfHvLCXL1diIhDI1jl.U8Uk1roFH4bwlMm2vT8xm', '2026-12-05'),
(3, 'irish', 'santos', 'irish@gmail.com', '6549525', '$2y$12$lt.qGlGgSAfigk7i4QiNfeDAcndDV6Rr.pMD/o69Ik1', '2026-12-05'),
(4, 'grethel', 'mangalindan', 'grethel@gmail.com', '56489', '$2y$12$sdar2d6W.0hQd4zRsJoWoe.ZljeRUargrIxzNfmworT', '2026-12-05'),
(5, 'vitorio', 'nonato', 'vitorioemail@gmail.com', '5649746', '$2y$12$khaFcXDlV86l49A.hCe1Cey6/0.6w1AnFFVZyLWZqnc', '2026-12-05'),
(6, 'g', 'h', 'gghg@g', '446', '$2y$12$Hv/rAmtHQwztFb14DkactOZmGvljAPvuHcPmKhde/dX', '2026-12-06'),
(7, 'hfsdg', 'hdash', 'dasg@gmail.com', '3217', '$2y$12$0NpAYMYwoZyL0picGBV5Q.5Zz4.1c73RD2IiutZZxj/', '2026-12-06'),
(9, 'hfds', 'gdags', 'grethell@gmail.com', '3261326', '$2y$12$0IcMkLULKtX.UaW0FmHsWuGbcCp1mc3A4yAB5l2ukkq', '2026-12-06'),
(10, 'yanel', 'evangelista', 'yanel@gmail.com', '454288', '$2y$12$eZn4Z7q7GtoQ59SAEGDB2OKW3K3.yCoK8x5SjjbPNJs', '2026-12-06'),
(11, 'yanel', 'faye', 'yanelfaye@gmail.com', '12450', '$2y$12$h8x8gEc5jMV8vlqpEU7Zvulj8pJikQ9aZBT4YYS8sZD', '2026-12-06'),
(12, 'Caryl', 'Boquio', 'carylboquio@gmail.com', '4659876', '$2y$12$eoMGqQzHP7rCCLs0K9rBa..rHtUv0QHq00tFhrXfTaB', '2026-12-06'),
(13, 'ice', 'Alvarez', 'iodjas@gmail.com', '454', '$2y$10$IOcrXVMEYJJHjltECL1.tOSTdJVOlHl7umrlcwr9wL8', '2026-12-12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`case_id`),
  ADD UNIQUE KEY `case_id` (`case_id`);

--
-- Indexes for table `contains`
--
ALTER TABLE `contains`
  ADD PRIMARY KEY (`cart_item_id`,`case_id`,`keycaps_id`,`switch_name`);

--
-- Indexes for table `delivers`
--
ALTER TABLE `delivers`
  ADD PRIMARY KEY (`delivery_id`),
  ADD KEY `address_id` (`address_id`),
  ADD KEY `cart_item_id` (`cart_item_id`);

--
-- Indexes for table `keycaps`
--
ALTER TABLE `keycaps`
  ADD PRIMARY KEY (`keycaps_id`),
  ADD UNIQUE KEY `keycaps_id` (`keycaps_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cart_item_id` (`cart_item_id`);

--
-- Indexes for table `pays`
--
ALTER TABLE `pays`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `switch_type`
--
ALTER TABLE `switch_type`
  ADD PRIMARY KEY (`switch_name`),
  ADD UNIQUE KEY `switch_name` (`switch_name`);

--
-- Indexes for table `user_account`
--
ALTER TABLE `user_account`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contains`
--
ALTER TABLE `contains`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `delivers`
--
ALTER TABLE `delivers`
  MODIFY `delivery_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keycaps`
--
ALTER TABLE `keycaps`
  MODIFY `keycaps_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_account`
--
ALTER TABLE `user_account`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address`
--
ALTER TABLE `address`
  ADD CONSTRAINT `address_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`cart_item_id`) REFERENCES `contains` (`cart_item_id`);

--
-- Constraints for table `delivers`
--
ALTER TABLE `delivers`
  ADD CONSTRAINT `delivers_ibfk_1` FOREIGN KEY (`address_id`) REFERENCES `address` (`address_id`),
  ADD CONSTRAINT `delivers_ibfk_2` FOREIGN KEY (`cart_item_id`) REFERENCES `cart_items` (`cart_item_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cart_item_id`) REFERENCES `cart_items` (`cart_item_id`);

--
-- Constraints for table `pays`
--
ALTER TABLE `pays`
  ADD CONSTRAINT `pays_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  ADD CONSTRAINT `pays_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
