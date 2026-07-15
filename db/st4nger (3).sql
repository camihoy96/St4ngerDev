-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 09:42 AM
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
-- Database: `st4nger`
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
(153, 20, '1.png', '../uploads/portfolio/portfolio_20_6901bde9c567c.png', 'image', 61143, 0, '2025-10-29 07:10:33'),
(154, 20, '2.png', '../uploads/portfolio/portfolio_20_6901bde9da2ae.png', 'image', 16003, 0, '2025-10-29 07:10:33'),
(155, 20, '3.png', '../uploads/portfolio/portfolio_20_6901bde9da45f.png', 'image', 54673, 1, '2025-10-29 07:10:33'),
(156, 20, 'A_-_B_solution.jpg', '../uploads/portfolio/portfolio_20_6901bde9da5cd.jpg', 'image', 53199, 0, '2025-10-29 07:10:33'),
(157, 20, 'A_+_B_solution.jpg', '../uploads/portfolio/portfolio_20_6901bde9da716.jpg', 'image', 57640, 0, '2025-10-29 07:10:33'),
(158, 20, 'blurred.jpg', '../uploads/portfolio/portfolio_20_6901bde9e54c2.jpg', 'image', 3046, 0, '2025-10-29 07:10:33'),
(159, 20, 'blurred_final.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5665.jpg', 'image', 6018, 0, '2025-10-29 07:10:33'),
(160, 20, 'blurred_final_display.jpg', '../uploads/portfolio/portfolio_20_6901bde9e57d3.jpg', 'image', 17701, 0, '2025-10-29 07:10:33'),
(161, 20, 'C_add.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5903.jpg', 'image', 8860, 0, '2025-10-29 07:10:33'),
(162, 20, 'C_add_display.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5a2b.jpg', 'image', 17135, 0, '2025-10-29 07:10:33'),
(163, 20, 'C_scalar.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5b67.jpg', 'image', 10064, 0, '2025-10-29 07:10:33'),
(164, 20, 'C_scalar_display.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5c91.jpg', 'image', 20446, 0, '2025-10-29 07:10:33'),
(165, 20, 'C_sub.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5dbc.jpg', 'image', 4201, 0, '2025-10-29 07:10:33'),
(166, 20, 'C_sub_display.jpg', '../uploads/portfolio/portfolio_20_6901bde9e5eeb.jpg', 'image', 15414, 0, '2025-10-29 07:10:33'),
(167, 20, 'original_images.jpg', '../uploads/portfolio/portfolio_20_6901bde9e601a.jpg', 'image', 36878, 0, '2025-10-29 07:10:33'),
(168, 20, 'project.pdf', '../uploads/portfolio/portfolio_20_6901bde9e6150.pdf', 'document', 666489, 0, '2025-10-29 07:10:33'),
(169, 20, 'reflect_X.jpg', '../uploads/portfolio/portfolio_20_6901bde9e628a.jpg', 'image', 7909, 0, '2025-10-29 07:10:33'),
(170, 20, 'reflect_x_mm.jpg', '../uploads/portfolio/portfolio_20_6901bde9e63bd.jpg', 'image', 4245, 0, '2025-10-29 07:10:33'),
(171, 20, 'reflect_x_mm_display.jpg', '../uploads/portfolio/portfolio_20_6901bde9e64e3.jpg', 'image', 19214, 0, '2025-10-29 07:10:33'),
(172, 20, 'reflect_Y.jpg', '../uploads/portfolio/portfolio_20_6901bde9e65fd.jpg', 'image', 7765, 0, '2025-10-29 07:10:33'),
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
(581, 43, '1.jpg', '../uploads/portfolio/portfolio_43_69086772d2a02.jpg', 'image', 36135, 1, '2025-11-03 08:27:30'),
(582, 43, '2.png', '../uploads/portfolio/portfolio_43_690867730dbde.png', 'image', 596334, 0, '2025-11-03 08:27:31'),
(583, 43, '3.png', '../uploads/portfolio/portfolio_43_690867730df61.png', 'image', 1498902, 0, '2025-11-03 08:27:31'),
(584, 43, '4.png', '../uploads/portfolio/portfolio_43_690867730e14c.png', 'image', 974073, 0, '2025-11-03 08:27:31'),
(585, 43, '5.png', '../uploads/portfolio/portfolio_43_690867730e2ee.png', 'image', 709268, 0, '2025-11-03 08:27:31'),
(586, 43, '6.png', '../uploads/portfolio/portfolio_43_690867730e4e4.png', 'image', 577424, 0, '2025-11-03 08:27:31'),
(587, 43, '7.png', '../uploads/portfolio/portfolio_43_690867730e6c2.png', 'image', 1172113, 0, '2025-11-03 08:27:31'),
(588, 43, '8.png', '../uploads/portfolio/portfolio_43_690867730e863.png', 'image', 1058705, 0, '2025-11-03 08:27:31'),
(589, 43, '9.png', '../uploads/portfolio/portfolio_43_690867730e9bf.png', 'image', 1716025, 0, '2025-11-03 08:27:31'),
(590, 43, '10.png', '../uploads/portfolio/portfolio_43_690867730eaf0.png', 'image', 1466306, 0, '2025-11-03 08:27:31'),
(591, 43, '11.png', '../uploads/portfolio/portfolio_43_690867732ee67.png', 'image', 812901, 0, '2025-11-03 08:27:31'),
(592, 43, '12.png', '../uploads/portfolio/portfolio_43_690867732f06a.png', 'image', 1097039, 0, '2025-11-03 08:27:31'),
(593, 43, '13.jpg', '../uploads/portfolio/portfolio_43_690867732f1f6.jpg', 'image', 38134, 0, '2025-11-03 08:27:31'),
(595, 44, '1.jpg', '../uploads/portfolio/portfolio_44_690867a65cc62.jpg', 'image', 36135, 1, '2025-11-03 08:28:22'),
(596, 44, '2.png', '../uploads/portfolio/portfolio_44_690867a67e4b5.png', 'image', 596334, 0, '2025-11-03 08:28:22'),
(597, 44, '3.png', '../uploads/portfolio/portfolio_44_690867a67e710.png', 'image', 1498902, 0, '2025-11-03 08:28:22'),
(598, 44, '4.png', '../uploads/portfolio/portfolio_44_690867a67e93e.png', 'image', 974073, 0, '2025-11-03 08:28:22'),
(599, 44, '5.png', '../uploads/portfolio/portfolio_44_690867a67eb22.png', 'image', 709268, 0, '2025-11-03 08:28:22'),
(600, 44, '6.png', '../uploads/portfolio/portfolio_44_690867a67ecbc.png', 'image', 577424, 0, '2025-11-03 08:28:22'),
(601, 44, '7.png', '../uploads/portfolio/portfolio_44_690867a69a7b0.png', 'image', 1172113, 0, '2025-11-03 08:28:22'),
(602, 44, '8.png', '../uploads/portfolio/portfolio_44_690867a69a991.png', 'image', 1058705, 0, '2025-11-03 08:28:22'),
(603, 44, '9.png', '../uploads/portfolio/portfolio_44_690867a69ad4d.png', 'image', 1716025, 0, '2025-11-03 08:28:22'),
(604, 44, '10.png', '../uploads/portfolio/portfolio_44_690867a69afe7.png', 'image', 1466306, 0, '2025-11-03 08:28:22'),
(605, 44, '11.png', '../uploads/portfolio/portfolio_44_690867a69b1a2.png', 'image', 812901, 0, '2025-11-03 08:28:22'),
(606, 44, '12.png', '../uploads/portfolio/portfolio_44_690867a69b3c1.png', 'image', 1097039, 0, '2025-11-03 08:28:22'),
(607, 44, '13.jpg', '../uploads/portfolio/portfolio_44_690867a69b576.jpg', 'image', 38134, 0, '2025-11-03 08:28:22'),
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
(625, 44, 'User Guide for the POS.pdf', '../uploads/portfolio/portfolio_44_69086f2aa8d26.pdf', 'document', 2932741, 0, '2025-11-03 09:00:26'),
(626, 43, 'User Guide for the POS.pdf', '../uploads/portfolio/portfolio_43_69086f40e1875.pdf', 'document', 2932741, 0, '2025-11-03 09:00:48');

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
(20, 'Matrix Image Operations and Transformations', 'This project demonstrates how matrix operations can be applied to image processing. Two grayscale images are converted into 20×20 matrices and manipulated through addition, subtraction, scalar multiplication, reflections, and blurring. Each operation shows how mathematical computations affect image appearance. The activity highlights the connection between linear algebra and digital imaging, illustrating how numbers and matrices can transform visual data.', 'application-development', 'http://localhost:8888/notebooks/midterm_project.ipynb', 'Python', 'MDC Students', '2025-09-20', '../uploads/portfolio/portfolio_20_6901bde9da45f.png', 1, 'published', '2025-10-29 07:10:33', '2025-10-30 08:42:44'),
(40, 'EDPtech Management System', 'The EDPtech Management System is a digital platform designed to streamline and automate the workflow of EDP technicians. It provides efficient tools for managing maintenance requests, tracking technical tasks, and organizing equipment or system records, ensuring improved productivity and transparency within the EDP department.', 'software-development', 'http://localhost/EDP/index.php', 'HTML, CSS, PHP, JAVASCRIPT and PYTHON', '1 Prime Retail Corporation - IT Department', '2025-09-25', '../uploads/portfolio/portfolio_40_690324beab70c.png', 1, 'published', '2025-10-30 08:41:34', '2025-10-30 08:41:34'),
(41, 'MDC LIBRARY MANAGEMENT SYSTEM', 'The MDC Library Management System is a web-based application developed for Metro Dumaguete College (MDC) to streamline and modernize library operations. It provides an efficient way to manage book inventories, borrowing and returning processes, and student library transactions. The system is designed to improve accessibility, accuracy, and productivity for both librarians and students.', 'software-development', 'http://mdclibrary.site/', 'HTML, CSS, PHP, and JAVASCRIPT', 'Metro Dumaguete College', '2025-04-15', '../uploads/portfolio/portfolio_41_6908636652488.png', 1, 'published', '2025-11-03 08:10:14', '2025-11-03 08:10:14'),
(42, 'MDC LIBRARY MANAGEMENT SYSTEM', 'The MDC Library Management System is a web-based application developed for Metro Dumaguete College (MDC) to streamline and modernize library operations. It provides an efficient way to manage book inventories, borrowing and returning processes, and student library transactions. The system is designed to improve accessibility, accuracy, and productivity for both librarians and students.', 'web-development', 'http://mdclibrary.site/', 'HTML, CSS, PHP, and JAVASCRIPT', 'Metro Dumaguete College', '2025-04-15', '../uploads/portfolio/portfolio_42_690863a837397.png', 1, 'published', '2025-11-03 08:11:20', '2025-11-03 08:11:20'),
(43, 'Four ACC Angel’s Bakeshop POS-Inventory Management System', 'Efficiently managing the Four ACC angel\'s bakery\'s inventory, sales, And products with a comprehensive system.\r\nCharacterize in different features:\r\n	Product Management                      \r\n	Sales Tracking\r\n	Reporting\r\n	Inventory Tracking\r\n	Receipt Generation\r\n	Sales Analytics', 'application-development', 'http://localhost/store/index.php', 'HTML, CSS, PHP, JAVASCRIPT and ELECTRON', 'Four ACC Angel\'s Bakeshop', '2025-08-20', '../uploads/portfolio/portfolio_43_69086772d2a02.jpg', 1, 'published', '2025-11-03 08:27:30', '2025-11-03 09:00:48'),
(44, 'Four ACC Angel’s Bakeshop POS-Inventory Management System', 'Efficiently managing the Four ACC angel\'s bakery\'s inventory, sales, And products with a comprehensive system. Characterize in different features:  Product Management  Sales Tracking  Reporting  Inventory Tracking  Receipt Generation  Sales Analytics', 'software-development', 'http://localhost/store/index.php', 'HTML, CSS, PHP, JAVASCRIPT and ELECTRON', 'Four ACC Angel\'s Bakeshop', '2025-08-20', '../uploads/portfolio/portfolio_44_690867a65cc62.jpg', 1, 'published', '2025-11-03 08:28:22', '2025-11-03 09:00:26'),
(45, 'ECWS Inventory Management System', 'The ECWS Inventory Management System is a modern Point of Sale (POS) and inventory solution developed for ECWS Convenience Store to efficiently handle daily sales transactions, stock management, and product monitoring. The system ensures smooth coordination between sales and inventory operations, minimizing human error and improving business efficiency.', 'web-development', 'http://localhost/ecws/index.php', 'HTML, CSS, PHP, and JAVASCRIPT', 'CAAP - ECWS Department', '2025-07-14', '../uploads/portfolio/portfolio_45_69086e453dd6c.png', 1, 'published', '2025-11-03 08:56:37', '2025-11-03 08:56:37'),
(46, 'ECWS Inventory Management System', 'The ECWS Inventory Management System is a modern Point of Sale (POS) and inventory solution developed for ECWS Convenience Store to efficiently handle daily sales transactions, stock management, and product monitoring. The system ensures smooth coordination between sales and inventory operations, minimizing human error and improving business efficiency.', 'software-development', 'http://localhost/ecws/index.php', 'HTML, CSS, PHP, and JAVASCRIPT', 'CAAP - ECWS Department', '2025-07-14', '../uploads/portfolio/portfolio_46_69086e6aa4336.png', 1, 'published', '2025-11-03 08:57:14', '2025-11-03 08:57:14');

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
(19, 'clamihoy20@gmail.com', '$2y$10$hpikfM2dmaghBxcz1JO2UuyiE/JXCblmHiO49xc2Vc5023fNOzyPW', 'Charlie', '2025-10-29 06:22:34', 'user');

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
(20, '127.0.0.1', '2025-11-03 08:01:30');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=627;

--
-- AUTO_INCREMENT for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
