-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2025 at 11:43 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mmk_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `assigned_mechanic_id` int(11) DEFAULT NULL,
  `service_type` varchar(100) NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time NOT NULL,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_id`, `assigned_mechanic_id`, `service_type`, `preferred_date`, `preferred_time`, `status`, `created_at`) VALUES
(1, 4, NULL, 'Customization', '2025-10-11', '00:20:00', 'approved', '2025-09-14 11:14:11'),
(2, 4, NULL, 'Repair', '2025-09-14', '16:23:00', 'approved', '2025-09-14 11:23:07'),
(3, 4, NULL, 'Customization', '2025-10-10', '00:30:00', 'cancelled', '2025-09-14 11:26:47'),
(4, 4, NULL, 'Repair', '2025-09-15', '05:01:00', 'pending', '2025-09-15 16:58:53'),
(5, 4, NULL, 'Customization', '2025-09-15', '02:00:00', 'approved', '2025-09-15 20:00:21'),
(6, 4, NULL, 'Maintenance', '2025-09-15', '10:01:00', 'approved', '2025-09-15 21:57:26'),
(7, 4, NULL, 'Customization', '2025-09-20', '03:41:00', 'approved', '2025-09-15 22:41:28'),
(8, 4, NULL, 'Repair', '2025-10-10', '12:49:00', 'cancelled', '2025-09-15 22:50:01'),
(9, 4, NULL, 'Repair', '2025-10-06', '09:00:00', 'approved', '2025-10-06 06:59:36'),
(10, 4, NULL, 'Repair', '2025-10-23', '08:18:00', 'approved', '2025-10-06 16:18:22'),
(11, 4, 8, 'Customization', '2025-10-24', '09:24:00', 'approved', '2025-10-11 15:24:35'),
(12, 4, 6, 'Maintenance', '2025-10-07', '09:49:00', 'completed', '2025-10-19 16:49:12'),
(13, 4, 6, 'Customization', '2025-10-30', '20:49:00', 'approved', '2025-10-19 16:49:30'),
(14, 4, 6, 'Repair', '2025-10-31', '09:52:00', 'completed', '2025-10-19 16:52:48'),
(15, 4, 6, 'Repair', '2025-10-23', '16:33:00', 'completed', '2025-10-22 15:33:31'),
(16, 7, 8, 'Repair', '2025-10-26', '04:25:00', 'approved', '2025-10-26 10:19:10'),
(17, 8, 8, 'Repair', '2025-10-26', '12:52:00', 'approved', '2025-10-26 11:49:27'),
(18, 4, 8, 'Repair', '2025-11-08', '14:05:00', 'completed', '2025-11-07 10:05:39'),
(19, 13, 6, 'Repair', '2025-11-20', '06:36:00', 'completed', '2025-11-07 17:36:08'),
(20, 15, 8, 'Maintenance', '2025-11-26', '11:45:00', 'approved', '2025-11-18 19:42:30'),
(21, 4, NULL, 'Repair', '2025-11-19', '23:30:00', 'pending', '2025-11-19 10:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(6, 'Bicycles', 'Complete bicycles for various purposes', '2025-11-06 12:32:57'),
(7, 'Spare Parts', 'Replacement parts for bicycles', '2025-11-06 12:32:57'),
(8, 'New Parts', 'Brand new bicycle components and accessories', '2025-11-06 12:32:57'),
(9, 'Repair Parts', 'Parts specifically for bicycle repairs', '2025-11-06 12:32:57'),
(10, 'Booking Parts', 'Parts available for booking and reservation', '2025-11-06 12:32:57');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reply` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `customer_id`, `subject`, `message`, `created_at`, `reply`) VALUES
(1, 4, 'why my order is still delay', 'Do you want me to come back again', '2025-09-14 10:35:19', 'we are sorry for the dely'),
(2, 4, 'nice to meeting you mmk', 'I like your products an dyour staffs', '2025-09-14 10:44:15', NULL),
(18, 4, '', 'kljhilgkuffjyjk', '2025-10-06 09:00:49', NULL),
(19, 4, '', 'i\'m real appreciate that', '2025-10-29 06:13:47', NULL),
(20, 4, '', 'wow nice to meet with you', '2025-11-07 10:13:20', NULL),
(21, 13, '', 'p\'ioklol', '2025-11-07 17:41:10', NULL),
(22, 4, '', 'Masha Allah, That is great website. I love you so much thank you for creating this amazing web site', '2025-11-19 10:26:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_assignments`
--

CREATE TABLE `mechanic_assignments` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_assignments`
--

INSERT INTO `mechanic_assignments` (`id`, `request_id`, `staff_id`, `mechanic_id`, `assigned_at`) VALUES
(3, 1, 1, 6, '2025-09-15 22:40:45'),
(4, 4, 1, 8, '2025-09-15 22:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_availability`
--

CREATE TABLE `mechanic_availability` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `status` enum('available','booked') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_availability`
--

INSERT INTO `mechanic_availability` (`id`, `mechanic_id`, `date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(1, 6, '2025-10-22', '14:59:00', '14:59:00', 'available', '2025-10-06 10:59:06'),
(2, 8, '2025-10-17', '04:30:00', '04:30:00', 'available', '2025-10-11 15:27:12'),
(3, 8, '2025-10-19', '05:40:00', '08:43:00', 'available', '2025-10-19 16:38:59');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_requests`
--

CREATE TABLE `mechanic_requests` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `mechanic_name` varchar(250) NOT NULL,
  `status` enum('Pending','Assigned','Completed') DEFAULT 'Pending',
  `assigned_mechanic_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_requests`
--

INSERT INTO `mechanic_requests` (`id`, `customer_id`, `description`, `mechanic_name`, `status`, `assigned_mechanic_id`, `created_at`) VALUES
(1, 4, 'hsfsahfhfndcskafnmncklsahfkl', '', 'Assigned', NULL, '2025-09-15 21:56:41'),
(2, 4, 'my tyre is patching', '', 'Assigned', 8, '2025-09-15 22:51:10'),
(3, 4, 'my freewheel is slow', '', 'Assigned', 6, '2025-09-15 22:51:28'),
(4, 4, 'my tyre is patching', '', 'Assigned', NULL, '2025-09-15 22:51:35'),
(5, 4, 'kjhffgsvjhgjcstrgjhuiytdcdychgjhvyt78opoptyup9-9', '', 'Assigned', 6, '2025-10-06 09:13:30'),
(6, 4, 'ugddfdu', '', 'Assigned', 8, '2025-10-19 16:49:54'),
(7, 7, 'is working slow and it no running paster', '', 'Assigned', 6, '2025-10-26 10:20:24'),
(8, 7, 'I need servces to my bicycle', '', 'Assigned', 8, '2025-10-26 10:42:48'),
(9, 4, 'i need service and replacing tyre', '', 'Assigned', 8, '2025-10-29 07:25:33'),
(10, 4, 'goood', '', 'Assigned', 6, '2025-11-07 10:05:53'),
(11, 13, ';ojuol', '', 'Pending', NULL, '2025-11-07 17:36:33'),
(12, 13, ';ojuol', '', 'Pending', NULL, '2025-11-07 17:36:33'),
(13, 15, 'kind of kinders wat in my room is so sweet', '', 'Assigned', 14, '2025-11-18 19:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `request_id` int(11) DEFAULT NULL,
  `thread_id` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `reply` text DEFAULT NULL,
  `parent_message_id` int(11) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `message_type` enum('booking','request') DEFAULT 'request'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `request_id`, `thread_id`, `message`, `reply`, `parent_message_id`, `attachment`, `status`, `created_at`, `message_type`) VALUES
(1, 4, NULL, NULL, NULL, 'hi admin', 'HOW ARE YOU', NULL, NULL, 'read', '2025-09-14 10:29:13', 'request'),
(2, 4, NULL, NULL, NULL, 'I\'M FINE SIR', NULL, NULL, NULL, 'unread', '2025-09-14 14:52:05', 'request'),
(3, 5, 1, NULL, NULL, 'it\'s staff ali sir', NULL, NULL, NULL, 'unread', '2025-09-14 15:48:43', 'request'),
(4, 5, 1, NULL, NULL, 'can i start my work sir', 'not yet wait for the general annoncement', NULL, NULL, 'read', '2025-09-14 15:49:02', 'request'),
(5, 5, 1, NULL, NULL, 'sir im\'m waiting for your feedback sir', 'ok i\'m so sorry for leaving you ', NULL, NULL, 'read', '2025-09-14 15:55:16', 'request'),
(6, 5, 6, NULL, NULL, 'hi panss have you done the work', NULL, NULL, NULL, 'read', '2025-09-14 17:19:46', 'request'),
(10, 4, NULL, NULL, NULL, 'good', NULL, NULL, NULL, 'unread', '2025-09-15 16:48:06', 'request'),
(11, 4, 5, NULL, NULL, 'hi', 'hi', NULL, NULL, 'unread', '2025-09-15 18:12:28', 'request'),
(12, 4, NULL, NULL, NULL, 'good job!', NULL, NULL, NULL, 'unread', '2025-09-15 18:14:37', 'request'),
(13, 4, 5, NULL, NULL, 'hi how are you ali', NULL, NULL, NULL, 'unread', '2025-09-15 18:15:21', 'request'),
(14, 4, NULL, NULL, NULL, 'good job!', NULL, NULL, NULL, 'unread', '2025-09-15 18:16:33', 'request'),
(15, 4, NULL, NULL, NULL, 'good morning to you all', NULL, NULL, NULL, 'unread', '2025-09-15 19:52:00', 'request'),
(16, 4, 1, NULL, NULL, 'moorning sir', NULL, NULL, NULL, 'unread', '2025-09-15 19:54:02', 'request'),
(17, 5, 4, NULL, NULL, 'how are you fatime', 'she is not fine what consign  you take your work serious ', NULL, NULL, 'read', '2025-09-15 21:52:42', 'request'),
(18, 6, 1, NULL, NULL, 'admin where are you', 'i\'m here bro', NULL, NULL, 'read', '2025-09-15 22:06:14', 'request'),
(19, 8, 1, NULL, NULL, 'icome now', NULL, NULL, NULL, 'unread', '2025-09-15 22:54:38', 'request'),
(20, 4, NULL, NULL, NULL, 'ghyfuyfjhjhfg', 'khghdgduiuiuiiu', NULL, NULL, 'read', '2025-10-06 08:56:35', 'request'),
(21, 6, 4, NULL, NULL, 'your job is assigned to me', 'jbgdd', NULL, NULL, 'read', '2025-10-06 10:55:08', 'request'),
(22, 4, NULL, NULL, NULL, 'hgh', ',mnjhcgvbm', NULL, NULL, 'read', '2025-10-11 15:25:47', 'request'),
(23, 5, 8, NULL, NULL, 'good morning', NULL, NULL, NULL, 'unread', '2025-10-19 14:32:09', 'request'),
(24, 5, 9, NULL, NULL, 'hi suleiman', NULL, NULL, NULL, 'unread', '2025-10-19 14:34:21', 'request'),
(25, 4, NULL, NULL, NULL, 'ejfdjkfgsdkfgk', NULL, NULL, NULL, 'unread', '2025-10-22 15:32:37', 'request'),
(26, 5, 6, NULL, NULL, 'i have send the user request for you to serv him please', NULL, NULL, NULL, 'read', '2025-10-26 10:25:33', 'request'),
(27, 7, NULL, NULL, NULL, 'good', NULL, NULL, NULL, 'unread', '2025-10-26 11:36:36', 'request'),
(28, 7, NULL, NULL, NULL, 'good', NULL, NULL, NULL, 'unread', '2025-10-26 11:36:36', 'request'),
(29, 7, NULL, NULL, NULL, 'mabn of the people', NULL, NULL, NULL, 'unread', '2025-10-26 11:37:59', 'request'),
(30, 7, NULL, NULL, NULL, 'mabn of the people', NULL, NULL, NULL, 'unread', '2025-10-26 11:37:59', 'request'),
(31, 4, 8, 2, NULL, 'hi malam malam', NULL, NULL, NULL, 'unread', '2025-10-27 15:39:43', 'request'),
(32, 4, 8, 2, NULL, 'my bicycle is patched', NULL, NULL, NULL, 'unread', '2025-10-27 15:40:19', 'request'),
(33, 8, 4, 2, NULL, 'ok when do you have a tim eto bring your bicycle', NULL, NULL, NULL, 'unread', '2025-10-27 15:51:16', 'request'),
(34, 8, 4, 2, NULL, 'or i will come', NULL, NULL, NULL, 'unread', '2025-10-27 15:51:35', 'request'),
(35, 8, 4, 6, NULL, 'ok fatima', NULL, NULL, NULL, 'unread', '2025-10-27 15:51:53', 'request'),
(36, 4, 8, 6, NULL, 'ok malam mala', NULL, NULL, NULL, 'unread', '2025-10-27 15:54:15', 'request'),
(37, 5, 4, 15, 'booking_15', 'hi', NULL, NULL, NULL, 'unread', '2025-10-29 05:54:10', 'booking'),
(38, 5, 8, 17, 'booking_17', 'hi', NULL, NULL, NULL, 'unread', '2025-10-29 05:54:28', 'booking'),
(39, 5, 8, 17, 'booking_17', 'machanigi', NULL, NULL, NULL, 'unread', '2025-10-29 05:54:59', 'booking'),
(40, 5, 4, 8, 'booking_8', 'why yoou cancel the booking', NULL, NULL, NULL, 'unread', '2025-10-29 06:07:55', 'booking'),
(41, 4, 6, 15, 'booking_15', 'hi panss', NULL, NULL, NULL, 'unread', '2025-10-29 06:15:27', 'booking'),
(42, 4, NULL, NULL, NULL, 'hi ali', NULL, NULL, NULL, 'unread', '2025-10-29 06:50:51', 'request'),
(43, 6, 4, 9, NULL, 'ok fatime are you coming or should i come', NULL, NULL, NULL, 'unread', '2025-10-29 07:26:38', 'request'),
(44, 6, 4, 3, NULL, 'ok fatima i\'m here to help you', NULL, NULL, NULL, 'unread', '2025-11-04 06:45:53', 'request'),
(45, 6, 1, NULL, NULL, 'hi Muhammad', 'hi panss how are you, hope everything is going great ', NULL, NULL, 'read', '2025-11-05 17:53:28', 'request'),
(46, 5, 14, 18, 'booking_18', 'kdfksddfadoaleeal', NULL, NULL, NULL, 'unread', '2025-11-07 10:07:36', 'booking'),
(47, 5, 6, 19, 'booking_19', 'kumji', NULL, NULL, NULL, 'unread', '2025-11-07 17:37:57', 'booking');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('order','message','stock') NOT NULL,
  `content` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `staff_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `admin_notes` varchar(250) NOT NULL,
  `status` enum('Pending','Processing','Completed','Cancelled') DEFAULT 'Pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `qr_code_data` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `product_id`, `staff_id`, `mechanic_id`, `product_name`, `quantity`, `price`, `total_price`, `admin_notes`, `status`, `payment_reference`, `qr_code_data`, `created_at`) VALUES
(1, 1, NULL, 0, 0, 'iPhone 15 Pro Case', 2, 25.00, 50.00, 'good job for you work', 'Processing', NULL, '', '2025-09-14 09:38:43'),
(2, 1, NULL, 0, 0, 'Wireless Earbuds', 1, 99.99, 99.99, '', 'Processing', NULL, '', '2025-09-14 09:38:43'),
(3, 1, NULL, 0, 0, 'Fast Charger 30W', 3, 15.00, 45.00, '', 'Completed', NULL, '', '2025-09-14 09:38:43'),
(4, 1, NULL, 0, 0, 'Screen Protector Pack', 5, 5.00, 25.00, '', 'Cancelled', NULL, '', '2025-09-14 09:38:43'),
(5, 4, NULL, 0, 0, 'freehweel', 12, 70000.00, 840000.00, '', 'Processing', NULL, '', '2025-09-14 09:42:32'),
(6, 4, NULL, 0, 0, 'Bicycle Helmet', 13, 25.99, 337.87, '', 'Processing', NULL, '', '2025-09-14 11:58:52'),
(7, 4, NULL, 0, 0, 'Bicycle Helmet', 13, 25.99, 337.87, '', 'Processing', NULL, '', '2025-09-14 11:59:07'),
(8, 4, NULL, 0, 0, 'Mountain Bike', 21, 299.99, 6299.79, '', 'Processing', NULL, '', '2025-09-14 12:02:30'),
(9, 4, NULL, 5, 6, 'Mountain Bike', 1, 299.99, 299.99, '', 'Completed', NULL, '', '2025-09-14 12:04:57'),
(10, 4, NULL, 5, 6, 'Mountain Bike', 1, 299.99, 299.99, '', 'Cancelled', NULL, '', '2025-09-14 12:10:22'),
(11, 4, NULL, 5, 6, 'Mountain Bike', 1, 299.99, 299.99, '', 'Completed', NULL, '', '2025-09-15 22:04:46'),
(12, 4, NULL, 0, 0, 'Muhammad Abubakar', 3, 70000.00, 210000.00, '', 'Processing', NULL, '', '2025-10-04 15:06:01'),
(13, 4, NULL, 0, 0, 'Bicycle Helmet', 8, 25.99, 207.92, '', 'Processing', NULL, '', '2025-10-06 08:59:01'),
(14, 4, NULL, 0, 0, 'Bicycle Helmet', 1, 25.99, 25.99, '', 'Processing', NULL, '', '2025-10-06 08:59:56'),
(15, 4, NULL, 0, 0, 'Mountain Bike', 1, 299.99, 299.99, '', 'Processing', NULL, '', '2025-10-06 09:00:07'),
(16, 4, NULL, 0, 0, 'Bike Lock', 1, 15.50, 15.50, '', 'Processing', NULL, '', '2025-10-06 09:00:16'),
(17, 4, NULL, 0, 0, 'Muhammad Abubakar', 4, 70000.00, 280000.00, '', 'Processing', NULL, '', '2025-10-06 09:25:33'),
(18, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:40:50'),
(19, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:47:01'),
(20, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:47:13'),
(21, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:47:29'),
(22, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:52:48'),
(23, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:53:07'),
(24, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 09:53:15'),
(25, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '', '2025-10-06 10:00:02'),
(26, 4, NULL, 0, 0, 'Bicycle Helmet', 1, 25.99, 25.99, '', 'Processing', NULL, '', '2025-10-06 10:03:16'),
(29, 4, NULL, 5, 6, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Completed', NULL, '{\"order_id\":\"29\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-06 12:22:23\"}', '2025-10-06 10:22:23'),
(30, 4, NULL, 0, 0, 'keke', 1, 70000.00, 70000.00, '', 'Processing', NULL, '{\"order_id\":\"30\",\"customer_id\":4,\"product_name\":\"keke\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-06 18:13:51\"}', '2025-10-06 16:13:50'),
(31, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '{\"order_id\":\"31\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-06 18:18:01\"}', '2025-10-06 16:18:00'),
(32, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '{\"order_id\":\"32\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-06 18:23:57\"}', '2025-10-06 16:23:57'),
(33, 4, NULL, 5, 6, 'keke', 1, 70000.00, 70000.00, '', 'Processing', NULL, '{\"order_id\":\"33\",\"customer_id\":4,\"product_name\":\"keke\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-06 20:59:59\"}', '2025-10-06 18:59:59'),
(34, 4, NULL, 0, 0, 'Muhammad Abubakar', 2, 98.00, 196.00, '', 'Processing', NULL, '{\"order_id\":\"34\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":2,\"total_price\":196,\"order_date\":\"2025-10-11 17:21:37\"}', '2025-10-11 15:21:37'),
(35, 4, NULL, 0, 0, 'Muhammad Abubakar', 2, 98.00, 196.00, '', 'Processing', NULL, '{\"order_id\":\"35\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":2,\"total_price\":196,\"order_date\":\"2025-10-11 17:21:54\"}', '2025-10-11 15:21:54'),
(36, 4, NULL, 5, 6, 'keke', 1, 70000.00, 70000.00, 'please make sure this order is completed', 'Processing', NULL, '{\"order_id\":\"36\",\"customer_id\":4,\"product_name\":\"keke\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-11 17:24:16\"}', '2025-10-11 15:24:16'),
(37, 4, NULL, 0, 0, 'man of the people', 8, 95000.00, 760000.00, '', 'Processing', NULL, '{\"order_id\":\"37\",\"customer_id\":4,\"product_name\":\"man of the people\",\"quantity\":8,\"total_price\":760000,\"order_date\":\"2025-10-19 18:48:23\"}', '2025-10-19 16:48:23'),
(38, 4, NULL, 0, 0, 'Baya munich', 1, 500.00, 500.00, '', 'Processing', NULL, '{\"order_id\":\"38\",\"customer_id\":4,\"product_name\":\"Baya munich\",\"quantity\":1,\"total_price\":500,\"order_date\":\"2025-10-19 18:48:37\"}', '2025-10-19 16:48:37'),
(39, 4, NULL, 0, 0, 'Bike Lock', 1, 15.50, 15.50, '', 'Processing', NULL, '{\"order_id\":\"39\",\"customer_id\":4,\"product_name\":\"Bike Lock\",\"quantity\":1,\"total_price\":15.5,\"order_date\":\"2025-10-19 21:03:10\"}', '2025-10-19 19:03:10'),
(40, 4, NULL, 0, 0, 'Muhammad Abubakar', 1, 70000.00, 70000.00, '', 'Processing', NULL, '{\"order_id\":\"40\",\"customer_id\":4,\"product_name\":\"Muhammad Abubakar\",\"quantity\":1,\"total_price\":70000,\"order_date\":\"2025-10-22 17:30:07\"}', '2025-10-22 15:30:07'),
(41, 4, NULL, 0, 0, 'man of the people', 1, 95000.00, 95000.00, '', 'Processing', NULL, '{\"order_id\":\"41\",\"customer_id\":4,\"product_name\":\"man of the people\",\"quantity\":1,\"total_price\":95000,\"order_date\":\"2025-10-23 20:09:41\"}', '2025-10-23 18:09:41'),
(42, 7, NULL, 0, 0, 'man of the people', 1, 95000.00, 95000.00, '', 'Pending', NULL, '{\"order_id\":\"42\",\"customer_id\":7,\"product_name\":\"man of the people\",\"quantity\":1,\"total_price\":95000,\"order_date\":\"2025-10-26 11:21:22\"}', '2025-10-26 10:21:22'),
(43, 7, NULL, 0, 0, 'Baya munich', 1, 500.00, 500.00, '', 'Pending', NULL, '{\"order_id\":\"43\",\"customer_id\":7,\"product_name\":\"Baya munich\",\"quantity\":1,\"total_price\":500,\"order_date\":\"2025-10-26 11:21:30\"}', '2025-10-26 10:21:30'),
(44, 7, NULL, 0, 0, 'Muhammad Abubakar', 1, 98.00, 98.00, '', 'Pending', NULL, '{\"order_id\":\"44\",\"customer_id\":7,\"product_name\":\"Muhammad Abubakar\",\"quantity\":1,\"total_price\":98,\"order_date\":\"2025-10-26 11:21:37\"}', '2025-10-26 10:21:37'),
(45, 4, NULL, 5, 0, 'man of the people', 1, 95000.00, 95000.00, '', 'Completed', NULL, '{\"order_id\":\"45\",\"customer_id\":4,\"product_name\":\"man of the people\",\"quantity\":1,\"total_price\":95000,\"order_date\":\"2025-10-29 07:35:17\"}', '2025-10-29 06:35:16'),
(46, 4, NULL, 0, 0, 'Grease Lubricate ', 6, 500.00, 3000.00, '', 'Processing', NULL, '{\"order_id\":\"46\",\"customer_id\":4,\"product_name\":\"Grease Lubricate \",\"quantity\":6,\"total_price\":3000,\"order_date\":\"2025-11-05 20:01:09\"}', '2025-11-05 19:01:09'),
(47, 4, NULL, 0, 0, 'kashe gardi', 10, 77000.00, 770000.00, '', 'Processing', NULL, '{\"order_id\":\"47\",\"customer_id\":4,\"product_name\":\"kashe gardi\",\"quantity\":10,\"total_price\":770000,\"order_date\":\"2025-11-05 20:02:03\"}', '2025-11-05 19:02:03'),
(48, 4, NULL, 0, 0, 'Spiel Kashegardi', 1, 10000.00, 10000.00, '', 'Processing', NULL, '{\"order_id\":\"48\",\"customer_id\":4,\"product_name\":\"Spiel Kashegardi\",\"quantity\":1,\"total_price\":10000,\"order_date\":\"2025-11-06 19:49:39\"}', '2025-11-06 18:49:39'),
(49, 4, NULL, 0, 0, 'Spiel Kashegardi', 1, 10000.00, 10000.00, '', 'Processing', NULL, '{\"order_id\":\"49\",\"customer_id\":4,\"product_name\":\"Spiel Kashegardi\",\"quantity\":1,\"total_price\":10000,\"order_date\":\"2025-11-06 19:49:44\"}', '2025-11-06 18:49:44'),
(50, 4, NULL, 0, 0, 'Gundu Sets ', 2, 2700.00, 5400.00, '', 'Processing', NULL, '{\"order_id\":\"50\",\"customer_id\":4,\"product_name\":\"Gundu Sets \",\"quantity\":2,\"total_price\":5400,\"order_date\":\"2025-11-07 11:03:22\"}', '2025-11-07 10:03:22'),
(51, 4, NULL, 0, 0, 'Spiel Kashegardi', 2, 10000.00, 20000.00, '', 'Processing', NULL, '{\"order_id\":\"51\",\"customer_id\":4,\"product_name\":\"Spiel Kashegardi\",\"quantity\":2,\"total_price\":20000,\"order_date\":\"2025-11-07 11:03:54\"}', '2025-11-07 10:03:54'),
(52, 4, NULL, 5, 0, 'Spring ', 2, 300.00, 600.00, '', 'Completed', NULL, '{\"order_id\":\"52\",\"customer_id\":4,\"product_name\":\"Spring \",\"quantity\":2,\"total_price\":600,\"order_date\":\"2025-11-08 15:47:50\"}', '2025-11-08 14:47:49'),
(53, 4, NULL, 0, 0, 'Sport Bike', 4, 95000.00, 380000.00, '', 'Processing', NULL, '{\"order_id\":\"53\",\"customer_id\":4,\"product_name\":\"Sport Bike\",\"quantity\":4,\"total_price\":380000,\"order_date\":\"2025-11-15 18:32:14\"}', '2025-11-15 17:32:14'),
(54, 4, NULL, 0, 0, 'kashegardi Bike', 1, 50000.00, 50000.00, '', 'Processing', NULL, '{\"order_id\":\"54\",\"customer_id\":4,\"product_name\":\"kashegardi Bike\",\"quantity\":1,\"total_price\":50000,\"order_date\":\"2025-11-15 18:32:32\"}', '2025-11-15 17:32:31'),
(55, 4, NULL, 0, 0, 'Hand Glove', 1, 500.00, 500.00, '', 'Processing', NULL, '{\"order_id\":\"55\",\"customer_id\":4,\"product_name\":\"Hand Glove\",\"quantity\":1,\"total_price\":500,\"order_date\":\"2025-11-15 18:36:04\"}', '2025-11-15 17:36:04'),
(56, 4, NULL, 0, 0, 'Leaner', 1, 300.00, 300.00, '', 'Processing', NULL, '{\"order_id\":\"56\",\"customer_id\":4,\"product_name\":\"Leaner\",\"quantity\":1,\"total_price\":300,\"order_date\":\"2025-11-15 19:05:08\"}', '2025-11-15 18:05:06'),
(57, 15, NULL, 0, 0, 'Big Wheel', 3, 3500.00, 10500.00, '', 'Pending', NULL, '{\"order_id\":\"57\",\"customer_id\":15,\"product_name\":\"Big Wheel\",\"quantity\":3,\"total_price\":10500,\"order_date\":\"2025-11-18 20:40:30\"}', '2025-11-18 19:40:30'),
(58, 15, NULL, 5, 0, 'Leaner', 1, 300.00, 300.00, '', 'Processing', NULL, '{\"order_id\":\"58\",\"customer_id\":15,\"product_name\":\"Leaner\",\"quantity\":1,\"total_price\":300,\"order_date\":\"2025-11-18 20:41:34\"}', '2025-11-18 19:41:34'),
(59, 4, NULL, 0, 0, 'Wheels second Hands', 2, 3000.00, 6000.00, '', 'Processing', NULL, '{\"order_id\":\"59\",\"customer_id\":4,\"product_name\":\"Wheels second Hands\",\"quantity\":2,\"total_price\":6000,\"order_date\":\"2025-11-19 11:22:46\"}', '2025-11-19 10:22:45'),
(62, 4, NULL, 0, 0, 'boris', 1, 100.00, 100.00, '', 'Processing', NULL, '{\"order_id\":\"62\",\"customer_id\":4,\"product_name\":\"boris\",\"quantity\":1,\"total_price\":100,\"order_date\":\"2025-11-19 16:39:57\"}', '2025-11-19 15:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `created_at`, `quantity`) VALUES
(1, 7, 'Bicycle Helmet', 'Protective helmet for all ages', 25.99, 'product_1762509547.jpg', '2025-09-14 11:55:03', 0),
(2, 6, 'Mountain Bike', 'Durable mountain bike with 10 gears', 299.99, 'product_1762509656.jpg', '2025-09-14 11:55:03', 26),
(6, NULL, 'keke', 'long lasting', 70000.00, 'product_1759750729.jpg', '2025-10-06 11:38:49', 0),
(10, 9, 'Solution', 'it is good in patch', 300.00, '1762365464_690b9018781c0.jpg', '2025-11-05 17:57:44', 30),
(11, NULL, 'Tube', 'It is long lasting ', 2500.00, '1762365583_690b908fdb656.jpg', '2025-11-05 17:59:43', 50),
(12, NULL, 'Tire and Tube', 'it is Good for BMX', 150000.00, '1762365650_690b90d240de1.jpg', '2025-11-05 18:00:50', 20),
(13, NULL, 'Chain', 'It is qualitative and quantitative ', 2500.00, '1762365712_690b91102755c.jpg', '2025-11-05 18:01:52', 20),
(14, NULL, 'Gundu Sets ', 'Long lasting', 2700.00, '1762365755_690b913b67a52.jpg', '2025-11-05 18:02:35', 40),
(15, 8, 'Grease Lubricate ', 'Make your bike work smoothly ', 500.00, '1762365827_690b9183e8c92.jpg', '2025-11-05 18:03:47', 50),
(16, NULL, 'Lock', 'It keep your bike safe from thieves ', 3000.00, '1762365886_690b91be5ed79.jpg', '2025-11-05 18:04:46', 30),
(17, NULL, 'Cable Lock', 'It allow you to keep two bike at the same place', 2500.00, '1762365948_690b91fcebac4.jpg', '2025-11-05 18:05:48', 40),
(18, NULL, 'Big Wheel', 'It make your bike to work paster than a tiger', 3500.00, '1762366032_690b925016e67.jpg', '2025-11-05 18:07:12', 20),
(19, NULL, 'Hub', 'It is durable', 2700.00, '1762366114_690b92a2d398b.jpg', '2025-11-05 18:08:34', 20),
(21, NULL, 'PomPo', 'it hold your bike on air', 1500.00, '1762366300_690b935cec133.jpg', '2025-11-05 18:11:40', 50),
(22, NULL, 'Spring ', 'it make your bike stand well', 300.00, '1762366363_690b939bce7e2.jpg', '2025-11-05 18:12:43', 70),
(23, NULL, 'Pedals ', 'You walk like your on air', 2500.00, '1762366414_690b93ceaa231.jpg', '2025-11-05 18:13:34', 30),
(24, 9, 'Lenar', 'It make your bike to stop at one press', 2700.00, '1762366491_690b941bf37d5.jpg', '2025-11-05 18:14:52', 20),
(25, 9, 'Lenar Mai Charapke', 'it is good for spilis', 3500.00, '1762366548_690b9454df698.jpg', '2025-11-05 18:15:48', 20),
(26, 8, 'Seat', 'It make you to feel like you are on air', 5000.00, '1762366611_690b94931832d.jpg', '2025-11-05 18:16:51', 34),
(27, 8, 'Bores ', 'It make you bike to work smothly', 500.00, '1762366678_690b94d6941dc.jpg', '2025-11-05 18:17:58', 50),
(28, 7, 'Brake Hand', 'It allows  you to stop you bike', 300.00, '1762366725_690b950585e80.jpg', '2025-11-05 18:18:45', 40),
(29, 7, 'Cable with Cover', 'it make your bike easy to stop at once', 500.00, '1762366790_690b954653612.jpg', '2025-11-05 18:19:50', 20),
(30, 7, 'Gear boss', 'it in changing your gear ', 2600.00, '1762366840_690b95788ba97.jpg', '2025-11-05 18:20:40', 20),
(31, 7, 'FreeWheel', 'it allow your bike to work ', 2700.00, '1762366905_690b95b9d7ba0.jpg', '2025-11-05 18:21:45', 35),
(32, 8, 'Corn', 'It keep your bike from tire from crashing', 200.00, '1762367067_690b965b840f6.jpg', '2025-11-05 18:24:27', 60),
(33, 7, 'Basket', 'it allow you to keep your properties safety', 5000.00, '1762367127_690b9697b6d08.jpg', '2025-11-05 18:25:27', 15),
(34, 9, 'Seat Spring ', 'it hold you on the seat', 300.00, '1762367753_690b99096160a.jpg', '2025-11-05 18:35:53', 20),
(35, 9, 'Wheels second Hands', 'It drive your bike', 3000.00, '1762367815_690b9947c80d1.jpg', '2025-11-05 18:36:55', 20),
(36, 9, 'Cool Patch', 'it will keep your tube from adhesive', 800.00, '1762367954_690b99d253944.jpg', '2025-11-05 18:39:14', 20),
(37, 7, 'Danger', 'it reflect light in the night', 300.00, '1762368019_690b9a13597f9.jpg', '2025-11-05 18:40:19', 20),
(38, 7, 'Tire Tublet', 'It will not patch', 2500.00, '1762368067_690b9a4377006.jpg', '2025-11-05 18:41:07', 20),
(39, 7, 'Hand Glove', 'It make your bike styled', 500.00, '1762368106_690b9a6ac3116.jpg', '2025-11-05 18:41:46', 35),
(40, 6, 'Spiel Kashegardi', 'It is long lasting and durable bike', 10000.00, '1762368284_690b9b1c61add.png', '2025-11-05 18:44:44', 20),
(42, 6, 'Mounting Bike', 'Paster than a tiger ', 70000.00, '1762368438_690b9bb66551a.jpg', '2025-11-05 18:47:18', 10),
(43, 6, 'Road Bike', 'Try and see', 75000.00, '1762368469_690b9bd510e62.jpg', '2025-11-05 18:47:49', 10),
(44, 6, 'kashegardi Bike', 'Welcome back to form', 50000.00, '1762368521_690b9c0942309.png', '2025-11-05 18:48:41', 5),
(45, 6, 'kashe gardi', 'Nice bike', 77000.00, '1762368563_690b9c3332f51.jpg', '2025-11-05 18:49:23', 20),
(46, 8, 'Leaner', 'long lasting', 300.00, '1762368816_690b9d3076196.png', '2025-11-05 18:53:36', 20),
(47, 6, 'Sport Bike', 'Paster than a lion', 95000.00, 'product_1762430482.jpg', '2025-11-06 12:01:22', 20),
(49, 8, 'boris', 'good in tire', 100.00, '1763564162_691dda82b1fcb.jpg', '2025-11-19 14:56:03', 16);

-- --------------------------------------------------------

--
-- Table structure for table `registered_user`
--

CREATE TABLE `registered_user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `role` enum('Admin','Customer','Staff','Mechanic') NOT NULL,
  `phone` varchar(250) NOT NULL,
  `address` varchar(250) NOT NULL,
  `specialization` varchar(250) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `status` enum('pending','active','inactive') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registered_user`
--

INSERT INTO `registered_user` (`id`, `name`, `email`, `password`, `gender`, `role`, `phone`, `address`, `specialization`, `profile_image`, `created_at`, `last_login`, `status`) VALUES
(1, 'Muhammad Abubakar', 'muhammad123@gmail.com', '$2y$10$UPrhaScGWI.REfKAriVjpeHY1NuJTXlqxc5iW5V30XAGr5ukeBPaS', 'Male', 'Admin', '', '', '', '1762359724_5.jpg', '2025-09-14 08:44:35', '2025-11-19 15:54:41', 'active'),
(4, 'fatima abubakar', 'fatima@gmail.com', '$2y$10$ocZ88NCVMiAiFRDliaYdJeXh.NILQT6sf1LKqo11b9Wa0I9QESOFK', 'Female', 'Customer', '', '', '', 'uploads/1762361777_IMG_20250331_125427.jpg', '2025-09-14 08:54:27', '2025-11-19 15:56:18', 'active'),
(5, 'Ali', 'aligarba959@gmail.com', '$2y$10$pYYa2ny.yMn6n2ms0A9X4.fNDED8xh3TSc/OOunzr0DWnj5cZkfGm', 'Male', 'Staff', '', '', '', 'staff_5.jpg', '2025-09-14 12:48:41', '2025-11-19 11:18:25', 'active'),
(6, 'panss', 'panss@gmail.com', '$2y$10$yeAwF18D95gE3gi1owT80eaU.f3TMtwkCHEy8H65ijDtu.kqAh30O', 'Male', 'Mechanic', '08067206486', 'Hausari ward,\r\nNearest GSM Market Damaturu.', 'Service', 'profile_1762361075.jpg', '2025-09-14 12:51:12', '2025-11-07 18:38:41', 'active'),
(7, 'idrisss Saleh', 'idriss123@gmail.com', '$2y$10$mKWF.8Pj65rqhjlYDgkbqO0B54FHVf9oleznhT4R4T18mrYcHIKXS', 'Male', 'Customer', '', '', '', 'uploads/1761473885_1.jpg', '2025-09-14 13:30:35', '2025-10-31 18:02:05', 'active'),
(8, 'malam malam', 'malam@mmk.com', '$2y$10$.mvUknC9Hz/esLydRJjdeOASigA7aFAUOID0VMD0zJ9hy7cFMUsSO', 'Male', 'Mechanic', '08138151359', 'Damaturu', 'Service', 'profile_1762361992.jpg', '2025-09-15 22:53:36', '2025-11-18 20:48:00', 'active'),
(9, 'suleiman muhammad musa', 'suleiman@gmail.com', '$2y$10$KjZFnWwIAAMCUOPcCvqoPuJlJe4SeuLmMCNjZBCxZz9LjDXu30OKe', '', 'Customer', '', '', '', NULL, '2025-09-21 09:15:20', NULL, 'active'),
(12, 'abdulbasid abdulllahi sasbo', 'aasabo@gmail.com', '$2y$10$ZOHtA0E7sUMmedxBVL6aE.PazBhYxQ9nur4cP/iK0m90DWfjuNPZW', 'Male', 'Customer', '', '', '', NULL, '2025-10-23 17:05:04', NULL, 'active'),
(13, 'Ajibade Bashir', 'ajibade@gmail.com', '$2y$10$Qof1I6RPREQazUraNZHn1uv27tXlCE.oXbGmGgMW9ibw9JUmaC7xK', 'Male', 'Customer', '', '', '', 'uploads/1762536466_IMG_20250810_170235_588.jpg', '2025-10-29 10:49:31', '2025-11-07 18:40:45', 'active'),
(14, 'Sadiq Abubakar', 'sadiq123@gmail.com', '123456', 'Male', 'Mechanic', '', '', '', NULL, '2025-11-05 15:55:18', NULL, 'active'),
(15, 'muhammad kellumi', 'muhammadkellumi1@gmail.com', '$2y$10$5z9Pxw7gSzaEron40rvJo.0bcb/.PfxhGYB5k4f4/EIjI31Sx1GGe', 'Male', 'Customer', '', '', '', 'uploads/1763494721_hamza1.png', '2025-11-18 19:36:44', '2025-11-18 20:38:17', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `schedule_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `status` enum('scheduled','in-progress','completed','cancelled') DEFAULT 'scheduled',
  `mechanic_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) DEFAULT NULL,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` int(11) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `mechanic_id`, `service_name`, `description`, `price`, `duration`, `category`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, 'patch', 'advance', 500.00, 270, 'Tube repair', 'service_1759748887.jpg', 'active', '2025-10-06 11:08:07', '2025-10-06 11:08:07'),
(2, 8, 'patch', 'hghghdfnd', 10000.00, 105, 'bicycle', 'service_1760892044.jpg', 'active', '2025-10-19 16:40:44', '2025-10-19 16:40:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_customer` (`customer_id`),
  ADD KEY `assigned_mechanic_id` (`assigned_mechanic_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `mechanic_assignments`
--
ALTER TABLE `mechanic_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `mechanic_availability`
--
ALTER TABLE `mechanic_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `mechanic_requests`
--
ALTER TABLE `mechanic_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `idx_thread_id` (`thread_id`),
  ADD KEY `idx_message_type` (`message_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indexes for table `registered_user`
--
ALTER TABLE `registered_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `mechanic_assignments`
--
ALTER TABLE `mechanic_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mechanic_availability`
--
ALTER TABLE `mechanic_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mechanic_requests`
--
ALTER TABLE `mechanic_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `registered_user`
--
ALTER TABLE `registered_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`assigned_mechanic_id`) REFERENCES `registered_user` (`id`),
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`customer_id`) REFERENCES `registered_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `registered_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanic_assignments`
--
ALTER TABLE `mechanic_assignments`
  ADD CONSTRAINT `mechanic_assignments_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `mechanic_requests` (`id`),
  ADD CONSTRAINT `mechanic_assignments_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `registered_user` (`id`),
  ADD CONSTRAINT `mechanic_assignments_ibfk_3` FOREIGN KEY (`mechanic_id`) REFERENCES `registered_user` (`id`);

--
-- Constraints for table `mechanic_availability`
--
ALTER TABLE `mechanic_availability`
  ADD CONSTRAINT `mechanic_availability_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `registered_user` (`id`);

--
-- Constraints for table `mechanic_requests`
--
ALTER TABLE `mechanic_requests`
  ADD CONSTRAINT `mechanic_requests_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `registered_user` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `registered_user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `registered_user` (`id`),
  ADD CONSTRAINT `schedule_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `registered_user` (`id`),
  ADD CONSTRAINT `schedule_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `registered_user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
