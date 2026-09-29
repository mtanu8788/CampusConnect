-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2024 at 06:00 PM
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
-- Database: `iforum`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `eventimg` varchar(400) NOT NULL,
  `eventname` varchar(200) NOT NULL,
  `eventinfo` varchar(500) NOT NULL,
  `eventdept` varchar(50) NOT NULL,
  `eventdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `eventimg`, `eventname`, `eventinfo`, `eventdept`, `eventdate`) VALUES
(31, 'images/gathering.jpeg', 'Gathering', 'Annual Function batch 23-24', 'ALLCOLLAGE', '2024-02-05'),
(32, 'images/traditional.jpg', 'Traditional Day', 'Annual Function 2024', 'ALLCOLLAGE', '2024-02-04'),
(33, 'images/meri-maati-mera-desh-campaign.webp', 'Meri-Metti-Meera-Desh', 'An Event organized by goverment.', 'ALLCOLLAGE', '2024-01-16'),
(34, 'images/debate.jpg', 'Debate Compitation', 'Debate compitation 2023', 'ALLCOLLAGE', '2023-11-20'),
(35, 'images/042819_Chess_302_2500.webp', 'E-Chess Tournament', 'A chess tournament on mobile app.', 'IF', '2024-02-13'),
(36, 'images/faculty.jpg', 'Faculty development programme ', 'An faculty development programme held by IT department for better teaching.', 'IF', '2024-01-22'),
(37, 'images/poster.jpg', 'Poster Presentation', 'Poster Presentation Competation held by CO department', 'CO', '2024-03-12'),
(38, 'images/hackehon.jpg', 'Hackethon', 'An competation like Shark Tank India wher we can put our business idea. ', 'CE', '2024-02-19'),
(39, 'images/project exhibition.jpg', 'project exhibition', 'An project exhibition held by ME department.', 'ME', '2024-02-06'),
(40, 'images/singing competition.JPG.crdownload', 'Singing Competition', 'singing competition held by EX department.', 'EX', '2024-03-12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
