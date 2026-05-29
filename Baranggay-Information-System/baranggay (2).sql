-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2024 at 02:49 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `baranggay`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'angela', 'amomonpon');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `Resident_name` varchar(255) NOT NULL,
  `Certificate_type` varchar(255) NOT NULL,
  `Date_issued` date NOT NULL,
  `valid_until` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `Resident_name`, `Certificate_type`, `Date_issued`, `valid_until`) VALUES
(4, 'ehehe', 'VCB', '2024-09-06', '2024-09-23');

-- --------------------------------------------------------

--
-- Table structure for table `clearance`
--

CREATE TABLE `clearance` (
  `id` int(11) NOT NULL,
  `Resident_name` varchar(255) NOT NULL,
  `Clearance_type` varchar(255) NOT NULL,
  `Date_issued` date NOT NULL,
  `Status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clearance`
--

INSERT INTO `clearance` (`id`, `Resident_name`, `Clearance_type`, `Date_issued`, `Status`) VALUES
(5, 'christian', 'VVC', '2024-09-10', 'Pending'),
(6, 'dsad', 'dsadas', '2024-09-12', 'Resolved');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `Resident_name` varchar(255) NOT NULL,
  `complaint_type` varchar(255) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `Date_failed` date NOT NULL,
  `Status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` int(11) NOT NULL,
  `Firstname` varchar(255) NOT NULL,
  `Lastname` varchar(255) NOT NULL,
  `Nickname` varchar(255) NOT NULL,
  `Gender` varchar(255) NOT NULL,
  `Birthday` varchar(255) NOT NULL,
  `PlaceofBirth` varchar(255) NOT NULL,
  `Civil_status` varchar(255) NOT NULL,
  `Religion` varchar(255) NOT NULL,
  `Lotnumber` varchar(255) NOT NULL,
  `Purok` varchar(255) NOT NULL,
  `Resident_status` varchar(255) NOT NULL,
  `Voters_status` varchar(255) NOT NULL,
  `Person_with_Disability` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `photo` text NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `information`
--

INSERT INTO `information` (`id`, `Firstname`, `Lastname`, `Nickname`, `Gender`, `Birthday`, `PlaceofBirth`, `Civil_status`, `Religion`, `Lotnumber`, `Purok`, `Resident_status`, `Voters_status`, `Person_with_Disability`, `email`, `phone_number`, `photo`, `occupation`, `age`) VALUES
(30, 'angela', 'amomonpon', 'ange', 'Female', '2024-09-10', 'tablu', 'married', 'catholic', '1001', 'tablu', 'Permanent', 'Yes', 'Yes', 'aracanchristian@gmail.com', '09094505222', 'uploads/user-member-avatar-face-profile-icon-vector-22965342.jpg', ' dsadas', '65'),
(31, 'lil', 'jej', 'hehe', 'Male', '2024-09-27', 'mdsfd', 'married', 'catholic', '1001', 'tablu', 'Permanent', 'Yes', 'Yes', 'aracanchristian@gmail.com', '09094505222', 'uploads/anime.jpg', 'dsds', '65');

-- --------------------------------------------------------

--
-- Table structure for table `officials`
--

CREATE TABLE `officials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `Birthday` varchar(255) NOT NULL,
  `Team_start` date NOT NULL,
  `Team_end` date NOT NULL,
  `photo` text NOT NULL,
  `position` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `officials`
--

INSERT INTO `officials` (`id`, `name`, `age`, `Birthday`, `Team_start`, `Team_end`, `photo`, `position`) VALUES
(17, 'anime', '24', '2024-09-14', '2024-09-13', '2024-09-28', 'uploads/png-clipart-computer-icons-user-profile-avatar-profile-woman-desktop-wallpaper-thumbnail.png', 'KAGAWAD'),
(18, 'ANIME', '24', '2024-09-19', '2024-09-14', '2024-09-06', 'uploads/png-transparent-computer-icons-user-profile-male-avatar-avatar-heroes-logo-black.png', 'CAPITAN'),
(19, 'ANIME', '23', '2024-09-21', '2024-09-06', '2024-09-25', 'uploads/png-clipart-computer-icons-user-profile-avatar-profile-woman-desktop-wallpaper-thumbnail.png', 'KAGAWAD');

-- --------------------------------------------------------

--
-- Table structure for table `tax`
--

CREATE TABLE `tax` (
  `id` int(11) NOT NULL,
  `Resident_name` varchar(255) NOT NULL,
  `tax_year` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `Date_paid` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tax`
--

INSERT INTO `tax` (`id`, `Resident_name`, `tax_year`, `amount`, `Date_paid`) VALUES
(2, 'ako', '2024', '1000', '2024-09-21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clearance`
--
ALTER TABLE `clearance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `information`
--
ALTER TABLE `information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `officials`
--
ALTER TABLE `officials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tax`
--
ALTER TABLE `tax`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clearance`
--
ALTER TABLE `clearance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `information`
--
ALTER TABLE `information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `officials`
--
ALTER TABLE `officials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tax`
--
ALTER TABLE `tax`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
