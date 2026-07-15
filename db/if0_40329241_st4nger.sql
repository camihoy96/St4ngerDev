-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql100.infinityfree.com
-- Generation Time: Jan 24, 2026 at 01:57 AM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40329241_st4nger`
--

-- --------------------------------------------------------

--
-- Table structure for table `analytics_data`
--

CREATE TABLE `analytics_data` (
  `id` int(11) NOT NULL,
  `visitor_id` varchar(255) NOT NULL,
  `page_url` varchar(500) NOT NULL,
  `traffic_source` varchar(100) DEFAULT NULL,
  `page_views` int(11) DEFAULT 1,
  `time_spent` int(11) DEFAULT 0,
  `bounce_rate` decimal(5,2) DEFAULT 0.00,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `country` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `device` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversation`
--

CREATE TABLE `conversation` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sender` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `date_sent` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversation`
--

INSERT INTO `conversation` (`id`, `email`, `sender`, `message`, `date_sent`) VALUES
(2, 'clamihoy20@gmail.com', 'admin', 'okay', '2025-10-27 06:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `date_sent` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_files`
--

CREATE TABLE `portfolio_files` (
  `id` int(11) NOT NULL,
  `portfolio_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` enum('image','document') NOT NULL,
  `file_size` int(11) NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_files`
--

INSERT INTO `portfolio_files` (`id`, `portfolio_id`, `file_name`, `file_path`, `file_type`, `file_size`, `is_featured`, `created_at`) VALUES
(539, 40, '1.0.png', '../uploads/portfolio/portfolio_40_690324beab70c.png', 'image', 357066, 1, '2025-10-30 08:41:34'),
(540, 40, '1.1.png', '../uploads/portfolio/portfolio_40_690324beab8f6.png', 'image', 108253, 0, '2025-10-30 08:41:34'),
(541, 40, '1.3.png', '../uploads/portfolio/portfolio_40_690324beaba7a.png', 'image', 101782, 0, '2025-10-30 08:41:34'),
(542, 40, '1.4.png', '../uploads/portfolio/portfolio_40_690324beabbf9.png', 'image', 95242, 0, '2025-10-30 08:41:34'),
(543, 40, '2.png', '../uploads/portfolio/portfolio_40_690324beabd42.png', 'image', 394460, 0, '2025-10-30 08:41:34'),
(544, 40, '3.png', '../uploads/portfolio/portfolio_40_690324beabe7d.png', 'image', 513260, 0, '2025-10-30 08:41:34'),
(545, 40, '4.png', '../uploads/portfolio/portfolio_40_690324beabfd6.png', 'image', 78233, 0, '2025-10-30 08:41:34'),
(546, 40, '5.png', '../uploads/portfolio/portfolio_40_690324beac115.png', 'image', 94206, 0, '2025-10-30 08:41:34'),
(547, 40, '6.png', '../uploads/portfolio/portfolio_40_690324beac26e.png', 'image', 73661, 0, '2025-10-30 08:41:34'),
(548, 40, '7.png', '../uploads/portfolio/portfolio_40_690324beac3a0.png', 'image', 64855, 0, '2025-10-30 08:41:34'),
(549, 40, '8.png', '../uploads/portfolio/portfolio_40_690324beac4ea.png', 'image', 128708, 0, '2025-10-30 08:41:34'),
(550, 40, '9.png', '../uploads/portfolio/portfolio_40_690324beac618.png', 'image', 147032, 0, '2025-10-30 08:41:34'),
(551, 40, '10.png', '../uploads/portfolio/portfolio_40_690324beac73a.png', 'image', 59143, 0, '2025-10-30 08:41:34'),
(552, 40, '11.png', '../uploads/portfolio/portfolio_40_690324beac864.png', 'image', 84559, 0, '2025-10-30 08:41:34'),
(553, 40, '12.png', '../uploads/portfolio/portfolio_40_690324beac98d.png', 'image', 69070, 0, '2025-10-30 08:41:34'),
(554, 40, '13.png', '../uploads/portfolio/portfolio_40_690324beacab8.png', 'image', 120196, 0, '2025-10-30 08:41:34'),
(555, 40, '14.png', '../uploads/portfolio/portfolio_40_690324beacbe2.png', 'image', 86842, 0, '2025-10-30 08:41:34'),
(556, 40, '15.png', '../uploads/portfolio/portfolio_40_690324beacd10.png', 'image', 110891, 0, '2025-10-30 08:41:34'),
(557, 40, '16.png', '../uploads/portfolio/portfolio_40_690324beacfba.png', 'image', 40930, 0, '2025-10-30 08:41:34'),
(558, 40, '18.png', '../uploads/portfolio/portfolio_40_690324bead183.png', 'image', 459657, 0, '2025-10-30 08:41:34'),
(559, 41, '1.png', '../uploads/portfolio/portfolio_41_6908636652488.png', 'image', 690129, 1, '2025-11-03 08:10:14'),
(560, 41, '2.png', '../uploads/portfolio/portfolio_41_6908636656b6b.png', 'image', 381520, 0, '2025-11-03 08:10:14'),
(561, 41, '3.png', '../uploads/portfolio/portfolio_41_6908636656d35.png', 'image', 872351, 0, '2025-11-03 08:10:14'),
(562, 41, '4.png', '../uploads/portfolio/portfolio_41_6908636656e98.png', 'image', 332636, 0, '2025-11-03 08:10:14'),
(563, 41, '5.png', '../uploads/portfolio/portfolio_41_6908636656fd4.png', 'image', 103395, 0, '2025-11-03 08:10:14'),
(564, 41, '6.png', '../uploads/portfolio/portfolio_41_6908636657102.png', 'image', 717415, 0, '2025-11-03 08:10:14'),
(565, 41, '7.png', '../uploads/portfolio/portfolio_41_690863665724a.png', 'image', 828299, 0, '2025-11-03 08:10:14'),
(566, 41, '8.png', '../uploads/portfolio/portfolio_41_6908636669929.png', 'image', 493461, 0, '2025-11-03 08:10:14'),
(567, 41, '9.png', '../uploads/portfolio/portfolio_41_6908636669af8.png', 'image', 332977, 0, '2025-11-03 08:10:14'),
(568, 41, '10.png', '../uploads/portfolio/portfolio_41_6908636669d34.png', 'image', 51166, 0, '2025-11-03 08:10:14'),
(569, 41, 'FINAL- Metro-Dumaguete-College-Library-Management-System.pdf', '../uploads/portfolio/portfolio_41_6908636669ee3.pdf', 'document', 6035917, 0, '2025-11-03 08:10:14'),
(570, 42, '1.png', '../uploads/portfolio/portfolio_42_690863a837397.png', 'image', 690129, 1, '2025-11-03 08:11:20'),
(571, 42, '2.png', '../uploads/portfolio/portfolio_42_690863a837596.png', 'image', 381520, 0, '2025-11-03 08:11:20'),
(572, 42, '3.png', '../uploads/portfolio/portfolio_42_690863a83773d.png', 'image', 872351, 0, '2025-11-03 08:11:20'),
(573, 42, '4.png', '../uploads/portfolio/portfolio_42_690863a8378b0.png', 'image', 332636, 0, '2025-11-03 08:11:20'),
(574, 42, '5.png', '../uploads/portfolio/portfolio_42_690863a8379ec.png', 'image', 103395, 0, '2025-11-03 08:11:20'),
(575, 42, '6.png', '../uploads/portfolio/portfolio_42_690863a837b42.png', 'image', 717415, 0, '2025-11-03 08:11:20'),
(576, 42, '7.png', '../uploads/portfolio/portfolio_42_690863a837c72.png', 'image', 828299, 0, '2025-11-03 08:11:20'),
(577, 42, '8.png', '../uploads/portfolio/portfolio_42_690863a837dba.png', 'image', 493461, 0, '2025-11-03 08:11:20'),
(578, 42, '9.png', '../uploads/portfolio/portfolio_42_690863a837f79.png', 'image', 332977, 0, '2025-11-03 08:11:20'),
(579, 42, '10.png', '../uploads/portfolio/portfolio_42_690863a83816d.png', 'image', 51166, 0, '2025-11-03 08:11:20'),
(580, 42, 'FINAL- Metro-Dumaguete-College-Library-Management-System.pdf', '../uploads/portfolio/portfolio_42_690863a8382fc.pdf', 'document', 6035917, 0, '2025-11-03 08:11:20'),
(609, 45, '1.png', '../uploads/portfolio/portfolio_45_69086e453dd6c.png', 'image', 255564, 1, '2025-11-03 08:56:37'),
(610, 45, '2.png', '../uploads/portfolio/portfolio_45_69086e45767cb.png', 'image', 388799, 0, '2025-11-03 08:56:37'),
(611, 45, '3.png', '../uploads/portfolio/portfolio_45_69086e4576986.png', 'image', 57506, 0, '2025-11-03 08:56:37'),
(612, 45, '4.png', '../uploads/portfolio/portfolio_45_69086e459fbff.png', 'image', 68664, 0, '2025-11-03 08:56:37'),
(613, 45, '5.png', '../uploads/portfolio/portfolio_45_69086e459fe76.png', 'image', 49812, 0, '2025-11-03 08:56:37'),
(614, 45, '6.png', '../uploads/portfolio/portfolio_45_69086e45a003b.png', 'image', 112151, 0, '2025-11-03 08:56:37'),
(615, 45, '7.png', '../uploads/portfolio/portfolio_45_69086e45a01e0.png', 'image', 77668, 0, '2025-11-03 08:56:37'),
(616, 45, '8.png', '../uploads/portfolio/portfolio_45_69086e45a03c1.png', 'image', 77265, 0, '2025-11-03 08:56:37'),
(617, 46, '1.png', '../uploads/portfolio/portfolio_46_69086e6aa4336.png', 'image', 255564, 1, '2025-11-03 08:57:14'),
(618, 46, '2.png', '../uploads/portfolio/portfolio_46_69086e6ac9898.png', 'image', 388799, 0, '2025-11-03 08:57:14'),
(619, 46, '3.png', '../uploads/portfolio/portfolio_46_69086e6ac9a6c.png', 'image', 57506, 0, '2025-11-03 08:57:14'),
(620, 46, '4.png', '../uploads/portfolio/portfolio_46_69086e6ac9bf0.png', 'image', 68664, 0, '2025-11-03 08:57:14'),
(621, 46, '5.png', '../uploads/portfolio/portfolio_46_69086e6ac9db5.png', 'image', 49812, 0, '2025-11-03 08:57:14'),
(622, 46, '6.png', '../uploads/portfolio/portfolio_46_69086e6ac9ef1.png', 'image', 112151, 0, '2025-11-03 08:57:14'),
(623, 46, '7.png', '../uploads/portfolio/portfolio_46_69086e6aca021.png', 'image', 77668, 0, '2025-11-03 08:57:14'),
(624, 46, '8.png', '../uploads/portfolio/portfolio_46_69086e6af22e6.png', 'image', 77265, 0, '2025-11-03 08:57:14'),
(627, 47, '1.png', '../uploads/portfolio/portfolio_47_691bd75874fc5.png', 'image', 926334, 1, '2025-11-18 02:18:00'),
(628, 47, '2.png', '../uploads/portfolio/portfolio_47_691bd758755d0.png', 'image', 135864, 0, '2025-11-18 02:18:00'),
(629, 47, '3.png', '../uploads/portfolio/portfolio_47_691bd7587594a.png', 'image', 321493, 0, '2025-11-18 02:18:00'),
(630, 47, '4.png', '../uploads/portfolio/portfolio_47_691bd758762ea.png', 'image', 423873, 0, '2025-11-18 02:18:00'),
(631, 47, '5.png', '../uploads/portfolio/portfolio_47_691bd758767f5.png', 'image', 93323, 0, '2025-11-18 02:18:00'),
(632, 47, '6.png', '../uploads/portfolio/portfolio_47_691bd75876b40.png', 'image', 180435, 0, '2025-11-18 02:18:00'),
(633, 47, '7.png', '../uploads/portfolio/portfolio_47_691bd75876ebc.png', 'image', 274786, 0, '2025-11-18 02:18:00'),
(634, 47, '8.png', '../uploads/portfolio/portfolio_47_691bd75877256.png', 'image', 151134, 0, '2025-11-18 02:18:00'),
(635, 47, '9.png', '../uploads/portfolio/portfolio_47_691bd7587759c.png', 'image', 337558, 0, '2025-11-18 02:18:00'),
(636, 47, '10.png', '../uploads/portfolio/portfolio_47_691bd75877940.png', 'image', 210244, 0, '2025-11-18 02:18:00'),
(637, 47, '11.png', '../uploads/portfolio/portfolio_47_691bd75877d44.png', 'image', 109635, 0, '2025-11-18 02:18:00'),
(638, 47, '12.png', '../uploads/portfolio/portfolio_47_691bd75878076.png', 'image', 78116, 0, '2025-11-18 02:18:00'),
(639, 47, '13.png', '../uploads/portfolio/portfolio_47_691bd758783c9.png', 'image', 101660, 0, '2025-11-18 02:18:00'),
(640, 47, '14.png', '../uploads/portfolio/portfolio_47_691bd758787cd.png', 'image', 239872, 0, '2025-11-18 02:18:00'),
(641, 47, '15.png', '../uploads/portfolio/portfolio_47_691bd75878b84.png', 'image', 86292, 0, '2025-11-18 02:18:00'),
(642, 47, '16.png', '../uploads/portfolio/portfolio_47_691bd75878ea9.png', 'image', 80858, 0, '2025-11-18 02:18:00'),
(643, 47, '17.png', '../uploads/portfolio/portfolio_47_691bd758791d6.png', 'image', 69569, 0, '2025-11-18 02:18:00'),
(644, 47, '18.png', '../uploads/portfolio/portfolio_47_691bd75879535.png', 'image', 82590, 0, '2025-11-18 02:18:00'),
(645, 48, '25.png', '../uploads/portfolio/portfolio_48_6927aadce69e8.png', 'image', 375435, 1, '2025-11-27 01:35:24'),
(646, 49, 'Screenshot 2025-10-01 185105.png', '../uploads/portfolio/portfolio_49_6927add932b65.png', 'image', 31262, 1, '2025-11-27 01:48:09'),
(647, 49, 'Screenshot 2025-10-01 185127.png', '../uploads/portfolio/portfolio_49_6927add932f9a.png', 'image', 38201, 0, '2025-11-27 01:48:09'),
(648, 49, 'Screenshot 2025-10-01 185138.png', '../uploads/portfolio/portfolio_49_6927add933335.png', 'image', 97538, 0, '2025-11-27 01:48:09'),
(649, 49, 'Screenshot 2025-10-01 185151.png', '../uploads/portfolio/portfolio_49_6927add9336a0.png', 'image', 120687, 0, '2025-11-27 01:48:09'),
(650, 49, 'Screenshot 2025-10-01 185209.png', '../uploads/portfolio/portfolio_49_6927add933a77.png', 'image', 46382, 0, '2025-11-27 01:48:09'),
(651, 49, 'Screenshot 2025-10-01 185221.png', '../uploads/portfolio/portfolio_49_6927add933dd3.png', 'image', 87848, 0, '2025-11-27 01:48:09'),
(652, 49, 'Screenshot 2025-10-01 185235.png', '../uploads/portfolio/portfolio_49_6927add93415c.png', 'image', 88065, 0, '2025-11-27 01:48:09'),
(653, 49, 'Screenshot 2025-10-01 185257.png', '../uploads/portfolio/portfolio_49_6927add93451c.png', 'image', 31907, 0, '2025-11-27 01:48:09'),
(654, 49, 'Screenshot 2025-10-01 185308.png', '../uploads/portfolio/portfolio_49_6927add9348c4.png', 'image', 41717, 0, '2025-11-27 01:48:09'),
(655, 49, 'Screenshot 2025-10-01 185319.png', '../uploads/portfolio/portfolio_49_6927add934c6c.png', 'image', 101598, 0, '2025-11-27 01:48:09'),
(656, 49, 'Screenshot 2025-10-01 185328.png', '../uploads/portfolio/portfolio_49_6927add935065.png', 'image', 117463, 0, '2025-11-27 01:48:09'),
(657, 49, 'Screenshot 2025-10-01 185342.png', '../uploads/portfolio/portfolio_49_6927add93549a.png', 'image', 110626, 0, '2025-11-27 01:48:09'),
(658, 49, 'Screenshot 2025-10-01 185353.png', '../uploads/portfolio/portfolio_49_6927add93585e.png', 'image', 114855, 0, '2025-11-27 01:48:09'),
(659, 49, 'Screenshot 2025-10-01 185404.png', '../uploads/portfolio/portfolio_49_6927add935c46.png', 'image', 114228, 0, '2025-11-27 01:48:09'),
(660, 49, 'Screenshot 2025-10-01 185413.png', '../uploads/portfolio/portfolio_49_6927add9361ec.png', 'image', 102651, 0, '2025-11-27 01:48:09'),
(661, 49, 'Screenshot 2025-10-01 185424.png', '../uploads/portfolio/portfolio_49_6927add9365db.png', 'image', 96536, 0, '2025-11-27 01:48:09'),
(662, 49, 'Screenshot 2025-10-01 185433.png', '../uploads/portfolio/portfolio_49_6927add936954.png', 'image', 99189, 0, '2025-11-27 01:48:09'),
(663, 49, 'Screenshot 2025-10-01 185442.png', '../uploads/portfolio/portfolio_49_6927add936d12.png', 'image', 120022, 0, '2025-11-27 01:48:09'),
(664, 49, 'Screenshot 2025-10-01 185453.png', '../uploads/portfolio/portfolio_49_6927add9370cb.png', 'image', 125470, 0, '2025-11-27 01:48:09'),
(665, 49, 'Screenshot 2025-10-01 185502.png', '../uploads/portfolio/portfolio_49_6927add937474.png', 'image', 96723, 0, '2025-11-27 01:48:09'),
(666, 49, 'Screenshot 2025-10-01 185512.png', '../uploads/portfolio/portfolio_49_6927adf84d8a2.png', 'image', 108845, 0, '2025-11-27 01:48:40'),
(667, 49, 'Screenshot 2025-10-01 185525.png', '../uploads/portfolio/portfolio_49_6927adf84dce9.png', 'image', 131286, 0, '2025-11-27 01:48:40'),
(668, 49, 'Screenshot 2025-10-01 185535.png', '../uploads/portfolio/portfolio_49_6927adf84e0a9.png', 'image', 126715, 0, '2025-11-27 01:48:40'),
(669, 49, 'Screenshot 2025-10-01 185544.png', '../uploads/portfolio/portfolio_49_6927adf84e5d9.png', 'image', 108386, 0, '2025-11-27 01:48:40'),
(670, 49, 'Screenshot 2025-10-01 185554.png', '../uploads/portfolio/portfolio_49_6927adf84e9b6.png', 'image', 84299, 0, '2025-11-27 01:48:40'),
(671, 49, 'Screenshot 2025-10-01 185604.png', '../uploads/portfolio/portfolio_49_6927adf84ede1.png', 'image', 113839, 0, '2025-11-27 01:48:40'),
(672, 49, 'Screenshot 2025-10-01 185614.png', '../uploads/portfolio/portfolio_49_6927adf84f23f.png', 'image', 99667, 0, '2025-11-27 01:48:40'),
(673, 49, 'Screenshot 2025-10-02 153904.png', '../uploads/portfolio/portfolio_49_6927adf84f671.png', 'image', 53097, 0, '2025-11-27 01:48:40'),
(674, 50, '1.jpg', '../uploads/portfolio/portfolio_50_6927afe326cf1.jpg', 'image', 36135, 0, '2025-11-27 01:56:51'),
(675, 50, '2.png', '../uploads/portfolio/portfolio_50_6927afe3270d2.png', 'image', 596334, 0, '2025-11-27 01:56:51'),
(676, 50, '3.png', '../uploads/portfolio/portfolio_50_6927afe332cda.png', 'image', 1498902, 0, '2025-11-27 01:56:51'),
(677, 50, '4.png', '../uploads/portfolio/portfolio_50_6927afe350b0c.png', 'image', 974073, 0, '2025-11-27 01:56:51'),
(678, 50, '5.png', '../uploads/portfolio/portfolio_50_6927afe3642f3.png', 'image', 709268, 0, '2025-11-27 01:56:51'),
(679, 50, '6.png', '../uploads/portfolio/portfolio_50_6927afe372102.png', 'image', 577424, 0, '2025-11-27 01:56:51'),
(680, 50, '7.png', '../uploads/portfolio/portfolio_50_6927afe37d4b9.png', 'image', 1172113, 0, '2025-11-27 01:56:51'),
(681, 50, '8.png', '../uploads/portfolio/portfolio_50_6927afe394ffd.png', 'image', 1058705, 0, '2025-11-27 01:56:51'),
(682, 50, '9.png', '../uploads/portfolio/portfolio_50_6927afe3aa78d.png', 'image', 1716025, 0, '2025-11-27 01:56:51'),
(683, 50, '10.png', '../uploads/portfolio/portfolio_50_6927afe3cbb19.png', 'image', 1466306, 0, '2025-11-27 01:56:51'),
(684, 50, '11.png', '../uploads/portfolio/portfolio_50_6927afe3e9064.png', 'image', 812901, 0, '2025-11-27 01:56:52'),
(685, 50, '12.png', '../uploads/portfolio/portfolio_50_6927afe404afd.png', 'image', 1097039, 0, '2025-11-27 01:56:52'),
(686, 50, '13.jpg', '../uploads/portfolio/portfolio_50_6927afe41be6a.jpg', 'image', 38134, 0, '2025-11-27 01:56:52'),
(687, 50, 'app.png', '../uploads/portfolio/portfolio_50_6927afe41c285.png', 'image', 9032, 1, '2025-11-27 01:56:52'),
(688, 50, 'User Guide for the POS.pdf', '../uploads/portfolio/portfolio_50_6927afe41c5e0.pdf', 'document', 2932741, 0, '2025-11-27 01:56:52'),
(689, 40, 'app.png', '../uploads/portfolio/portfolio_40_6927b03bf02ed.png', 'image', 10482, 0, '2025-11-27 01:58:19'),
(690, 51, '1.jpg', '../uploads/portfolio/portfolio_51_6927b10f4125d.jpg', 'image', 36135, 1, '2025-11-27 02:01:51'),
(691, 51, '2.png', '../uploads/portfolio/portfolio_51_6927b10f416ce.png', 'image', 596334, 0, '2025-11-27 02:01:51'),
(692, 51, '3.png', '../uploads/portfolio/portfolio_51_6927b10f4c7dc.png', 'image', 1498902, 0, '2025-11-27 02:01:51'),
(693, 51, '4.png', '../uploads/portfolio/portfolio_51_6927b10f6c04f.png', 'image', 974073, 0, '2025-11-27 02:01:51'),
(694, 51, '5.png', '../uploads/portfolio/portfolio_51_6927b10f7d900.png', 'image', 709268, 0, '2025-11-27 02:01:51'),
(695, 51, '6.png', '../uploads/portfolio/portfolio_51_6927b10f8b7d5.png', 'image', 577424, 0, '2025-11-27 02:01:51'),
(696, 51, '7.png', '../uploads/portfolio/portfolio_51_6927b10f97241.png', 'image', 1172113, 0, '2025-11-27 02:01:51'),
(697, 51, '8.png', '../uploads/portfolio/portfolio_51_6927b10fae9b1.png', 'image', 1058705, 0, '2025-11-27 02:01:51'),
(698, 51, '9.png', '../uploads/portfolio/portfolio_51_6927b10fc3da7.png', 'image', 1716025, 0, '2025-11-27 02:01:51'),
(699, 51, '10.png', '../uploads/portfolio/portfolio_51_6927b10fe70b6.png', 'image', 1466306, 0, '2025-11-27 02:01:52'),
(700, 51, '11.png', '../uploads/portfolio/portfolio_51_6927b1100e4bf.png', 'image', 812901, 0, '2025-11-27 02:01:52'),
(701, 51, '12.png', '../uploads/portfolio/portfolio_51_6927b1101fca6.png', 'image', 1097039, 0, '2025-11-27 02:01:52'),
(702, 51, '13.jpg', '../uploads/portfolio/portfolio_51_6927b11035431.jpg', 'image', 38134, 0, '2025-11-27 02:01:52'),
(703, 51, 'User Guide for the POS.pdf', '../uploads/portfolio/portfolio_51_6927b1103582b.pdf', 'document', 2932741, 0, '2025-11-27 02:01:52'),
(704, 52, '1_login.png', '../uploads/portfolio/portfolio_52_69295aeac7af7.png', 'image', 361630, 1, '2025-11-28 08:18:50'),
(705, 52, '2_Signup.png', '../uploads/portfolio/portfolio_52_69295aeac832a.png', 'image', 46862, 0, '2025-11-28 08:18:50'),
(706, 52, '3_dash.png', '../uploads/portfolio/portfolio_52_69295aeac86d4.png', 'image', 110699, 0, '2025-11-28 08:18:50'),
(707, 52, '4_trans.png', '../uploads/portfolio/portfolio_52_69295aeac8ac8.png', 'image', 67178, 0, '2025-11-28 08:18:50'),
(708, 52, '5_invntry.png', '../uploads/portfolio/portfolio_52_69295aeac8ff0.png', 'image', 79652, 0, '2025-11-28 08:18:50'),
(709, 52, '6_userprof.png', '../uploads/portfolio/portfolio_52_69295aeac94ca.png', 'image', 110945, 0, '2025-11-28 08:18:50'),
(710, 52, '7_adminportal.png', '../uploads/portfolio/portfolio_52_69295aeac980f.png', 'image', 285962, 0, '2025-11-28 08:18:50'),
(711, 52, '8_adminlogin.png', '../uploads/portfolio/portfolio_52_69295aeac9bb5.png', 'image', 87394, 0, '2025-11-28 08:18:50'),
(712, 52, '9_admindash.png', '../uploads/portfolio/portfolio_52_69295aeac9f1b.png', 'image', 76195, 0, '2025-11-28 08:18:50'),
(713, 52, '10_adminprof.png', '../uploads/portfolio/portfolio_52_69295aeaca24c.png', 'image', 130363, 0, '2025-11-28 08:18:50'),
(714, 52, '11_adminmangestore.png', '../uploads/portfolio/portfolio_52_69295aeaca5d9.png', 'image', 61104, 0, '2025-11-28 08:18:50'),
(715, 52, '12_adminmangestore.png', '../uploads/portfolio/portfolio_52_69295aeaca961.png', 'image', 86557, 0, '2025-11-28 08:18:50'),
(716, 52, '13_adminusermngt.png', '../uploads/portfolio/portfolio_52_69295aeacac88.png', 'image', 46575, 0, '2025-11-28 08:18:50'),
(717, 52, '14_adminaddusr.png', '../uploads/portfolio/portfolio_52_69295aeacaf7d.png', 'image', 62149, 0, '2025-11-28 08:18:50'),
(718, 52, '15_adminstoremngt.png', '../uploads/portfolio/portfolio_52_69295aead2d8b.png', 'image', 139279, 0, '2025-11-28 08:18:50'),
(719, 52, '16_spcstoredash.png', '../uploads/portfolio/portfolio_52_69295aead3260.png', 'image', 60040, 0, '2025-11-28 08:18:50'),
(720, 52, '17_admintransmngt.png', '../uploads/portfolio/portfolio_52_69295aead35be.png', 'image', 57663, 0, '2025-11-28 08:18:50'),
(721, 52, '18_adminstoreusermngt.png', '../uploads/portfolio/portfolio_52_69295aead3946.png', 'image', 84533, 0, '2025-11-28 08:18:50'),
(722, 52, '19_adminstoreinvntrymngt.png', '../uploads/portfolio/portfolio_52_69295aead3ce0.png', 'image', 115924, 0, '2025-11-28 08:18:50'),
(723, 52, '20_adminstreitemmgnt.png', '../uploads/portfolio/portfolio_52_69295aead4032.png', 'image', 100643, 0, '2025-11-28 08:18:50'),
(724, 52, '21_logout.png', '../uploads/portfolio/portfolio_52_69295afe5c4f4.png', 'image', 101001, 0, '2025-11-28 08:19:10'),
(725, 53, '1.png', '../uploads/portfolio/portfolio_53_692969aa04f5a.png', 'image', 41653, 1, '2025-11-28 09:21:46'),
(726, 53, '2.png', '../uploads/portfolio/portfolio_53_692969aa05db7.png', 'image', 22499, 0, '2025-11-28 09:21:46'),
(727, 53, '3.png', '../uploads/portfolio/portfolio_53_692969aa0702d.png', 'image', 40115, 0, '2025-11-28 09:21:46'),
(728, 53, '4.png', '../uploads/portfolio/portfolio_53_692969aa079af.png', 'image', 42359, 0, '2025-11-28 09:21:46'),
(729, 54, 'analytics.png', '../uploads/portfolio/portfolio_54_697465b81955d.png', 'image', 283835, 0, '2026-01-24 06:24:56'),
(730, 54, 'cart.png', '../uploads/portfolio/portfolio_54_697465b819ad1.png', 'image', 2240840, 0, '2026-01-24 06:24:56'),
(731, 54, 'cost. profile.png', '../uploads/portfolio/portfolio_54_697465b81a524.png', 'image', 1181597, 0, '2026-01-24 06:24:56'),
(732, 54, 'dashboard.png', '../uploads/portfolio/portfolio_54_697465b81ab3d.png', 'image', 321623, 0, '2026-01-24 06:24:56'),
(733, 54, 'homepage.png', '../uploads/portfolio/portfolio_54_697465b81df75.png', 'image', 4394834, 1, '2026-01-24 06:24:56'),
(734, 54, 'logout.png', '../uploads/portfolio/portfolio_54_697465b822f83.png', 'image', 661048, 0, '2026-01-24 06:24:56'),
(735, 54, 'manage order.png', '../uploads/portfolio/portfolio_54_697465b824aba.png', 'image', 301518, 0, '2026-01-24 06:24:56'),
(736, 54, 'message.png', '../uploads/portfolio/portfolio_54_697465b827269.png', 'image', 126455, 0, '2026-01-24 06:24:56'),
(737, 54, 'order tracking.png', '../uploads/portfolio/portfolio_54_697465b8293a0.png', 'image', 1281318, 0, '2026-01-24 06:24:56'),
(738, 54, 'products.png', '../uploads/portfolio/portfolio_54_697465b82ae31.png', 'image', 1686222, 0, '2026-01-24 06:24:56'),
(739, 54, 'profile.png', '../uploads/portfolio/portfolio_54_697465b82c3c3.png', 'image', 359463, 0, '2026-01-24 06:24:56'),
(740, 54, 'sales report.png', '../uploads/portfolio/portfolio_54_697465b82cfc9.png', 'image', 235590, 0, '2026-01-24 06:24:56'),
(741, 54, 'shop.png', '../uploads/portfolio/portfolio_54_697465b82d84c.png', 'image', 2342796, 0, '2026-01-24 06:24:56'),
(742, 54, 'user management.png', '../uploads/portfolio/portfolio_54_697465b82dcbb.png', 'image', 133337, 0, '2026-01-24 06:24:56'),
(743, 55, 'admin profile.png', '../uploads/portfolio/portfolio_55_697469c7b51df.png', 'image', 410649, 0, '2026-01-24 06:42:15'),
(744, 55, 'analytics.png', '../uploads/portfolio/portfolio_55_697469c7b5652.png', 'image', 280658, 0, '2026-01-24 06:42:15'),
(745, 55, 'cart.png', '../uploads/portfolio/portfolio_55_697469c7b58db.png', 'image', 1242699, 0, '2026-01-24 06:42:15'),
(746, 55, 'cost. profile.png', '../uploads/portfolio/portfolio_55_697469c7b5b2a.png', 'image', 734678, 0, '2026-01-24 06:42:15'),
(747, 55, 'dashboard.png', '../uploads/portfolio/portfolio_55_697469c7b5e72.png', 'image', 1273333, 0, '2026-01-24 06:42:15'),
(748, 55, 'hompage.png', '../uploads/portfolio/portfolio_55_697469c7b60d0.png', 'image', 3939307, 1, '2026-01-24 06:42:15'),
(749, 55, 'logout.png', '../uploads/portfolio/portfolio_55_697469c7b64ab.png', 'image', 661048, 0, '2026-01-24 06:42:15'),
(750, 55, 'message.png', '../uploads/portfolio/portfolio_55_697469c7b679d.png', 'image', 140817, 0, '2026-01-24 06:42:15'),
(751, 55, 'order tracking.png', '../uploads/portfolio/portfolio_55_697469c7b6c3f.png', 'image', 850223, 0, '2026-01-24 06:42:15'),
(752, 55, 'order.png', '../uploads/portfolio/portfolio_55_697469c7b6f87.png', 'image', 883208, 0, '2026-01-24 06:42:15'),
(753, 55, 'products.png', '../uploads/portfolio/portfolio_55_697469c7b7269.png', 'image', 1374288, 0, '2026-01-24 06:42:15'),
(754, 55, 'sales report.png', '../uploads/portfolio/portfolio_55_697469c7b75fb.png', 'image', 249817, 0, '2026-01-24 06:42:15'),
(755, 55, 'Shop.png', '../uploads/portfolio/portfolio_55_697469c7b78da.png', 'image', 1346360, 0, '2026-01-24 06:42:15'),
(756, 55, 'user management.png', '../uploads/portfolio/portfolio_55_697469c7b7bce.png', 'image', 182341, 0, '2026-01-24 06:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_items`
--

CREATE TABLE `portfolio_items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `project_url` varchar(500) DEFAULT NULL,
  `technologies` text DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `featured_image` varchar(500) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_items`
--

INSERT INTO `portfolio_items` (`id`, `title`, `description`, `category`, `project_url`, `technologies`, `client`, `completion_date`, `featured_image`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(40, 'EDPtech Management System', 'The EDPtech Management System is a digital platform designed to streamline and automate the workflow of EDP technicians. It provides efficient tools for managing maintenance requests, tracking technical tasks, and organizing equipment or system records, ensuring improved productivity and transparency within the EDP department.', 'software-development', 'http://localhost/EDP/index.php', 'HTML, CSS, PHP, JAVASCRIPT and PYTHON', '1 Prime Retail Corporation - IT Department', '2025-09-25', '../uploads/portfolio/portfolio_40_690324beab70c.png', 1, 'published', '2025-10-30 08:41:34', '2025-11-27 01:58:19'),
(41, 'MDC LIBRARY MANAGEMENT SYSTEM', 'The MDC Library Management System is a web-based application developed for Metro Dumaguete College (MDC) to streamline and modernize library operations. It provides an efficient way to manage book inventories, borrowing and returning processes, and student library transactions. The system is designed to improve accessibility, accuracy, and productivity for both librarians and students.', 'software-development', 'http://mdclibrary.site/', 'HTML, CSS, PHP, and JAVASCRIPT', 'Metro Dumaguete College', '2025-04-15', '../uploads/portfolio/portfolio_41_6908636652488.png', 1, 'published', '2025-11-03 08:10:14', '2025-11-03 08:10:14'),
(42, 'MDC LIBRARY MANAGEMENT SYSTEM', 'The MDC Library Management System is a web-based application developed for Metro Dumaguete College (MDC) to streamline and modernize library operations. It provides an efficient way to manage book inventories, borrowing and returning processes, and student library transactions. The system is designed to improve accessibility, accuracy, and productivity for both librarians and students.', 'web-development', 'http://mdclibrary.site/', 'HTML, CSS, PHP, and JAVASCRIPT', 'Metro Dumaguete College', '2025-04-15', '../uploads/portfolio/portfolio_42_690863a837397.png', 1, 'published', '2025-11-03 08:11:20', '2025-11-03 08:11:20'),
(45, 'ECWS Inventory Management System', 'The ECWS Inventory Management System is a modern Point of Sale (POS) and inventory solution developed for ECWS Convenience Store to efficiently handle daily sales transactions, stock management, and product monitoring. The system ensures smooth coordination between sales and inventory operations, minimizing human error and improving business efficiency.', 'web-development', 'http://localhost/ecws/index.php', 'HTML, CSS, PHP, and JAVASCRIPT', 'CAAP - ECWS Department', '2025-07-14', '../uploads/portfolio/portfolio_45_69086e453dd6c.png', 1, 'published', '2025-11-03 08:56:37', '2025-11-03 08:56:37'),
(46, 'ECWS Inventory Management System', 'The ECWS Inventory Management System is a modern Point of Sale (POS) and inventory solution developed for ECWS Convenience Store to efficiently handle daily sales transactions, stock management, and product monitoring. The system ensures smooth coordination between sales and inventory operations, minimizing human error and improving business efficiency.', 'software-development', 'http://localhost/ecws/index.php', 'HTML, CSS, PHP, and JAVASCRIPT', 'CAAP - ECWS Department', '2025-07-14', '../uploads/portfolio/portfolio_46_69086e6aa4336.png', 1, 'published', '2025-11-03 08:57:14', '2025-11-03 08:57:14'),
(47, 'St4nger Development Services', 'St4nger Development Services is a versatile tech solutions provider specializing in modern and efficient systems development. The project focuses on delivering high-quality software solutions tailored to the needs of businesses, students, and organizations. With a strong emphasis on usability, innovation, and performance, St4nger Development Services offers a range of digital products including:\r\n\r\nWeb Systems Development (POS systems, LMS, inventory systems, management platforms)\r\n\r\nCustom Software Solutions tailored to client requirements\r\n\r\nDatabase Design & Integration\r\n\r\nUI/UX Design for Modern Interfaces\r\n\r\nAutomation Tools and Utility Applications\r\n\r\nTechnical Support & System Maintenance\r\n\r\nThe main goal of St4nger Development Services is to create accessible, reliable, and smart systems that help clients improve efficiency, manage data, and enhance digital operations.\r\n\r\nDriven by continuous learning and real-world development experience, St4nger Development Services aims to deliver professional-grade solutions with clean code, user-friendly features, and strong system performance.', 'web-development', 'https://st4ngerdev.ct.ws/', 'HTML, CSS, PHP, BOOTSRAP, JAVASCRIPT, and PYTHON', 'St4nger Dev', '2025-11-08', '../uploads/portfolio/portfolio_47_691bd75874fc5.png', 1, 'published', '2025-11-18 02:18:00', '2025-11-18 02:18:00'),
(48, 'St4nger AI â€“ Your Advanced Artificial Intelligence Assistant', 'St4nger AI is a powerful and intelligent virtual assistant designed to help you accomplish more with ease and efficiency. From answering questions and providing expert guidance to assisting with tasks, research, and creative projects, St4nger AI adapts to your needs and enhances productivity every step of the way. With smart responses, intuitive learning, and cutting-edge AI technology, St4nger AI is always ready to support youâ€”anytime, anywhere.', 'software-development', 'http://localhost/EDP/ai.php', 'HTML, CSS, PHP, BOOTSRAP, JAVASCRIPT, and PYTHON', 'St4nger Dev', '2025-09-10', '../uploads/portfolio/portfolio_48_6927aadce69e8.png', 1, 'published', '2025-11-27 01:35:24', '2025-11-27 01:35:24'),
(49, 'Matrix Operations to Transform and Combine Images,', 'This project demonstrates how matrix operations can be applied to manipulate and merge digital images using the Python programming language. By performing transformations such as scaling, rotation, translation, and blending, we can reshape and combine images with precision. Pythonâ€™s powerful libraries like NumPy and OpenCV enable efficient pixel-level control, making it possible to generate new visual effects and seamless image compositions. This task highlights the essential role of matrix-based processing in modern image editing and computer graphics', 'application-development', 'http://localhost:8888/notebooks/midterm_project.ipynb', 'PYTHON', 'MDC Students', '2025-10-10', '../uploads/portfolio/portfolio_49_6927add932b65.png', 1, 'published', '2025-11-27 01:48:09', '2025-11-27 01:48:40'),
(50, 'Four ACC Angel\'s Bakeshop POS-Inventory Management System', 'The Four ACC Angel\'s Bakeshop POS-Inventory Management System is designed to efficiently manage the bakeryâ€™s daily operationsâ€”covering inventory tracking, product management, and sales processing through an organized and user-friendly platform. This comprehensive system enhances productivity and ensures accurate monitoring of goods from preparation to sale.\r\n\r\nKey Features\r\n\r\nðŸ”¹ Point-of-Sale (POS) Module\r\nâ€“ Fast and seamless checkout process\r\nâ€“ Automatic calculation of total bills and change\r\nâ€“ Receipt printing for every transaction\r\nâ€“ User authentication for secure cashier access\r\n\r\nðŸ”¹ Inventory Management\r\nâ€“ Real-time stock monitoring for raw materials and baked products\r\nâ€“ Notifications for low-stock or expiring items\r\nâ€“ Ability to add, update, or remove inventory items\r\nâ€“ Detailed tracking of product quantities and costs\r\n\r\nðŸ”¹ Product Management\r\nâ€“ Manage bakery items with pricing, categories, and item details\r\nâ€“ Update product availability and pricing easily\r\nâ€“ View product lists with search and filter options\r\n\r\nðŸ”¹ Sales Records & Reporting\r\nâ€“ Daily, weekly, and monthly sales reports\r\nâ€“ Secure database storage of transaction history\r\nâ€“ Exportable reports for business review and auditing\r\n\r\nðŸ”¹ User Roles & Security\r\nâ€“ Admin and cashier account permissions\r\nâ€“ Secured login system to protect business data\r\n\r\nWith this system in place, Four ACC Angel\'s Bakeshop can maintain an organized workflow, reduce errors, and ensure efficient serviceâ€”ultimately supporting smoother business operations and improved customer satisfaction.', 'application-development', 'http://localhost/store/index.php', 'HTML, CSS, PHP, BOOTSRAP, JAVASCRIPT, and PYTHON', 'FOUR ACC Angel\'s Bakeshop', '0000-00-00', '../uploads/portfolio/portfolio_50_6927afe41c285.png', 1, 'published', '2025-11-27 01:56:51', '2025-11-27 01:56:52'),
(51, 'Four ACC Angel\'s Bakeshop POS-Inventory Management System', 'The Four ACC Angel\'s Bakeshop POS-Inventory Management System is designed to efficiently manage the bakeryâ€™s daily operationsâ€”covering inventory tracking, product management, and sales processing through an organized and user-friendly platform. This comprehensive system enhances productivity and ensures accurate monitoring of goods from preparation to sale.\r\n\r\nKey Features\r\n\r\nðŸ”¹ Point-of-Sale (POS) Module\r\nâ€“ Fast and seamless checkout process\r\nâ€“ Automatic calculation of total bills and change\r\nâ€“ Receipt printing for every transaction\r\nâ€“ User authentication for secure cashier access\r\n\r\nðŸ”¹ Inventory Management\r\nâ€“ Real-time stock monitoring for raw materials and baked products\r\nâ€“ Notifications for low-stock or expiring items\r\nâ€“ Ability to add, update, or remove inventory items\r\nâ€“ Detailed tracking of product quantities and costs\r\n\r\nðŸ”¹ Product Management\r\nâ€“ Manage bakery items with pricing, categories, and item details\r\nâ€“ Update product availability and pricing easily\r\nâ€“ View product lists with search and filter options\r\n\r\nðŸ”¹ Sales Records & Reporting\r\nâ€“ Daily, weekly, and monthly sales reports\r\nâ€“ Secure database storage of transaction history\r\nâ€“ Exportable reports for business review and auditing\r\n\r\nðŸ”¹ User Roles & Security\r\nâ€“ Admin and cashier account permissions\r\nâ€“ Secured login system to protect business data\r\n\r\nWith this system in place, Four ACC Angel\'s Bakeshop can maintain an organized workflow, reduce errors, and ensure efficient serviceâ€”ultimately supporting smoother business operations and improved customer satisfaction.', 'software-development', 'http://localhost/store/index.php', 'HTML, CSS, PHP, BOOTSRAP, JAVASCRIPT, and PYTHON', 'FOUR ACC Angel\'s Bakeshop', '2025-08-20', '../uploads/portfolio/portfolio_51_6927b10f4125d.jpg', 1, 'published', '2025-11-27 02:01:51', '2025-11-27 02:01:52'),
(52, 'Yummy Checken POS (Point Of Sales) v3.0', 'Yummy Chicken POS (Point of Sales) v3.0 is a fast, reliable, and user-friendly system designed for efficient restaurant and food business operations. It features a smooth POS interface for quick order processing, complete product and menu management, real-time inventory monitoring with low-stock alerts, and detailed sales reporting with daily, weekly, and monthly summaries. The system supports user accounts with admin and cashier roles, secure login, customer information storage, automatic receipt generation, and customizable store settings. Version 3.0 includes improved performance, enhanced security, optimized database handling, updated reporting layouts, and an overall better and more responsive user experience.', 'software-development', 'http://localhost/yummy/index.php', 'HTML, CSS, PHP, and JAVASCRIPT', 'Yummy Chicken', '2025-11-28', '../uploads/portfolio/portfolio_52_69295aeac7af7.png', 1, 'published', '2025-11-28 08:18:50', '2025-11-28 08:19:10'),
(53, 'Snake Game', 'The Snake Game app is a modern take on the iconic retro game, offering smooth animations, intuitive controls, and a clean interface. Players control a snake that grows longer each time it eats food, increasing the challenge as the play area becomes tighter. Avoid running into walls or your own tail while trying to achieve the highest score possible. With responsive gameplay, simple mechanics, and lightweight performance, this Snake Game delivers a fun and nostalgic experience suitable for both casual players and classic arcade fans.', 'application-development', 'http://localhost:5000/', 'Typescript, Python, Javascript and React Native', 'St4nger Dev', '2025-09-25', '../uploads/portfolio/portfolio_53_692969aa04f5a.png', 1, 'published', '2025-11-28 09:21:46', '2025-11-28 09:28:47'),
(54, 'Chrono Verse Shop', 'ChronoVerse isn\'t just a timepiece â€” it\'s a universe on your wrist. With exposed gears, cosmic blue accents, and master-crafted mechanics, each watch reveals the beauty of time in motion.', 'web-development', 'http://localhost/Shop/index.php', 'HTML, CSS, PHP, JAVASCRIPT and MySQL', 'STUDENT', '2026-01-22', '../uploads/portfolio/portfolio_54_697465b81df75.png', 1, 'published', '2026-01-24 06:24:56', '2026-01-24 06:24:56'),
(55, 'Beautinay', 'Where every product tells a story of elegance and confidence. Premium cosmetics curated for the modern woman. From hydrating lip stains to flawless complexion products, find your perfect beauty match.', 'web-development', 'http://localhost/beautinay/index.php', 'HTML, CSS, PHP, JAVASCRIPT and MySQL', 'STUDENT', '2026-01-23', '../uploads/portfolio/portfolio_55_697469c7b60d0.png', 1, 'published', '2026-01-24 06:42:15', '2026-01-24 06:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Active','Completed','On Hold') DEFAULT 'Active',
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `site_title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `admin_email` varchar(255) NOT NULL,
  `timezone` varchar(100) DEFAULT 'UTC',
  `maintenance_mode` tinyint(1) DEFAULT 0,
  `user_registration` tinyint(1) DEFAULT 1,
  `email_notifications` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `site_description` text DEFAULT NULL,
  `subdescription` text DEFAULT NULL,
  `address` varchar(255) DEFAULT 'Cadawinonan, Dumaguete City, Negros Oriental',
  `phone` varchar(50) DEFAULT '09056152262',
  `hero_image` varchar(255) DEFAULT NULL,
  `google_analytics` tinyint(1) DEFAULT 1,
  `social_sharing` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_title`, `subtitle`, `admin_email`, `timezone`, `maintenance_mode`, `user_registration`, `email_notifications`, `created_at`, `site_description`, `subdescription`, `address`, `phone`, `hero_image`, `google_analytics`, `social_sharing`) VALUES
(1, 'St4nger', 'Development Services', 'hacknet395@gmail.com', 'UTC', 0, 0, 0, '2025-10-28 09:43:17', 'Your partner in creative and efficient software development.', 'Turning your vision into functional, scalable solutions.', 'Cadawinonan, Dumaguete City, Negros Oriental', '09056152262', 'image/background.avif', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `created_at`, `type`) VALUES
(2, 'hacknet395@gmail.com', '$2b$12$c2W69iLwFM1tIOdwqX6wtu9.CZKF6Ku5U0/nEA13PVCXnrrV.ubVq', 'St4nger', '2025-10-24 07:28:10', 'admin'),
(19, 'clamihoy20@gmail.com', '$2y$10$hpikfM2dmaghBxcz1JO2UuyiE/JXCblmHiO49xc2Vc5023fNOzyPW', 'Charlie', '2025-10-29 06:22:34', 'user'),
(21, 'jm26@gmail.com', '$2y$10$8aZa8PGKBSh3pKB5kjGTYOqAsuudgHVC2AiGjFT5bG1rkoqN.xcUa', 'JManuel', '2026-01-15 02:34:20', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(50) NOT NULL,
  `visit_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `ip_address`, `visit_time`) VALUES
(14, '127.0.0.1', '2025-10-24 07:06:43'),
(15, '127.0.0.1', '2025-10-25 09:24:45'),
(16, '127.0.0.1', '2025-10-27 01:38:16'),
(17, '127.0.0.1', '2025-10-28 08:33:11'),
(18, '127.0.0.1', '2025-10-29 00:57:14'),
(19, '127.0.0.1', '2025-10-30 08:35:55'),
(20, '127.0.0.1', '2025-11-03 08:01:30'),
(21, '103.68.158.10', '2025-11-04 10:04:41'),
(22, '103.68.158.10', '2025-11-06 01:29:26'),
(23, '103.68.158.10', '2025-11-06 08:18:38'),
(24, '103.68.158.10', '2025-11-07 09:34:13'),
(25, '103.68.158.10', '2025-11-18 02:11:14'),
(26, '103.68.158.10', '2025-11-21 08:05:28'),
(27, '103.68.158.10', '2025-11-26 03:11:53'),
(28, '103.68.158.10', '2025-11-27 01:25:36'),
(29, '103.68.158.10', '2025-11-28 08:15:35'),
(30, '103.105.214.86', '2025-12-01 07:42:02'),
(31, '103.105.214.93', '2025-12-05 11:32:55'),
(32, '103.68.158.10', '2026-01-15 02:33:03'),
(33, '175.176.64.82', '2026-01-15 02:48:07'),
(34, '103.68.158.10', '2026-01-20 08:53:03'),
(35, '103.68.158.10', '2026-01-24 06:14:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `analytics_data`
--
ALTER TABLE `analytics_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conversation`
--
ALTER TABLE `conversation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_files`
--
ALTER TABLE `portfolio_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `portfolio_id` (`portfolio_id`);

--
-- Indexes for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `analytics_data`
--
ALTER TABLE `analytics_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversation`
--
ALTER TABLE `conversation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `portfolio_files`
--
ALTER TABLE `portfolio_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=757;

--
-- AUTO_INCREMENT for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `portfolio_files`
--
ALTER TABLE `portfolio_files`
  ADD CONSTRAINT `portfolio_files_ibfk_1` FOREIGN KEY (`portfolio_id`) REFERENCES `portfolio_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
