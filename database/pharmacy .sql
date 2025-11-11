-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 03, 2025 at 06:34 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pharmacy`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `FullName` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `Phone_number` bigint(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `Role` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `FullName`, `email`, `Phone_number`, `password`, `Role`) VALUES
(12, 'WILLIAM NAWA  ', 'WNAWA7403@GMAIL.COM', 972189510, '11', 'Admin'),
(15, 'john kauta', 'john@gmail.com', 979758116, '11', '');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` float NOT NULL,
  `image_path` varchar(250) NOT NULL,
  `cartID` int(10) NOT NULL,
  `added` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `product_id`, `quantity`, `name`, `price`, `image_path`, `cartID`, `added`) VALUES
(4, 11, 1, 'ANTIBIOTIC IS USED TO CURE EXTERNAL BACTERIA', 50, 'antibiotic.jpeg', 69, '2024-11-12 20:59:42'),
(4, 12, 4, 'feosol', 33, 'feosol.jpeg', 70, '2024-11-12 21:00:00'),
(4, 13, 1, 'levofem 500G IS AVILABLE ', 50, 'levofem.jpeg', 71, '2024-11-12 21:00:04'),
(12, 14, 1, 'LINZO 200G is available 15 left', 60, 'Linzo.jpeg', 123, '2024-12-22 06:45:32'),
(18, 13, 1, 'levofem 500G IS AVILABLE ', 50, 'levofem.jpeg', 129, '2024-12-23 03:09:29');

-- --------------------------------------------------------

--
-- Table structure for table `location_tab`
--

CREATE TABLE `location_tab` (
  `locationLatitude` varchar(50) NOT NULL,
  `locationLongitude` varchar(50) NOT NULL,
  `ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `location_tab`
--

INSERT INTO `location_tab` (`locationLatitude`, `locationLongitude`, `ID`) VALUES
('-12.9981034', '28.64096797', 32);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Id` int(11) DEFAULT NULL,
  `orderDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL,
  `orderStatus` varchar(55) DEFAULT NULL,
  `amount` float NOT NULL,
  `Oid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Id`, `orderDate`, `payment_method`, `orderStatus`, `amount`, `Oid`) VALUES
(12, '2024-12-08 07:41:54', 'cash', 'in process', 360, 1),
(12, '2024-12-09 03:54:52', 'AIRTEL', 'in process', 343, 2),
(12, '2024-12-09 04:31:18', 'cash', 'in process', 33, 3),
(12, '2024-12-09 04:50:37', 'cash', 'in process', 33, 4),
(12, '2024-12-09 05:05:32', 'AIRTEL', 'in process', 389, 5),
(12, '2024-12-09 05:10:25', 'AIRTEL', 'in process', 133, 6),
(12, '2024-12-09 05:15:08', 'MTN', 'in process', 382, 7),
(12, '2024-12-09 05:18:55', 'MTN', 'in process', 382, 8),
(12, '2024-12-09 05:20:20', 'cash', 'in process', 83, 9),
(12, '2024-12-09 05:22:07', 'AIRTEL', 'in process', 115, 11),
(12, '2024-12-09 05:31:41', 'AIRTEL', 'in process', 115, 12),
(12, '2024-12-09 05:33:50', 'AIRTEL', 'in process', 457, 13),
(12, '2024-12-09 06:23:53', 'cash', 'in process', 715, 14),
(15, '2024-12-10 10:01:36', 'cash', 'in process', 33, 17),
(15, '2024-12-10 10:02:47', 'AIRTEL', 'in process', 50, 18),
(15, '2024-12-10 10:04:39', 'AIRTEL', 'in process', 60, 20),
(17, '2024-12-23 01:22:30', 'cash', 'in process', 100, 25),
(17, '2024-12-23 01:47:10', 'cash', 'in process', 383, 26),
(18, '2024-12-23 03:08:05', 'card', 'in process', 50, 27),
(16, '2024-12-23 09:53:03', 'MTN', 'in process', 608, 28),
(16, '2024-12-23 10:23:34', 'card', 'in process', 385, 29),
(19, '2024-12-23 09:47:51', 'cash', 'in process', 510, 30),
(19, '2024-12-24 10:45:17', 'AIRTEL', 'in process', 9504, 31),
(19, '2024-12-27 13:57:55', 'cash', 'in process', 642, 32),
(16, '2024-12-28 14:48:57', 'cash', 'in process', 60, 33),
(16, '2024-12-30 23:04:03', NULL, 'in process', 256, 34),
(16, '2024-12-31 04:23:49', NULL, 'in process', 138, 35);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_id` int(10) NOT NULL,
  `product_id` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `price` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(12, 16, 1, '15'),
(12, 11, 1, '50'),
(12, 13, 1, '50'),
(13, 16, 1, '15'),
(13, 14, 1, '60'),
(13, 13, 5, '50'),
(13, 12, 4, '33'),
(14, 11, 5, '50'),
(14, 12, 5, '33'),
(14, 13, 6, '50'),
(15, 12, 1, '33'),
(16, 11, 5, '50'),
(16, 12, 1, '33'),
(16, 13, 1, '50'),
(16, 14, 6, '60'),
(17, 12, 1, '33'),
(18, 11, 1, '50'),
(19, 11, 1, '50'),
(20, 14, 1, '60'),
(21, 12, 1, '33'),
(21, 13, 1, '50'),
(21, 14, 1, '60'),
(22, 11, 4, '50'),
(23, 14, 1, '60'),
(23, 12, 1, '33'),
(23, 13, 1, '50'),
(23, 12, 4, '33'),
(23, 12, 1, '33'),
(24, 13, 1, '50'),
(25, 11, 2, '50'),
(26, 11, 1, '50'),
(26, 12, 1, '33'),
(26, 13, 6, '50'),
(27, 13, 1, '50'),
(28, 12, 6, '33'),
(28, 13, 1, '50'),
(28, 14, 6, '60'),
(29, 12, 1, '33'),
(29, 13, 1, '50'),
(29, 14, 1, '60'),
(29, 17, 1, '78'),
(29, 18, 1, '70'),
(29, 19, 1, '50'),
(29, 20, 1, '44'),
(30, 13, 3, '50'),
(30, 14, 6, '60'),
(31, 12, 288, '33'),
(32, 12, 5, '33'),
(32, 12, 5, '33'),
(32, 17, 4, '78'),
(33, 14, 1, '60'),
(34, 13, 1, '50'),
(34, 13, 1, '50'),
(34, 17, 1, '78'),
(34, 17, 1, '78'),
(35, 14, 1, '60'),
(35, 17, 1, '78'),
(0, 14, 1, '60'),
(0, 17, 1, '78');

-- --------------------------------------------------------

--
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `payment_id` tinyint(5) NOT NULL,
  `invoice_no` tinyint(5) NOT NULL,
  `customer_name` varchar(20) NOT NULL,
  `payment_type` varchar(20) NOT NULL,
  `total_ammount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_details`
--

INSERT INTO `payment_details` (`payment_id`, `invoice_no`, `customer_name`, `payment_type`, `total_ammount`) VALUES
(1, 10, 'WILLIAM NAWA KAMBOLE', 'mobile money', 100),
(2, 2, 'vinay', 'credit', 200),
(3, 3, 'Gowda', 'cash', 250),
(4, 3, 'A', 'cash', 300),
(5, 2, 'B', 'credit', 100);

-- --------------------------------------------------------

--
-- Table structure for table `pharmacyadmin`
--

CREATE TABLE `pharmacyadmin` (
  `Gender` enum('Male','Female','Other') NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  `PhysicalAddress` varchar(100) DEFAULT NULL,
  `City` varchar(50) DEFAULT NULL,
  `Province` enum('Central Province','Copperbelt Province','Eastern Province','Luapula Province','Lusaka Province','Muchinga Province','Northern Province','North-Western Province','Southern Province','Western Province') NOT NULL,
  `Passwords` varchar(200) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `NRCNumber` varchar(255) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `PharmacyID` int(11) NOT NULL,
  `PharmacyName` varchar(50) NOT NULL,
  `LicenseNumber` int(10) NOT NULL,
  `TPIN` int(10) NOT NULL,
  `StreetRoad` varchar(50) NOT NULL,
  `LocationDescription` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pharmacyadmin`
--

INSERT INTO `pharmacyadmin` (`Gender`, `PhoneNumber`, `PhysicalAddress`, `City`, `Province`, `Passwords`, `FullName`, `NRCNumber`, `Email`, `PharmacyID`, `PharmacyName`, `LicenseNumber`, `TPIN`, `StreetRoad`, `LocationDescription`) VALUES
('Male', '0972189510', 'ndola', 'ndola', 'Central Province', '1234', 'WILLIAM', '20102', 'samz@gmai.com', 1, 'samz', 2, 9, 'madev', ''),
('Male', '+260972189510', 'zamtel', 'kazungula', 'Central Province', '12', 'gift', '', NULL, 2, '', 0, 0, '', ''),
('Male', '+260972189510', 'zamtel', 'kazungula', 'Central Province', '123', 'cedric', '', NULL, 3, '', 0, 0, '', ''),
('Male', '+260972189510', 'kalewa', 'ndola', 'Central Province', '11', 'JOHN', '', NULL, 4, '', 0, 0, '', ''),
('Male', '0972189510', 'kalomo', 'choma', 'Southern Province', '2023', 'NAWA WILLIAM', '201389', 'samz@gmail.com', 11, 'samz', 120, 2, 'kalewa', 'along kalewa road');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacyinfo`
--

CREATE TABLE `pharmacyinfo` (
  `PharmacyID` int(11) NOT NULL,
  `PharmacyName` varchar(50) NOT NULL,
  `LicenseNumber` int(10) NOT NULL,
  `TPIN` int(10) NOT NULL,
  `PhysicalAddress` varchar(50) NOT NULL,
  `StreetRoad` varchar(50) NOT NULL,
  `City` varchar(50) NOT NULL,
  `LocationDescription` varchar(300) NOT NULL,
  `Province` enum('Central Province','Copperbelt Province','Eastern Province','Luapula Province','Lusaka Province','Muchinga Province','Northern Province','North-Western Province','Southern Province','Western Province') NOT NULL,
  `PhoneNumber` varchar(20) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_gender` enum('Male','Female','Other') NOT NULL,
  `admin_nrc` varchar(255) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pharmacyinfo`
--

INSERT INTO `pharmacyinfo` (`PharmacyID`, `PharmacyName`, `LicenseNumber`, `TPIN`, `PhysicalAddress`, `StreetRoad`, `City`, `LocationDescription`, `Province`, `PhoneNumber`, `admin_name`, `admin_gender`, `admin_nrc`, `Email`, `Password`) VALUES
(1, 'samz', 22222, 123, 'kalewa', 'kalewa', 'ndola', 'kala', 'Southern Province', '972189510', 'WILLIAM NAWA KAMBOLE', 'Male', '14307697', 'sam@gmail.com', '11\r\n'),
(11, 'pharm', 123, 1234, 'ndola', 'kalewa', 'ndola', 'along kalewa road', 'Copperbelt Province', '0972189510', 'kauta', 'Male', '2010389', 'samz@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(100) NOT NULL,
  `product_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`name`, `price`, `image_path`, `product_id`) VALUES
('Feosol', 33, 'feosol.jpeg', 12),
('Levofem \r\n', 50, 'levofem.jpeg', 13),
('Linzo 200G  ', 60, 'Linzo.jpeg', 14),
('Xanax', 78, 'XANAX.jpg', 17),
('Ibuprofen', 70, 'IBUPROFEN.jpg', 18),
('Solution', 50, 'SOLUTION.jpg', 19),
('Ozempic', 44, 'OZEMPIC.jpg', 20);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quality` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `summary` varchar(255) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `product_id`, `quality`, `price`, `name`, `summary`, `review`, `created_at`) VALUES
(5, 11, 5, 5, 'nawa kambole william', 'ururururur', 'gfgfgfgfgfgf', '2024-12-09 07:37:05'),
(6, 11, 0, 0, 'nawa', 'igiot', 'this very good', '2024-12-09 07:38:05'),
(7, 11, 0, 0, 'nawa', 'igiot', 'this very good', '2024-12-09 07:39:26'),
(8, 11, 0, 0, 'nawa', 'igiot', 'this very good', '2024-12-09 07:39:55'),
(9, 11, 0, 0, 'nawa', 'igiot', 'this very good', '2024-12-09 07:39:59'),
(10, 11, 5, 5, 'nawa william', 'igiot', 'ururuuhdhdhdhd', '2024-12-09 07:42:35'),
(11, 11, 5, 5, 'nawa kambole william', 'VERY NICE', 'this product is very good', '2024-12-10 09:52:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `FullName` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `Phone_number` bigint(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `shippingState` varchar(255) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `FullName`, `email`, `Phone_number`, `password`, `address`, `shippingState`, `regDate`, `updationDate`) VALUES
(12, 'WILLIAM NAWA KAMBOLE', 'WNAWA7403@GMAIL.COM', 972189510, '11', 'kalewa', 'new market 0410', '2024-11-01 13:06:16', NULL),
(16, 'john kauta', 'admin@gmail.com', 966510099, '11', 'ndola villa', 'villa 40', '2024-12-10 10:00:41', NULL),
(19, 'Happy Njamu', 'happy@gmail.com', 953673928, '12', 'Chipulukusu', 'Ndola', '2024-12-23 09:45:57', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartID`);

--
-- Indexes for table `location_tab`
--
ALTER TABLE `location_tab`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Oid`);

--
-- Indexes for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `invoice_no` (`invoice_no`);

--
-- Indexes for table `pharmacyadmin`
--
ALTER TABLE `pharmacyadmin`
  ADD PRIMARY KEY (`PharmacyID`);

--
-- Indexes for table `pharmacyinfo`
--
ALTER TABLE `pharmacyinfo`
  ADD PRIMARY KEY (`PharmacyID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `location_tab`
--
ALTER TABLE `location_tab`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Oid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `payment_details`
--
ALTER TABLE `payment_details`
  MODIFY `payment_id` tinyint(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pharmacyadmin`
--
ALTER TABLE `pharmacyadmin`
  MODIFY `PharmacyID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pharmacyinfo`
--
ALTER TABLE `pharmacyinfo`
  MODIFY `PharmacyID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
