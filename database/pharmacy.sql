-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2024 at 08:57 AM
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
  `shippingAddress` longtext DEFAULT NULL,
  `shippingState` varchar(255) DEFAULT NULL,
  `shippingCity` varchar(255) DEFAULT NULL,
  `shippingPincode` int(11) DEFAULT NULL,
  `billingAddress` longtext DEFAULT NULL,
  `billingState` varchar(255) DEFAULT NULL,
  `billingCity` varchar(255) DEFAULT NULL,
  `billingPincode` int(11) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL,
  `Role` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `FullName`, `email`, `Phone_number`, `password`, `shippingAddress`, `shippingState`, `shippingCity`, `shippingPincode`, `billingAddress`, `billingState`, `billingCity`, `billingPincode`, `regDate`, `updationDate`, `Role`) VALUES
(12, 'WILLIAM NAWA  ', 'WNAWA7403@GMAIL.COM', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-01 11:06:16', NULL, 'Admin'),
(13, 'muluti siam', 'giftmapena99@gmail.com', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 09:56:09', NULL, 'User'),
(14, 'CLEMENTINA MWAMBA', 'clem@gmail.com', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 11:18:17', NULL, 'User');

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
(4, 13, 1, 'levofem 500G IS AVILABLE ', 50, 'levofem.jpeg', 71, '2024-11-12 21:00:04');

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
  `total_amount` float NOT NULL,
  `quantity` int(10) NOT NULL,
  `price` int(10) NOT NULL,
  `Oid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Id`, `orderDate`, `payment_method`, `orderStatus`, `total_amount`, `quantity`, `price`, `Oid`) VALUES
(12, '2024-12-08 07:41:54', 'cash', 'in process', 360, 0, 0, 1),
(12, '2024-12-09 03:54:52', 'AIRTEL', 'in process', 343, 0, 0, 2),
(12, '2024-12-09 04:31:18', 'cash', 'in process', 33, 0, 0, 3),
(12, '2024-12-09 04:50:37', 'cash', 'in process', 33, 0, 0, 4),
(12, '2024-12-09 05:05:32', 'AIRTEL', 'in process', 389, 0, 0, 5),
(12, '2024-12-09 05:10:25', 'AIRTEL', 'in process', 133, 0, 0, 6),
(12, '2024-12-09 05:15:08', 'MTN', 'in process', 382, 0, 0, 7),
(12, '2024-12-09 05:18:55', 'MTN', 'in process', 382, 0, 0, 8),
(12, '2024-12-09 05:20:20', 'cash', 'in process', 83, 0, 0, 9),
(12, '2024-12-09 05:22:07', 'AIRTEL', 'in process', 115, 0, 0, 11),
(12, '2024-12-09 05:31:41', 'AIRTEL', 'in process', 115, 0, 0, 12),
(12, '2024-12-09 05:33:50', 'AIRTEL', 'in process', 457, 0, 0, 13),
(12, '2024-12-09 06:23:53', 'cash', 'in process', 715, 0, 0, 14),
(12, '2024-12-09 07:00:53', 'cash', 'in process', 33, 0, 0, 15);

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
(15, 12, 1, '33');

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
('ANTIBIOTIC IS USED TO CURE EXTERNAL BACTERIA', 50, 'antibiotic.jpeg', 11),
('feosol', 33, 'feosol.jpeg', 12),
('levofem 500G IS AVILABLE ', 50, 'levofem.jpeg', 13),
('LINZO 200G is available 15 left', 60, 'Linzo.jpeg', 14),
('MANGANESE', 15, 'manganese.jpeg', 15),
('MANGANESE', 15, 'manganese.jpeg', 16);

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
(10, 11, 5, 5, 'nawa william', 'igiot', 'ururuuhdhdhdhd', '2024-12-09 07:42:35');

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
  `shippingAddress` longtext DEFAULT NULL,
  `shippingState` varchar(255) DEFAULT NULL,
  `shippingCity` varchar(255) DEFAULT NULL,
  `shippingPincode` int(11) DEFAULT NULL,
  `billingAddress` longtext DEFAULT NULL,
  `billingState` varchar(255) DEFAULT NULL,
  `billingCity` varchar(255) DEFAULT NULL,
  `billingPincode` int(11) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL,
  `Role` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `FullName`, `email`, `Phone_number`, `password`, `shippingAddress`, `shippingState`, `shippingCity`, `shippingPincode`, `billingAddress`, `billingState`, `billingCity`, `billingPincode`, `regDate`, `updationDate`, `Role`) VALUES
(12, 'WILLIAM NAWA KAMBOLE', 'WNAWA7403@GMAIL.COM', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-01 13:06:16', NULL, 'Admin'),
(13, 'gift mapena', 'giftmapena99@gmail.com', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 11:56:09', NULL, 'User'),
(14, 'WILLIAM NAWA KAMBOLE', 'clem@gmail.com', 972189510, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 13:18:17', NULL, 'User');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `location_tab`
--
ALTER TABLE `location_tab`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Oid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
  MODIFY `product_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
