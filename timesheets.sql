-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2024 at 03:28 AM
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
-- Table structure for table `timesheets`
--

CREATE TABLE `timesheets` (
  `id` int(11) NOT NULL,
  `departmentid` int(11) DEFAULT NULL,
  `userid` varchar(20) DEFAULT NULL,
  `ofmonth` int(11) DEFAULT NULL,
  `ofyear` int(11) DEFAULT NULL,
  `workdays` int(11) NOT NULL DEFAULT '0' COMMENT 'Công thực tế (ngày) ',
  `ot_150_hours` double NOT NULL DEFAULT '0' COMMENT 'Số giờ TC x1.5　',
  `ot_200_hours` double NOT NULL DEFAULT '0',
  `ot_meal` int(11) NOT NULL DEFAULT '0' COMMENT 'Số phần cơm TC',
  `child_allowance` int(11) NOT NULL DEFAULT '0' COMMENT 'Chế độ cho NLĐ có con nhỏ dưới 1T (tiếng)',
  `total_leave` double NOT NULL DEFAULT '0' COMMENT 'Số ngày nghỉ trong tháng',
  `annual_remain` double NOT NULL DEFAULT '0',
  `woman_leave_remain` double NOT NULL DEFAULT '0',
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `timesheets`
--

INSERT INTO `timesheets` (`id`, `departmentid`, `userid`, `ofmonth`, `ofyear`, `workdays`, `ot_150_hours`, `ot_200_hours`, `ot_meal`, `child_allowance`, `total_leave`, `annual_remain`, `woman_leave_remain`, `note`) VALUES
(0, NULL, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, NULL, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 7, 17, 0.3125, NULL),
(0, NULL, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, NULL, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, NULL, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, NULL, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, NULL, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, NULL, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, NULL, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, NULL, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, NULL, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, NULL, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, NULL, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, NULL, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6.5, 1, 0, NULL),
(0, NULL, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, NULL, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, NULL, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, NULL, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, NULL, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, NULL, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL),
(0, NULL, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, NULL, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 7, 17, 0.3125, NULL),
(0, NULL, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, NULL, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, NULL, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, NULL, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, NULL, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, NULL, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, NULL, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, NULL, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, NULL, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, NULL, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, NULL, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, NULL, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6.5, 1, 0, NULL),
(0, NULL, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, NULL, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, NULL, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, NULL, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, NULL, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, NULL, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL),
(0, NULL, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, NULL, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 7, 17, 0.3125, NULL),
(0, NULL, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, NULL, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, NULL, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, NULL, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, NULL, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, NULL, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, NULL, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, NULL, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, NULL, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, NULL, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, NULL, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, NULL, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6.5, 1, 0, NULL),
(0, NULL, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, NULL, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, NULL, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, NULL, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, NULL, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, NULL, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL),
(0, 1003, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, 2, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 7, 17, 0.3125, NULL),
(0, 3, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, 1003, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, 1003, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, 5, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, 1003, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, 1003, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, 1003, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, 1003, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, 1003, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, 1003, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, 5, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, 1003, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6.5, 1, 0, NULL),
(0, 1003, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, 1003, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, 1003, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, 3, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, 1003, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, 1003, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL),
(0, 1003, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, 2, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 6, 17, 0.3125, NULL),
(0, 3, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, 1003, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, 1003, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, 5, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, 1003, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, 1003, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, 1003, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, 1003, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, 1003, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, 1003, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, 5, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, 1003, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0, NULL),
(0, 1003, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, 1003, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, 1003, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, 3, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, 1003, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, 1003, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL),
(0, 1003, '210701-ANVN', 9, 2024, 8, 0, 0, 0, 0, 17, 10, 0, NULL),
(0, 2, '211025-THAONTT', 9, 2024, 18, 49, 0, 0, 0, 6, 17, 0.3125, NULL),
(0, 3, '211101-KELV', 9, 2024, 19, 19, 0, 0, 0, 6, 9, 0, NULL),
(0, 1003, '220818-MINHHTT', 9, 2024, 17, 0, 0, 0, 0, 9.5, 9, 0.875, NULL),
(0, 1003, '220818-NHUNGNT', 9, 2024, 19, 20, 0, 0, 0, 8, 14, 1.5625, NULL),
(0, 5, '221116-HANDN', 9, 2024, 18, 41, 0, 0, 0, 7, 11, 1.375, NULL),
(0, 1003, '230201-MYDTK', 9, 2024, 0, 0, 0, 0, 0, 25, 1, 1.125, NULL),
(0, 1003, '230201-PHUONGLTT', 9, 2024, 19, 0, 0, 0, 0, 6, 2, 0.625, NULL),
(0, 1003, '230216-HANGNT', 9, 2024, 16, 0, 0, 0, 0, 9.5, 8, 1.6875, NULL),
(0, 1003, '230222-THOATTK', 9, 2024, 19, 0, 0, 0, 0, 6.5, 2, 0.5625, NULL),
(0, 1003, '230301-HANGNC', 9, 2024, 18, 0, 0, 0, 0, 7.5, 3, 1.1875, NULL),
(0, 1003, '230412-MAIHTN', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0.5, NULL),
(0, 5, '230601-NHUNGT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.625, NULL),
(0, 1003, '240221-KHUONGDN', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0, NULL),
(0, 1003, '240301-XUANHT', 9, 2024, 18, 0, 0, 0, 0, 8, 4, 1.3125, NULL),
(0, 1003, '240401-KIEUNVM', 9, 2024, 19, 0, 0, 0, 0, 6, 3, 1.125, NULL),
(0, 1003, '240401-THANGDV', 9, 2024, 19, 0, 0, 0, 0, 7, 2, 0, NULL),
(0, 3, '240801-THAONTT', 9, 2024, 19, 0, 0, 0, 0, 6, 1, 0.375, NULL),
(0, 1003, '240801-XUANLT', 9, 2024, 17, 0, 0, 0, 0, 8, 1, 0.375, NULL),
(0, 1003, '240826-NHANNH', 9, 2024, 17, 0, 0, 0, 0, 8, 0, 0, NULL);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
