-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2025 at 07:21 AM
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
-- Database: `deepsea`
--

-- --------------------------------------------------------

--
-- Table structure for table `storeinfo`
--

CREATE TABLE `storeinfo` (
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `pswd` varchar(100) DEFAULT NULL,
  `mobile` bigint(20) DEFAULT NULL,
  `course` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `storeinfo`
--

INSERT INTO `storeinfo` (`name`, `email`, `pswd`, `mobile`, `course`) VALUES
('abhi', 'abh@gmail.com', '16u7y98', 45765868, 'bca'),
('ajay', 'ajay12@gmail.com', 'qwerty', 2345678, 'bca'),
('aman', 'aman@gmail.com', 'aman@123', 12345, 'ba'),
('anand kumar ', 'anandkumar12@gmail.com', '123456789', 2345678, 'bca'),
('mrityunjay maurya', 'deep0862@gmail.com', 'mri@123', 9792801718, 'bba'),
('deepak', 'deepak@gmail.com', 'ramu@123', 9999977777, 'bca'),
('deepak prajapati', 'deepakprajapati80862@gmail.com', '123456789', 8810839406, 'bca'),
('demo', 'demo93342@gmail.com', '123456', 8303214480, 'bca'),
('ramesh kumar', 'rameshkumar123@gmail.com', 'face@123', 345678, 'bfa'),
('rohan kumar', 'rohan1@gmail.com', '232323', 1231231232, 'bca');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `storeinfo`
--
ALTER TABLE `storeinfo`
  ADD PRIMARY KEY (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
