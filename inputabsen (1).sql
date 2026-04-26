-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 02:37 AM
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
-- Database: `miniprojek`
--

-- --------------------------------------------------------

--
-- Table structure for table `inputabsen`
--

CREATE TABLE `inputabsen` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(200) NOT NULL,
  `pegawai` varchar(200) NOT NULL,
  `time` time NOT NULL,
  `date` date NOT NULL,
  `status` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inputabsen`
--

INSERT INTO `inputabsen` (`id`, `employee_name`, `pegawai`, `time`, `date`, `status`, `image`) VALUES
(1, 'Nabila Andriani', 'Magang', '07:35:00', '2025-10-29', 'masuk', 'moo.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inputabsen`
--
ALTER TABLE `inputabsen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inputabsen`
--
ALTER TABLE `inputabsen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
