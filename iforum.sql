-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2024 at 07:47 PM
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
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `enroll` varchar(20) NOT NULL,
  `status` enum('Present','Absent') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(8) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_description` varchar(255) NOT NULL,
  `created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_description`, `created`) VALUES
(1, 'Events', 'Ask about upcoming events, how to participate in them, discuss everything.', '2023-06-30 07:57:20'),
(2, 'Documents', 'Ask about the documents required during scholarship, during admission process and know about all documents required.', '2023-06-30 07:58:17'),
(3, 'Campus', 'Ask anything about our campus', '2023-07-02 11:13:34'),
(4, 'Study', 'Ask about study related questions about concepts or share text notes or material to external information', '2023-07-02 11:14:03');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(8) NOT NULL,
  `comment_content` text NOT NULL,
  `thread_id` int(8) NOT NULL,
  `comment_by` text NOT NULL,
  `comment_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES
(1, 'Try searching tutorials on youtube', 1, '0', '2023-07-03 11:12:34'),
(2, 'Your System is not working properly.Try restarting your device', 1, '0', '2023-07-03 11:19:23'),
(3, 'Your System is fucked up bro, Bring your Mother we will have fun', 1, '0', '2023-07-03 11:20:18'),
(4, 'Watch Tutorials on youtube ', 2, '0', '2023-07-03 11:21:43'),
(5, 'Check youtube tutorials.', 4, '0', '2024-02-17 12:54:20'),
(6, 'Try codewith harry', 4, '0', '2024-02-17 12:54:44'),
(7, 'Yes you do need for applying for certain scholarships.', 7, '0', '2024-02-17 13:27:03'),
(12, 'Hey there\r\n', 13, 'Aditya Bhandare', '2024-03-04 21:33:29'),
(13, 'nothing', 13, 'Aditya', '2024-03-04 21:34:14'),
(16, 'Random Comment', 12, 'Aditya Bhandare', '2024-03-04 21:37:41');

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

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `member_id` int(100) NOT NULL,
  `enrolment_no` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`member_id`, `enrolment_no`, `name`, `mobile`, `email`) VALUES
(2, 20242, 'kishor', '9960824259', 'rutikghose901@gmail.com'),
(3, 20243, '', '', ''),
(4, 20244, 'dinesh', '9960824259', 'rutikghose901@gmail.com'),
(6, 20245, 'kishor', '9960824259', 'rutikghose901@gmail.com');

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
(1, 'BEC Unit 1.pdf', 'notes/BEC Unit 1.pdf', 'Basic Electronics', 'Unit 1 Notes', '2024-04-17', 'EX'),
(2, 'OS unit-1st.pdf', 'notes/OS unit-1st.pdf', 'Operating System', 'Unit 1 Notes', '2024-04-17', 'IF'),
(3, 'OSY 2nd.pdf', 'notes/OSY 2nd.pdf', 'Operating System', 'Unit 2 Notes', '2024-04-17', 'IF'),
(4, 'OSY 3rd chapter .pdf', 'notes/OSY 3rd chapter .pdf', 'Operating System', 'Unit 3', '2024-04-17', 'IF'),
(5, 'Unit 1.pdf', 'notes/Unit 1.pdf', 'Mobile Application Development', 'Unit 1 Notes ', '2024-04-17', 'CO'),
(6, 'UNIT 2.pptx', 'notes/UNIT 2.pptx', 'Mobile Application Development', 'Unit 2 Notes', '2024-04-17', 'CO'),
(7, 'MAD UNIT III. UI COMPONENTS AND LAYOUTS.pptx', 'notes/MAD UNIT III. UI COMPONENTS AND LAYOUTS.pptx', 'Mobile Application Development', 'Unit 3 Notes', '2024-04-17', 'CO'),
(8, 'MAD UNIT IV. DESIGNING USER INTERFACE WITH VIEW.pptx', 'notes/MAD UNIT IV. DESIGNING USER INTERFACE WITH VIEW.pptx', 'Mobile Application Development', 'Unit 4 Notes', '2024-04-17', 'CO'),
(9, 'MAD UNIT V. ACTIVITY AND MULTIMEDIA WITH DATABASE.pptx', 'notes/MAD UNIT V. ACTIVITY AND MULTIMEDIA WITH DATABASE.pptx', 'Mobile Application Development', 'Unit 5', '2024-04-17', 'CO');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `enroll` text NOT NULL,
  `roll` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `branch` varchar(50) NOT NULL,
  `sem` int(11) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `enroll`, `roll`, `name`, `branch`, `sem`, `password`) VALUES
(1, '2100160350', '38', 'Aditya Bhandare', 'IT', 6, '$2y$10$y0nrVWl47G1KIoebwfIx1e3o7Nd2SKJGVBBW7p5suVG2jCkjOR0Uy'),
(2, '2100160361', '44', 'Gaurishankar khanderao Gavhale ', 'IT', 6, '$2y$10$KsKP7c5HyRH1u3qhUjGTOeTcoIaIUln8ZsrStIsulPckcDn9I12Gm');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `class` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `class`, `password`) VALUES
(1, 'admin', 'IT', '$2y$10$qlyugpa2KQ.W5MCgAFvZ/OkJb7TQLz4JHmrf4rv2W6t1Ekm7ZcUj2'),
(2, 'admin1', 'ME', '$2y$10$Y3xV4X.9n8nxO7j6wzrIqOUednxXgOVcENpM7c/jKhUgZtkjuT1PS'),
(3, 'admin2', 'CO', '$2y$10$cJ7UqQVH.gbVmzHZbpuj7.R2YZSq91.rN5n3XBdJbmuAkp5.JOD1C'),
(4, 'admin3', 'EX', '$2y$10$H7cJGkUHDd8iF9osDmzOouo4qlS7o2uFVCCOxwSwV9vFs4Fz/izay');

-- --------------------------------------------------------

--
-- Table structure for table `threads`
--

CREATE TABLE `threads` (
  `thread_id` int(7) NOT NULL,
  `thread_title` varchar(255) NOT NULL,
  `thread_desc` text NOT NULL,
  `thread_cat_id` int(7) NOT NULL,
  `thread_user_id` text NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `threads`
--

INSERT INTO `threads` (`thread_id`, `thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES
(2, 'What are requirements for joining sports events', 'Please help me!\r\n', 1, 'Unknown', '2023-07-02 15:07:29'),
(5, 'Unable to install Flask', 'i Watched various tutorials still unable', 4, 'Unknown', '2023-07-03 10:55:15'),
(6, 'Does flask run on windows 10?', 'answer this quey', 4, 'Unknown', '2023-07-03 10:56:04'),
(7, 'Do I need bank Passbook to apply for scholarship', 'Hey I am thinking to apply for scholarship do i need bank passbook along with application form.', 2, 'Unknown', '2024-02-17 13:26:11'),
(8, 'Where is library ', 'i am unvhjlyy', 3, 'Unknown', '2024-02-20 16:27:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `srno` int(11) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`srno`, `user_email`, `user_pass`, `timestamp`) VALUES
(5, 'aditya@gmail.com', '$2y$10$P/.sTxOU0Fu8rTGXUX5uIu3xjEuUs3BltJ1XF2CfzPcwPwsXBer0y', '2023-07-03 13:18:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `note_module`
--
ALTER TABLE `note_module`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll` (`roll`),
  ADD UNIQUE KEY `enroll` (`enroll`) USING HASH;

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `threads`
--
ALTER TABLE `threads`
  ADD PRIMARY KEY (`thread_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`srno`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `member_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `note_module`
--
ALTER TABLE `note_module`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `threads`
--
ALTER TABLE `threads`
  MODIFY `thread_id` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `srno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
