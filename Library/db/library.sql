-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2024 at 07:27 PM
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
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(50) NOT NULL,
  `section` varchar(255) NOT NULL,
  `bookname` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `total_books` int(50) NOT NULL,
  `available_books` int(50) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `section`, `bookname`, `author`, `total_books`, `available_books`, `date`) VALUES
(1, 'E', 'The God of Small Things', 'Arundhati Roy', 100, 80, '2024-03-17'),
(2, 'A', 'India After Gandhi: The History of the Worlds Largest Democracy', 'Ramachandra Guha', 80, 70, '2024-03-17'),
(3, 'A', 'The Argumentative Indian: Writings on Indian History, Culture and Identity', 'Amartya Sen', 70, 60, '2024-03-17'),
(4, 'B', 'Train to Pakistan', 'Khushwant Singh', 60, 50, '2024-03-17'),
(5, 'B', 'Wings of Fire: An Autobiography of Abdul Kalam', 'A.P.J. Abdul Kalam', 120, 100, '2024-03-17'),
(6, 'B', 'The Three-Body Problem', 'Cixin Liu', 90, 75, '2024-03-17'),
(7, 'C', 'The Collected Poems of Faiz Ahmed Faiz', 'Faiz Ahmed Faiz', 50, 40, '2024-03-17'),
(8, 'C', 'The Case of the Deadly Butter Chicken', 'Tarquin Hall', 40, 35, '2024-03-17'),
(9, 'C', 'City of Djinns: A Year in Delhi', 'William Dalrymple', 65, 55, '2024-03-17'),
(10, 'D', 'Indian-ish: Recipes and Antics from a Modern American Family', 'Priya Krishna', 85, 70, '2024-03-17'),
(11, 'D', 'Tughlaq', 'Girish Karnad', 55, 45, '2024-03-17'),
(12, 'D', 'The Bhagavad Gita', 'Translated by Eknath Easwaran', 110, 95, '2024-03-17'),
(13, 'E', 'The Painted Word', 'Tom Wolfe', 75, 60, '2024-03-17'),
(14, 'E', 'Ayurveda: The Science of Self-Healing', 'Vasant Lad', 70, 55, '2024-03-17'),
(15, 'E', 'The Palace of Illusions', 'Chitra Banerjee Divakaruni', 100, 85, '2024-03-17'),
(17, 'A', 'Dinesh', 'Dinesh', 2, 1, '2024-04-04'),
(18, 'D', 'A Bend in the River', 'Gita Mehta', 12, 1, '2024-04-04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` varchar(255) NOT NULL DEFAULT 'User',
  `dt` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `usertype`, `dt`) VALUES
(2, 'user', '123', 'User', '2024-03-05'),
(3, 'Admin', 'Admin', 'Admin', '2024-03-05'),
(4, 'admin123', '123', 'User', '2024-03-12'),
(5, 'admin1', '123', 'User', '2024-03-12'),
(6, 'asd', '123', 'User', '2024-03-12'),
(7, 'unknown.lover.2805@gmail.com', '12', 'User', '2024-03-12'),
(8, 'unknown.lover.2805', '1231', 'User', '2024-03-12'),
(9, 'qwe', '123', 'User', '2024-03-12'),
(10, 'qwer', '123', 'User', '2024-03-12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
