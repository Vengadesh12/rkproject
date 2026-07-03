-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 17, 2026 at 11:06 PM
-- Server version: 10.11.17-MariaDB-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `abija`
--

-- --------------------------------------------------------

--
-- Table structure for table `fabric_costing_details`
--

CREATE TABLE `fabric_costing_details` (
  `id` int(11) NOT NULL,
  `costing_id` int(11) NOT NULL,
  `fabric_type` varchar(10) DEFAULT NULL,
  `width_finished` decimal(10,2) DEFAULT NULL,
  `warp_count` decimal(10,2) DEFAULT NULL,
  `warp_twist` decimal(10,2) DEFAULT NULL,
  `weft_count` decimal(10,2) DEFAULT NULL,
  `weft_twist` decimal(10,2) DEFAULT NULL,
  `reed` decimal(10,2) DEFAULT NULL,
  `pick` decimal(10,2) DEFAULT NULL,
  `warp_yarn_rate` decimal(10,2) DEFAULT NULL,
  `weft_yarn_rate` decimal(10,2) DEFAULT NULL,
  `warp_dye_rate` decimal(10,2) DEFAULT NULL,
  `weft_dye_rate` decimal(10,2) DEFAULT NULL,
  `looms_wages` decimal(10,2) DEFAULT NULL,
  `oo_charges` decimal(10,2) DEFAULT NULL,
  `bleach_rate` decimal(10,2) DEFAULT NULL,
  `printing` decimal(10,2) DEFAULT NULL,
  `screen_print` decimal(10,2) DEFAULT NULL,
  `fabric_dye_rate` decimal(10,2) DEFAULT NULL,
  `sp1_rate` decimal(10,2) DEFAULT NULL,
  `sp2_rate` decimal(10,2) DEFAULT NULL,
  `shrinkage_pct` decimal(10,2) DEFAULT NULL,
  `embroidery_cost` decimal(10,2) DEFAULT NULL,
  `wastage_pct` decimal(10,2) DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fabric_costing_details`
--
ALTER TABLE `fabric_costing_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_costing_fabric` (`costing_id`,`fabric_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fabric_costing_details`
--
ALTER TABLE `fabric_costing_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
