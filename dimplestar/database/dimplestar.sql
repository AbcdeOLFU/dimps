-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2025 at 03:23 PM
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
-- Database: `dimplestar`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `action`, `details`, `created_at`) VALUES
(6, 3, 'Edited About Page', 'abuchikik...', '2025-09-06 13:10:22'),
(7, 3, 'Edited About Page', 'pogi ni sir rodney...', '2025-09-06 13:23:23'),
(8, 3, 'Edited About Page', 'pogi ni sir rodney...', '2025-09-06 13:23:25');

-- --------------------------------------------------------

--
-- Table structure for table `regs`
--

CREATE TABLE `regs` (
  `ticket` int(100) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `bustype` varchar(255) DEFAULT NULL,
  `origin` varchar(255) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `seat_no` varchar(255) DEFAULT NULL,
  `timetodep` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `regs`
--

INSERT INTO `regs` (`ticket`, `name`, `address`, `mobile`, `email`, `bustype`, `origin`, `destination`, `price`, `seat_no`, `timetodep`) VALUES
(1, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '7', '5:30am'),
(2, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '8', '5:30am'),
(3, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '9', '5:30am'),
(4, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '10', '5:30am'),
(5, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '11', '5:30am'),
(6, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '12', '5:30am'),
(7, 'A', 'B', '123465', 'C@D.COM', 'Ordinary', 'Espana', 'San Jose', '200', '13', '5:30am');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `busid` int(20) NOT NULL,
  `origin` varchar(20) NOT NULL,
  `destination` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL,
  `price` varchar(20) NOT NULL,
  `bustype` varchar(20) NOT NULL,
  `smsstat` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`busid`, `origin`, `destination`, `time`, `price`, `bustype`, `smsstat`) VALUES
(1, 'Ali Mall Cubao', 'San Jose', '10am', '300', 'Air Conditioned', 'None'),
(2, 'Ali Mall Cubao', 'San Jose', '9am', '300', 'Air Conditioned', 'None'),
(3, 'Ali Mall Cubao', 'San Jose', '1pm', '300', 'Air Conditioned', 'none'),
(4, 'Ali Mall Cubao', 'San Jose', '4pm', '300', 'Air Conditioned', 'none'),
(5, 'Alabang', 'San Jose', '6am', '300', 'Air Conditioned', 'None'),
(6, 'Alabang', 'San Jose', '7am', '300', 'Air Conditioned', 'None'),
(7, 'Alabang', 'San Jose', '2pm', '300', 'Air Conditioned', 'none'),
(8, 'Alabang', 'San Jose', '6pm', '300', 'Air Conditioned', 'none'),
(9, 'Alabang', 'San Jose', '10pm', '300', 'Air Conditioned', 'none'),
(10, 'Cabuyao ', 'San Jose', '8am', '300', 'Air Conditioned', 'None'),
(11, 'Cabuyao ', 'San Jose', '9am', '300', 'Air Conditioned', 'None'),
(12, 'Cabuyao ', 'San Jose', '4pm', '300', 'Air Conditioned', 'none'),
(13, 'Cabuyao ', 'San Jose', '8pm', '300', 'Air Conditioned', 'none'),
(14, 'Espana', 'San Jose', '4:30am', '300', 'Air Conditioned', 'None'),
(15, 'Espana', 'San Jose', '5:30am', '300', 'Air Conditioned', 'None'),
(16, 'Espana', 'San Jose', '12am', '300', 'Air Conditioned', 'none'),
(17, 'Espana', 'San Jose', '4pm', '300', 'Air Conditioned', 'none'),
(18, 'Espana', 'San Jose', '8pm', '300', 'Air Conditioned', 'none'),
(19, 'San Lorenzo', 'San Jose', '3am', '300', 'Air Conditioned', 'None'),
(20, 'San Lorenzo', 'San Jose', '4:30am', '200', 'Air Conditioned', 'None'),
(21, 'San Lorenzo', 'San Jose', '11am', '300', 'Air Conditioned', 'none'),
(22, 'San Lorenzo', 'San Jose', '3pm', '300', 'Air Conditioned', 'none'),
(23, 'San Lorenzo', 'San Jose', '7pm', '300', 'Air Conditioned', 'none'),
(24, 'Pasay', 'San Jose', '5am', '300', 'Air Conditioned', 'None'),
(25, 'Pasay', 'San Jose', '6am', '300', 'Air Conditioned', 'none'),
(26, 'Pasay', 'San Jose', '1pm', '300', 'Air Conditioned', 'none'),
(27, 'Pasay', 'San Jose', '3pm', '300', 'Air Conditioned', 'none'),
(28, 'Ali Mall Cubao', 'San Jose', '10am', '200', 'Ordinary', 'None'),
(29, 'Ali Mall Cubao', 'San Jose', '9am', '200', 'Ordinary', 'None'),
(30, 'Ali Mall Cubao', 'San Jose', '1pm', '200', 'Ordinary', 'none'),
(31, 'Ali Mall Cubao', 'San Jose', '4pm', '200', 'Ordinary', 'none'),
(32, 'Alabang', 'San Jose', '6am', '200', 'Ordinary', 'None'),
(33, 'Alabang', 'San Jose', '7am', '200', 'Ordinary', 'None'),
(34, 'Alabang', 'San Jose', '2pm', '200', 'Ordinary', 'none'),
(35, 'Alabang', 'San Jose', '6pm', '200', 'Ordinary', 'none'),
(36, 'Alabang', 'San Jose', '10pm', '200', 'Ordinary', 'none'),
(37, 'Cabuyao ', 'San Jose', '8am', '200', 'Ordinary', 'None'),
(38, 'Cabuyao ', 'San Jose', '9am', '200', 'Ordinary', 'None'),
(39, 'Cabuyao ', 'San Jose', '4pm', '200', 'Ordinary', 'none'),
(40, 'Cabuyao ', 'San Jose', '8pm', '200', 'Ordinary', 'none'),
(41, 'Espana', 'San Jose', '4:30am', '200', 'Ordinary', 'None'),
(42, 'Espana', 'San Jose', '5:30am', '200', 'Ordinary', 'None'),
(43, 'Espana', 'San Jose', '12am', '200', 'Ordinary', 'none'),
(44, 'Espana', 'San Jose', '4pm', '200', 'Ordinary', 'none'),
(45, 'Espana', 'San Jose', '8pm', '200', 'Ordinary', 'none'),
(46, 'San Lorenzo', 'San Jose', '3am', '200', 'Ordinary', 'None'),
(47, 'San Lorenzo', 'San Jose', '4:30am', '200', 'Ordinary', 'None'),
(48, 'San Lorenzo', 'San Jose', '11am', '200', 'Ordinary', 'none'),
(49, 'San Lorenzo', 'San Jose', '3pm', '200', 'Ordinary', 'none'),
(50, 'San Lorenzo', 'San Jose', '7pm', '200', 'Ordinary', 'none'),
(51, 'Pasay', 'San Jose', '5am', '200', 'Ordinary', 'None'),
(52, 'Pasay', 'San Jose', '6am', '200', 'Ordinary', 'none'),
(53, 'Pasay', 'San Jose', '1pm', '200', 'Ordinary', 'none'),
(54, 'Pasay', 'San Jose', '3pm', '200', 'Ordinary', 'none');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(2, 'arjay', 'jay@gmail.com', '$2y$10$GE787jdlBPEfbvvLLE1f5O8d8CxQgsU0bGhTToU7NHUHUl1pxiH/q', '2025-09-05 09:46:37', 'user'),
(3, 'ivan', '', '$2y$10$euu1wsUKxudhFZVkmz3Wh.VLaWhU7dC5bcXs6Bd7kBXAMLNf2UwgG', '2025-09-06 13:09:34', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `regs`
--
ALTER TABLE `regs`
  ADD PRIMARY KEY (`ticket`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`busid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `regs`
--
ALTER TABLE `regs`
  MODIFY `ticket` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `busid` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
