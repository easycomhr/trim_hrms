-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2018 at 05:55 AM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.5.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fullpackage_hcm`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblcandidateworkinghistory`
--

CREATE TABLE `tblcandidateworkinghistory` (
  `candidateworkinghistoryid` int(11) UNSIGNED NOT NULL,
  `candidateid` varchar(20) NOT NULL DEFAULT '',
  `companyname` varchar(100) DEFAULT NULL,
  `companyaddress` varchar(100) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `lastsalary` double DEFAULT NULL,
  `workfrom` date NOT NULL DEFAULT '0000-00-00' COMMENT 'fromtime in Time data type',
  `workto` date DEFAULT NULL,
  `reasontoretire` varchar(50) DEFAULT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `insertpointoftime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tblcandidateworkinghistory`
--

INSERT INTO `tblcandidateworkinghistory` (`candidateworkinghistoryid`, `candidateid`, `companyname`, `companyaddress`, `position`, `lastsalary`, `workfrom`, `workto`, `reasontoretire`, `comment`, `insertpointoftime`) VALUES
(1, '001871', '', '1212', '1212', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 08:58:23'),
(2, '001871', '', '1212', '1212', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 09:01:49'),
(3, '001868', '1212', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 09:08:13'),
(4, '001868', '', '1212', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 09:16:18'),
(5, '001865', 'aaa', 'â', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 09:17:47'),
(6, '001865', '', 'aa', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 09:17:54'),
(7, '001862', 'Châu', '1', '1', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:00:05'),
(8, '001861', 'Châu', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:03:47'),
(9, '001851', '', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:09:10'),
(10, '001875', '', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:15:27'),
(11, '001873', 'Chaau', 'Chaau', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:16:08'),
(12, '001863', 'Chaau', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 10:16:57'),
(13, '001842', '', '', '', 0, '2016-07-21', '2016-07-21', '', NULL, '2016-07-21 11:27:29'),
(14, '001878', 'Phu Hoang Corporation - Taxi Tien Sa', '', 'ISO Consultant', 0, '2015-06-01', '2015-12-01', 'Part-time job', NULL, '2016-07-21 13:24:40'),
(15, '001878', 'Start-up business', '', 'Owner', 0, '2015-11-01', '2016-04-01', '', NULL, '2016-07-21 13:25:24'),
(16, '001877', 'Dinh Thien Ltd', '', 'Export  Executive', 0, '2010-08-01', '2011-06-01', 'The work environment did not satisfy ne', NULL, '2016-07-21 13:28:17'),
(17, '001877', 'Hency Transportation Ltd', '', 'Export Docs Staff', 0, '2011-08-01', '2016-07-01', 'Want to look for a chance for career path', NULL, '2016-07-21 13:28:45'),
(18, '001876', 'Global Logistics Co.', '', 'Sales executive', 0, '2011-05-01', '2012-12-01', 'not suitable for this job', NULL, '2016-07-21 13:31:26'),
(19, '001876', 'Collyer Shipping Lines', '', 'Export-Import Document', 0, '2013-03-01', '2014-07-01', 'would like to join more professional environment', NULL, '2016-07-21 13:31:53'),
(20, '001876', 'APL Logistics Vietnem Ltd', '', 'Customer Service Representative', 0, '2014-08-01', '2016-07-01', 'want to change the working environment', NULL, '2016-07-21 13:32:21'),
(21, '001880', 'Jiar Shop', '', 'Sale assistant', 0, '2015-05-01', '2015-07-01', 'Busy studying', NULL, '2016-07-25 02:47:31'),
(22, '001880', 'Tubycatu Clothing Store', '', 'Sale assistant', 0, '2015-11-01', '2016-02-01', 'Busy studying', NULL, '2016-07-25 02:50:16'),
(23, '001880', 'VinGroup Company', '', 'Sale assistant', 0, '2016-02-01', '2016-04-01', 'Busy studying', NULL, '2016-07-25 02:51:30'),
(24, '001884', 'Nissei Electric Vietnam', '', 'Import/Export Staff', 0, '2016-02-01', '2016-05-01', '', NULL, '2016-07-29 03:06:23'),
(25, '001885', 'Smart Link Logistics', '', 'Sales Executive', 0, '2014-09-01', '2016-07-01', '', NULL, '2016-07-29 03:21:45'),
(26, '001885', 'Van Xuan Inter Corp', '', 'Forwarder Staff', 0, '2013-07-01', '2014-06-01', '', NULL, '2016-07-29 03:26:52'),
(27, '001885', 'Fluid power and controls', '', 'Assistance to Export - Import Manager', 0, '2013-03-01', '2013-07-01', '', NULL, '2016-07-29 03:28:58'),
(28, '001886', 'IU Arteam ', '', 'Athlete, coach, and art designer', 0, '2012-01-01', '2016-07-01', '', NULL, '2016-07-29 03:45:20'),
(29, '001886', 'V Dance Studio', '', 'Teacher and Performer', 0, '2012-01-01', '2013-01-01', '', NULL, '2016-07-29 03:47:14'),
(30, '001886', 'Nhu Ngoc Fashion Store', '', 'Sales and Aministrative assistant', 0, '2013-01-01', '2014-01-01', '', NULL, '2016-07-29 03:49:32'),
(31, '001830', 'JLL', '', 'Front Office Receptionist cum Office Assistant', 0, '2016-06-01', '2016-08-01', 'Current job is not related to my major', NULL, '2016-08-01 07:40:32'),
(32, '001830', 'Expeditors Vietnam', '', 'OM Intern', 0, '2015-12-01', '2016-04-01', '', NULL, '2016-08-01 07:42:41'),
(33, '001830', 'IDP Education Limited - ACET Vietnam', '', 'Marketing Intern', 0, '2015-06-01', '2015-09-01', '', NULL, '2016-08-01 07:45:55'),
(34, '001830', 'UNESCO Vietnam UNESCO - SECC project', '', 'Head of Logistics - HR Department', 0, '2013-09-01', '2014-05-01', '', NULL, '2016-08-01 07:47:28'),
(35, '001887', 'Chaugia.vn Ltd,. Co', '', 'Digital Marketing Intern', 0, '2015-12-01', '2016-03-01', 'End of Internship', NULL, '2016-08-01 08:07:23'),
(36, '001888', 'DGS Logistic', '', 'Operations Employee (Internship)', 0, '2015-07-01', '2015-09-01', '', NULL, '2016-08-05 02:50:00'),
(37, '001888', '3TC Forwarder Company', '', 'Sales Employee (Internship)', 0, '2016-03-01', '2016-07-01', '', NULL, '2016-08-05 02:58:29'),
(38, '001889', 'Glaxosmithkline Consumer Healthcare Philippines', '', 'Logistics Associate Manager', 0, '2015-03-01', '2016-08-01', '', NULL, '2016-08-05 03:31:50'),
(39, '001889', 'Novartis Healthcare Philippines', '', 'Logistics Officer', 0, '2014-05-01', '2015-03-01', '', NULL, '2016-08-05 03:32:53'),
(40, '001889', 'Interphil Laboratories, Inc.', '', 'Warehouse Manager', 0, '2010-02-01', '2014-05-01', '', NULL, '2016-08-05 03:33:43'),
(41, '001890', 'Nguyen Hien Lmt', '', 'Teller', 0, '2014-06-01', '2015-02-01', 'Complicated Time', NULL, '2016-08-10 10:55:08'),
(42, '001890', 'Global Manpower', '', 'Manager Assistant', 0, '2016-02-01', '2016-07-01', 'Job Features', NULL, '2016-08-10 11:02:12'),
(43, '001891', 'Luong Cuong Co.,Ltd', '', 'Planning Department Assistance', 0, '2013-09-01', '2014-09-01', 'Have time to concentrate on studying', NULL, '2016-08-23 04:43:55'),
(44, '001891', 'Thuy Moc Company', '', 'Digital Marketing', 0, '2015-06-01', '2015-09-01', 'Finish Internship', NULL, '2016-08-23 04:45:52'),
(45, '001891', 'D-Square Company', '', 'Call Center', 0, '2015-09-01', '2015-12-01', 'Go abroad', NULL, '2016-08-23 04:47:17'),
(46, '001892', 'TSUM Club of Hoa Sen University', '', 'Founder', 0, '2012-12-01', '2016-08-01', '', NULL, '2016-08-29 02:21:12'),
(47, '001892', 'Student Support Department of Hoa Sen University', '', 'Treasurer', 0, '2013-03-01', '2013-11-01', 'Enrollment period ends', NULL, '2016-08-29 02:22:27'),
(48, '001892', 'Training Bureau and Student Support Department of Hoa Sen University', '', 'Assistant Consultant', 0, '2014-03-01', '2014-11-01', 'Enrollment period ends', NULL, '2016-08-29 02:24:01'),
(49, '001892', 'CGV Liberty Citypoint', '', 'Part-time staff Team Leader', 0, '2016-05-01', '2016-06-01', 'Transforming the workplace', NULL, '2016-08-29 02:26:19'),
(50, '001892', 'CGV Citi Plaza', '', 'Part-time staff Team Leader', 0, '2016-07-01', '2016-08-01', 'Transforming the workplace', NULL, '2016-08-29 02:28:49'),
(51, '001893', 'Tien Thanh Corp', '', 'Accounting Internship', 0, '2016-08-29', '2016-08-29', 'Ends courses', NULL, '2016-08-29 02:52:04'),
(52, '001894', 'Khánh Hội', '', 'Thực tập', 0, '2014-07-14', '2014-08-14', 'Thực tập nhận thức', NULL, '2016-09-08 09:22:21'),
(53, '001895', 'Toppion Coaching and', '', 'Coach', 0, '2016-09-09', '2016-09-09', 'Do not have time', NULL, '2016-09-09 08:39:45'),
(54, '001900', 'Eurocontrol Joint Stock Company', '26G Lê Quốc Hùng, Q.4', 'Trainee', 0, '2014-06-01', '2014-09-30', 'Intership Finish', NULL, '2016-09-28 10:27:14'),
(55, '001900', 'CGV Cinema', 'Part-time', 'Cashier', 0, '2015-03-01', '2015-09-30', 'Do not have time', NULL, '2016-09-28 10:31:45'),
(56, '001900', 'Asia Pacific Marine', '12 Tôn Thất Tùng, Q.Bến Thành', 'Trainee', 0, '2015-09-01', '2017-07-12', 'Intership Finish', NULL, '2016-09-28 10:34:06'),
(58, '001903', 'None', 'Đường Nguyễn Trãi, P. Bến Thành, Quận 1', 'Sales Assistant', 0, '2016-05-01', '2016-09-01', '', 'Part-time ', '2016-09-29 06:26:46'),
(59, '001904', 'Jotun Paints (Viet Nam) Co., LTD', '', 'Logistics Manager', 0, '2016-02-01', '2016-11-30', '', NULL, '2016-11-14 08:16:07'),
(60, '001904', 'DHL Supply Chain (Viet Nam) Co-LTD', 'Floor 11, No 364, Cong Hoa Street, 13 Ward, Tan Binh Dist, HCMC) as Multi User Distribution Center M', 'Multi User Distribution Center Manager', 0, '2011-05-01', '2016-01-30', '', NULL, '2016-11-14 08:17:00'),
(61, '001904', 'CJ GLS (VN) Freight Co.ltd', '', 'Key Account Manager', 0, '2010-07-01', '2011-05-30', '', NULL, '2016-11-14 08:18:13'),
(62, '001904', 'Maersk VN Co.,Ltd', '', 'Warehouse Operation Manager', 0, '2009-09-01', '2010-07-30', '', NULL, '2016-11-14 08:19:25'),
(63, '001904', 'Maersk VN Co.,Ltd', '', 'Assistant Warehouse Operation Manager', 0, '2008-08-01', '2009-08-30', '', NULL, '2016-11-14 08:20:05'),
(64, '001904', 'Maersk VN Co.,Ltd', '', 'Senior Executive', 0, '2004-08-01', '2008-07-30', '', NULL, '2016-11-14 08:20:52'),
(65, '001904', 'SaiGon Shipping Co.,Ltd', '', 'Document Staff', 0, '2016-11-14', '2004-07-30', '', NULL, '2016-11-14 08:21:44'),
(66, '001866', 'SGN Expeditors', '', 'Non-Permanent OM Agent', 0, '2016-05-20', '2016-11-30', 'Being transfered to be permanet staff', NULL, '2016-11-14 11:03:09'),
(67, '001907', 'Vietrans Saigon', '', 'Operation Staff', 0, '2007-06-01', '2016-06-01', '', NULL, '2016-11-14 12:11:23'),
(68, '001908', 'Công ty TNHH giao nhận hàng hóa E.I', '', 'Nhân viên Messenger', 0, '2008-06-09', '2011-04-30', '', NULL, '2016-11-15 02:04:15'),
(69, '001909', 'ERC Institute', '', 'Telesales', 0, '2015-12-01', '2016-01-10', 'Because of studying', NULL, '2016-11-18 02:15:15'),
(70, '001909', 'ILA English Center', '', 'Telesales', 0, '2014-12-01', '2015-12-01', 'To explore more challenge environment', NULL, '2016-11-18 02:16:26'),
(71, '001906', 'DHL Global Forwarding', '', 'Docs. Executive in CB Team', 0, '2014-10-01', '2016-12-14', '', NULL, '2016-11-22 04:18:08'),
(72, '001906', 'Mai Thinh International Co.', '', 'Im-Ex staff', 0, '2014-07-01', '2014-10-30', '', NULL, '2016-11-22 04:19:03'),
(73, '001910', 'Caffee shop', 'Đồng Nai', 'Barista', 0, '2011-06-01', '2013-06-01', 'Move To HCM', NULL, '2016-11-22 09:54:02'),
(74, '001910', 'Small family Bussiness', '', 'Accountant assistant', 0, '2013-06-01', '2014-06-01', 'Time limitted', NULL, '2016-11-22 09:57:14'),
(75, '001910', 'Clothing factory in HCM', '', 'Designer', 0, '2014-06-01', '2015-06-01', 'Time limitted', NULL, '2016-11-22 09:59:20'),
(76, '001910', 'Online Bussiness', 'Self-employed online bussiness', 'Owner', 0, '2015-06-01', '2016-11-22', '', NULL, '2016-11-22 10:00:52'),
(77, '001911', 'Starbucks Vietnam', '', 'Barista', 0, '2016-02-01', '2016-10-01', 'I have to focus on doing my internship', NULL, '2016-11-22 11:07:26'),
(78, '001913', '', '', '', 0, '2016-12-15', '2016-12-15', '', NULL, '2016-12-15 05:56:18'),
(79, '001914', 'Hoang Nhat', '', 'Sales and Customer Service Office', 0, '2005-12-01', '2007-06-01', 'I wanted to change a job appropriate to my major s', '', '2016-12-27 06:32:00'),
(80, '001914', 'Evergood Consultant and Logistics Corporation', '', 'Assistant to General Director cum Logistics', 0, '2007-07-01', '2016-11-01', 'I want to change a new working environment with be', '', '2016-12-27 06:37:46'),
(81, '001915', 'Duc Minh', '', 'Ocean Export Coordinator', 0, '2005-01-01', '2008-01-01', 'Agent transition', NULL, '2016-12-27 07:31:12'),
(82, '001915', 'Nam Khai', '', 'Ocean Export Supervisors', 0, '2008-01-01', '2012-01-01', 'Agent transition', NULL, '2016-12-27 07:33:43'),
(83, '001915', 'Mekong Cargo Freight', '', 'Ocean Export Supervisor', 0, '2012-01-01', '2015-01-01', 'Agent transition', NULL, '2016-12-27 07:35:09'),
(84, '001915', 'Viet trans link ASC of UPS', '', 'Sea Frright Supervisors', 0, '2016-12-27', '2016-12-27', '', NULL, '2016-12-27 07:36:14'),
(85, '001916', 'Cargo Rush International', '', 'Logistics Staff', 0, '2012-08-01', '2015-05-01', 'business in trucking by myself', NULL, '2016-12-27 08:02:40'),
(86, '001917', 'Cty Oversea Air Cargo, Ltd, Japan', '', 'Business Manager', 0, '1983-04-01', '2000-04-01', '', NULL, '2016-12-27 12:39:56'),
(87, '001917', 'DHL, Japan', '', 'global Business Management', 0, '2000-07-01', '2015-03-01', '', NULL, '2016-12-27 12:41:06'),
(88, '001917', 'Fukuyama Transporting, Japan', '', 'Manager', 0, '2016-04-01', '2016-12-27', '', NULL, '2016-12-27 12:41:45'),
(89, '001901', 'EIVN SGN', '', 'OM Intern', 0, '2016-09-12', '2016-12-23', '', NULL, '2017-01-03 03:42:22'),
(91, '001919', 'Cai Lan Oils & Fats Industries Co., Ltd', '', 'Procurement Assistant', 0, '2015-07-01', '2016-12-31', 'Further study and wants to challenge', NULL, '2017-01-10 04:04:06'),
(92, '001919', 'EATME Project', '', 'Project Assistant', 0, '2014-09-01', '2015-02-01', '', NULL, '2017-01-10 04:10:52'),
(93, '001919', 'E.I Freight Forwarding Co., Ltd', '', 'Agent OM', 0, '2011-02-01', '2014-03-01', '', NULL, '2017-01-10 04:16:45'),
(94, '001920', 'VASS', '', 'Teacher Assistant', 0, '2015-06-01', '2015-12-01', 'no have time', NULL, '2017-01-10 08:11:51'),
(95, '001921', 'Longhui Logistics', '', '', 0, '2016-06-01', '2016-09-01', '', NULL, '2017-01-10 09:04:53'),
(96, '001922', 'JSC E-GAME', '', 'Sale', 0, '2015-08-01', '2015-12-01', '', NULL, '2017-01-11 02:22:50'),
(97, '001922', 'JSC MOBIFONE', '', 'Telephone customer service', 0, '2016-04-01', '2016-09-01', '', NULL, '2017-01-11 02:25:49'),
(98, '001923', 'Dai-ichi Life', '', 'Telephone Sale', 0, '2015-06-01', '2015-08-01', '', NULL, '2017-01-12 07:45:00'),
(99, '001923', 'Microsoft Offical', '', 'Organizing committee', 0, '2014-07-01', '2014-08-01', '', NULL, '2017-01-12 07:46:00'),
(100, '001925', 'Ogilvy and Mather', '', 'Intern', 0, '2015-04-01', '2015-08-31', '', NULL, '2017-02-23 09:46:53'),
(101, '001925', 'Young Economist Club', '', 'Coordinator', 0, '2014-01-01', '2015-02-01', '', NULL, '2017-02-23 09:48:41'),
(102, '001925', 'Sunrise Vietnam', '', 'Collaborator', 0, '2014-01-01', '2015-03-01', '', NULL, '2017-02-23 09:50:14'),
(103, '001925', 'Saigon Hotpot', '', 'Leader', 0, '2014-01-01', '2015-02-28', '', NULL, '2017-02-23 09:51:08'),
(104, '001925', 'HOW', '', 'Tutor', 0, '2014-03-01', '2015-03-31', '', NULL, '2017-02-23 09:52:09'),
(105, '001925', 'IT FRIEND SUBBING TEAM', '', 'Subber-Translator', 0, '2011-02-28', '2015-03-31', '', NULL, '2017-02-23 09:52:58'),
(106, '001925', 'Dalat Academy', '', 'Teaching Assistant', 0, '2011-02-01', '2012-10-31', '', NULL, '2017-02-23 09:54:11'),
(107, '001926', 'California Fitness & Yoga', '', 'Receptionist', 0, '2016-11-01', '2017-02-28', '', NULL, '2017-02-24 08:51:54'),
(108, '001926', 'Ballooning Media', '', 'Event Staff', 0, '2016-08-31', '2016-09-30', '', NULL, '2017-02-24 08:52:51'),
(110, '001927', 'Sadaco', '', 'internship', 0, '2015-07-13', '2016-12-03', '', NULL, '2017-03-13 04:26:37'),
(111, '001928', 'Big C', '', 'Internship', 0, '2015-07-01', '2015-09-01', '', NULL, '2017-03-13 04:43:13'),
(112, '001929', 'Tan Minh Tri', '', 'Internship', 0, '2016-09-12', '2016-12-05', '', NULL, '2017-03-13 06:19:12'),
(113, '001930', 'Bank of China', '', 'Internship', 0, '2015-03-10', '2015-05-20', '', NULL, '2017-03-14 10:05:16'),
(114, '001931', 'ZTE CORPORATION - HUA WEI', '', 'Warehouse Supervisor', 0, '2017-03-22', '2017-03-22', 'Need More professional environment', NULL, '2017-03-22 03:29:11'),
(115, '001931', 'Bollore Logistics Viet Nam', '', 'Executive - Air - export', 0, '2017-03-22', '2017-03-22', 'Take more challenges', NULL, '2017-03-22 03:32:08'),
(116, '001932', 'Jetstar Pacific Airlines', '', 'HR Staff', 0, '2016-09-01', '2016-12-01', '', NULL, '2017-03-28 01:46:52'),
(117, '001933', 'Viet Nguyen Construction Joint Stock Company', '', 'Account', 0, '2014-11-01', '2017-02-01', '', NULL, '2017-03-28 07:17:07'),
(118, '001934', 'Big C', '', 'Warehouse Coordinator', 0, '2011-07-01', '2013-03-01', '', NULL, '2017-03-30 04:36:09'),
(119, '001934', 'Tan Bao An', '', 'Marketing & Customer Service Ass Manager', 0, '2013-03-02', '2017-12-02', '', NULL, '2017-03-30 04:37:12'),
(120, '001934', 'DHL Supply Chain', '', 'Warehouse Supervisor', 0, '2013-12-05', '2016-01-02', '', NULL, '2017-03-30 04:38:57'),
(121, '001934', 'YCH Viet Nam', '', 'Warehouse Supervisor', 0, '2016-07-02', '2017-02-22', '', NULL, '2017-03-30 04:40:16'),
(122, '001935', 'Subsurface Department', '', 'Internship', 0, '2016-09-01', '2016-12-01', '', NULL, '2017-04-04 04:41:22'),
(123, '001935', 'Drilling Enterprise', '', 'Internship', 0, '2016-07-01', '2016-08-30', '', NULL, '2017-04-04 04:44:20'),
(124, '001936', 'DGS Logistíc', '', 'Internship', 0, '2014-09-01', '2014-01-12', '', NULL, '2017-04-04 06:54:26'),
(125, '001936', 'An Bien Natural Stone', '', 'Import-Export Staff', 0, '2016-01-01', '2017-01-01', 'The Position was suspended', NULL, '2017-04-04 06:55:52'),
(126, '001937', 'Tin Thanh Packing JS ', '', 'Import-Export Staff', 0, '2014-07-01', '2015-07-01', '', NULL, '2017-04-07 04:33:08'),
(127, '001937', 'Angimex-kitoku ', '', 'Import-Export Staff', 0, '2015-08-08', '2017-03-08', '', NULL, '2017-04-07 04:34:13'),
(128, '001938', 'Home Tutor', 'Mr Tuan', 'Teacher', 0, '2014-10-24', '2015-07-10', '', NULL, '2017-04-24 06:08:19'),
(129, '001938', 'Home Tutor', 'Ms Dung', 'Teacher', 0, '2015-08-01', '2015-09-30', '', NULL, '2017-04-24 06:11:29'),
(130, '001939', 'Thanh Ha agriculture and Forest product processing export company', '34 Bis, Nguyen Van Linh, Tan Binh District, HCMC', 'Sale staff', 0, '2017-03-04', '2016-09-01', 'Switched to another department', NULL, '2017-04-24 08:40:06'),
(131, '001939', 'Thanh Ha agriculture and Forest product processing export company', '34 Bis, Nguyen Van Linh, Tan Binh District, HCMC', 'Production manager', 0, '2017-09-24', '2017-02-01', 'Try new field', NULL, '2017-04-24 08:45:38'),
(132, '001940', 'Cyclo Coffee & Ice Cream', '', 'Waitress', 0, '2015-12-01', '2015-12-31', '', NULL, '2017-04-27 02:39:23'),
(133, '001940', 'Phu My Hung F&B Co., LTD', '', 'Apprentice Accountant', 0, '2016-05-02', '2016-08-01', '', NULL, '2017-04-27 02:43:50'),
(134, '001940', 'Propzy', '', 'Customer Service', 0, '2016-11-01', '2016-12-01', '', NULL, '2017-04-27 02:46:35'),
(135, '001941', 'TNT Logistíc Co., LTD', '', 'Sales', 0, '2016-08-04', '2016-10-01', 'the position is not suitable', NULL, '2017-05-04 06:33:04'),
(136, '001941', 'Lotte Mart VietNam', '', 'Intern at HR', 0, '2015-07-14', '2016-09-14', 'Finish internship time', NULL, '2017-05-04 06:35:08'),
(137, '001942', 'Tan Vuong Import - Export Co., ltd', '', 'Internship', 0, '2015-06-04', '2015-09-01', 'Finish 8 weeks of internship', NULL, '2017-05-04 07:27:33'),
(138, '001942', 'Viet Nam Shipping Services Co. Ltd', '', 'Internship', 0, '2017-03-14', '2017-03-01', 'Finish 6 weeks of internshi', NULL, '2017-05-04 07:29:44'),
(139, '001943', 'Fashion Shop', '', 'Internship', 0, '2016-11-01', '2017-05-03', '', NULL, '2017-05-05 04:34:22'),
(140, '001944', 'Reliable English School', '', 'Academic Consultant', 0, '2016-03-02', '2017-02-02', '', NULL, '2017-05-12 07:57:25'),
(141, '001945', 'CMA CGM LOG', '', 'Country Sales Manager', 0, '2015-10-15', '2017-05-02', '', NULL, '2017-05-25 07:04:09'),
(142, '001945', 'MED AID INC', '', 'Chief Finance Officer', 0, '2014-12-02', '2015-10-02', '', NULL, '2017-05-25 07:12:40'),
(143, '001945', 'GEODIS WILSON ', '', 'Branch Manager', 0, '2010-11-03', '2014-11-05', '', NULL, '2017-05-25 07:14:17'),
(144, '001946', 'TNT Viet Nam', '', 'Key Account Manager', 0, '2013-12-01', '2017-05-01', 'Change is a chance, not a challenge', NULL, '2017-05-30 04:23:33'),
(145, '001946', 'DKSH VIet Nam', '', 'FMCG Distribution Centre Manager', 0, '2013-03-02', '2013-12-01', 'Working for TNT', NULL, '2017-05-30 04:39:27'),
(146, '001946', 'TNT Viet Nam', '', 'Warehouse Manager', 0, '2010-06-30', '2013-02-01', 'Working for DKSH', NULL, '2017-05-30 04:45:03'),
(147, '001946', 'Marine Supply VT', '', 'Agent Supervisor', 0, '2002-03-01', '2003-09-01', 'Moving to HCM City', NULL, '2017-05-30 04:52:59'),
(148, '001946', '', '', '', 0, '2017-05-30', '2017-05-30', '', NULL, '2017-05-30 04:54:47'),
(149, '001947', 'Swarovski Crystal Jewelry', '', 'Salesclerk', 0, '2014-07-05', '2017-11-01', '', NULL, '2017-06-05 09:19:34'),
(150, '001947', 'Heineken International Firm', '', 'PG', 0, '2017-05-05', '2012-08-01', '', NULL, '2017-06-05 09:22:42'),
(152, '001948', 'The American School', '', 'Private Tutor', 0, '2014-01-05', '2017-05-30', '', NULL, '2017-06-05 09:44:36'),
(153, '001950', 'The Pizza Company Phu My Hung', '', 'Customer Service Representative', 0, '2015-12-02', '2017-06-20', '', NULL, '2017-06-20 06:57:09'),
(154, '001952', 'Chill Sky Bar', 'AB Tower, 76 Lê Lai', 'Bar manager assistant', 0, '2015-04-06', '2015-06-06', 'end of intership', NULL, '2017-06-27 09:40:27'),
(155, '001952', 'ILA VIETNAM', '146 Nguyễn Đình Chiều, Quận 3', 'Customer service AND', 0, '2015-10-01', '2015-03-09', 'looking for new challenges at work', NULL, '2017-06-27 09:43:16'),
(156, '001952', 'VANPAC GROUP ASIA', '', 'Co-ordinator', 0, '2017-03-18', '2017-06-01', 'desire to handle commercial products rather than j', NULL, '2017-06-27 09:45:03'),
(157, '001959', 'TNHH Tuệ Linh', '', 'sales manager', 15000000, '2015-05-01', '2017-04-01', '', NULL, '2017-07-31 08:06:36'),
(158, '001959', 'TNHH Thương Mại KJ', '', 'Staff', 10000000, '2014-01-01', '2015-03-01', '', NULL, '2017-07-31 08:08:45'),
(159, '001959', 'Cổ Phần Thương Mại XNK Thăng Long', '', 'Nhân viên + Kế toán', 10000000, '2010-07-01', '2014-01-01', '', NULL, '2017-07-31 08:10:06'),
(160, '001960', 'Amanda Foods VietNam', '', 'Customer service supervisor', 0, '2007-04-01', '2008-04-01', '', NULL, '2017-07-31 09:37:27'),
(161, '001960', 'Huu Ninh transport', '', 'assistant managing director', 0, '2010-01-01', '2016-12-31', '', NULL, '2017-07-31 09:39:55'),
(162, '001961', 'SAMSUNG SDS GSDL VIETNAM', '', 'Senior Staff', 0, '2016-04-01', '2017-07-31', '', NULL, '2017-07-31 09:55:54'),
(163, '001961', 'NIPPON EXPRESS', '', 'Logistics staff', 0, '2015-04-01', '2016-04-01', '', NULL, '2017-07-31 09:56:54'),
(164, '001961', 'VIETNAM ONAMBA', '', 'customs staff', 0, '2013-04-01', '2015-03-01', '', NULL, '2017-07-31 09:58:05'),
(165, '001961', ' ASTEE HORIE VIET NAM', '', 'PRODUCTION DEPARMENT IN', 0, '2011-10-01', '2013-03-01', '', NULL, '2017-07-31 09:59:16'),
(166, '001963', '', '', '', 0, '2017-08-01', '2017-08-01', '', NULL, '2017-08-01 08:10:23'),
(167, '001964', 'THHH Điện Tử Elek', '', 'staff', 12000000, '2013-10-01', '2017-08-01', '', NULL, '2017-08-01 08:14:27'),
(168, '001965', 'Cổ Phần Phát Hưng Thịnh', '', 'trợ lý Tổng Giám Đốc', 0, '2014-03-01', '2016-12-01', '', NULL, '2017-08-01 08:41:07'),
(169, '001965', 'Lotus Green Technology', '', 'trợ lý Trưởng phòng kinh doanh', 0, '2017-01-01', '2017-08-01', '', NULL, '2017-08-01 08:45:43'),
(170, '001966', 'TBS handbag', '', 'Lean Employee Intern', 0, '2015-06-01', '2015-08-31', '', NULL, '2017-08-01 09:05:56'),
(171, '001966', 'Wanek Furniture ', '', 'IDEA network Cổdinator', 0, '2016-11-01', '2017-08-01', '', NULL, '2017-08-01 09:07:34'),
(172, '001967', 'TMA Solution', '', 'Senior Officer', 0, '2015-01-01', '2017-08-01', '', NULL, '2017-08-01 09:26:54'),
(173, '001967', 'Avery Dennision RBIS', '', 'Customer Service Executive', 0, '2014-01-01', '2015-01-01', '', NULL, '2017-08-01 09:27:46'),
(174, '001968', 'TNHH Pressure Systerm Builders VN', '', 'Logistic Executive', 12000000, '2014-03-01', '2017-08-01', '', NULL, '2017-08-01 10:06:31'),
(176, '001969', 'MC Advertising', '', 'Staff', 0, '2010-10-01', '2015-11-30', '', NULL, '2017-08-02 07:58:31'),
(177, '001969', 'Asian Garment manufacturer VN', '', 'Staff', 0, '2016-01-01', '2017-07-31', '', NULL, '2017-08-02 07:59:52'),
(178, '001970', 'Prime Cargo ', '', 'logistic', 9000000, '2016-05-01', '2017-08-02', '', NULL, '2017-08-02 08:14:37'),
(179, '001970', 'Binh Minh Garment Joint Stock', '', 'IMP-EXP staff', 0, '2013-03-01', '2016-04-30', '', NULL, '2017-08-02 08:15:35'),
(180, '001971', 'Fortune Furniture', '', 'Planning Staff', 0, '2010-05-01', '2017-08-02', '', NULL, '2017-08-02 08:30:34'),
(181, '001972', 'Freight Forwarding', '', 'EXP-IMP staff', 0, '2013-09-01', '2017-08-02', '', NULL, '2017-08-02 08:42:53'),
(182, '001972', 'ITL Railway Logistic', '', 'Internship', 0, '2017-08-02', '2017-08-02', '', NULL, '2017-08-02 08:49:49'),
(183, '001972', 'Kim Duc', '', '', 0, '2017-08-02', '2017-08-02', '', NULL, '2017-08-02 08:50:22'),
(184, '001973', '', '', 'Khai báo hải quan', 0, '2017-08-02', '2017-08-02', '', NULL, '2017-08-02 08:57:12'),
(185, '001974', 'UPS Joint Stock ', '', 'IMP-EXP staff', 0, '2013-10-01', '2017-08-02', '', NULL, '2017-08-02 09:30:49'),
(186, '001974', 'Dem Trang Limited', '', 'Sale Junior', 0, '2013-03-01', '2013-09-30', '', NULL, '2017-08-02 09:31:39'),
(187, '001974', 'DHL-VNPT Limited', '', 'IMP-EXP staff', 0, '2010-09-01', '2011-11-30', '', NULL, '2017-08-02 09:32:19'),
(188, '001975', 'GNVT Ha Thanh- CN Hanotrrans Sài Gòn', '', 'nhân viên chứng từ hiện trường', 6000000, '2014-04-01', '2017-07-31', '', NULL, '2017-08-04 03:00:04'),
(189, '001975', 'Co Phan LILAMA', '', 'Nhan vien bao tri', 5000000, '2013-08-01', '2014-05-01', '', NULL, '2017-08-04 03:01:43'),
(190, '001975', '', '', '', 0, '2017-08-04', '2017-08-04', '', NULL, '2017-08-04 03:02:41'),
(191, '001976', 'MTEX VIETNAM ', '', 'Import-export staff', 0, '2012-11-24', '2016-07-31', '', NULL, '2017-08-04 06:18:24'),
(192, '001976', 'F.D.I CO., LTD', '', 'Customs Brokerage Executive', 0, '2016-08-01', '2017-08-11', '', NULL, '2017-08-11 08:34:42'),
(193, '001976', 'AN LONG SHIPPING ', '', 'Sale executive', 0, '2012-01-01', '2012-06-30', '', NULL, '2017-08-11 08:36:44'),
(194, '001942', 'Expeditors Viet Nam', '', 'Internship', 0, '2017-05-05', '2017-07-28', 'Finish 12 weeks of internshi', NULL, '2017-08-24 08:49:11'),
(195, '001978', 'global ocean logistic', '', 'Nhân viên Xuất Nhập khẩu', 10000000, '2014-11-01', '2017-06-30', 'looking for a more challenging opportunity', NULL, '2017-08-25 03:02:35'),
(196, '001979', 'Samsung SDS GSLC Viet Nam', '', 'Trackinh supervisor', 15000000, '2017-04-01', '2017-08-25', 'would like to get more experiences, skill,develop ', NULL, '2017-08-25 03:28:12'),
(197, '001979', 'DONG DI TRANSPORT SERVICE', '', 'Im-Ex documentation staff', 0, '2010-10-01', '2017-04-01', 'would like to get more experiences, skill,develop ', NULL, '2017-08-25 03:31:10'),
(198, '001980', 'Cargo Rush International', '', 'Logistic Staff', 9500000, '2015-05-01', '2017-07-31', '', NULL, '2017-08-25 03:42:06'),
(199, '001981', 'Magic Vina ', '', 'Production Supervisor', 7500000, '2016-12-01', '2017-08-25', 'Personal', NULL, '2017-08-25 03:50:06'),
(200, '001981', 'ATP Enginerring ', '', 'Internship', 0, '2016-09-01', '2016-12-31', '', NULL, '2017-08-25 03:51:07'),
(201, '001981', 'Freetour VietNam', '', 'staff', 0, '2016-07-01', '2016-08-31', 'Personal', NULL, '2017-08-25 03:52:11'),
(202, '001982', 'Kim Duc', '', 'Logistic supervisor', 13000000, '2014-06-01', '2017-03-31', 'Personal Reason', NULL, '2017-08-25 04:05:10'),
(203, '001984', 'Sai Gon Thuong Tin Cmmercial Join Stock Bank - Ninh Hoa Branch', '', 'intership', 0, '2016-07-01', '2016-09-30', '', NULL, '2017-09-01 03:29:39'),
(204, '001985', 'SEAREFICO Company', '', 'internship', 0, '2015-07-01', '2015-08-31', '', NULL, '2017-09-01 04:00:51'),
(205, '001986', 'Say Chese Event & Communications Company', '', 'Even Executive', 0, '2013-09-01', '2014-04-30', '', NULL, '2017-09-01 04:21:43'),
(206, '001986', 'Lotus River Company', '', 'Event Operation', 0, '2014-04-30', '2016-05-31', '', NULL, '2017-09-01 04:23:03'),
(207, '001987', '', '', '', 0, '2017-09-05', '2017-09-05', '', NULL, '2017-09-05 03:25:44'),
(208, '001988', 'Journey Shoe Store', '', 'Sales staff', 0, '2014-12-01', '2015-05-31', '', NULL, '2017-09-05 03:51:25'),
(209, '001988', 'Gala Royale Restaurant', '', 'Part-time waiter', 0, '2015-11-01', '2016-02-29', '', NULL, '2017-09-05 03:52:54'),
(210, '001988', 'PB - Dutch Lady', '', 'Sales staff', 0, '2016-04-01', '2016-06-30', '', NULL, '2017-09-05 03:54:46'),
(211, '001988', 'Tang Gia Bao Trade and Service', '', 'Operation staff', 0, '2017-03-01', '2017-07-31', '', NULL, '2017-09-05 03:55:36'),
(212, '001989', 'Dii-Collection', 'fashion shop', 'part-time sales staff', 0, '2017-09-05', '2017-09-05', '', NULL, '2017-09-05 04:24:42'),
(213, '001989', 'Golden Path Academic', '', 'trợ giảng', 0, '2017-09-05', '2017-09-05', '', NULL, '2017-09-05 04:25:17'),
(214, '001990', 'VNP Group', '', 'sales staff', 0, '2015-08-01', '2015-12-31', '', NULL, '2017-09-05 04:38:08'),
(215, '001990', 'Milestones', '', 'client service', 0, '2016-12-01', '2017-08-31', '', NULL, '2017-09-05 04:38:37'),
(216, '001991', 'Cty TNHH Lương Thực Tấn Vương', '', 'Hỗ trợ chứng từ', 0, '2015-07-01', '2015-09-30', '', NULL, '2017-09-05 04:52:13'),
(217, '001993', 'Braun VietNam Co., Ltd.', '', 'HR Admin', 0, '2014-07-01', '2014-09-30', '', NULL, '2017-09-05 06:28:15'),
(218, '001994', 'Manufacture Trading Tea & Coffee', '', '', 0, '2016-04-01', '2017-03-01', 'i wanted to focus on my studies', NULL, '2017-09-07 07:25:59'),
(219, '001977', 'WE Com.', '28 Thai Van Lung, Dist. 1', 'Sales', 0, '2017-09-18', '2016-01-01', '', NULL, '2017-09-18 08:15:55'),
(220, '001977', 'Wall Street English', '', 'Service Officer', 0, '2016-04-01', '2017-06-01', '', NULL, '2017-09-18 08:17:08'),
(221, '001995', 'Sakura Vietnam Co.', '', 'Digital Marketing Intern', 0, '2016-09-01', '2016-12-31', '', NULL, '2017-09-25 08:14:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblcandidateworkinghistory`
--
ALTER TABLE `tblcandidateworkinghistory`
  ADD PRIMARY KEY (`candidateworkinghistoryid`),
  ADD KEY `candidateid` (`candidateid`),
  ADD KEY `workfrom` (`workfrom`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblcandidateworkinghistory`
--
ALTER TABLE `tblcandidateworkinghistory`
  MODIFY `candidateworkinghistoryid` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
