-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 06, 2024 at 11:40 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scanout_warehouse`
--

-- --------------------------------------------------------

--
-- Table structure for table `scanout_trolley_rfid`
--

CREATE TABLE `scanout_trolley_rfid` (
  `id` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `MC_Type` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Storage_Location` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `WCT_To` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Pos` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Scan_Out_Date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Scan_Out_By` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `scanout_trolley_rfid`
--
ALTER TABLE `scanout_trolley_rfid`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
