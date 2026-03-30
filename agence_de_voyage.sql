-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 16, 2025 at 10:18 AM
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
-- Database: `agence_de_voyage`
--

-- --------------------------------------------------------

--
-- Table structure for table `annulations`
--

CREATE TABLE `annulations` (
  `id` int(11) NOT NULL,
  `num_conf` varchar(8) DEFAULT NULL,
  `annulled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `annulations`
--

INSERT INTO `annulations` (`id`, `num_conf`, `annulled_at`) VALUES
(2, 'D0FB2560', '2025-04-20 22:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `num_conf` varchar(8) NOT NULL,
  `hotel` varchar(100) DEFAULT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `checkin` date DEFAULT NULL,
  `checkout` date DEFAULT NULL,
  `guests` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`num_conf`, `hotel`, `room_type`, `checkin`, `checkout`, `guests`, `price`) VALUES
('D0FB2560', 'tokyo', 'deluxe', '2025-12-12', '2025-12-20', 1, 4000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `annulations`
--
ALTER TABLE `annulations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `annulations_ibfk_1` (`num_conf`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`num_conf`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `annulations`
--
ALTER TABLE `annulations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `annulations`
--
ALTER TABLE `annulations`
  ADD CONSTRAINT `annulations_ibfk_1` FOREIGN KEY (`num_conf`) REFERENCES `reservations` (`num_conf`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
