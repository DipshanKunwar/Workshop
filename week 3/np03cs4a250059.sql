-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2026 at 04:03 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250059`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcements`
--

CREATE TABLE `Announcements` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Category` varchar(100) DEFAULT NULL,
  `PublishedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcements`
--

INSERT INTO `Announcements` (`AnnouncementID`, `Title`, `Description`, `Category`, `PublishedAt`) VALUES
(1, 'Mock Exams Start on 5 December', 'Mock exams for all subjects begin on 5 December. Revise using the video and audio lessons.', 'Upcoming Event', '2026-11-28 09:00:00'),
(2, 'New Study Videos Available', 'New video lessons for Mathematics and Science have been added to the platform.', 'Academic Resources', '2026-12-01 10:00:00'),
(3, 'Audio Lessons Section Updated', 'The audio lessons section now includes a guide to memory techniques.', 'Platform Update', '2026-12-03 11:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `Categories`
--

CREATE TABLE `Categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Categories`
--

INSERT INTO `Categories` (`CategoryID`, `CategoryName`) VALUES
(3, 'Computer Science'),
(4, 'Languages'),
(1, 'Mathematics'),
(2, 'Science');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResourceView`
-- (See below for the actual view)
--
CREATE TABLE `CourseResourceView` (
`CourseID` int(11)
,`CourseName` varchar(150)
,`ResourceID` int(11)
,`ResourceTitle` varchar(150)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `CourseName` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Level` varchar(30) NOT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `ImageURL` varchar(500) DEFAULT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `CourseURL` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CategoryID`, `CourseName`, `Description`, `Level`, `DurationWeeks`, `ImageURL`, `ImageAlt`, `CourseURL`) VALUES
(1, 1, 'Mathematics', 'Algebra, geometry and statistics with worked examples.', 'Beginner', 6, 'https://picsum.photos/seed/math/400/250', 'Mathematics notes', '#'),
(2, 2, 'Science', 'Physics, chemistry and biology explained simply.', 'Intermediate', 8, 'https://picsum.photos/seed/science/400/250', 'Science experiments', '#'),
(3, 3, 'Computer Science', 'Learn HTML, CSS and programming basics.', 'Beginner', 5, 'https://picsum.photos/seed/code/400/250', 'Computer programming', '#'),
(4, 4, 'English Writing', 'Improve grammar, essay structure and clear writing.', 'Beginner', 4, 'https://picsum.photos/seed/writing/400/250', 'Student writing an essay', '#'),
(5, 1, 'Statistics', 'Data handling, averages and probability.', 'Intermediate', 7, 'https://picsum.photos/seed/stats/400/250', 'Statistics charts', '#');

-- --------------------------------------------------------

--
-- Table structure for table `Enrollments`
--

CREATE TABLE `Enrollments` (
  `EnrollmentID` int(11) NOT NULL,
  `StudentID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `EnrollmentDate` date NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Enrollments`
--

INSERT INTO `Enrollments` (`EnrollmentID`, `StudentID`, `CourseID`, `EnrollmentDate`, `Status`) VALUES
(1, 1, 1, '2026-11-01', 'Active'),
(2, 1, 3, '2026-11-03', 'Active'),
(3, 2, 2, '2026-11-05', 'Active'),
(4, 2, 1, '2026-11-07', 'Completed'),
(5, 3, 4, '2026-11-10', 'Active'),
(6, 4, 5, '2026-11-12', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `Description` text DEFAULT NULL,
  `ResourceURL` varchar(500) DEFAULT NULL,
  `PageCount` int(11) DEFAULT NULL,
  `DurationMinutes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `Description`, `ResourceURL`, `PageCount`, `DurationMinutes`) VALUES
(1, 1, 'Solving Equations', 'Video', 'Step-by-step video on solving equations.', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4', NULL, 12),
(2, 1, 'Algebra Cheat Sheet', 'PDF', 'One-page summary of key algebra rules.', '#', 4, NULL),
(3, 2, 'Forces and Motion', 'Video', 'Introduction to forces with simple examples.', '#', NULL, 15),
(4, 2, 'Periodic Table Guide', 'PDF', 'How to read and use the periodic table.', '#', 6, NULL),
(5, 3, 'HTML Basics', 'Video', 'Build your first web page with HTML.', '#', NULL, 10),
(6, 3, 'CSS Selectors Notes', 'Notes', 'Study notes on targeting elements with CSS.', '#', 8, NULL),
(7, 5, 'Introduction to Statistics', 'PDF', 'Averages, range and probability basics.', '#', 10, NULL),
(8, NULL, 'Memory Techniques', 'Audio', 'A 6-minute guide to remembering facts for exams.', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', NULL, 6),
(9, NULL, 'How to Take Better Notes', 'Article', 'Write short headings, use your own words, review within 24 hours.', '#', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Students`
--

CREATE TABLE `Students` (
  `StudentID` int(11) NOT NULL,
  `StudentName` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Students`
--

INSERT INTO `Students` (`StudentID`, `StudentName`, `Email`) VALUES
(1, 'Ram Sharma', 'ram@example.com'),
(2, 'Sita Thapa', 'sita@example.com'),
(3, 'Hari Gurung', 'hari@example.com'),
(4, 'Anita Karki', 'anita@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcements`
--
ALTER TABLE `Announcements`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `Categories`
--
ALTER TABLE `Categories`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `Enrollments`
--
ALTER TABLE `Enrollments`
  ADD PRIMARY KEY (`EnrollmentID`),
  ADD UNIQUE KEY `StudentID` (`StudentID`,`CourseID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Students`
--
ALTER TABLE `Students`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcements`
--
ALTER TABLE `Announcements`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Categories`
--
ALTER TABLE `Categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Enrollments`
--
ALTER TABLE `Enrollments`
  MODIFY `EnrollmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Students`
--
ALTER TABLE `Students`
  MODIFY `StudentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `CourseResourceView`
--
DROP TABLE IF EXISTS `CourseResourceView`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250059`@`localhost` SQL SECURITY DEFINER VIEW `CourseResourceView`  AS SELECT `Courses`.`CourseID` AS `CourseID`, `Courses`.`CourseName` AS `CourseName`, `Resources`.`ResourceID` AS `ResourceID`, `Resources`.`Title` AS `ResourceTitle`, `Resources`.`ResourceType` AS `ResourceType` FROM (`Courses` left join `Resources` on(`Courses`.`CourseID` = `Resources`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`);

--
-- Constraints for table `Enrollments`
--
ALTER TABLE `Enrollments`
  ADD CONSTRAINT `Enrollments_ibfk_1` FOREIGN KEY (`StudentID`) REFERENCES `Students` (`StudentID`),
  ADD CONSTRAINT `Enrollments_ibfk_2` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
