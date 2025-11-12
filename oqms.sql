-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2024 at 01:22 PM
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
-- Database: `oqms`
--

-- --------------------------------------------------------

--
-- Table structure for table `defect_analysis`
--

CREATE TABLE `defect_analysis` (
  `id` int(11) NOT NULL,
  `page_thickness` decimal(10,2) NOT NULL,
  `binding_quality` decimal(3,2) NOT NULL,
  `ink_quality` decimal(3,2) NOT NULL,
  `page_alignment` decimal(5,2) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `defect_analysis`
--

INSERT INTO `defect_analysis` (`id`, `page_thickness`, `binding_quality`, `ink_quality`, `page_alignment`, `date`) VALUES
(34, 80.00, 4.00, 5.00, 2.50, '2024-08-01'),
(35, 80.50, 3.00, 4.00, 1.00, '2024-08-02'),
(36, 79.80, 5.00, 5.00, 0.50, '2024-08-03'),
(37, 81.00, 4.00, 3.00, 3.00, '2024-08-04'),
(38, 78.50, 2.00, 4.00, 4.00, '2024-08-05'),
(39, 80.20, 3.00, 5.00, 1.50, '2024-08-06'),
(40, 81.10, 4.00, 4.00, 2.00, '2024-08-07'),
(41, 79.00, 2.00, 3.00, 3.50, '2024-08-08'),
(42, 82.00, 5.00, 5.00, 0.00, '2024-08-09'),
(43, 80.75, 3.00, 4.00, 2.00, '2024-08-10'),
(44, 78.75, 1.00, 2.00, 5.00, '2024-08-11'),
(45, 80.10, 4.00, 5.00, 1.00, '2024-08-12'),
(46, 79.50, 3.00, 3.00, 2.50, '2024-08-13'),
(47, 81.25, 5.00, 4.00, 3.00, '2024-08-14'),
(48, 79.90, 3.00, 5.00, 1.00, '2024-08-15'),
(49, 80.30, 4.00, 3.00, 2.00, '2024-08-16'),
(50, 78.90, 2.00, 4.00, 4.50, '2024-08-17'),
(51, 81.80, 5.00, 5.00, 1.00, '2024-08-18'),
(52, 80.00, 3.00, 4.00, 2.50, '2024-08-19'),
(53, 79.20, 2.00, 3.00, 3.00, '2024-08-20'),
(54, 81.50, 4.00, 4.00, 1.50, '2024-08-21'),
(55, 80.70, 5.00, 5.00, 2.00, '2024-08-22'),
(56, 78.80, 3.00, 2.00, 3.50, '2024-08-23'),
(57, 79.70, 4.00, 4.00, 1.00, '2024-08-24'),
(58, 80.90, 2.00, 5.00, 2.50, '2024-08-25'),
(59, 81.30, 3.00, 4.00, 2.00, '2024-08-26'),
(60, 80.00, 5.00, 3.00, 3.00, '2024-08-27'),
(61, 79.40, 2.00, 4.00, 4.00, '2024-08-28'),
(62, 81.60, 4.00, 5.00, 0.50, '2024-08-29'),
(63, 79.10, 3.00, 3.00, 2.50, '2024-08-30'),
(64, 80.20, 5.00, 4.00, 1.00, '2024-08-31'),
(65, 81.00, 3.00, 5.00, 3.00, '2024-09-01'),
(66, 79.50, 2.00, 2.00, 4.00, '2024-09-02'),
(67, 80.90, 4.00, 4.00, 1.50, '2024-09-03'),
(68, 78.70, 3.00, 5.00, 2.00, '2024-09-04'),
(69, 81.20, 5.00, 3.00, 3.50, '2024-09-05'),
(70, 79.80, 2.00, 4.00, 1.00, '2024-09-06'),
(71, 80.50, 4.00, 5.00, 2.50, '2024-09-07'),
(72, 81.70, 3.00, 4.00, 0.00, '2024-09-08'),
(73, 78.80, 2.00, 5.00, 3.00, '2024-09-09'),
(74, 79.60, 5.00, 3.00, 1.50, '2024-09-10'),
(75, 80.10, 4.00, 4.00, 2.00, '2024-09-11'),
(76, 81.30, 3.00, 2.00, 5.00, '2024-09-12'),
(77, 79.90, 2.00, 4.00, 1.00, '2024-09-13'),
(78, 80.20, 5.00, 5.00, 3.50, '2024-09-14'),
(79, 82.50, 3.00, 4.00, 0.00, '2024-09-15'),
(80, 79.00, 4.00, 5.00, 2.50, '2024-09-16'),
(81, 80.40, 2.00, 3.00, 4.00, '2024-09-17'),
(82, 81.10, 5.00, 4.00, 1.00, '2024-09-18'),
(83, 78.50, 3.00, 5.00, 2.00, '2024-09-19'),
(84, 80.60, 4.00, 2.00, 3.00, '2024-09-20'),
(85, 81.80, 5.00, 3.00, 0.50, '2024-09-21'),
(86, 79.50, 2.00, 4.00, 1.50, '2024-09-22'),
(87, 80.90, 4.00, 5.00, 2.00, '2024-09-23');

-- --------------------------------------------------------

--
-- Table structure for table `profit`
--

CREATE TABLE `profit` (
  `id` int(11) NOT NULL,
  `daily_production_rate` int(11) NOT NULL,
  `cost_per_notebook` decimal(10,2) NOT NULL,
  `selling_price_per_notebook` decimal(10,2) NOT NULL,
  `total_income` decimal(10,2) DEFAULT NULL,
  `profit_per_notebook` decimal(10,2) GENERATED ALWAYS AS (`selling_price_per_notebook` - `cost_per_notebook`) VIRTUAL,
  `total_profit` decimal(10,2) DEFAULT NULL,
  `page_size` enum('A4','A3','A5') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profit`
--

INSERT INTO `profit` (`id`, `daily_production_rate`, `cost_per_notebook`, `selling_price_per_notebook`, `total_income`, `total_profit`, `page_size`, `date`) VALUES
(69, 100, 120.50, 200.00, 20000.00, 7950.00, 'A4', '2024-08-01'),
(70, 90, 110.75, 200.00, 18000.00, 8032.50, 'A5', '2024-08-02'),
(71, 80, 130.00, 250.00, 20000.00, 9600.00, 'A3', '2024-08-03'),
(72, 70, 115.25, 200.00, 14000.00, 5932.50, 'A4', '2024-08-04'),
(73, 60, 125.50, 150.00, 9000.00, 1470.00, 'A5', '2024-08-05'),
(74, 110, 118.00, 200.00, 22000.00, 9020.00, 'A4', '2024-08-06'),
(75, 95, 122.25, 250.00, 23750.00, 12136.25, 'A3', '2024-08-07'),
(76, 85, 119.75, 200.00, 17000.00, 6821.25, 'A4', '2024-08-08'),
(77, 75, 126.50, 150.00, 11250.00, 1762.50, 'A5', '2024-08-09'),
(78, 65, 115.00, 250.00, 16250.00, 8775.00, 'A3', '2024-08-10'),
(79, 100, 120.00, 200.00, 20000.00, 8000.00, 'A4', '2024-08-11'),
(80, 90, 117.50, 150.00, 13500.00, 2925.00, 'A5', '2024-08-12'),
(81, 80, 121.25, 250.00, 20000.00, 10300.00, 'A3', '2024-08-13'),
(82, 70, 119.00, 200.00, 14000.00, 5670.00, 'A4', '2024-08-14'),
(83, 60, 130.50, 150.00, 9000.00, 1170.00, 'A5', '2024-08-15'),
(84, 110, 115.75, 250.00, 27500.00, 14767.50, 'A3', '2024-08-16'),
(85, 95, 124.00, 200.00, 19000.00, 7220.00, 'A4', '2024-08-17'),
(86, 85, 127.25, 150.00, 12750.00, 1933.75, 'A5', '2024-08-18'),
(87, 75, 120.50, 250.00, 18750.00, 9712.50, 'A3', '2024-08-19'),
(88, 65, 118.00, 200.00, 13000.00, 5330.00, 'A4', '2024-08-20'),
(89, 100, 122.75, 150.00, 15000.00, 2725.00, 'A5', '2024-08-21'),
(90, 90, 116.00, 250.00, 22500.00, 12060.00, 'A3', '2024-08-22'),
(91, 80, 119.25, 200.00, 16000.00, 6460.00, 'A4', '2024-08-23'),
(92, 70, 127.50, 150.00, 10500.00, 1575.00, 'A5', '2024-08-24'),
(93, 60, 114.00, 250.00, 15000.00, 8160.00, 'A3', '2024-08-25'),
(94, 110, 120.50, 200.00, 22000.00, 8745.00, 'A4', '2024-08-26'),
(95, 95, 121.75, 150.00, 14250.00, 2683.75, 'A5', '2024-08-27'),
(96, 85, 116.25, 250.00, 21250.00, 11368.75, 'A3', '2024-08-28'),
(97, 75, 118.50, 200.00, 15000.00, 6112.50, 'A4', '2024-08-29'),
(98, 65, 130.00, 150.00, 9750.00, 1300.00, 'A5', '2024-08-30'),
(99, 100, 115.25, 250.00, 25000.00, 13475.00, 'A3', '2024-08-31'),
(100, 90, 119.00, 200.00, 18000.00, 7290.00, 'A4', '2024-09-01'),
(101, 80, 125.50, 150.00, 12000.00, 1960.00, 'A5', '2024-09-02'),
(102, 70, 120.00, 250.00, 17500.00, 9100.00, 'A3', '2024-09-03'),
(103, 60, 118.75, 200.00, 12000.00, 4875.00, 'A4', '2024-09-04'),
(104, 110, 123.00, 150.00, 16500.00, 2970.00, 'A5', '2024-09-05'),
(105, 95, 121.50, 250.00, 23750.00, 12207.50, 'A3', '2024-09-06'),
(106, 85, 117.25, 200.00, 17000.00, 7033.75, 'A4', '2024-09-07'),
(107, 75, 126.00, 150.00, 11250.00, 1800.00, 'A5', '2024-09-08'),
(108, 65, 119.50, 250.00, 16250.00, 8482.50, 'A3', '2024-09-09'),
(109, 100, 120.00, 200.00, 20000.00, 8000.00, 'A4', '2024-09-10'),
(110, 90, 115.75, 150.00, 13500.00, 3082.50, 'A5', '2024-09-11'),
(111, 80, 121.00, 250.00, 20000.00, 10320.00, 'A3', '2024-09-12'),
(112, 70, 118.25, 200.00, 14000.00, 5722.50, 'A4', '2024-09-13'),
(113, 60, 127.50, 150.00, 9000.00, 1350.00, 'A5', '2024-09-14'),
(114, 110, 115.00, 250.00, 27500.00, 14850.00, 'A3', '2024-09-15'),
(115, 95, 123.25, 200.00, 19000.00, 7291.25, 'A4', '2024-09-16'),
(116, 85, 130.50, 150.00, 12750.00, 1657.50, 'A5', '2024-09-17'),
(117, 75, 120.25, 250.00, 18750.00, 9731.25, 'A3', '2024-09-18'),
(118, 65, 119.00, 200.00, 13000.00, 5265.00, 'A4', '2024-09-19'),
(119, 80, 126.75, 150.00, 12000.00, 1860.00, 'A5', '2024-09-20'),
(120, 70, 115.50, 250.00, 17500.00, 9415.00, 'A3', '2024-09-21'),
(121, 60, 121.00, 200.00, 12000.00, 4740.00, 'A4', '2024-09-22'),
(122, 110, 118.75, 150.00, 16500.00, 3437.50, 'A5', '2024-09-23');

--
-- Triggers `profit`
--
DELIMITER $$
CREATE TRIGGER `calculate_profit_and_income_before_insert` BEFORE INSERT ON `profit` FOR EACH ROW BEGIN
    SET NEW.profit_per_notebook = NEW.selling_price_per_notebook - NEW.cost_per_notebook;
    SET NEW.total_profit = NEW.daily_production_rate * NEW.profit_per_notebook;
    SET NEW.total_income = NEW.daily_production_rate * NEW.selling_price_per_notebook;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `calculate_profit_and_income_before_update` BEFORE UPDATE ON `profit` FOR EACH ROW BEGIN
    SET NEW.profit_per_notebook = NEW.selling_price_per_notebook - NEW.cost_per_notebook;
    SET NEW.total_profit = NEW.daily_production_rate * NEW.profit_per_notebook;
    SET NEW.total_income = NEW.daily_production_rate * NEW.selling_price_per_notebook;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `date_of_birth` date NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `full_name`, `email`, `gender`, `contact_number`, `date_of_birth`, `role`, `password`) VALUES
(1, 'uoc', 'University of Colombo', 'UniversityofColombo@gmail.com', 'Male', '0754580401', '2001-11-12', 'admin', '$2y$10$NH27e7hPSBpq.5t7R5/ln.UfDZ6YSfsRt8r65P4pz5rayUgDQSzIq'),
(3, 'uoc2', '', '', 'Male', '', '0000-00-00', 'user', '$2y$10$9l7O.fItXjgcxVA5MP0k6egbtBgzDvv8nqJHMfcor1Uw1L/jRbIgS'),
(4, 'uoc1', '', '', 'Male', '', '0000-00-00', 'user', '$2y$10$k7aeFpi25V7i7Fvf/x7tLe0JuUgmRSPx7LPfJbABIeS74qwfah4wq'),
(7, '1234', '', '', 'Male', '', '0000-00-00', 'user', '$2y$10$jh4wRpzKhN.f9h4TfeDi3OnFxgPkWkbYJTeOph.ra00hpKq2MOJLq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `defect_analysis`
--
ALTER TABLE `defect_analysis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profit`
--
ALTER TABLE `profit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `defect_analysis`
--
ALTER TABLE `defect_analysis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `profit`
--
ALTER TABLE `profit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
