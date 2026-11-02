-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2024 at 08:54 AM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trim`
--

-- --------------------------------------------------------

--
-- Table structure for table `annual_leave_histories`
--

CREATE TABLE `annual_leave_histories` (
  `id` int(11) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `of_year` int(11) DEFAULT NULL,
  `of_month` tinyint(3) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `amount` double NOT NULL DEFAULT '0' COMMENT 'Số dư đầu kỳ',
  `amount_increase` double NOT NULL DEFAULT '0' COMMENT 'Tăng trong tháng',
  `used_amount` double NOT NULL DEFAULT '0' COMMENT 'Giờ phép đã dùng trong tháng',
  `remain` double NOT NULL DEFAULT '0' COMMENT 'Số dư cuối kỳ',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `annual_leave_histories`
--

INSERT INTO `annual_leave_histories` (`id`, `user_id`, `of_year`, `of_month`, `note`, `amount`, `amount_increase`, `used_amount`, `remain`, `created_at`, `updated_at`) VALUES
(1, '240801-XUANLT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(2, '240801-THAONTT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(3, '240401-KIEUNVM', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(4, '240301-XUANHT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(5, '220818-NHUNGNT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(6, '220818-MINHHTT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(7, '230601-NHUNGT', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38'),
(8, '230412-MAIHTN', 2024, 8, NULL, 12, 0, 0, 12, '2024-10-13 16:34:39', '2024-10-13 18:49:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `annual_leave_histories`
--
ALTER TABLE `annual_leave_histories`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `annual_leave_histories`
--
ALTER TABLE `annual_leave_histories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
