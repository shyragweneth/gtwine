-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2026 at 03:21 AM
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
-- Database: `gtwine`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_first` varchar(50) DEFAULT NULL,
  `admin_last` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `encoded_by` int(11) NOT NULL,
  `date_added` datetime DEFAULT NULL,
  `status` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_first`, `admin_last`, `username`, `password`, `encoded_by`, `date_added`, `status`) VALUES
(1, 'admin', 'admin', 'admin', 'admin', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barangay`
--

CREATE TABLE `tbl_barangay` (
  `barangay_id` int(11) NOT NULL,
  `barangay_name` varchar(50) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_barangay`
--

INSERT INTO `tbl_barangay` (`barangay_id`, `barangay_name`, `city_id`, `date_added`, `encoded_by`, `status`) VALUES
(1, 'ALIJIS', 8, '2021-03-15', 0, 'Active'),
(2, 'BARANGAY 4', 8, '2021-03-17', 0, 'Active'),
(3, 'BATA', 8, '2021-03-27', 0, 'Active'),
(4, 'BANAGO', 8, '2021-03-27', 0, 'Active'),
(5, 'MANSILINGAN', 8, '2021-03-30', 0, 'Active'),
(6, 'MANSILINGAN', 10, '2021-03-30', 0, 'Active'),
(7, 'HANDUMANAN', 8, '2021-05-07', 0, 'Active'),
(8, 'ALANGILAN', 8, '2021-05-31', 0, 'Active'),
(9, 'TANGUB', 8, '2021-10-06', 0, 'Active'),
(10, 'CALUMANGAN', 9, '2025-12-13', 0, 'Active'),
(11, 'SINGCANG', 8, '2025-12-15', 0, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch`
--

CREATE TABLE `tbl_branch` (
  `branch_id` int(11) NOT NULL,
  `branch_name` varchar(50) DEFAULT NULL,
  `branch_number` varchar(50) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `barangay_id` int(11) DEFAULT NULL,
  `branch_street` varchar(100) DEFAULT NULL,
  `branch_image` varchar(300) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `long` varchar(50) DEFAULT NULL,
  `lat` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_branch`
--

INSERT INTO `tbl_branch` (`branch_id`, `branch_name`, `branch_number`, `city_id`, `barangay_id`, `branch_street`, `branch_image`, `date_added`, `encoded_by`, `status`, `long`, `lat`) VALUES
(12, 'SAN ROQUE BRANCH - TANGUB', '09876543210', 8, 9, 'Purok tumpok', '7fdc1a630c238af0815181f9faa190f5.jpg', '2025-12-13', 1, 'Active', '122.932766', '10.640627'),
(13, 'LACSON BRANCH', '09210562148', 8, 2, 'Purok 1', '1346488e514ccdd90c0af19360db6ca4.jpg', '2025-12-13', 1, 'Active', '122.953221', '10.676344'),
(14, 'GTWINE- GOLDEN FIELD', '09485957754', 8, 11, 'Singcang', '93629c28dc4811daf33dcc2cc1baaded.jpg', '2025-12-15', 1, 'Active', '122.939968', '10.649391');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branchinventory`
--

CREATE TABLE `tbl_branchinventory` (
  `branchInventory` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `branchInventory_quantity` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_branchinventory`
--

INSERT INTO `tbl_branchinventory` (`branchInventory`, `branch_id`, `product_id`, `branchInventory_quantity`) VALUES
(14, 12, 23, '70'),
(15, 12, 24, '89'),
(16, 12, 25, '0'),
(17, 12, 26, '0'),
(18, 12, 27, '0'),
(19, 12, 28, '0'),
(20, 12, 29, '0'),
(21, 12, 30, '0'),
(22, 12, 31, '0'),
(23, 12, 32, '0'),
(24, 12, 33, '0'),
(25, 12, 34, '0'),
(26, 12, 35, '0'),
(27, 12, 36, '0'),
(28, 12, 37, '0'),
(29, 12, 38, '0'),
(30, 12, 39, '0'),
(31, 12, 40, '0'),
(32, 12, 41, '0'),
(33, 12, 42, '0'),
(34, 13, 23, '19'),
(35, 13, 24, '2'),
(36, 13, 25, '49'),
(37, 13, 26, '0'),
(38, 13, 27, '20'),
(39, 13, 29, '0'),
(40, 13, 30, '20'),
(41, 13, 31, '12'),
(42, 13, 32, '10'),
(43, 13, 33, '10'),
(44, 13, 38, '0'),
(45, 13, 39, '30'),
(46, 13, 40, '0'),
(47, 13, 41, '0'),
(48, 13, 42, '10'),
(49, 14, 23, '10'),
(50, 14, 24, '0'),
(51, 14, 25, '0'),
(52, 14, 26, '0'),
(53, 14, 27, '0'),
(54, 14, 29, '0'),
(55, 14, 30, '0'),
(56, 14, 31, '0'),
(57, 14, 32, '20'),
(58, 14, 33, '0'),
(59, 14, 38, '0'),
(60, 14, 39, '0'),
(61, 14, 40, '0'),
(62, 14, 41, '0'),
(63, 14, 42, '0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branchstocks`
--

CREATE TABLE `tbl_branchstocks` (
  `stock_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `stock_quantity` varchar(50) DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `tbl_branchstocks`
--

INSERT INTO `tbl_branchstocks` (`stock_id`, `branch_id`, `product_id`, `stock_quantity`, `encoded_by`, `date_added`, `status`) VALUES
(4, 12, 23, '80', 1, '0000-00-00', 'Active'),
(5, 12, 24, '100', 1, '0000-00-00', 'Active'),
(6, 13, 25, '30', 1, '0000-00-00', 'Active'),
(7, 13, 25, '30', 1, '0000-00-00', 'Active'),
(8, 14, 32, '20', 1, '0000-00-00', 'Active'),
(9, 14, 23, '10', 1, '0000-00-00', 'Active'),
(10, 13, 24, '10', 1, '0000-00-00', 'Active'),
(11, 13, 30, '20', 1, '0000-00-00', 'Active'),
(12, 13, 33, '10', 1, '0000-00-00', 'Active'),
(13, 13, 42, '10', 1, '0000-00-00', 'Active'),
(14, 13, 31, '12', 1, '0000-00-00', 'Active'),
(15, 13, 32, '10', 1, '0000-00-00', 'Active'),
(16, 13, 39, '30', 1, '0000-00-00', 'Active'),
(17, 13, 27, '20', 1, '0000-00-00', 'Active'),
(18, 13, 23, '20', 1, '0000-00-00', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branchuser`
--

CREATE TABLE `tbl_branchuser` (
  `branchUser_id` int(11) NOT NULL,
  `branchUser_first` varchar(50) DEFAULT NULL,
  `branchUser_last` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_branchuser`
--

INSERT INTO `tbl_branchuser` (`branchUser_id`, `branchUser_first`, `branchUser_last`, `username`, `password`, `branch_id`, `date_added`, `encoded_by`, `status`) VALUES
(10, NULL, NULL, 'aron', 'aron', 12, '0000-00-00', 1, 'Active'),
(11, 'SHYRA', 'ARANETA', 'shyra', 'shyra', 12, '2025-12-13', 1, 'Active'),
(12, NULL, NULL, 'shyra', 'shy', 13, '0000-00-00', 1, 'Active'),
(13, NULL, NULL, 'Alexander', 'Alexander', 14, '0000-00-00', 1, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` varchar(50) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `total` varchar(50) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `done_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `customer_id`, `branch_id`, `product_id`, `quantity`, `price`, `total`, `date_added`, `status`, `done_date`) VALUES
(8, 6, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(10, 6, 12, 24, '1', '200', '200', '2025-12-15', 'Processing', '2026-01-03'),
(11, 6, 14, 23, '1', NULL, NULL, '2025-12-15', 'Processing', '2026-01-03'),
(14, 6, 12, 24, '10', '200', '2000', '2025-12-15', 'Processing', '2026-01-03'),
(15, 6, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(16, 6, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(17, 6, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(18, 6, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(20, 10, 13, 24, '5', '200', '1000', '2025-12-15', 'Paid', '2026-01-03'),
(22, 10, 13, 25, '1', '1640', '1640', '2025-12-15', 'Paid', '2026-01-03'),
(23, 11, 14, 23, '1', NULL, NULL, '2026-01-03', 'Processing', '2026-01-03'),
(24, 11, 13, 25, '3', '1640', '4920', '2026-01-03', 'Processing', '2026-01-03'),
(25, 11, 13, 24, '1', NULL, NULL, '2026-01-03', 'Processing', '2026-01-03'),
(29, 11, 13, 24, '1', '200', '200', '2026-01-03', 'Processing', '2026-01-03'),
(30, 11, 13, 24, '1', '200', '200', '2026-01-03', 'Processing', '2026-01-03'),
(31, 11, 13, 24, '1', '200', '200', '2026-01-03', 'Processing', '2026-01-03'),
(32, 11, 14, 23, '1', NULL, NULL, '2026-01-03', 'Processing', '2026-01-03'),
(33, 11, 14, 23, '1', NULL, NULL, '2026-01-03', 'Processing', '2026-01-03'),
(34, 11, 13, 23, '1', '1500', '1500', '2026-01-03', 'Processing', '2026-01-03'),
(35, 11, 13, 25, '2', '1640', '3280', '2026-01-03', 'Paid', '2026-01-03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) DEFAULT NULL,
  `category_image` varchar(300) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`, `category_image`, `date_added`, `encoded_by`, `status`) VALUES
(4, 'RUM', 'f05e716c4268ea5fe895bd4ba499304a.jpg', '2022-02-21', 0, 'Active'),
(5, 'GIN', '2f3ccb35acc82a0afe009d54c998d256.jpg', '2022-02-22', 0, 'Active'),
(6, 'BRANDY', 'd47d6f358bba98670d2cdee8046a8e77.jpg', '2022-02-23', 0, 'Active'),
(7, 'WHISKEY', '39846c45b226dcc64a6edd16ce18fa8a.jpg', '2025-12-13', 0, 'Active'),
(8, 'BEER', '8930bfaa5ecfa109ae1f722b888e9915.jpg', '2025-12-13', 0, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_city`
--

CREATE TABLE `tbl_city` (
  `city_id` int(11) NOT NULL,
  `city_name` varchar(50) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_city`
--

INSERT INTO `tbl_city` (`city_id`, `city_name`, `date_added`, `encoded_by`, `status`) VALUES
(8, 'BACOLOD', '2021-03-15', 0, 'Active'),
(9, 'BAGO', '2021-03-27', 0, 'Active'),
(10, 'TALISAY', '2021-03-30', 0, 'Active'),
(11, 'SILAY', '2021-05-07', 0, 'Active'),
(12, 'PONTEVEDRA', '2021-10-06', 0, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customers`
--

CREATE TABLE `tbl_customers` (
  `customer_id` int(11) NOT NULL,
  `customer_first` varchar(50) DEFAULT NULL,
  `customer_last` varchar(50) DEFAULT NULL,
  `customer_number` varchar(50) DEFAULT NULL,
  `customer_email` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `twofa_secret` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_customers`
--

INSERT INTO `tbl_customers` (`customer_id`, `customer_first`, `customer_last`, `customer_number`, `customer_email`, `username`, `password`, `date_added`, `encoded_by`, `status`, `twofa_secret`) VALUES
(1, 'customer', 'customer', '09632188732', 'test@gmail.com', 'customer', 'customer', '2022-02-22', NULL, 'Active', NULL),
(2, 'James', 'Ausente', '04894065465', 'sample@gmail.com', 'james', 'james', '2025-12-13', NULL, 'Active', '2B7XWA5BQZOLUDDN'),
(6, 'Sean', 'Pongasi', '09266874593', 'sean@gmail.com', 'Sean', '12345', '2025-12-15', NULL, 'Active', 'CPZHCAJDO7TMUXWM'),
(7, 'Sheila', 'Villarias', '0956487952', 'sheila@gmail.com', 'Sheila', '123456', '2025-12-15', NULL, 'Pending', '5SUEWOUI6T3NPTTR'),
(8, 'Jellian', 'Agero', '02159529952', 'jellian@gmail.com', 'jellian', '0123', '2025-12-15', NULL, 'Pending', 'WQC76RLPRHD34YH2'),
(9, 'Benedict', 'Rojas', '0123456789', 'benedict@gmail.com', 'benedict', 'benedict', '2025-12-15', NULL, 'Active', 'SHOLZUGFJZRZSJCK'),
(10, 'Kaila', 'Palomata', '0958746595', 'kaila@gmail.com', 'kaila', 'kaila', '2025-12-15', NULL, 'Active', 'R2KGE3JHQCHPK5Y7'),
(11, 'Ivan', 'Patricio', '09467461398', 'ivanpatricio05@gmail.com', 'ivan', 'ivan', '2026-01-03', NULL, 'Active', 'PXZKYAI5CC245GGC');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory`
--

CREATE TABLE `tbl_inventory` (
  `inventory_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `inventory_quantity` varchar(50) DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_inventory`
--

INSERT INTO `tbl_inventory` (`inventory_id`, `product_id`, `inventory_quantity`, `encoded_by`, `date_added`) VALUES
(10, 23, '70', 0, '2025-12-13'),
(11, 24, '390', 0, '2025-12-13'),
(12, 25, '0', 0, '2025-12-13'),
(13, 26, '20', 0, '2025-12-13'),
(14, 27, '180', 0, '2025-12-13'),
(15, 28, '0', 0, '2025-12-13'),
(16, 29, '50', 0, '2025-12-13'),
(17, 30, '10', 0, '2025-12-13'),
(18, 31, '38', 0, '2025-12-13'),
(19, 32, '0', 0, '2025-12-13'),
(20, 33, '20', 0, '2025-12-13'),
(21, 34, '0', 0, '2025-12-13'),
(22, 35, '0', 0, '2025-12-13'),
(23, 36, '0', 0, '2025-12-13'),
(24, 37, '0', 0, '2025-12-13'),
(25, 38, '30', 0, '2025-12-13'),
(26, 39, '20', 0, '2025-12-13'),
(27, 40, '15', 0, '2025-12-13'),
(28, 41, '100', 0, '2025-12-13'),
(29, 42, '190', 0, '2025-12-13');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_tracking`
--

CREATE TABLE `tbl_order_tracking` (
  `tracking_id` int(11) NOT NULL,
  `paymentHead_id` int(11) NOT NULL,
  `tracking_code` varchar(50) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order_tracking`
--

INSERT INTO `tbl_order_tracking` (`tracking_id`, `paymentHead_id`, `tracking_code`, `customer_id`, `branch_id`, `status`, `date_added`) VALUES
(1, 10, 'TRK-C1C0CE3BED', 6, 12, 'pending', '2025-12-15 02:01:03'),
(2, 11, 'TRK-017C4C44BC', 6, 14, 'pending', '2025-12-15 02:20:50'),
(3, 12, 'TRK-05A16CC832', 6, 13, 'pending', '2025-12-15 03:18:38'),
(4, 13, 'TRK-E3170CC609', 6, 0, 'pending', '2025-12-15 03:21:18'),
(5, 14, 'TRK-EE64ECDE17', 6, 13, 'pending', '2025-12-15 03:29:58'),
(6, 15, 'TRK-B38EAF75F6', 6, 12, 'pending', '2025-12-15 03:33:09'),
(7, 16, 'TRK-95F2D1B183', 6, 13, 'pending', '2025-12-15 03:49:03'),
(8, 17, 'TRK-DD6D94ECDD', 6, 13, 'pending', '2025-12-15 03:50:53'),
(9, 18, 'TRK-898C4AC902', 6, 13, 'pending', '2025-12-15 03:54:02'),
(10, 19, 'TRK-542521BD53', 6, 13, 'pending', '2025-12-15 03:57:28'),
(11, 20, 'TRK-5ED5D88E55', 10, 13, 'pending', '2025-12-15 07:06:30'),
(12, 21, 'TRK-2E2993BE7B', 10, 13, 'pending', '2025-12-15 07:09:41'),
(13, 22, 'TRK-D74E332200', 11, 14, 'pending', '2026-01-03 05:13:01'),
(14, 23, 'TRK-D414D5724C', 11, 13, 'pending', '2026-01-03 05:15:16'),
(15, 24, 'TRK-BAFB3A0548', 11, 13, 'pending', '2026-01-03 05:30:28'),
(16, 25, 'TRK-BE8BEEFDD9', 11, 13, 'pending', '2026-01-03 05:32:39'),
(17, 26, 'TRK-E3280E0A67', 11, 13, 'pending', '2026-01-03 05:34:30'),
(18, 27, 'TRK-28907D9436', 11, 13, 'pending', '2026-01-03 05:37:14'),
(19, 28, 'TRK-848F62071C', 11, 13, 'pending', '2026-01-03 05:45:41'),
(20, 29, 'TRK-D73426378B', 11, 13, 'pending', '2026-01-03 05:47:54'),
(21, 30, 'TRK-D2167065E1', 11, 14, 'pending', '2026-01-03 05:54:13'),
(22, 31, 'TRK-F94B99F7CE', 11, 14, 'pending', '2026-01-03 05:56:21'),
(23, 32, 'TRK-F2E07B9478', 11, 13, 'pending', '2026-01-03 06:27:48'),
(24, 33, 'TRK-FA06908397', 11, 13, 'pending', '2026-01-03 06:29:24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_paymentbody`
--

CREATE TABLE `tbl_paymentbody` (
  `paymentBody_id` int(11) NOT NULL,
  `paymentHead_id` int(11) DEFAULT NULL,
  `cart_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_paymentbody`
--

INSERT INTO `tbl_paymentbody` (`paymentBody_id`, `paymentHead_id`, `cart_id`) VALUES
(5, 7, 8),
(8, 10, 10),
(9, 11, 11),
(12, 15, 14),
(13, 16, 15),
(14, 17, 16),
(15, 18, 17),
(16, 19, 18),
(17, 20, 20),
(18, 21, 22),
(19, 22, 23),
(20, 23, 24),
(24, 27, 29),
(25, 28, 30),
(26, 29, 31),
(27, 30, 32),
(28, 31, 33),
(29, 32, 34),
(30, 33, 35);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_paymenthead`
--

CREATE TABLE `tbl_paymenthead` (
  `paymentHead_id` int(11) NOT NULL,
  `payment_code` varchar(50) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `total` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `delivery_address` varchar(300) DEFAULT NULL,
  `long` varchar(50) DEFAULT NULL,
  `lat` varchar(50) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `pick_date` date DEFAULT NULL,
  `pick_time` time DEFAULT NULL,
  `approve_by` int(11) DEFAULT NULL,
  `approve_date` date DEFAULT NULL,
  `receive_by` int(11) DEFAULT NULL,
  `receive_date` date DEFAULT NULL,
  `sales_day` varchar(50) DEFAULT NULL,
  `sales_month` varchar(50) DEFAULT NULL,
  `sales_year` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_paymenthead`
--

INSERT INTO `tbl_paymenthead` (`paymentHead_id`, `payment_code`, `customer_id`, `branch_id`, `total`, `status`, `delivery_address`, `long`, `lat`, `date_added`, `pick_date`, `pick_time`, `approve_by`, `approve_date`, `receive_by`, `receive_date`, `sales_day`, `sales_month`, `sales_year`) VALUES
(7, 'RES20251215024515', 6, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-16', '09:45:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(10, 'RES20251215030103', 6, 12, '250', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '02:00:00', 11, '2025-12-15', 11, '2025-12-15', '15', '12', '2025'),
(11, 'RES20251215032050', 6, 14, '1550', 'Pending', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '02:20:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'RES20251215042118', 6, 0, '50', 'Pending', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '03:18:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'RES20251215043309', 6, 12, '1950', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '13:33:00', 10, '2025-12-15', 11, '2025-12-15', '15', '12', '2025'),
(16, 'RES20251215044903', 6, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '15:52:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(17, 'RES20251215045053', 6, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '15:54:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(18, 'RES20251215045402', 6, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '14:56:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(19, 'RES20251215045728', 6, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '02:57:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(20, 'RES20251215080630', 10, 13, '1050', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '19:11:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(21, 'RES20251215080941', 10, 13, '1690', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2025-12-15', '2025-12-15', '20:13:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(22, 'RES20260103061301', 11, 14, '1550', 'Pending', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '17:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'RES20260103061516', 11, 13, '4674', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '18:15:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(27, 'RES20260103063714', 11, 13, '250', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '13:37:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(28, 'RES20260103064541', 11, 13, '250', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '13:45:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(29, 'RES20260103064754', 11, 13, '250', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '13:47:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(30, 'RES20260103065413', 11, 14, '1550', 'Pending', 'Purok Gaisano Brgy Alijis Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '13:54:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 'RES20260103065621', 11, 14, '1550', 'Pending', 'San Dionisio Subd Brgy Granada Bacolod City', NULL, NULL, '2026-01-03', '2026-01-05', '13:56:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 'RES20260103072748', 11, 13, '1550', 'Sales', 'Purok Gaisano Brgy Alijis Bacolod City', '122.6022720336914', '10.670729697573023', '2026-01-03', '2026-01-03', '14:26:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026'),
(33, 'RES20260103072924', 11, 13, '3116', 'Sales', 'San Dionisio Subd Brgy Granada Bacolod City', '123.01971495975951', '10.668399617609067', '2026-01-03', '2026-01-05', '14:29:00', 12, '2026-01-03', 12, '2026-01-03', '03', '01', '2026');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_price`
--

CREATE TABLE `tbl_price` (
  `price_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `date_added` varchar(50) DEFAULT NULL,
  `encoded_by` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(50) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_price` varchar(100) DEFAULT NULL,
  `product_measure` varchar(100) DEFAULT NULL,
  `product_image` varchar(300) DEFAULT NULL,
  `product_desc` text DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `category_id`, `product_price`, `product_measure`, `product_image`, `product_desc`, `date_added`, `encoded_by`, `status`) VALUES
(23, 'CITADELLE', 5, '1500', '750', '024a465cf282c04e5b022910c796020c.jpg', 'Makhubog', '2025-12-13', 0, 'Active'),
(24, 'TANDUAY', 4, '200', '750', '041c4c34bfef4b21caa1cfdf1330b642.jpg', 'mhg hg hjg', '2025-12-13', 0, 'Active'),
(25, 'CHIVAS REGAL', 7, '1640', '700', '4a3fa1ca1b37b46a87da512afbb31f7f.jpg', 'Chivas Regal is a premium Scotch whisky, most famously the 12-Year-Old, known for its exceptional smoothness and balanced richness, blending malt and grain whiskies aged in oak for notes of honey, vanilla, ripe apples, hazelnut, and butterscotch, with a lingering, sweet finish, embodying tradition with modern sophistication.', '2025-12-13', 0, 'Active'),
(26, 'BLUE LABEL', 7, '9625', '750', '6cdef5f457bcd27a1b502a298ddadc67.jpg', 'A \"Blue Label\" product description, most famously for Johnnie Walker Blue Label Scotch, highlights its ultra-premium, luxurious nature as a blend of rare, hand-selected casks, offering exceptional smoothness with complex notes of honey, dried fruits, vanilla, dark chocolate, and a subtle, lingering smoke, perfect for significant celebrations or discerning connoisseurs seeking a truly distinguished experience. ', '2025-12-13', 0, 'Active'),
(27, 'CORONA EXTRA', 8, '119', '330', 'cafb798561e675cce1e55a0f1a1ed611.jpg', 'Corona Extra is a crisp, pale golden Mexican lager known for its smooth, refreshing taste with hints of honey and malt, balanced between lighter domestic beers and heavier European imports, best served ice-cold with a lime wedge to enhance its citrus notes.', '2025-12-13', 0, 'Active'),
(29, 'BANAYAD', 7, '3199', '700', '240366998eac55636c2097e17807d69e.jpg', 'Crafted in Scotland, poured with pride in the Philippines. Pidols Banayad Whisky—distilled in the homeland of fine whisky, made to honor a Filipino legend.', '2025-12-13', 0, 'Active'),
(30, 'TAKETSURU', 7, '3530', '700', '7a34a28a888960d0ec7a9059701bf5db.jpg', 'The Nikka Taketsuru Pure Malt is a Japanese blended malt whisky, a signature expression that pays tribute to Nikkas founder and the father of Japanese whisky, Masataka Taketsuru. It is known for its exquisite balance of elegant softness, deep complexity, and harmonious flavor profile. ', '2025-12-13', 0, 'Active'),
(31, 'GOLD LABEL', 7, '2299', '750', 'f25a6c953cdaea74d287d0b39617df5e.jpg', 'Johnnie Walker Gold Label Reserve is a luxurious, creamy, honeyed blended Scotch whisky known for its balance of sweet fruits, vanilla, and a subtle smoky finish, perfect for celebrations, featuring notes of honey, toffee, and oak, often enjoyed neat or with mixers for a rich, indulgent experience.', '2025-12-13', 0, 'Active'),
(32, 'FOUR PILLARS', 5, '2849', '700', 'ad1bb00bfcb32e26c92677e56f191503.jpg', 'Four Pillars is an Australian gin distillery that bases all of its products around its core philosophy, also known as its \"four pillars\": the still, the water, the botanicals, and love. ', '2025-12-13', 0, 'Active'),
(33, 'LUXARDO', 5, '1099', '700', 'f3a8c5597fbe8b44b440435c0eee97e9.jpg', '  Luxardo London Dry Gin is the result of an accurate selection of nine botanicals such as juniper, coriander, iris, angelica, licorice, cinchona, cinnamon, cardamom and bitter oranges left in alcoholic infusion for twenty-four hours in our traditional copper pot stills before distillation. ', '2025-12-13', 0, 'Active'),
(38, 'CADENSHEAD ', 5, '1550', '700', 'a927cfa3fce3f0e5e8446ed606a938e6.jpg', 'Cadenheads Old Raj Gin is a distinctive, premium Scottish gin known for its saffron infusion, giving it a pale yellow tint and spicy, aromatic profile with juniper, citrus, coriander, and hints of aniseed or paprika', '2025-12-13', 0, 'Active'),
(39, 'DON PAPA', 4, '1370', '700', '727b659607b493def3780c949680480d.jpg', 'A premium, single-island rum from the Philippines, Don Papa is created on the foothills of the active volcano Mt. Kanlaon where the finest sugarcane is milled to create sweet, rich black gold molasses. After harvest, Don Papa is blended to perfection before coming together in an alchemy of magic in its bottle.', '2025-12-13', 0, 'Active'),
(40, 'BONIFACIO LEGACY ', 4, '1149', '750', 'df6044bcf7712213b3ff0c352a3e5ec1.jpg', 'Bonifacio Rum, from the Philippines oldest distillery Destileria Limtuaco, honors founder Bonifacio Limtuaco with a craft pot-still spirit line, featuring three expressions: White unaged, grassy, tropical fruit, high-proof for cocktails, Aged bourbon cask-matured with oak, spice, vanilla, for sipping, and Legacy Blend pot & column still mix with chocolate, raisin notes for versatility.', '2025-12-13', 0, 'Active'),
(41, 'BACARDI SUPERIOR WHITE ', 4, '749', '750', '2e78ef9dfcf7686b1f52c0e193aa0a45.jpg', 'Bacardi Superior White Rum is a light, crisp, and smooth white rum, famous for its subtle floral and fruity notes citrus, vanilla, almond and clean finish, making it the worlds most popular mixer for classic cocktails like Mojitos, Daiquiris, and Cuba Libres, designed to blend seamlessly without overpowering other flavors. ', '2025-12-13', 0, 'Active'),
(42, 'HEINEKEN', 8, '90', '330', '63d878ce44fc2a25a8572eb15da5bed4.jpg', 'Heineken is a world-renowned premium pale lager, brewed with just three natural ingredients: water, malted barley, and hops, plus their signature Heineken A-yeast for a distinct fruity note.', '2025-12-13', 0, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stockrequest`
--

CREATE TABLE `tbl_stockrequest` (
  `request_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` varchar(50) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_stockrequest`
--

INSERT INTO `tbl_stockrequest` (`request_id`, `branch_id`, `product_id`, `quantity`, `date_added`, `encoded_by`, `status`) VALUES
(4, 12, 23, '80', '2025-12-13', 10, 'Approved'),
(5, 12, 24, '100', '2025-12-13', 10, 'Approved'),
(6, 13, 25, '30', '2025-12-13', 12, 'Approved'),
(7, 14, 23, '10', '2025-12-15', 13, 'Approved'),
(8, 14, 32, '20', '2025-12-15', 13, 'Approved'),
(9, 13, 41, NULL, '2025-12-15', 12, 'Pending'),
(10, 13, 29, NULL, '2025-12-15', 12, 'Pending'),
(11, 13, 26, NULL, '2025-12-15', 12, 'Pending'),
(12, 13, 40, NULL, '2025-12-15', 12, 'Pending'),
(13, 13, 38, NULL, '2025-12-15', 12, 'Pending'),
(14, 13, 23, '20', '2025-12-15', 12, 'Approved'),
(15, 13, 27, '20', '2025-12-15', 12, 'Approved'),
(16, 13, 39, '30', '2025-12-15', 12, 'Approved'),
(17, 13, 32, '10', '2025-12-15', 12, 'Approved'),
(18, 13, 31, '12', '2025-12-15', 12, 'Approved'),
(19, 13, 42, '10', '2025-12-15', 12, 'Approved'),
(20, 13, 33, NULL, '2025-12-15', 12, 'Pending'),
(21, 13, 33, '10', '2025-12-15', 12, 'Approved'),
(22, 13, 30, '20', '2025-12-15', 12, 'Approved'),
(23, 13, 24, '10', '2025-12-15', 12, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stocks`
--

CREATE TABLE `tbl_stocks` (
  `stock_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `stock_quantity` varchar(50) DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_stocks`
--

INSERT INTO `tbl_stocks` (`stock_id`, `product_id`, `supplier_id`, `stock_quantity`, `encoded_by`, `date_added`) VALUES
(17, 23, 6, '150', 0, '2025-12-13'),
(18, 23, 6, '30', 0, '2025-12-13'),
(19, 24, 6, '500', 0, '2025-12-13'),
(20, 41, 6, '100', 0, '2025-12-13'),
(21, 29, 6, '50', 0, '2025-12-13'),
(22, 26, 6, '20', 0, '2025-12-13'),
(23, 40, 6, '15', 0, '2025-12-13'),
(24, 38, 6, '30', 0, '2025-12-13'),
(25, 25, 6, '60', 0, '2025-12-13'),
(26, 27, 7, '200', 0, '2025-12-13'),
(27, 39, 6, '50', 0, '2025-12-13'),
(28, 32, 6, '30', 0, '2025-12-13'),
(29, 31, 6, '50', 0, '2025-12-13'),
(30, 42, 6, '200', 0, '2025-12-13'),
(31, 33, 6, '30', 0, '2025-12-13'),
(32, 30, 7, '30', 0, '2025-12-13');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(50) DEFAULT NULL,
  `supplier_number` varchar(50) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `barangay_id` int(11) DEFAULT NULL,
  `supplier_street` varchar(50) DEFAULT NULL,
  `encoded_by` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`supplier_id`, `supplier_name`, `supplier_number`, `city_id`, `barangay_id`, `supplier_street`, `encoded_by`, `date_added`, `status`) VALUES
(6, 'SAMPLE SUPPLIER', '12312', 8, 4, 'sample', 0, '2021-05-24', 'Active'),
(7, 'SAMPLE SUPPLIER 2', '432342 34 23', 8, 9, 'asda sda sd asd', 0, '2021-10-06', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `unique_id` int(11) NOT NULL DEFAULT 0,
  `username` varchar(50) NOT NULL DEFAULT '0',
  `password` varchar(50) NOT NULL DEFAULT '0',
  `role_id` int(11) NOT NULL DEFAULT 0,
  `branch_id` int(11) NOT NULL DEFAULT 0,
  `status` varchar(50) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `unique_id`, `username`, `password`, `role_id`, `branch_id`, `status`) VALUES
(10, 10, 'aron', 'aron', 1, 12, 'Active'),
(11, 1, 'admin', 'admin', 0, 0, 'Active'),
(12, 11, 'shyra', 'shyra', 1, 12, 'Active'),
(13, 12, 'shyra', 'shy', 1, 13, 'Active'),
(14, 13, 'Alexander', '12345', 1, 14, 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_barangay`
--
ALTER TABLE `tbl_barangay`
  ADD PRIMARY KEY (`barangay_id`);

--
-- Indexes for table `tbl_branch`
--
ALTER TABLE `tbl_branch`
  ADD PRIMARY KEY (`branch_id`);

--
-- Indexes for table `tbl_branchinventory`
--
ALTER TABLE `tbl_branchinventory`
  ADD PRIMARY KEY (`branchInventory`);

--
-- Indexes for table `tbl_branchstocks`
--
ALTER TABLE `tbl_branchstocks`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_branchuser`
--
ALTER TABLE `tbl_branchuser`
  ADD PRIMARY KEY (`branchUser_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_city`
--
ALTER TABLE `tbl_city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `tbl_customers`
--
ALTER TABLE `tbl_customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD PRIMARY KEY (`inventory_id`);

--
-- Indexes for table `tbl_order_tracking`
--
ALTER TABLE `tbl_order_tracking`
  ADD PRIMARY KEY (`tracking_id`);

--
-- Indexes for table `tbl_paymentbody`
--
ALTER TABLE `tbl_paymentbody`
  ADD PRIMARY KEY (`paymentBody_id`);

--
-- Indexes for table `tbl_paymenthead`
--
ALTER TABLE `tbl_paymenthead`
  ADD PRIMARY KEY (`paymentHead_id`);

--
-- Indexes for table `tbl_price`
--
ALTER TABLE `tbl_price`
  ADD PRIMARY KEY (`price_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_stockrequest`
--
ALTER TABLE `tbl_stockrequest`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `tbl_stocks`
--
ALTER TABLE `tbl_stocks`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_barangay`
--
ALTER TABLE `tbl_barangay`
  MODIFY `barangay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_branch`
--
ALTER TABLE `tbl_branch`
  MODIFY `branch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_branchinventory`
--
ALTER TABLE `tbl_branchinventory`
  MODIFY `branchInventory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_branchstocks`
--
ALTER TABLE `tbl_branchstocks`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_branchuser`
--
ALTER TABLE `tbl_branchuser`
  MODIFY `branchUser_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_city`
--
ALTER TABLE `tbl_city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_customers`
--
ALTER TABLE `tbl_customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_order_tracking`
--
ALTER TABLE `tbl_order_tracking`
  MODIFY `tracking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_paymentbody`
--
ALTER TABLE `tbl_paymentbody`
  MODIFY `paymentBody_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_paymenthead`
--
ALTER TABLE `tbl_paymenthead`
  MODIFY `paymentHead_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_price`
--
ALTER TABLE `tbl_price`
  MODIFY `price_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_stockrequest`
--
ALTER TABLE `tbl_stockrequest`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_stocks`
--
ALTER TABLE `tbl_stocks`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
