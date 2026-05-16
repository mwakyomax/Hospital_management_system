-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 16, 2026 at 11:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS cbe_hms_db;
USE cbe_hms_db;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Table structure for table `admintb`
--

CREATE TABLE `admintb` (
  `username` varchar(50) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admintb`
--

INSERT INTO `admintb` (`username`, `password`) VALUES
('admin', 'admin123');

--
-- Table structure for table `appointmenttb`
--

CREATE TABLE `appointmenttb` (
  `pid` int(11) NOT NULL,
  `ID` int(11) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact` varchar(10) NOT NULL,
  `doctor` varchar(30) NOT NULL,
  `docFees` int(5) NOT NULL,
  `appdate` date NOT NULL,
  `apptime` time NOT NULL,
  `userStatus` int(5) NOT NULL,
  `doctorStatus` int(5) NOT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointmenttb`
--

INSERT INTO `appointmenttb`
(`pid`, `ID`, `fname`, `lname`, `gender`, `email`, `contact`, `doctor`, `docFees`, `appdate`, `apptime`, `userStatus`, `doctorStatus`, `payment_status`)
VALUES
(4, 1, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_mbwambo', 25000, '2026-04-15', '10:00:00', 1, 0, 'Paid'),
(4, 2, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_mgaya', 30000, '2026-04-20', '10:00:00', 0, 1, 'Pending'),
(4, 3, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_fatuma', 50000, '2026-04-18', '15:00:00', 0, 1, 'Pending'),
(11, 4, 'Michael', 'Mbwambo', 'Male', 'michael@gmail.com', '2556012345', 'dr_mbwambo', 25000, '2026-04-25', '14:00:00', 1, 1, 'Pending'),
(4, 5, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_mgaya', 30000, '2026-04-22', '11:00:00', 1, 1, 'Pending'),
(4, 6, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_ali', 35000, '2026-04-19', '09:00:00', 0, 1, 'Pending'),
(2, 8, 'Amina', 'Kassim', 'Female', 'amina@gmail.com', '2557123456', 'dr_ali', 35000, '2026-04-28', '10:00:00', 1, 1, 'Pending'),
(5, 9, 'Joseph', 'Mbwambo', 'Male', 'joseph@gmail.com', '2556456789', 'dr_ali', 35000, '2026-04-26', '16:00:00', 1, 0, 'Pending'),
(4, 10, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_mbwambo', 25000, '2026-04-30', '13:00:00', 1, 0, 'Pending'),
(4, 11, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'dr_mgaya', 30000, '2026-04-27', '10:00:00', 1, 1, 'Pending'),
(9, 12, 'Peter', 'Mbwambo', 'Male', 'peter@gmail.com', '2556890123', 'dr_joseph', 40000, '2026-04-24', '12:00:00', 1, 1, 'Pending'),
(9, 13, 'Peter', 'Mbwambo', 'Male', 'peter@gmail.com', '2556890123', 'dr_grace', 32000, '2026-04-24', '14:00:00', 1, 1, 'Pending'),
(13, 14, 'ema', 'elieza', 'Female', 'elim@gmail.com', 'elim@gmail', 'dr_mgaya', 30000, '2026-05-13', '08:00:00', 1, 1, 'Pending'),
(13, 15, 'ema', 'elieza', 'Female', 'elim@gmail.com', 'elim@gmail', 'dr_simon', 60000, '2026-05-13', '16:00:00', 1, 1, 'Pending'),
(13, 16, 'ema', 'elieza', 'Female', 'elim@gmail.com', 'elim@gmail', 'dr_kassim', 45000, '2026-05-13', '14:00:00', 1, 1, 'Pending');

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'Pending',
  `note` text DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `billing`
(`id`, `patient_id`, `fname`, `lname`, `email`, `contact`, `doctor`, `amount`, `payment_status`, `note`, `created_at`)
VALUES
(1, 2, 'Amina', 'Kassim', 'amina@gmail.com', '2557123456', 'dr_fatuma', 10000.00, 'Pending', '', '2026-05-12 19:38:44'),
(2, 2, 'Amina', 'Kassim', 'amina@gmail.com', '2557123456', 'dr_fatuma', 10000.00, 'Pending', '', '2026-05-12 19:43:19');

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `name` varchar(30) NOT NULL,
  `email` text NOT NULL,
  `contact` varchar(10) NOT NULL,
  `message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `contact`
(`name`, `email`, `contact`, `message`)
VALUES
('Jafari Mgaya', 'jafari@cbe.hms.tz', '2557670394', 'Great hospital services!'),
('Amina Kassim', 'amina@cbe.hms.tz', '2557123456', 'Thank you for the excellent care'),
('Simon Mbwambo', 'simon@cbe.hms.tz', '2556234567', 'How can I make an appointment?'),
('Fatuma Ali', 'fatuma@cbe.hms.tz', '2557345678', 'Love your services'),
('Joseph Mbwambo', 'joseph@cbe.hms.tz', '2556456789', 'Want to know about emergency services?'),
('Grace Mbwambo', 'grace@cbe.hms.tz', '2557567890', 'Good service quality'),
('David Mbwambo', 'david@cbe.hms.tz', '2556678901', 'Thank you for your excellent service'),
('Mary Mbwambo', 'mary@cbe.hms.tz', '2557789012', 'Love your healthcare services. Thank you!'),
('Peter Mbwambo', 'peter@cbe.hms.tz', '2556890123', 'I love your medical services!'),
('elieza', 'elieza365@gmail.com', '0745994400', 'doctor karen mkali anafokea wagonjwa');

--
-- Table structure for table `doctb`
--

CREATE TABLE `doctb` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `spec` varchar(50) NOT NULL,
  `docFees` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `doctb`
(`username`, `password`, `email`, `spec`, `docFees`)
VALUES
('dr_mbwambo', 'mbwambo123', 'mbwambo@cbe.hms.tz', 'General', 25000),
('dr_kassim', 'kassim123', 'kassim@cbe.hms.tz', 'Cardiologist', 45000),
('dr_mgaya', 'mgaya123', 'mgaya@cbe.hms.tz', 'General', 30000),
('dr_ali', 'ali123', 'ali@cbe.hms.tz', 'Pediatrician', 35000),
('dr_joseph', 'joseph123', 'joseph@cbe.hms.tz', 'Pediatrician', 40000),
('dr_fatuma', 'fatuma123', 'fatuma@cbe.hms.tz', 'Cardiologist', 50000),
('dr_simon', 'simon123', 'simon@cbe.hms.tz', 'Neurologist', 60000),
('dr_grace', 'grace123', 'grace@cbe.hms.tz', 'Pediatrician', 32000);

--
-- Table structure for table `lab_tests`
--

CREATE TABLE `lab_tests` (
  `id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `test_name` varchar(100) NOT NULL,
  `test_result` text DEFAULT NULL,
  `test_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `lab_tests`
(`id`, `pid`, `test_name`, `test_result`, `test_date`)
VALUES
(1, 1, 'malaria', 'infected', '2026-05-11'),
(2, 1, 'malaria', 'infected', '2026-05-12');

--
-- Table structure for table `nurses`
--

CREATE TABLE `nurses` (
  `id` int(11) NOT NULL,
  `nurse_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `assigned_to` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `nurses`
(`id`, `nurse_name`, `email`, `password`, `contact`, `assigned_to`)
VALUES
(4, 'enock', 'enock@gmail.com', '123456789', '0745994400', 'Assigned to: ward3 | Day: Tuesday | Time: Morning (8am-12pm)'),
(5, 'elim', 'elim@gmail.com', '123456789', '0745994400', 'Assigned to: Patient ID1 | Day: Tuesday | Time: Morning (8am-12pm)');

--
-- Table structure for table `patient_medicines`
--

CREATE TABLE `patient_medicines` (
  `id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `medicine_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `dispense_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `patreg`
--

CREATE TABLE `patreg` (
  `pid` int(11) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact` varchar(10) NOT NULL,
  `password` varchar(30) NOT NULL,
  `cpassword` varchar(30) NOT NULL,
  `assigned_doctor` varchar(100) DEFAULT 'Not assigned'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `patreg`
(`pid`, `fname`, `lname`, `gender`, `email`, `contact`, `password`, `cpassword`, `assigned_doctor`)
VALUES
(1, 'Jafari', 'Mgaya', 'Male', 'jafari@gmail.com', '2557670394', 'jafari123', 'jafari123', 'Not assigned'),
(2, 'Amina', 'Kassim', 'Female', 'amina@gmail.com', '2557123456', 'amina123', 'amina123', 'Not assigned'),
(3, 'Simon', 'Mbwambo', 'Male', 'simon@gmail.com', '2556234567', 'simon123', 'simon123', 'Not assigned'),
(4, 'Fatuma', 'Ali', 'Female', 'fatuma@gmail.com', '2557345678', 'fatuma123', 'fatuma123', 'Not assigned'),
(5, 'Joseph', 'Mbwambo', 'Male', 'joseph@gmail.com', '2556456789', 'joseph123', 'joseph123', 'Not assigned'),
(6, 'Grace', 'Mbwambo', 'Female', 'grace@gmail.com', '2557567890', 'grace123', 'grace123', 'Not assigned'),
(7, 'David', 'Mbwambo', 'Male', 'david@gmail.com', '2556678901', 'david123', 'david123', 'Not assigned'),
(8, 'Mary', 'Mbwambo', 'Female', 'mary@gmail.com', '2557789012', 'mary123', 'mary123', 'Not assigned'),
(9, 'Peter', 'Mbwambo', 'Male', 'peter@gmail.com', '2556890123', 'peter123', 'peter123', 'Not assigned'),
(10, 'Sarah', 'Mbwambo', 'Female', 'sarah@gmail.com', '2557901234', 'sarah123', 'sarah123', 'Not assigned'),
(11, 'Michael', 'Mbwambo', 'Male', 'michael@gmail.com', '2556012345', 'michael123', 'michael123', 'Not assigned'),
(12, 'elieza', 'elieza', 'Male', 'elieza365@gmail.com', '0745994400', '123456789', '123456789', 'Not assigned'),
(13, 'ema', 'elieza', 'Female', 'elim@gmail.com', 'elim@gmail', '123456789', '123456789', 'Not assigned');

--
-- Table structure for table `pharmacy`
--

CREATE TABLE `pharmacy` (
  `id` int(11) NOT NULL,
  `med_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pharmacy`
(`id`, `med_name`, `quantity`, `price`)
VALUES
(1, 'panado', 100000, 100000.00);

--
-- Table structure for table `prestb`
--

CREATE TABLE `prestb` (
  `doctor` varchar(50) NOT NULL,
  `pid` int(11) NOT NULL,
  `ID` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `appdate` date NOT NULL,
  `apptime` time NOT NULL,
  `disease` varchar(250) NOT NULL,
  `allergy` varchar(250) NOT NULL,
  `prescription` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `prestb`
(`doctor`, `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`, `disease`, `allergy`, `prescription`)
VALUES
('dr_mgaya', 4, 11, 'Fatuma', 'Ali', '2026-04-27', '10:00:00', 'Malaria', 'None', 'Take Coartem tablets - 4 tablets twice daily for 3 days'),
('dr_ali', 2, 8, 'Amina', 'Kassim', '2026-04-28', '10:00:00', 'Severe Fever', 'None', 'Take Paracetamol 500mg every 6 hours, rest at home'),
('dr_joseph', 9, 12, 'Peter', 'Mbwambo', '2026-04-24', '12:00:00', 'High fever', 'none', 'Paracetamol -> 1 tablet every morning and night'),
('dr_grace', 9, 13, 'Peter', 'Mbwambo', '2026-04-24', '14:00:00', 'Cough', 'Dust allergy', 'Drink warm water with lemon and honey, avoid dusty areas'),
('dr_mgaya', 13, 14, 'ema', 'elieza', '2026-05-13', '08:00:00', 'malaria', 'no', 'Take Coartem tablets - 4 tablets twice daily for 3 days');

--
-- Indexes for dumped tables
--

ALTER TABLE `appointmenttb`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `doctor_slot` (`doctor`,`appdate`,`apptime`);

ALTER TABLE `billing`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `lab_tests`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `nurses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `patient_medicines`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `patreg`
  ADD PRIMARY KEY (`pid`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `contact` (`contact`);

ALTER TABLE `pharmacy`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `appointmenttb`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `lab_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `nurses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `patient_medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `patreg`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

ALTER TABLE `pharmacy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;