-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2021 at 07:03 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `transcription`
--

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `M_ID` int(11) NOT NULL,
  `M_NAME` varchar(120) NOT NULL,
  `M_SCHEDULE_DATE` date DEFAULT NULL,
  `M_SCHEDULE_START` time NOT NULL,
  `M_SCHEDULE_END` time NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `M_CREATED_AT` datetime NOT NULL,
  `M_UPDATED_AT` datetime NOT NULL,
  `M_DELETED_AT` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `P_ID` int(11) NOT NULL,
  `M_ID` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `P_CREATED_AT` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `statements`
--

CREATE TABLE `statements` (
  `S_ID` int(11) NOT NULL,
  `M_ID` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `S_TRANSCRIPTION` longtext NOT NULL,
  `S_CREATED_AT` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--

CREATE TABLE `user_accounts` (
  `user_account_id` int(11) NOT NULL,
  `UA_USRPASSWORD` varchar(250) NOT NULL,
  `UA_USREMAILADDRESS` varchar(250) NOT NULL,
  `UA_USER_TYPE_ID` int(11) NOT NULL,
  `UA_STATUS` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`user_account_id`, `UA_USRPASSWORD`, `UA_USREMAILADDRESS`, `UA_USER_TYPE_ID`, `UA_STATUS`) VALUES
(1, '676f58c1bff17d6658aa3d84e1fbe2d70a7d553d7f8321defa5cae741583d965ca7a9763ef1b8e748e64f5b7d373904be6f925b7195a60dd35c3280f1a5cfd0egs/l9evO6O59GgU/4kbOYXbFcXvzLJdX0180ZQO0B0Y=', 'admin@probation.gov.ph', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `user_detail_id` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `first_name` varchar(250) NOT NULL,
  `UAD_MNAME` varchar(250) NOT NULL,
  `last_name` varchar(250) NOT NULL,
  `UAD_SNAME` varchar(3) NOT NULL,
  `UAD_CONTACT` int(11) DEFAULT NULL,
  `UAD_DATECREATED` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`user_detail_id`, `user_account_id`, `first_name`, `UAD_MNAME`, `last_name`, `UAD_SNAME`, `UAD_CONTACT`, `UAD_DATECREATED`) VALUES
(1, 1, 'Juan', 'Dela', 'Cruz', '', NULL, '2021-06-02 05:02:37');

-- --------------------------------------------------------

--
-- Table structure for table `user_logs`
--

CREATE TABLE `user_logs` (
  `user_log_id` int(11) NOT NULL,
  `user_log_description` longtext NOT NULL,
  `UL_user_account_id` int(11) NOT NULL,
  `UL_CREATED_AT` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_logs`
--

INSERT INTO `user_logs` (`user_log_id`, `user_log_description`, `UL_user_account_id`, `UL_CREATED_AT`) VALUES
(1, 'Logged in user', 1, '2021-06-02 13:02:46');

-- --------------------------------------------------------

--
-- Table structure for table `user_types`
--

CREATE TABLE `user_types` (
  `USER_TYPE_ID` int(11) NOT NULL,
  `USER_TYPE_DESCRIPTION` varchar(250) NOT NULL,
  `USER_TYPE_STATUS` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_types`
--

INSERT INTO `user_types` (`USER_TYPE_ID`, `USER_TYPE_DESCRIPTION`, `USER_TYPE_STATUS`) VALUES
(1, 'Admin', 1),
(2, 'User', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`M_ID`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`P_ID`);

--
-- Indexes for table `statements`
--
ALTER TABLE `statements`
  ADD PRIMARY KEY (`S_ID`);

--
-- Indexes for table `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`user_account_id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`user_detail_id`);

--
-- Indexes for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD PRIMARY KEY (`user_log_id`);

--
-- Indexes for table `user_types`
--
ALTER TABLE `user_types`
  ADD PRIMARY KEY (`USER_TYPE_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `M_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `P_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `statements`
--
ALTER TABLE `statements`
  MODIFY `S_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `user_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_logs`
--
ALTER TABLE `user_logs`
  MODIFY `user_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_types`
--
ALTER TABLE `user_types`
  MODIFY `USER_TYPE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
