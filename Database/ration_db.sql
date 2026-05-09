-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2026 at 11:11 AM
-- Server version: 10.11.15-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ration_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `branch_schedule`
--

CREATE TABLE `branch_schedule` (
  `schedule_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `opening_time` time NOT NULL,
  `closing_time` time NOT NULL,
  `is_open` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branch_schedule`
--

INSERT INTO `branch_schedule` (`schedule_id`, `branch_id`, `day_of_week`, `opening_time`, `closing_time`, `is_open`, `created_at`, `updated_at`) VALUES
(1, 1, 'Monday', '09:00:00', '17:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(2, 1, 'Tuesday', '09:00:00', '17:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(3, 1, 'Wednesday', '09:00:00', '17:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(4, 1, 'Thursday', '09:00:00', '17:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(5, 1, 'Friday', '09:00:00', '17:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(6, 1, 'Saturday', '09:00:00', '13:00:00', 1, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(7, 1, 'Sunday', '00:00:00', '00:00:00', 0, '2025-08-25 03:30:00', '2025-09-01 04:30:00'),
(8, 2, 'Monday', '10:00:00', '18:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(9, 2, 'Tuesday', '10:00:00', '18:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(10, 2, 'Wednesday', '10:00:00', '18:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(11, 2, 'Thursday', '10:00:00', '18:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(12, 2, 'Friday', '10:00:00', '18:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(13, 2, 'Saturday', '10:00:00', '14:00:00', 1, '2025-08-26 04:00:00', '2025-09-02 04:40:00'),
(14, 2, 'Sunday', '00:00:00', '00:00:00', 0, '2025-08-26 04:00:00', '2025-09-02 04:40:00');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_container_registration`
--

CREATE TABLE `delivery_container_registration` (
  `container_id` int(11) NOT NULL,
  `container_number` varchar(50) NOT NULL,
  `vehicle_number` varchar(30) NOT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_contact` varchar(15) DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `branch_id` int(11) NOT NULL,
  `items_quantity` int(11) DEFAULT NULL,
  `status` enum('Pending','In Transit','Delivered') DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_container_registration`
--

INSERT INTO `delivery_container_registration` (`container_id`, `container_number`, `vehicle_number`, `driver_name`, `driver_contact`, `delivery_date`, `branch_id`, `items_quantity`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'CNT-1001', 'GJ01-AB-4521', 'Mahesh Yadav', '9876543210', '2025-09-05', 1, 250, 'In Transit', 'On the way from central warehouse', '2025-09-04 06:40:00', '2025-09-04 06:40:00'),
(2, 'CNT-1002', 'RJ14-CD-6723', 'Ravi Singh', '9823456712', '2025-09-06', 2, 180, '', 'Loaded and waiting for dispatch', '2025-09-04 07:00:00', '2025-09-04 07:00:00'),
(3, 'CNT-1003', 'MH12-EF-9021', 'Imran Khan', '9812345678', '2025-09-07', 5, 300, 'Pending', 'Awaiting driver confirmation', '2025-09-04 07:30:00', '2025-09-04 07:30:00'),
(4, 'CNT-1004', 'TN09-GH-3345', 'Suresh Kumar', '9798456123', '2025-09-05', 3, 220, 'Delivered', 'Delivered successfully at South Zone branch', '2025-09-03 03:50:00', '2025-09-04 09:40:00'),
(5, 'CNT-1005', 'WB20-IJ-5566', 'Arjun Das', '9765432189', '2025-09-06', 4, 270, 'In Transit', 'Stuck in traffic near Howrah', '2025-09-04 06:10:00', '2025-09-04 08:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ration_allocation`
--

CREATE TABLE `ration_allocation` (
  `allocation_id` int(11) NOT NULL,
  `card_type` enum('APL','BPL') NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `allocated_month` varchar(20) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `allocation_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ration_allocation`
--

INSERT INTO `ration_allocation` (`allocation_id`, `card_type`, `item_id`, `quantity`, `allocated_month`, `branch_id`, `allocation_date`) VALUES
(1, 'BPL', 1, 500, '2025-09', 1, '2025-09-01'),
(2, 'APL', 2, 700, '2025-09', 1, '2025-09-01'),
(3, 'APL', 3, 300, '2025-09', 2, '2025-09-02'),
(4, 'BPL', 4, 200, '2025-09', 3, '2025-09-02'),
(5, 'APL', 5, 150, '2025-09', 4, '2025-09-03'),
(6, 'BPL', 6, 250, '2025-09', 5, '2025-09-03'),
(7, 'BPL', 7, 400, '2025-09', 2, '2025-09-04'),
(8, 'APL', 8, 100, '2025-09', 3, '2025-09-04'),
(9, 'BPL', 9, 120, '2025-09', 4, '2025-09-05'),
(10, 'BPL', 10, 350, '2025-09', 5, '2025-09-05'),
(20, 'APL', 1, 20, 'June 2025', 1, '2025-09-18'),
(21, 'APL', 9, 3, 'June 2025', 1, '2025-09-18');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch`
--

CREATE TABLE `tbl_branch` (
  `branch_id` int(11) NOT NULL,
  `branch_title` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `branch_address` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `branch_city` varchar(100) DEFAULT NULL,
  `branch_district` varchar(100) DEFAULT NULL,
  `branch_state` varchar(100) DEFAULT NULL,
  `branch_pin` varchar(20) DEFAULT NULL,
  `role` varchar(100) NOT NULL DEFAULT 'shopkeeper'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_branch`
--

INSERT INTO `tbl_branch` (`branch_id`, `branch_title`, `username`, `password_hash`, `branch_address`, `created_at`, `branch_city`, `branch_district`, `branch_state`, `branch_pin`, `role`) VALUES
(1, 'Central Ration Branch', 'central_admin', '$2y$10$JfXRN1HsO0ql5CYpmTwKZufIIq5usZrIlf8bEkehPfeX/Pd8t01hq', '12 Main Road, Near Bus Stand', '2025-09-04 04:45:00', 'Ahmedabad', 'Ahmedabad', 'Gujarat', '380001', 'admin'),
(2, 'North Zone Branch', 'north_user', '$2y$10$JfXRN1HsO0ql5CYpmTwKZufIIq5usZrIlf8bEkehPfeX/Pd8t01hq', '45 North Street, Opp. Temple', '2025-08-20 04:15:00', 'Jaipur', 'Jaipur', 'Rajasthan', '302001', 'branch_manager'),
(3, 'South Zone Branch', 'south_user', '$2y$10$JfXRN1HsO0ql5CYpmTwKZufIIq5usZrIlf8bEkehPfeX/Pd8t01hq', '22 South Avenue, Near Market', '2025-08-25 09:00:00', 'Chennai', 'Chennai', 'Tamil Nadu', '600001', 'branch_manager'),
(4, 'East Zone Branch', 'east_user', '$2y$10$JfXRN1HsO0ql5CYpmTwKZufIIq5usZrIlf8bEkehPfeX/Pd8t01hq', '88 East Colony, Behind School', '2025-09-01 05:30:00', 'Kolkata', 'Kolkata', 'West Bengal', '700001', 'branch_manager'),
(5, 'West Zone Branch', 'west_user', '$2y$10$JfXRN1HsO0ql5CYpmTwKZufIIq5usZrIlf8bEkehPfeX/Pd8t01hq', '77 West Plaza, Near Hospital', '2025-09-03 06:50:00', 'Mumbai', 'Mumbai', 'Maharashtra', '400001', 'branch_manager'),
(11, 'paresh', 'paresh@gmail.com', '$2y$10$UfKF2oo990kWlR4OBlOxT.icdhzeoyk8Q..wOhW72llyuASdnZvkK', 'palitana', '2025-09-17 10:50:08', 'palitana', 'bhavanager', 'gujarat', '364270', 'shopkeeper'),
(13, 'Central Ration Branch', 'vishuparmar1108@gmail.com', '$2y$10$BIkahvbuV6rmLbmZ/.6twO2YrVt.Mq/0j47zXA86r1.VMfVakAdNu', '12 Main Road, Near Bus Stand', '2025-09-04 11:24:13', 'palitana', 'bhavnagar', 'gujarat', '364270', 'shopkeeper'),
(14, 'qw', 'abc', '', 'w', '2025-09-17 11:32:12', NULL, NULL, NULL, NULL, 'shopkeeper');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch_notification`
--

CREATE TABLE `tbl_branch_notification` (
  `id` int(10) NOT NULL,
  `date` date NOT NULL,
  `notification_msg` varchar(50) NOT NULL,
  `expiery_date` date NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_branch_notification`
--

INSERT INTO `tbl_branch_notification` (`id`, `date`, `notification_msg`, `expiery_date`, `name`) VALUES
(1, '2025-09-01', 'Rice stock for September has arrived. Distribution', '2025-09-10', 'Central Ration Branch'),
(2, '2025-09-02', 'Branch will remain closed on 6th Sept due to maint', '2025-09-06', 'North Zone Branch'),
(3, '2025-09-03', 'Extra wheat allocation of 5kg per BPL family this ', '2025-09-30', 'South Zone Branch'),
(4, '2025-09-04', 'Delivery container delayed due to traffic, distrib', '2025-09-05', 'East Zone Branch'),
(5, '2025-09-04', 'Free sugar distribution under state scheme on 7th ', '2025-09-07', 'West Zone Branch');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch_ration_item`
--

CREATE TABLE `tbl_branch_ration_item` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT 0.00,
  `price_per_unit` decimal(10,2) DEFAULT NULL,
  `added_date` date DEFAULT curdate(),
  `brance_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_branch_ration_item`
--

INSERT INTO `tbl_branch_ration_item` (`item_id`, `item_name`, `category`, `unit`, `quantity`, `price_per_unit`, `added_date`, `brance_id`, `is_active`, `stock`) VALUES
(1, 'Rice', 'Grains', 'kg', '1000.00', '25.00', '2025-09-01', 1, 1, 800),
(2, 'Wheat', 'Grains', 'kg', '1500.00', '22.00', '2025-09-01', 1, 1, 1200),
(3, 'Sugar', 'Essentials', 'kg', '500.00', '40.00', '2025-09-02', 2, 1, 400),
(4, 'Kerosene', 'Fuel', 'Litre', '300.00', '18.00', '2025-09-02', 3, 1, 250),
(5, 'Edible Oil', 'Essentials', 'Litre', '200.00', '120.00', '2025-09-03', 4, 1, 150),
(6, 'Dal (Toor)', 'Pulses', 'kg', '600.00', '90.00', '2025-09-03', 5, 1, 500),
(7, 'Salt', 'Essentials', 'kg', '300.00', '12.00', '2025-09-04', 2, 1, 280),
(8, 'Tea', 'Beverage', 'kg', '100.00', '250.00', '2025-09-04', 3, 1, 80),
(9, 'Milk Powder', 'Dairy', 'kg', '150.00', '320.00', '2025-09-05', 4, 1, 120),
(10, 'Chana Dal', 'Pulses', 'kg', '400.00', '70.00', '2025-09-05', 5, 1, 350);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch_sub_users`
--

CREATE TABLE `tbl_branch_sub_users` (
  `id` int(10) NOT NULL,
  `uid` int(10) NOT NULL,
  `name` varchar(30) NOT NULL,
  `bod` date NOT NULL,
  `age` int(10) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `address` varchar(500) NOT NULL,
  `pin_code` int(10) NOT NULL,
  `adhar_id` int(20) NOT NULL,
  `relationship` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_branch_sub_users`
--

INSERT INTO `tbl_branch_sub_users` (`id`, `uid`, `name`, `bod`, `age`, `gender`, `address`, `pin_code`, `adhar_id`, `relationship`) VALUES
(1, 1, 'Meena Patel', '1987-08-15', 38, 'Female', '23 Shanti Nagar, Near Temple', 380001, 1234, 'Wife'),
(2, 1, 'Rohan Patel', '2010-03-20', 15, 'Male', '23 Shanti Nagar, Near Temple', 380001, 1234, 'Son'),
(3, 1, 'Riya Patel', '2013-07-05', 12, 'Female', '23 Shanti Nagar, Near Temple', 380001, 1234, 'Daughter'),
(4, 2, 'Raj Sharma', '1988-06-10', 37, 'Male', '78 Laxmi Colony, Opp. School', 302001, 9876, 'Husband'),
(5, 2, 'Nikita Sharma', '2015-09-12', 10, 'Female', '78 Laxmi Colony, Opp. School', 302001, 9876, 'Daughter'),
(6, 3, 'Sunita Verma', '1980-12-01', 44, 'Female', '56 West Market Road, Near Hospital', 400001, 4567, 'Wife'),
(7, 3, 'Karan Verma', '2008-05-25', 17, 'Male', '56 West Market Road, Near Hospital', 400001, 4567, 'Son'),
(8, 4, 'Arjun Nair', '1993-04-18', 32, 'Male', '12 South Avenue, Behind Park', 600001, 8901, 'Brother'),
(9, 5, 'Suman Kumar', '1984-01-10', 41, 'Female', '45 East Colony, Near Railway Station', 700001, 2345, 'Wife'),
(10, 5, 'Neha Kumar', '2012-11-22', 12, 'Female', '45 East Colony, Near Railway Station', 700001, 2345, 'Daughter');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch_users`
--

CREATE TABLE `tbl_branch_users` (
  `id` int(10) NOT NULL,
  `name` varchar(40) NOT NULL,
  `bod` date NOT NULL,
  `age` int(20) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `address` varchar(500) NOT NULL,
  `pin_code` int(20) NOT NULL,
  `adhar_id` int(20) NOT NULL,
  `ration_number` text NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `otp` int(30) NOT NULL,
  `gmail` varchar(50) NOT NULL,
  `type` varchar(30) NOT NULL,
  `branch_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_branch_users`
--

INSERT INTO `tbl_branch_users` (`id`, `name`, `bod`, `age`, `gender`, `address`, `pin_code`, `adhar_id`, `ration_number`, `date`, `otp`, `gmail`, `type`, `branch_id`) VALUES
(1, 'Ramesh Patel', '1985-04-12', 40, 'Male', '23 Shanti Nagar, Near Temple', 380001, 1234, '1140090071608', '2025-08-28', 829322, 'ramesh.patel@gmail.com', 'APL', 1),
(2, 'Seema Sharma', '1990-11-05', 34, 'Female', '78 Laxmi Colony, Opp. School', 302001, 9876, '1140090071609', '2025-08-29', 123456, 'seema.sharma@gmail.com', 'BPL', 2),
(3, 'Amit Verma', '1978-07-20', 47, 'Male', '56 West Market Road, Near Hospital', 400001, 4567, '0', '2025-09-01', 698741, 'amit.verma@yahoo.com', 'APL', 5),
(4, 'Priya Nair', '1995-02-14', 30, 'Female', '12 South Avenue, Behind Park', 600001, 8901, '0', '2025-09-02', 325896, 'priya.nair@gmail.com', 'BPL', 3),
(5, 'Anil Kumar', '1982-09-30', 42, 'Male', '45 East Colony, Near Railway Station', 700001, 2345, '0', '2025-09-03', 478952, 'anil.kumar@hotmail.com', 'APL', 4),
(105, 'Aman Sharma', '2002-12-12', 30, 'Male', 'palitana', 364270, 2147483647, '11400900716090', '2025-09-09', 123456, 'AmanSharma@gmail.com', '', 11);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `id` int(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `message` varchar(100) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`id`, `name`, `email`, `mobile_no`, `subject`, `message`, `date`) VALUES
(1, 'Ramesh Patel', 'ramesh.patel@gmail.com', 2147483647, 'Ration Card Update', 'I want to update my address in the ration card. Please guide me with the process.', '2025-09-01'),
(2, 'Seema Sharma', 'seema.sharma@gmail.com', 2147483647, 'Branch Timing Issue', 'The branch was closed early yesterday. Kindly confirm the new schedule.', '2025-09-02'),
(3, 'Amit Verma', 'amit.verma@yahoo.com', 2147483647, 'Missing Allocation', 'This month wheat allocation was not reflected in my account. Please check.', '2025-09-03'),
(4, 'Priya Nair', 'priya.nair@gmail.com', 2147483647, 'Payment Receipt', 'I made a UPI payment but did not receive a receipt. Kindly send me a copy.', '2025-09-03'),
(5, 'Anil Kumar', 'anil.kumar@hotmail.com', 2147483647, 'Ration Delivery Delay', 'Home delivery of ration has been delayed for two days. Please update status.', '2025-09-04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_container_assignments`
--

CREATE TABLE `tbl_container_assignments` (
  `assignment_id` int(11) NOT NULL,
  `container_id` int(11) NOT NULL,
  `assigned_to_user_id` int(11) DEFAULT NULL,
  `ration_id` int(11) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_container_assignments`
--

INSERT INTO `tbl_container_assignments` (`assignment_id`, `container_id`, `assigned_to_user_id`, `ration_id`, `issue_date`, `return_date`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, '2025-09-05', NULL, 'Issued', 'Assigned rice and oil package to user Ramesh Patel', '2025-09-05 09:50:00', '2025-09-05 09:50:00'),
(2, 1, 2, 0, '2025-09-05', NULL, 'Issued', 'Wheat allocation handed to Seema Sharma', '2025-09-05 10:20:00', '2025-09-05 10:20:00'),
(3, 2, 3, 0, '2025-09-06', NULL, 'Pending', 'Container scheduled, delivery pending for Amit Verma', '2025-09-06 09:00:00', '2025-09-06 09:00:00'),
(4, 4, 4, 0, '2025-09-05', '2025-09-05', 'Returned', 'Priya Nair collected ration, record closed', '2025-09-05 14:45:00', '2025-09-05 16:10:00'),
(5, 5, 5, 0, '2025-09-06', NULL, 'Issued', 'Delivery in progress for Anil Kumar', '2025-09-06 16:30:00', '2025-09-06 16:30:00'),
(6, 1, 101, NULL, '2025-09-12', NULL, 'In Transit', '--', '2025-09-11 16:51:52', '2025-09-11 16:51:52'),
(7, 10, 101, NULL, '2025-09-19', '2025-09-21', 'Completed', '-', '2025-09-12 16:44:59', '2025-09-13 15:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment_history`
--

CREATE TABLE `tbl_payment_history` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `gmail` varchar(50) NOT NULL,
  `mobile` varchar(12) NOT NULL,
  `item_list` varchar(50) NOT NULL,
  `remark` varchar(100) NOT NULL,
  `price` varchar(50) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `branch_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_payment_history`
--

INSERT INTO `tbl_payment_history` (`id`, `user_id`, `gmail`, `mobile`, `item_list`, `remark`, `price`, `date`, `branch_id`) VALUES
(32, 105, 'AmanSharma@gmail.com', '9898989898', 'Rice, Wheat, Sugar', '-', '87.00', '2025-09-09', 11),
(33, 1, 'ramesh.patel@gmail.com', '8787878787', 'Chana Dal', '--', '70.00', '2025-08-10', 1),
(35, 1, 'ramesh.patel@gmail.com', '8787878787', 'Wheat', 'is paid', '22.00', '2025-09-10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ration_containers`
--

CREATE TABLE `tbl_ration_containers` (
  `container_id` int(11) NOT NULL,
  `container_number` varchar(50) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `shopkeeper_id` int(11) DEFAULT NULL,
  `container_type` varchar(50) DEFAULT NULL,
  `capacity` varchar(50) DEFAULT NULL,
  `status` enum('Available','In Use','Damaged','Inactive') DEFAULT 'Available',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `gmail` varchar(100) NOT NULL,
  `otp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ration_containers`
--

INSERT INTO `tbl_ration_containers` (`container_id`, `container_number`, `branch_id`, `shopkeeper_id`, `container_type`, `capacity`, `status`, `remarks`, `created_at`, `updated_at`, `gmail`, `otp`) VALUES
(1, 'CNT-2001', 1, 101, 'Truck', '500', '', 'Primary delivery truck for Central Branch', '2025-09-01 09:00:00', '2025-09-13 15:24:09', '', '123456'),
(2, 'CNT-2002', 2, 102, 'Mini Van', '200', '', 'Used for small scale deliveries in Jaipur', '2025-09-01 10:15:00', '2025-09-01 10:15:00', '', ''),
(3, 'CNT-2003', 3, 103, 'Container', '400', 'Inactive', 'Under maintenance due to engine issue', '2025-09-02 11:30:00', '2025-09-03 14:00:00', '', ''),
(4, 'CNT-2004', 4, 104, 'Truck', '600', '', 'Assigned to East Zone branch, Kolkata', '2025-09-02 12:00:00', '2025-09-02 12:00:00', '', ''),
(5, 'CNT-2005', 5, 105, 'Mini Van', '250', '', 'Dedicated van for West Zone home delivery', '2025-09-03 09:20:00', '2025-09-03 09:20:00', '', ''),
(10, 'CNT-5005', 1, 101, 'Wheat', '5', 'Available', '-', '2025-09-12 16:09:53', '2025-09-12 16:32:01', 'vishuparmar1108@gmail.com', '155993'),
(12, 'CNT-9009', 2, 101, 'Wheat', '5', 'Available', '--', '2025-09-12 16:11:23', '2025-09-12 16:11:23', 'vishuparmar1108@gmail.com', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shopkeepers`
--

CREATE TABLE `tbl_shopkeepers` (
  `shopkeeper_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `shop_name` varchar(100) DEFAULT NULL,
  `shop_license_no` varchar(50) DEFAULT NULL,
  `aadhaar_no` varchar(12) DEFAULT NULL,
  `pan_no` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_shopkeepers`
--

INSERT INTO `tbl_shopkeepers` (`shopkeeper_id`, `branch_id`, `username`, `mobile`, `email`, `address`, `shop_name`, `shop_license_no`, `aadhaar_no`, `pan_no`, `photo`, `status`, `created_at`, `updated_at`) VALUES
(101, 1, 'ramesh_k', '9876543210', 'ramesh.kumar@rms.com', '12 MG Road, Ahmedabad, Gujarat', 'Kumar Ration Store', 'LIC-2025-001', '1234-5678-90', 'ABCDE1234F', '68c2b25f9781b_user-icon-icon_1076610-59410.jpg', 'active', '2025-09-01 09:00:00', '2025-09-11 13:28:31'),
(102, 2, 'seema_s', '9823456789', 'seema.sharma@rms.com', '45 Civil Lines, Jaipur, Rajasthan', 'Sharma Ration Point', 'LIC-2025-002', '2345-6789-01', 'BCDEF2345G', '68c2b25f9781b_user-icon-icon_1076610-59410.jpg', 'active', '2025-09-01 10:20:00', '2025-09-11 17:01:18'),
(103, 3, 'amit_v', '9811122233', 'amit.verma@rms.com', '23 Gandhi Marg, Lucknow, UP', 'Verma Fair Price Shop', 'LIC-2025-003', '3456-7890-12', 'CDEFG3456H', '68c2b25f9781b_user-icon-icon_1076610-59410.jpg', 'inactive', '2025-09-02 11:15:00', '2025-09-11 17:00:45'),
(104, 4, 'priya_n', '9798877665', 'priya.nair@rms.com', '89 Park Street, Kolkata, WB', 'Nair Ration Agency', 'LIC-2025-004', '4567-8901-23', 'DEFGH4567I', '68c2b25f9781b_user-icon-icon_1076610-59410.jpg', 'active', '2025-09-02 12:00:00', '2025-09-11 17:01:18'),
(105, 5, 'anil_k', '9765432101', 'anil.kumar@rms.com', '56 Residency Road, Bengaluru, KA', 'Kumar Food Depot', 'LIC-2025-005', '5678-9012-34', 'EFGHI5678J', '68c2b25f9781b_user-icon-icon_1076610-59410.jpg', 'active', '2025-09-03 09:30:00', '2025-09-11 17:01:18'),
(106, 0, 'abc', '13123', 'abc@gmail.com', 'w', 'qw', '312', '121', '23', '68ca9c3c7aa6c_image12 (2).jpg', 'active', '2025-09-17 13:32:12', '2025-09-17 13:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_confirmation`
--

CREATE TABLE `tbl_user_confirmation` (
  `confirmation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ration_id` text DEFAULT NULL,
  `confirmation_type` enum('account_verification','ration_received','document_upload','other') NOT NULL,
  `confirmed` tinyint(1) DEFAULT 0,
  `confirmed_at` datetime DEFAULT NULL,
  `item_list` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `branch_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user_confirmation`
--

INSERT INTO `tbl_user_confirmation` (`confirmation_id`, `user_id`, `ration_id`, `confirmation_type`, `confirmed`, `confirmed_at`, `item_list`, `remarks`, `created_at`, `updated_at`, `branch_id`) VALUES
(12, 105, '11400900716090', '', 1, '2025-09-09 16:50:22', 'Rice,Wheat,Sugar', '-', '2025-09-09 16:50:22', '2025-09-09 16:50:22', 11),
(13, 1, '1140090071608', '', 1, '2025-09-09 16:55:13', 'Tea,Milk Powder,Chana Dal', '-', '2025-09-09 16:55:13', '2025-09-09 16:55:13', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branch_schedule`
--
ALTER TABLE `branch_schedule`
  ADD PRIMARY KEY (`schedule_id`);

--
-- Indexes for table `delivery_container_registration`
--
ALTER TABLE `delivery_container_registration`
  ADD PRIMARY KEY (`container_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `ration_allocation`
--
ALTER TABLE `ration_allocation`
  ADD PRIMARY KEY (`allocation_id`);

--
-- Indexes for table `tbl_branch`
--
ALTER TABLE `tbl_branch`
  ADD PRIMARY KEY (`branch_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tbl_branch_notification`
--
ALTER TABLE `tbl_branch_notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_branch_ration_item`
--
ALTER TABLE `tbl_branch_ration_item`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `tbl_branch_sub_users`
--
ALTER TABLE `tbl_branch_sub_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_branch_users`
--
ALTER TABLE `tbl_branch_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_container_assignments`
--
ALTER TABLE `tbl_container_assignments`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `tbl_payment_history`
--
ALTER TABLE `tbl_payment_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_ration_containers`
--
ALTER TABLE `tbl_ration_containers`
  ADD PRIMARY KEY (`container_id`),
  ADD UNIQUE KEY `container_number` (`container_number`);

--
-- Indexes for table `tbl_shopkeepers`
--
ALTER TABLE `tbl_shopkeepers`
  ADD PRIMARY KEY (`shopkeeper_id`);

--
-- Indexes for table `tbl_user_confirmation`
--
ALTER TABLE `tbl_user_confirmation`
  ADD PRIMARY KEY (`confirmation_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branch_schedule`
--
ALTER TABLE `branch_schedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `delivery_container_registration`
--
ALTER TABLE `delivery_container_registration`
  MODIFY `container_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ration_allocation`
--
ALTER TABLE `ration_allocation`
  MODIFY `allocation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_branch`
--
ALTER TABLE `tbl_branch`
  MODIFY `branch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_branch_notification`
--
ALTER TABLE `tbl_branch_notification`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_branch_ration_item`
--
ALTER TABLE `tbl_branch_ration_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_branch_sub_users`
--
ALTER TABLE `tbl_branch_sub_users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_branch_users`
--
ALTER TABLE `tbl_branch_users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `tbl_container_assignments`
--
ALTER TABLE `tbl_container_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_payment_history`
--
ALTER TABLE `tbl_payment_history`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tbl_ration_containers`
--
ALTER TABLE `tbl_ration_containers`
  MODIFY `container_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_shopkeepers`
--
ALTER TABLE `tbl_shopkeepers`
  MODIFY `shopkeeper_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `tbl_user_confirmation`
--
ALTER TABLE `tbl_user_confirmation`
  MODIFY `confirmation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_branch_users` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `tbl_branch` (`branch_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
