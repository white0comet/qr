-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 08:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_qr`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(10,2) DEFAULT NULL,
  `item_condition` varchar(50) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppe_ff`
--

CREATE TABLE `ppe_ff` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppe_it`
--

CREATE TABLE `ppe_it` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppe_other`
--

CREATE TABLE `ppe_other` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pp_oe`
--

CREATE TABLE `pp_oe` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rp`
--

CREATE TABLE `rp` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_communication_lv`
--

CREATE TABLE `se_communication_lv` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_ff`
--

CREATE TABLE `se_ff` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_ff_lv`
--

CREATE TABLE `se_ff_lv` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_ff_nd`
--

CREATE TABLE `se_ff_nd` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_it`
--

CREATE TABLE `se_it` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_it_lv`
--

CREATE TABLE `se_it_lv` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_oe`
--

CREATE TABLE `se_oe` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_other`
--

CREATE TABLE `se_other` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_other_lv`
--

CREATE TABLE `se_other_lv` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_other_nd`
--

CREATE TABLE `se_other_nd` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `se_sport_equip`
--

CREATE TABLE `se_sport_equip` (
  `id` int(11) NOT NULL,
  `item_no` varchar(255) DEFAULT NULL,
  `article` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `asset_tracking_number` varchar(255) DEFAULT NULL,
  `unit_of_measure` varchar(255) DEFAULT NULL,
  `unit_value` decimal(12,2) DEFAULT NULL,
  `item_condition` varchar(255) DEFAULT NULL,
  `date_acquired` date DEFAULT NULL,
  `accountable_officer` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ppe_ff`
--
ALTER TABLE `ppe_ff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ppe_it`
--
ALTER TABLE `ppe_it`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ppe_other`
--
ALTER TABLE `ppe_other`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pp_oe`
--
ALTER TABLE `pp_oe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rp`
--
ALTER TABLE `rp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_communication_lv`
--
ALTER TABLE `se_communication_lv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_ff`
--
ALTER TABLE `se_ff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_ff_lv`
--
ALTER TABLE `se_ff_lv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_ff_nd`
--
ALTER TABLE `se_ff_nd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_it`
--
ALTER TABLE `se_it`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_it_lv`
--
ALTER TABLE `se_it_lv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_oe`
--
ALTER TABLE `se_oe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_other`
--
ALTER TABLE `se_other`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_other_lv`
--
ALTER TABLE `se_other_lv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_other_nd`
--
ALTER TABLE `se_other_nd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `se_sport_equip`
--
ALTER TABLE `se_sport_equip`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ppe_ff`
--
ALTER TABLE `ppe_ff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ppe_it`
--
ALTER TABLE `ppe_it`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ppe_other`
--
ALTER TABLE `ppe_other`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pp_oe`
--
ALTER TABLE `pp_oe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rp`
--
ALTER TABLE `rp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_communication_lv`
--
ALTER TABLE `se_communication_lv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_ff`
--
ALTER TABLE `se_ff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `se_ff_lv`
--
ALTER TABLE `se_ff_lv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_ff_nd`
--
ALTER TABLE `se_ff_nd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_it`
--
ALTER TABLE `se_it`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_it_lv`
--
ALTER TABLE `se_it_lv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_oe`
--
ALTER TABLE `se_oe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_other`
--
ALTER TABLE `se_other`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_other_lv`
--
ALTER TABLE `se_other_lv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_other_nd`
--
ALTER TABLE `se_other_nd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `se_sport_equip`
--
ALTER TABLE `se_sport_equip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
