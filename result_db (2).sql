-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2023 at 10:35 PM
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
-- Database: `primary_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(11) NOT NULL,
  `course_title` varchar(255) NOT NULL,
  `fac_id` int(11) DEFAULT NULL,
  `faculty` varchar(255) NOT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `department` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_title`, `fac_id`, `faculty`, `dept_id`, `department`) VALUES
(1, 'CSC402', 'Software Configuration', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(2, 'SEN402', 'Software Engineering Economics', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(4, 'SEN302', 'Software Engineering Practices', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(5, 'SEN332', 'Software Engineering', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(6, 'SEN443', 'Software Configuration now jjj', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(7, 'SEN 450', 'Parallel, Distributed and Cloud Computing ggg', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences'),
(8, 'SEN407', 'Parallel, Distributed and Cloud Computing fsfsfdfd', 1, 'Computing and Applied Sciences', 5, 'Computer Sciences');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `hod` varchar(255) NOT NULL,
  `hod_sig` varchar(255) NOT NULL,
  `fac_id` int(11) DEFAULT NULL,
  `faculty` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `hod`, `hod_sig`, `fac_id`, `faculty`) VALUES
(5, 'Computer Sciences', 'Mr. A. O. Ejidokun', '1690876606_research 2.jpg', 1, 'Computing and Applied Sciences'),
(6, 'Chemical Sciences', 'Dr. Ofoegbu Obinna', '1690876620_research 1.jpg', 1, 'Computing and Applied Sciences'),
(7, 'Biological Sciences', 'Mr. Edet', '1690876634_research 4.jpg', 1, 'Computing and Applied Sciences');

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dean` varchar(100) NOT NULL,
  `dean_sig` varchar(255) NOT NULL,
  `about` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculties`
--

INSERT INTO `faculties` (`id`, `name`, `dean`, `dean_sig`, `about`) VALUES
(1, 'Computing and Applied Sciences', 'Prof. Adenike Osofisan', '1690871645_research 1.jpg', 'it is a nice faculty'),
(3, 'Arts, Social & Management Sciences', 'Prof. Adenike Osofisan', '1690871660_research 3(1).jpg', 'it is a good faculty');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(50) NOT NULL,
  `matric_id` varchar(50) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `semester` varchar(50) NOT NULL,
  `level` varchar(10) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `score` int(11) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `course_unit` int(11) NOT NULL,
  `total_points` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `unique_id`, `matric_id`, `student_name`, `session_id`, `semester`, `level`, `course_id`, `score`, `remark`, `course_unit`, `total_points`) VALUES
(2, 'DU0252SEN4022020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 2, 47, 'Good', 2, 4),
(3, 'DU0252CSC4022020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '2', '200', 1, 85, 'Good', 2, 10),
(4, 'DU0252CSC4022019/2020', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 1, '2', '100', 1, 65, 'Good', 2, 8),
(5, 'DU0252SEN4022019/2020', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 1, '1', '100', 2, 68, 'Good', 2, 8),
(6, 'DU0252SEN3022021/2022', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 3, '2', '300', 4, 87, 'Good', 2, 10),
(7, 'DU0252SEN3022020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 4, 67, 'Good', 3, 12),
(8, 'DU0252SEN3322020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 5, 88, 'Good', 3, 15),
(9, 'DU0252SEN4432020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 6, 88, 'Good', 3, 15),
(10, 'DU0252SEN 4502020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 7, 58, 'Good', 3, 9),
(11, 'DU0252SEN4072020/2021', 'DU0252', 'Timileyin Boluwatife Oluwaseyi', 2, '1', '200', 8, 56, 'Good', 2, 6);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `session` varchar(50) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `session`, `date_added`) VALUES
(1, '2019/2020', '2023-07-30 08:18:35'),
(2, '2020/2021', '2023-07-30 09:30:29'),
(3, '2021/2022', '2023-08-11 23:50:46');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `max_upload` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `max_upload`, `title`, `image`, `description`) VALUES
(1, 15000000, 'Result', '1690865560_duLogo.png', 'A good Stuff');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `p_no` varchar(20) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `admin` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `staff_id`, `name`, `email`, `p_no`, `avatar`, `password`, `admin`) VALUES
(2, 'DU/ST/0023', 'Mr. T. B. Oluwaseyi', 'oluwaseyitimm@gmail.com', '08069832205', '1690840716_profile-4.jpg', '$2y$10$kTI6umqClQ9e.Rmjuul4ae3p/6OBPZkrAIh7w5nALSaJz9H92zdR2', 'result_staff');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `matric_id` varchar(20) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `mname` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `gender` varchar(11) NOT NULL,
  `program` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `p_no` varchar(100) NOT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `fac_id` int(11) DEFAULT NULL,
  `faculty` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `matric_id`, `fname`, `mname`, `sname`, `gender`, `program`, `email`, `p_no`, `dept_id`, `password`, `department`, `fac_id`, `faculty`, `avatar`) VALUES
(1, 'DU0252', 'Timileyin', 'Boluwatife', 'Oluwaseyi', 'Male', 'BSc. Software Engineering', 'oluwaseyitimm@gmail.com', '08069832205', 5, '$2y$10$FmflepvP8Y7.H.hnqx9vF.obsjpv8dgBWcriNid/KsUNLSREt.kPO', 'Computer Sciences', 1, 'Computing and Applied Sciences', '1690871941_profile-1.jpg'),
(4, 'DU0299', 'Toyota', 'Gift', 'paul', 'Male', 'BSc. Software Engineering', 'paul@paul.com', '666363', 6, '$2y$10$Qu.STmiZ6qeFxxQFq1GCDuMeQKIta9r6sGy9GUoETV5MK2/OeO8xq', 'Chemical Sciences', 1, 'Computing and Applied Sciences', '1690871887_profile-4.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fac_id` (`fac_id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`fac_id`) REFERENCES `faculties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
