-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2026 at 12:53 PM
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
-- Database: `gold_loan_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `aadhaar_no` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `id_proof` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `mobile`, `aadhaar_no`, `address`, `occupation`, `photo`, `id_proof`, `created_at`) VALUES
(1, 'CUST202602190001', 'John Doe', '9876543210', '1234 5678 9012', '123 Main St, New York', 'Business', '', NULL, '2026-02-19 11:52:32'),
(2, 'CUST202602190002', 'Jane Smith', '9887766554', '2345 6789 0123', '456 Oak Ave, Los Angeles', 'Salaried', '', NULL, '2026-02-19 11:52:32'),
(3, 'CUST202602190003', 'Robert Wilson', '9776655443', '3456 7890 1234', '789 Pine Rd, Chicago', 'Self Employed', '', NULL, '2026-02-19 11:52:32'),
(4, 'CUST202602190004', 'Emily Davis', '9665544332', '4567 8901 2345', '321 Elm St, Houston', 'Doctor', '', NULL, '2026-02-19 11:52:32'),
(5, 'CUST202602190005', 'Michael Brown', '9554433221', '5678 9012 3456', '654 Maple Dr, Phoenix', 'Engineer', '', NULL, '2026-02-19 11:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `gold_rates`
--

CREATE TABLE `gold_rates` (
  `id` int(11) NOT NULL,
  `rate_per_gram` decimal(10,2) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gold_rates`
--

INSERT INTO `gold_rates` (`id`, `rate_per_gram`, `updated_at`) VALUES
(1, 6200.00, '2026-02-19 11:52:32'),
(2, 6350.50, '2026-02-19 11:52:32'),
(3, 6500.00, '2026-02-19 11:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `loan_no` varchar(20) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `gold_rate_at_loan` decimal(10,2) NOT NULL,
  `gross_weight` decimal(10,3) NOT NULL,
  `stone_weight` decimal(10,3) DEFAULT 0.000,
  `net_weight` decimal(10,3) NOT NULL,
  `eligible_amount` decimal(15,2) NOT NULL,
  `loan_amount` decimal(15,2) NOT NULL,
  `interest_percent` decimal(5,2) NOT NULL,
  `processing_fee` decimal(10,2) DEFAULT 0.00,
  `disbursement_amount` decimal(15,2) NOT NULL,
  `status` enum('Active','Closed','Overdue') DEFAULT 'Active',
  `loan_period_months` int(11) DEFAULT 12,
  `payment_mode` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `loan_no`, `customer_id`, `loan_date`, `gold_rate_at_loan`, `gross_weight`, `stone_weight`, `net_weight`, `eligible_amount`, `loan_amount`, `interest_percent`, `processing_fee`, `disbursement_amount`, `status`, `loan_period_months`, `payment_mode`, `created_at`) VALUES
(1, 'LN202602190001', 1, '2026-02-17', 6500.00, 25.500, 1.500, 24.000, 117000.00, 100000.00, 2.00, 500.00, 99500.00, 'Active', 12, 'Cash', '2026-02-19 11:52:32'),
(2, 'LN202602190002', 2, '2026-01-19', 6500.00, 50.000, 2.000, 48.000, 234000.00, 200000.00, 1.50, 1000.00, 199000.00, 'Active', 12, 'Bank Transfer', '2026-02-19 11:52:32'),
(3, 'LN202602190003', 3, '2025-12-19', 6500.00, 10.000, 0.500, 9.500, 46312.50, 40000.00, 2.50, 200.00, 39800.00, 'Closed', 6, 'UPI', '2026-02-19 11:52:32'),
(4, 'LN202602190004', 4, '2026-02-14', 6500.00, 100.000, 4.000, 96.000, 468000.00, 400000.00, 1.80, 2000.00, 398000.00, 'Active', 12, 'Bank Transfer', '2026-02-19 11:52:32'),
(5, 'LN202602190005', 5, '2026-02-04', 6500.00, 15.000, 0.000, 15.000, 73125.00, 60000.00, 2.00, 300.00, 59700.00, 'Active', 12, 'Cash', '2026-02-19 11:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `loan_items`
--

CREATE TABLE `loan_items` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `weight` decimal(10,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_items`
--

INSERT INTO `loan_items` (`id`, `loan_id`, `item_name`, `quantity`, `weight`) VALUES
(1, 1, 'Gold Chain', 1, 15.500),
(2, 1, 'Gold Ring', 1, 10.000),
(3, 2, 'Gold Bangles', 2, 50.000),
(4, 3, 'Gold Earring', 1, 10.000),
(5, 4, 'Gold Neckless', 1, 60.000),
(6, 4, 'Gold Bracelets', 2, 40.000),
(7, 5, 'Gold Ring', 2, 15.000);

-- --------------------------------------------------------

--
-- Table structure for table `repayments`
--

CREATE TABLE `repayments` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `principal_amount` decimal(15,2) DEFAULT 0.00,
  `interest_amount` decimal(15,2) DEFAULT 0.00,
  `total_paid` decimal(15,2) NOT NULL,
  `payment_type` enum('Interest Only','Part Payment','Full Settlement') NOT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `receipt_no` varchar(20) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repayments`
--

INSERT INTO `repayments` (`id`, `loan_id`, `payment_date`, `principal_amount`, `interest_amount`, `total_paid`, `payment_type`, `payment_mode`, `receipt_no`, `remarks`, `created_at`) VALUES
(1, 2, '2026-02-04', 0.00, 3000.00, 3000.00, 'Interest Only', 'UPI', 'RCP202602190001', 'First month interest paid', '2026-02-19 11:52:32'),
(2, 3, '2026-01-19', 20000.00, 1000.00, 21000.00, 'Part Payment', 'Cash', 'RCP202602190002', 'Half principal paid', '2026-02-19 11:52:32'),
(3, 3, '2026-02-14', 20000.00, 500.00, 20500.00, 'Full Settlement', 'Bank Transfer', 'RCP202602190003', 'Account closed', '2026-02-19 11:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `default_interest_percent` decimal(5,2) DEFAULT 2.00,
  `default_processing_fee` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `company_name`, `address`, `logo`, `default_interest_percent`, `default_processing_fee`) VALUES
(1, 'Smart Finance Gold Loans', '123, Finance Plaza, Gold Street, City', NULL, 2.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('Admin','Staff') NOT NULL DEFAULT 'Staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$glDqvEXwPZ4r88WtjHUSy.pgDakLoBaEfW2jC5GkID5d/p1oze1/W', 'Administrator', 'Admin', '2026-02-19 11:43:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_code` (`customer_code`);

--
-- Indexes for table `gold_rates`
--
ALTER TABLE `gold_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_no` (`loan_no`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `loan_items`
--
ALTER TABLE `loan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_id` (`loan_id`);

--
-- Indexes for table `repayments`
--
ALTER TABLE `repayments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `loan_id` (`loan_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gold_rates`
--
ALTER TABLE `gold_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `loan_items`
--
ALTER TABLE `loan_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `repayments`
--
ALTER TABLE `repayments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `loan_items`
--
ALTER TABLE `loan_items`
  ADD CONSTRAINT `loan_items_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `repayments`
--
ALTER TABLE `repayments`
  ADD CONSTRAINT `repayments_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
