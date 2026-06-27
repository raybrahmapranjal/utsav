-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 02, 2026 at 09:40 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u355669643_pl_utsav25`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `head` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `link` varchar(100) NOT NULL,
  `thumbnail` varchar(100) NOT NULL,
  `event_organiser` varchar(200) NOT NULL,
  `create_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `title`, `head`, `description`, `link`, `thumbnail`, `event_organiser`, `create_at`) VALUES
(3, 'About the Event', 'test', '<h4><strong>Welcome to \"PRITI LAGNIK MAHA MAHOTSAV\" The Holy 138th Birth Anniversary of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra</strong></h4>', 'https://youtu.be/4GrG8f6sbOg?si=SCcQV7PbTb_2MT21', 'images/about_thumbnail/271d79ba6d057d1d0a12638f6bacf1e4_PRITI-LAGNIK_MAHA_MAHATSOV1.png', 'pdfs/about_pdf/9155aa7c631ea925d57763f463b32988_reception-committee-members-PLMM2025.pdf', '2025-12-03');

-- --------------------------------------------------------

--
-- Table structure for table `breadcrumb_banner`
--

CREATE TABLE `breadcrumb_banner` (
  `id` int(100) NOT NULL,
  `img` text DEFAULT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `breadcrumb_banner`
--

INSERT INTO `breadcrumb_banner` (`id`, `img`, `created_at`) VALUES
(2, 'images/breadcrumb_image/163db29fcdd534bd3f8f5175f7fa0ef3_Screenshot_2025-12-10_at_10.03.58PM.png', '2025-12-04');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `map_link` varchar(100) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `phone`, `email`, `address`, `map_link`, `created_at`) VALUES
(3, '8011123675', 'satsangvihargossaigaon@gmail.com', '<p>SATSANG VIHAR GOSSAIGAON</p>', 'https://maps.app.goo.gl/TitAVQwo11oB6KcR9', '2025-12-04');

-- --------------------------------------------------------

--
-- Table structure for table `counter`
--

CREATE TABLE `counter` (
  `id` int(11) NOT NULL,
  `total_visits` bigint(20) NOT NULL DEFAULT 0,
  `last_updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `counter`
--

INSERT INTO `counter` (`id`, `total_visits`, `last_updated`) VALUES
(1, 43583, '2026-05-02 09:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `details`
--

CREATE TABLE `details` (
  `id` int(11) NOT NULL,
  `app_name` varchar(200) DEFAULT NULL,
  `logo` varchar(200) DEFAULT NULL,
  `created_date` date DEFAULT NULL,
  `created_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `details`
--

INSERT INTO `details` (`id`, `app_name`, `logo`, `created_date`, `created_time`) VALUES
(3, 'Priti-Lagnik Maha Mahotsav 2025', 'images/website_logo/65e7a94b23fc126910f29fb5e71e4ac6_Untitled_design_-_2025-12-10T132553.825_1.png', '2025-12-04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `event_details`
--

CREATE TABLE `event_details` (
  `id` int(1) NOT NULL,
  `event_pdf` text NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_details`
--

INSERT INTO `event_details` (`id`, `event_pdf`, `created_at`) VALUES
(3, 'pdfs/event_details_pdfs/9db447ba8ec162a2ca64b1c500fc1922_joyguri_pdf-1.pdf', '2025-12-08'),
(4, 'pdfs/event_details_pdfs/69396e67c8a81_Green_White_Modern_Medical_Service_Poster.pdf', '2025-12-10'),
(5, 'pdfs/event_details_pdfs/69396ec1d0664_Brown_and_Beige_Simple_Hotel_Booking_Instagram_Post.pdf', '2025-12-10');

-- --------------------------------------------------------

--
-- Table structure for table `hero_section`
--

CREATE TABLE `hero_section` (
  `id` int(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `event_date` date NOT NULL,
  `image` text NOT NULL,
  `date_created` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_section`
--

INSERT INTO `hero_section` (`id`, `title`, `description`, `event_date`, `image`, `date_created`) VALUES
(3, 'Priti-Lagnik Maha Mahotsav 2025', 'The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra', '2025-12-21', 'images/herobanner/12884d14d9ea29b9b0f5a04d5317f4cd_The_Holy_137th_Birth_Celebration_of_Sree_Sree_Thakur_Anukulchandra_5_1.png', '2025-12-04');

-- --------------------------------------------------------

--
-- Table structure for table `login_details`
--

CREATE TABLE `login_details` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `os` varchar(200) NOT NULL,
  `browser` varchar(200) NOT NULL,
  `ip` varchar(200) NOT NULL,
  `login_date` date NOT NULL,
  `login_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_details`
--

INSERT INTO `login_details` (`id`, `user_id`, `os`, `browser`, `ip`, `login_date`, `login_time`) VALUES
(1, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-16', '13:43:34'),
(2, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-16', '13:48:12'),
(3, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-17', '11:40:28'),
(4, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-18', '11:39:45'),
(5, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-22', '11:06:30'),
(6, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-24', '16:43:15'),
(7, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-10-30', '15:52:18'),
(8, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-22', '10:33:07'),
(9, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-03', '09:35:16'),
(10, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-03', '09:53:38'),
(11, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-03', '14:31:41'),
(12, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-03', '20:35:21'),
(13, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-04', '09:44:49'),
(14, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-04', '09:53:47'),
(15, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-04', '16:54:37'),
(16, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '10:18:24'),
(17, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '12:10:46'),
(18, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '12:18:49'),
(19, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '12:25:44'),
(20, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '12:56:29'),
(21, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '15:22:01'),
(22, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '15:26:45'),
(23, 1, 'Windows 10', 'Firefox', '127.0.0.1', '2025-12-05', '16:59:20'),
(24, 1, 'Android', 'Handheld Browser', '2409:40e6:1a:2cba:8000::', '2025-12-05', '19:18:35'),
(25, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-07', '10:06:56'),
(26, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '11:19:41'),
(27, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '12:10:22'),
(28, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '12:28:33'),
(29, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '12:29:13'),
(30, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '12:30:11'),
(31, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '12:34:29'),
(32, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '14:42:07'),
(33, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '14:45:08'),
(34, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '14:45:22'),
(35, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '14:46:14'),
(36, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '15:17:40'),
(37, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '15:20:46'),
(38, 1, 'Android', 'Handheld Browser', '103.199.202.42', '2025-12-08', '15:21:28'),
(39, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '15:22:53'),
(40, 1, 'Windows 10', 'Chrome', '117.209.130.193', '2025-12-08', '15:35:40'),
(41, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '16:19:31'),
(42, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '17:36:15'),
(43, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '17:48:45'),
(44, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '17:49:24'),
(45, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '18:09:51'),
(46, 1, 'Windows 10', 'Firefox', '103.199.202.42', '2025-12-08', '18:25:46'),
(47, 1, 'Windows 10', 'Chrome', '117.209.139.123', '2025-12-09', '10:56:31'),
(48, 1, 'Windows 10', 'Firefox', '103.199.202.14', '2025-12-09', '14:24:24'),
(49, 1, 'Windows 10', 'Chrome', '117.209.139.123', '2025-12-09', '14:37:33'),
(50, 1, 'Mac OS X', 'Safari', '2409:40e6:218:c1ce:4485:eda:da53:4452', '2025-12-09', '20:11:56'),
(51, 1, 'Windows 10', 'Firefox', '2401:4900:3a7a:6364:6db2:167b:8dc8:dbac', '2025-12-09', '20:44:36'),
(52, 1, 'Windows 10', 'Chrome', '2401:4900:7524:9798:8d7d:d27e:499e:c83a', '2025-12-09', '20:47:14'),
(53, 1, 'Windows 10', 'Firefox', '2401:4900:3a7a:6364:6db2:167b:8dc8:dbac', '2025-12-09', '20:53:13'),
(54, 1, 'Windows 10', 'Firefox', '2401:4900:3a87:582e:49b3:6c76:bee9:53b9', '2025-12-10', '08:51:45'),
(55, 1, 'Windows 10', 'Firefox', '2401:4900:3a87:582e:49b3:6c76:bee9:53b9', '2025-12-10', '09:01:15'),
(56, 1, 'Android', 'Handheld Browser', '2409:40e6:a:1aa1:6dae:cfcd:349d:64a0', '2025-12-10', '09:41:41'),
(57, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '10:37:09'),
(58, 1, 'Windows 10', 'Chrome', '117.209.138.249', '2025-12-10', '13:10:09'),
(59, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '13:18:39'),
(60, 1, 'Windows 10', 'Chrome', '117.209.138.249', '2025-12-10', '13:21:09'),
(61, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '13:31:32'),
(62, 1, 'Android', 'Handheld Browser', '2409:40e6:3a:ae77:8000::', '2025-12-10', '16:01:09'),
(63, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '16:23:14'),
(64, 1, 'Windows 10', 'Chrome', '117.209.138.249', '2025-12-10', '17:03:11'),
(65, 1, 'Android', 'Handheld Browser', '2409:40e6:3a:ae77:2801:575e:bdc4:878d', '2025-12-10', '17:03:57'),
(66, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '17:19:21'),
(67, 1, 'Windows 10', 'Firefox', '2401:4900:b23d:cd5d:b4c7:1852:e872:cb1', '2025-12-10', '18:01:16'),
(68, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '18:01:38'),
(69, 1, 'Windows 10', 'Firefox', '2401:4900:b23d:cd5d:b4c7:1852:e872:cb1', '2025-12-10', '18:01:46'),
(70, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '18:01:54'),
(71, 1, 'Windows 10', 'Firefox', '2401:4900:b23d:cd5d:b4c7:1852:e872:cb1', '2025-12-10', '18:01:59'),
(72, 1, 'Windows 10', 'Firefox', '103.199.202.8', '2025-12-10', '18:02:39'),
(73, 1, 'Android', 'Handheld Browser', '2409:40e6:3a:ae77:8000::', '2025-12-10', '18:19:48'),
(74, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-10', '18:20:34'),
(75, 1, 'Windows 10', 'Chrome', '103.199.202.205', '2025-12-10', '18:44:55'),
(76, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-10', '19:02:34'),
(77, 1, 'Windows 10', 'Chrome', '103.199.202.205', '2025-12-10', '19:04:48'),
(78, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-10', '19:05:22'),
(79, 1, 'Windows 10', 'Chrome', '103.199.202.205', '2025-12-10', '19:07:25'),
(80, 1, 'Windows 10', 'Firefox', '2401:4900:b23d:cd5d:991d:2842:bf73:21cc', '2025-12-10', '20:07:09'),
(81, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-10', '21:42:42'),
(82, 1, 'Windows 10', 'Chrome', '103.199.202.205', '2025-12-10', '21:48:31'),
(83, 1, 'Mac OS X', 'Safari', '2409:40e6:20c:a632:5938:c9be:90c5:999c', '2025-12-10', '21:50:31'),
(84, 1, 'Linux', 'Chrome', '2409:40e6:3a:ed39:f06b:bcff:fe7a:6c7a', '2025-12-11', '00:18:10'),
(85, 1, 'Windows 10', 'Firefox', '103.199.202.98', '2025-12-11', '11:13:57'),
(86, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-11', '11:46:32'),
(87, 1, 'Windows 10', 'Firefox', '103.199.202.98', '2025-12-11', '11:50:26'),
(88, 1, 'Windows 10', 'Firefox', '103.199.202.98', '2025-12-11', '13:01:51'),
(89, 1, 'Windows 10', 'Chrome', '117.209.136.101', '2025-12-11', '13:30:06'),
(90, 1, 'Windows 10', 'Firefox', '103.199.202.98', '2025-12-11', '14:51:59'),
(91, 1, 'Windows 10', 'Chrome', '103.199.202.153', '2025-12-11', '15:36:41'),
(92, 1, 'Windows 10', 'Firefox', '103.199.202.98', '2025-12-11', '17:34:16'),
(93, 1, 'Windows 10', 'Chrome', '103.199.202.84', '2025-12-11', '18:22:31'),
(94, 1, 'iPhone', 'Handheld Browser', '2401:4900:b23d:cd5d:d8af:4639:45dc:77c3', '2025-12-11', '19:05:04'),
(95, 1, 'Windows 10', 'Firefox', '2401:4900:b23d:cd5d:691f:9621:69de:493c', '2025-12-12', '12:24:11'),
(96, 1, 'Windows 10', 'Chrome', '103.199.202.23', '2025-12-12', '14:45:17'),
(97, 1, 'Windows 10', 'Firefox', '2401:4900:b23b:418e:4997:6d14:f11b:a2d6', '2025-12-13', '11:01:37'),
(98, 1, 'Windows 10', 'Chrome', '2409:40e6:207:2165:79ca:7894:e061:1234', '2025-12-13', '22:13:21'),
(99, 1, 'Windows 10', 'Chrome', '103.199.202.186', '2025-12-14', '13:10:47'),
(100, 1, 'Windows 10', 'Chrome', '103.199.202.200', '2025-12-14', '22:12:49'),
(101, 1, 'Windows 10', 'Chrome', '2409:40e6:0:4d69:8c21:5663:47cd:66a2', '2025-12-15', '15:41:56'),
(102, 1, 'Windows 10', 'Chrome', '2409:40e6:259:45ea:4026:56de:d1a5:3c96', '2025-12-16', '14:58:48'),
(103, 1, 'Linux', 'Chrome', '103.199.202.173', '2025-12-16', '20:50:36'),
(104, 1, 'Linux', 'Chrome', '2409:40e6:205:afd:e4b7:e5ff:fe20:a3fa', '2025-12-17', '17:43:25'),
(105, 1, 'Linux', 'Chrome', '2409:40e6:19:832c:ac9a:92ff:fe75:6528', '2025-12-19', '21:12:08'),
(106, 1, 'Windows 10', 'Firefox', '103.199.202.170', '2026-01-30', '16:09:24'),
(107, 1, 'Windows 10', 'Firefox', '117.209.136.59', '2026-04-21', '18:19:37'),
(108, 1, 'Windows 10', 'Firefox', '117.209.139.15', '2026-04-30', '12:16:59'),
(109, 1, 'Windows 10', 'Firefox', '117.209.139.192', '2026-04-30', '17:37:10');

-- --------------------------------------------------------

--
-- Table structure for table `mail`
--

CREATE TABLE `mail` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `recv_on` date NOT NULL,
  `is_read` int(100) NOT NULL DEFAULT 0 COMMENT '0: unread; 1:read',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `designation`, `image`, `created_at`) VALUES
(4, 'Sree Sree Thakur', 'Thakur', 'images/members_image/155c22daaeb867d943d0ce94deebb301_thakur.png', '2025-12-08'),
(5, 'Sree Sree Boroma', 'Boroma', 'images/members_image/6e3df2d8dda109a3173e4fd808d3772e_boroma.png', '2025-12-08'),
(7, 'Sree Sree Borda', 'Borda', 'images/members_image/9385299cfc18486fa7373ab1c8522ade_boroda.png', '2025-12-09'),
(8, 'Sree Sree Acharyadev', 'Acharyadev', 'images/members_image/57ac724608e2c6a6ba42ca2374ed2ac4_acharya.png', '2025-12-09'),
(9, 'Sree Sree Abin Dada', 'Abin Dada', 'images/members_image/69384b5f2978e_5._PARAM_PUJYAPAD_SREE_SREE_ABIN_DADA.PNG', '2025-12-09');

-- --------------------------------------------------------

--
-- Table structure for table `parallex`
--

CREATE TABLE `parallex` (
  `id` int(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `head` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parallex`
--

INSERT INTO `parallex` (`id`, `title`, `head`, `description`, `image`, `created_at`) VALUES
(2, 'Priti-Lagnik Maha Mahotsav 2025', 'The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra', '<p>The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandraa</p>', 'images/parallex_image/819cfc9d20ba9a440792b33f9f568f2d_para3.png', '2025-12-07');

-- --------------------------------------------------------

--
-- Table structure for table `photogallery`
--

CREATE TABLE `photogallery` (
  `id` int(100) NOT NULL,
  `img` text NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `photogallery`
--

INSERT INTO `photogallery` (`id`, `img`, `created_at`) VALUES
(14, 'images/photo_gallery/9d56f9e1af030defb5a21224d9ac7e58_WhatsApp_Image_2025-11-24_at_11.23.53_PM.jpeg', '2025-12-07'),
(15, 'images/photo_gallery/b678d86dbe8999947f19884b985456f0_11.jpeg', '2025-12-08'),
(16, 'images/photo_gallery/78f13a98fca53267fdbe4f871e5a52be_8.jpeg', '2025-12-08'),
(17, 'images/photo_gallery/b9167bb60a81f19764d7a08e1ebc87a9_15.jpeg', '2025-12-08'),
(18, 'images/photo_gallery/3a5b5dc79da35e9cf463ca66f9ab1f38_WhatsApp_Image_2025-11-22_at_1.25.36_AM.jpeg', '2025-12-08'),
(19, 'images/photo_gallery/eb9ec0f121641220083e243b27d5c4a0_WhatsApp_Image_2025-11-22_at_1.26.37_AM_2.jpeg', '2025-12-08'),
(20, 'images/photo_gallery/39addf2d0c047f2d375f5d22f6ab07eb_WhatsApp_Image_2025-11-22_at_1.26.16_AM.jpeg', '2025-12-08'),
(21, 'images/photo_gallery/1feb2135127bf9616f1e6778c34b9bd6_WhatsApp_Image_2025-11-22_at_1.26.15_AM.jpeg', '2025-12-08'),
(22, 'images/photo_gallery/f5c946c2abe301c9754823b9baf52e17_WhatsApp_Image_2025-11-22_at_1.26.41_AM_1.jpeg', '2025-12-08'),
(23, 'images/photo_gallery/f4316728e5dd7f4f44a5c4b1ccfe20c5_WhatsApp_Image_2025-11-22_at_1.26.39_AM.jpeg', '2025-12-08'),
(24, 'images/photo_gallery/b537dc6fece42991498f330593f86675_WhatsApp_Image_2025-11-22_at_4.24.56_PM_1.jpeg', '2025-12-08'),
(25, 'images/photo_gallery/d78bf0799d279fa8f7ebe575655a95e1_WhatsApp_Image_2025-11-22_at_4.48.24_PM_1.jpeg', '2025-12-08'),
(26, 'images/photo_gallery/55fbda75bf4d842c484c7adeb3719a0d_WhatsApp_Image_2025-11-22_at_4.24.45_PM_1.jpeg', '2025-12-08'),
(27, 'images/photo_gallery/7f83e1ff36cdf60da904bce2690f5780_WhatsApp_Image_2025-11-22_at_4.57.13_PM_1.jpeg', '2025-12-08'),
(28, 'images/photo_gallery/79f3ba9d8284796886250824b92b5293_WhatsApp_Image_2025-11-24_at_11.23.43_PM.jpeg', '2025-12-08'),
(31, 'images/photo_gallery/a6e80944bb3f8d04c9e733aff7dba75e_WhatsApp_Image_2025-12-11_at_15.38.43.jpeg', '2025-12-11'),
(32, 'images/photo_gallery/eef062147f3bd2442721eaef843114f5_WhatsApp_Image_2025-12-11_at_15.53.14.jpeg', '2025-12-11'),
(37, 'images/photo_gallery/2ed0a3d1754f0800530c6383d29c8d2c_WhatsApp_Image_2025-12-16_at_14.53.08.jpeg', '2025-12-16');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int(200) NOT NULL,
  `fb_link` varchar(100) NOT NULL,
  `insta_link` varchar(100) NOT NULL,
  `whatsapp_link` varchar(100) NOT NULL,
  `youtube_link` varchar(100) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `fb_link`, `insta_link`, `whatsapp_link`, `youtube_link`, `created_at`) VALUES
(3, 'https://www.facebook.com/profile.php?id=61580003305096', 'https://www.instagram.com/___satsang_vihar_gossaigaon_?igsh=Z281c3NvejZqbzJw', 'https://chat.whatsapp.com/J6sZEiI6xN9EkaobJAuIbK?mode=hqrc', 'https://www.youtube.com/@satsangvihargossaigaon', '2025-12-09');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`id`, `email`, `subscribed_on`) VALUES
(1, 'asdas@gmail.com', '2025-12-08 00:00:00'),
(2, 'test@aha.com', '2025-12-10 00:00:00'),
(3, 'sandiptaroy2008@gmail.com', '2025-12-10 00:00:00'),
(4, 'sarkarsweety17@gmail.com', '2025-12-10 00:00:00'),
(5, 'Luv.nirmalsaha@gmail.com', '2025-12-11 00:00:00'),
(6, 'sarkar.sangi.bappi910@gmail.com', '2025-12-11 00:00:00'),
(7, 'rahul.rabha9319@gmail.com', '2025-12-11 00:00:00'),
(8, 'dshruti287@gmail.com', '2025-12-11 00:00:00'),
(9, 'debashishsaha196@gmail.com', '2025-12-14 00:00:00'),
(10, 'prasun.samant@gmail.com', '2025-12-14 00:00:00'),
(11, 'anjandeb2007@gmail.com', '2025-12-14 00:00:00'),
(12, 'suparnasaha8761@gmail.com', '2025-12-15 00:00:00'),
(13, 'bibekdey6449@gmail.com', '2025-12-16 00:00:00'),
(14, 'sdas1232000@gmail.com', '2025-12-16 00:00:00'),
(15, 'somainabasu95@gmail.com', '2025-12-17 00:00:00'),
(16, 'ajitdebnath80782@gmail.com', '2025-12-18 00:00:00'),
(17, 'rajsinghashann@gmail.com', '2025-12-20 00:00:00'),
(18, 'sobuj06587@gmail.com', '2026-02-24 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `user_image` varchar(200) NOT NULL,
  `user_email` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `user_phone` varchar(200) NOT NULL,
  `user_type` varchar(200) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `status` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `user_image`, `user_email`, `password`, `user_phone`, `user_type`, `session_token`, `status`) VALUES
(1, 'PRITILAGNIK', 'images/user_images/13b5ba1b3f569158c71882979deffd19_Blue Simple Personal Logo.png', 'satsangvihargossaigaon@gmail.com', '79474ba8132de5222aebb7d4145f28e929154e757a81282a2edfcce3b22093a7b699e318e96574115ff35d82f6a4e7a67055969f91a1ad35a6713956bdf9dbbe', '8011123675', 'admin', '1d8c3fc0ae89b9ccaa2c831448b55ca037180b6727274f64dd3aac2144840438', 1);

-- --------------------------------------------------------

--
-- Table structure for table `videogallery`
--

CREATE TABLE `videogallery` (
  `id` int(100) NOT NULL,
  `thumbnail` text DEFAULT NULL,
  `video_link` varchar(100) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videogallery`
--

INSERT INTO `videogallery` (`id`, `thumbnail`, `video_link`, `created_at`) VALUES
(5, 'images/video_thumbnail/68e62a50952cf9b2638db6366da200d1_thumb.png', 'https://www.facebook.com/reel/1407606447677778', '2025-12-08'),
(7, 'images/video_thumbnail/693974faef4c0_p2.jpg', 'https://www.facebook.com/share/v/1ZhTfA3JHm/', '2025-12-10'),
(8, 'images/video_thumbnail/69397588e64c9_p3.jpg', 'https://www.facebook.com/share/v/1AEeCAg71E/', '2025-12-10'),
(9, 'images/video_thumbnail/32195bd7068baf96103bb040e6c18da8_WhatsApp_Image_2025-12-11_at_15.38.43.jpeg', 'https://www.facebook.com/share/r/1Jejry4xgc/', '2025-12-10'),
(10, 'images/video_thumbnail/f6aa9f4bc7fb49433ff8fca73e217cf8_WhatsApp_Image_2025-12-11_at_15.38.43_1.jpeg', 'https://www.facebook.com/share/r/1AWCQrP3er/', '2025-12-10'),
(11, 'images/video_thumbnail/ec32de5d4a3e802d6135bfa24c85de0f_WhatsApp_Image_2025-12-11_at_15.53.14.jpeg', 'https://www.facebook.com/share/r/1C5SPzCPBF/', '2025-12-10'),
(12, 'images/video_thumbnail/693977aada32d_p7.jpg', 'https://www.facebook.com/share/v/1BASjjfFXd/', '2025-12-10'),
(13, 'images/video_thumbnail/69397b5b5fde5_p8.jpg', 'https://www.facebook.com/share/r/17b1uzghQD/', '2025-12-10'),
(15, 'images/video_thumbnail/693abf2dccb4d_WhatsApp_Image_2025-12-11_at_18.21.32.jpeg', 'https://www.facebook.com/share/v/1AL1REScfo/', '2025-12-11'),
(16, 'images/video_thumbnail/693abf53de5b1_WhatsApp_Image_2025-12-11_at_18.21.32_1.jpeg', 'https://www.facebook.com/share/v/1QGuHAhGEX/', '2025-12-11'),
(17, 'images/video_thumbnail/693bdd78c0c5b_WhatsApp_Image_2025-12-12_at_14.42.54.jpeg', 'https://www.facebook.com/share/r/1QrgWnjkiH/', '2025-12-12'),
(22, 'images/video_thumbnail/fc56db2e2022e9f773de91495c2f821a_WhatsApp_Image_2025-12-14_at_00.25.29.jpeg', 'https://www.facebook.com/share/v/1CdgP6PdKu/', '2025-12-13'),
(23, 'images/video_thumbnail/693ee99a02856_WhatsApp_Image_2025-12-14_at_22.12.39.jpeg', 'https://m.facebook.com/story.php?story_fbid=pfbid0BycVVqXkuNE1GSPEZd78xnA6oKLn2KmZuHTVf2zhz3pGkFht1J', '2025-12-14'),
(24, 'images/video_thumbnail/693ee9ce02347_WhatsApp_Image_2025-12-14_at_22.11.20.jpeg', 'https://www.facebook.com/share/v/1Hj5REFv9r/', '2025-12-14'),
(25, 'images/video_thumbnail/693fdf35581ee_WhatsApp_Image_2025-12-15_at_11.08.13.jpeg', 'https://www.facebook.com/share/v/14TTbkJpYHf/', '2025-12-15'),
(26, 'images/video_thumbnail/9aef58e62a84fc9b3798e0461d85f1d3_1000168070.png', 'https://www.facebook.com/share/v/1AWZ5TqBYV/', '2025-12-16'),
(27, 'images/video_thumbnail/69417923e6544_1000168069.png', 'https://www.facebook.com/share/v/1EvUmwd73u/', '2025-12-16'),
(28, 'images/video_thumbnail/69429e91e26c9_1000168370.png', 'https://www.facebook.com/share/r/1BvuMjWNx8/', '2025-12-17'),
(29, 'images/video_thumbnail/69457271222b4_1000169531.png', 'https://www.facebook.com/share/v/1EvUmwd73u/', '2025-12-19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `breadcrumb_banner`
--
ALTER TABLE `breadcrumb_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counter`
--
ALTER TABLE `counter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `details`
--
ALTER TABLE `details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_details`
--
ALTER TABLE `event_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_section`
--
ALTER TABLE `hero_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_details`
--
ALTER TABLE `login_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mail`
--
ALTER TABLE `mail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parallex`
--
ALTER TABLE `parallex`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `photogallery`
--
ALTER TABLE `photogallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `videogallery`
--
ALTER TABLE `videogallery`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `breadcrumb_banner`
--
ALTER TABLE `breadcrumb_banner`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `counter`
--
ALTER TABLE `counter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `details`
--
ALTER TABLE `details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `event_details`
--
ALTER TABLE `event_details`
  MODIFY `id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hero_section`
--
ALTER TABLE `hero_section`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `login_details`
--
ALTER TABLE `login_details`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `mail`
--
ALTER TABLE `mail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `parallex`
--
ALTER TABLE `parallex`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `photogallery`
--
ALTER TABLE `photogallery`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `videogallery`
--
ALTER TABLE `videogallery`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
