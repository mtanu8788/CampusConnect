-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 17, 2024 at 02:15 PM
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
-- Database: `campusconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `note_module`
--

CREATE TABLE `note_module` (
  `id` int(50) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `folder_path` varchar(255) NOT NULL,
  `note_title` varchar(255) NOT NULL,
  `note_info` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `branch` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `note_module`
--

INSERT INTO `note_module` (`id`, `filename`, `folder_path`, `note_title`, `note_info`, `date`, `branch`) VALUES
(1, 'DEMO.pdf', 'notes/DEMO.pdf', 'Introduction to Programming', 'Basic concepts of programming in C', '2024-03-15', 'IF'),
(2, 'DEMO.pdf', 'notes/DEMO.pdf', 'Data Structures', 'Overview of arrays, linked lists, and stacks', '2024-03-16', 'IF'),
(3, 'DEMO.pdf', 'notes/DEMO.pdf', 'Algorithms', 'Introduction to sorting and searching algorithms', '2024-03-17', 'IF'),
(4, 'DEMO.pdf', 'notes/DEMO.pdf', 'Digital Logic Design', 'Introduction to Boolean algebra and logic gates', '2024-03-15', 'CO'),
(5, 'DEMO.pdf', 'notes/DEMO.pdf', 'Computer Architecture', 'Overview of CPU components and memory hierarchy', '2024-03-16', 'CO'),
(6, 'DEMO.pdf', 'notes/DEMO.pdf', 'Computer Networks', 'Basic concepts of networking and OSI model', '2024-03-17', 'CO'),
(7, 'DEMO.pdf', 'notes/DEMO.pdf', 'Thermodynamics', 'Basic principles and laws of thermodynamics', '2024-03-15', 'ME'),
(8, 'DEMO.pdf', 'notes/DEMO.pdf', 'Fluid Mechanics', 'Introduction to fluid properties and flow dynamics', '2024-03-16', 'ME'),
(9, 'DEMO.pdf', 'notes/DEMO.pdf', 'Mechanics of Materials', 'Stress, strain, and deformation analysis', '2024-03-17', 'ME'),
(10, 'DEMO.pdf', 'notes/DEMO.pdf', 'Structural Analysis', 'Introduction to structural forces and analysis methods', '2024-03-15', 'CE'),
(11, 'DEMO.pdf', 'notes/DEMO.pdf', 'Geotechnical Engineering', 'Overview of soil mechanics and foundation design', '2024-03-16', 'CE'),
(12, 'DEMO.pdf', 'notes/DEMO.pdf', 'Transportation Engineering', 'Basic principles of transportation systems and planning', '2024-03-17', 'CE'),
(13, 'DEMO.pdf', 'notes/DEMO.pdf', 'Circuit Theory', 'Fundamental concepts of electric circuits and analysis techniques', '2024-03-15', 'EE'),
(14, 'DEMO.pdf', 'notes/DEMO.pdf', 'Electromagnetic Fields', 'Introduction to Maxwells equations and electromagnetic waves', '2024-03-16', 'EE'),
(15, 'DEMO.pdf', 'notes/DEMO.pdf', 'Power Systems', 'Overview of power generation, transmission, and distribution', '2024-03-17', 'EE'),
(16, 'DEMO.pdf', 'notes/DEMO.pdf', 'Sensors and Measurements', 'Introduction to sensor technologies and measurement techniques', '2024-03-15', 'EX'),
(17, 'DEMO.pdf', 'notes/DEMO.pdf', 'Instrumentation', 'Overview of electronic instrumentation and measurement systems', '2024-03-16', 'EX'),
(18, 'DEMO.pdf', 'notes/DEMO.pdf', 'Control Systems', 'Basic principles of feedback control systems', '2024-03-17', 'EX');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `note_module`
--
ALTER TABLE `note_module`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `note_module`
--
ALTER TABLE `note_module`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
