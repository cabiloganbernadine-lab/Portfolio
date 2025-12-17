-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 08:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crud_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Bernadine Cabilogan', 'bernadine.cabilogan@csucc.edu.ph', 'bjdbd dhuag ucuabec uageugaeucgaucguoaegc oguoagetcuoagecuae', '2025-05-23 17:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` int(11) NOT NULL,
  `school` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `start_year` year(4) DEFAULT NULL,
  `end_year` year(4) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `school`, `program`, `start_year`, `end_year`, `description`) VALUES
(1, 'Calibunan Elementary School', 'Kindergarten & Elementary ', '2009', '2017', ''),
(2, 'Cabadbaran City National Junior High School', 'Informatons and Communications Technology', '2017', '2021', ''),
(3, 'Cabadbaran City National Senior HIgh School', 'General Academic Strand', '2021', '2023', ''),
(4, 'Caraga State University Cabadbaran Campus', 'Bachelor of Science and In Information Technology ', '2023', '2027', '');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `proficiency` varchar(50) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `skill_name`, `proficiency`, `category`) VALUES
(4, 'Interpersonal', 'Intermediate', 'Life'),
(6, 'Driving', 'Beginner', 'Hard Skill'),
(7, 'Creativity & Ideation', 'Intermediate', 'Cognitive & Intellectual Skills'),
(9, 'Emotional & Psychological Skills', 'Advanced', 'Emotional Intelligence,  Resilience & Grit,  Mindfulness , Self-Awareness'),
(10, 'Life & Survival Skills', 'Intermediate', 'Gardening/Farming'),
(11, 'Meta-Skills', 'Beginner', 'Learning How to Learn, Adaptability, Flexibility '),
(12, 'Professional & Business Skills', 'Beginner', 'Entrepreneurship'),
(13, 'Physical & Manual Skills', 'Intermediate', 'Athletics & Sports, Construction & Carpentry'),
(14, 'Creative & Artistic Skills', 'Beginner', 'Drawing, Photography, Music Composition,Writing'),
(15, 'Social & Interpersonal Skills', 'Beginner', 'Empathy, Consideration, Negotiation');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
