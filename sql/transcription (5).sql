-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2021 at 03:28 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.4.20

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
-- Table structure for table `field_office`
--

CREATE TABLE `field_office` (
  `ID` bigint(20) NOT NULL,
  `CREATEDATE` datetime DEFAULT NULL,
  `CREATEDBY` varchar(255) DEFAULT NULL,
  `SCHEMANAME_` varchar(255) DEFAULT NULL,
  `UPDATEDATE` datetime DEFAULT NULL,
  `VERSION` bigint(20) DEFAULT NULL,
  `ADDRESS` text DEFAULT NULL,
  `CONTACT` text DEFAULT NULL,
  `ENABLED` bit(1) NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `IS_VIRTUAL` bit(1) NOT NULL,
  `CHIEF_FIELD_OFFICER_ID` bigint(20) DEFAULT NULL,
  `REGION` bigint(20) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `field_office`
--

INSERT INTO `field_office` (`ID`, `CREATEDATE`, `CREATEDBY`, `SCHEMANAME_`, `UPDATEDATE`, `VERSION`, `ADDRESS`, `CONTACT`, `ENABLED`, `NAME`, `IS_VIRTUAL`, `CHIEF_FIELD_OFFICER_ID`, `REGION`, `deleted_at`) VALUES
(2, '2019-06-21 07:40:02', NULL, NULL, '2019-09-10 16:13:41', NULL, NULL, NULL, b'1', 'Baybay City Parole And Probation Office', b'0', 676, 1817, NULL),
(3, '2019-06-21 07:40:02', NULL, NULL, '2019-07-25 11:07:42', NULL, NULL, NULL, b'1', 'Calbayog City Parole And Probation Office', b'0', 862, 1817, NULL),
(4, '2019-06-21 07:40:02', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Maasin City Parole And Probation Office', b'0', NULL, 1817, NULL),
(5, '2019-06-21 07:40:02', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Ormoc City Parole And Probation Office', b'0', NULL, 1817, NULL),
(6, '2019-06-21 07:40:02', NULL, NULL, '2019-09-10 16:13:41', NULL, NULL, NULL, b'1', 'Tacloban City Parole And Probation Office', b'0', NULL, 1817, NULL),
(7, '2019-06-21 07:40:02', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Biliran Parole And Probation Office', b'0', NULL, 1817, NULL),
(8, '2019-06-21 07:40:02', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Eastern Samar Parole And Probation Office', b'0', NULL, 1817, NULL),
(9, '2019-06-21 07:40:02', NULL, NULL, '2019-07-29 11:07:56', NULL, NULL, NULL, b'1', 'Leyte Parole And Probation Office', b'0', 246, 1817, NULL),
(10, '2019-06-21 07:40:02', NULL, NULL, '2019-07-26 12:42:20', NULL, NULL, NULL, b'1', 'Northern Samar Parole And Probation Office No. 1', b'0', 305, 1817, NULL),
(11, '2019-06-21 07:40:02', NULL, NULL, '2019-07-26 12:49:33', NULL, NULL, NULL, b'1', 'Northern Samar Parole And Probation Office No. 2', b'0', 687, 1817, NULL),
(12, '2019-06-21 07:40:02', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Samar Parole And Probation Office', b'0', NULL, 1817, NULL),
(13, '2019-06-21 07:40:02', NULL, NULL, '2019-09-10 16:26:08', NULL, NULL, NULL, b'1', 'Southern Leyte Parole And Probation Office', b'0', NULL, 1817, NULL),
(15, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Cotabato City Parole And Probation Office', b'0', NULL, 1822, NULL),
(16, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'General Santos City Parole And Probation Office', b'0', NULL, 1822, NULL),
(17, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Kidapawan City Parole And Probation Office', b'0', NULL, 1822, NULL),
(18, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:47', NULL, NULL, NULL, b'1', 'Koronadal City Parole And Probation Office', b'0', NULL, 1822, NULL),
(19, '2019-06-21 07:40:03', NULL, NULL, '2019-09-24 08:27:33', NULL, NULL, NULL, b'1', 'Marawi City Parole And Probation Office', b'0', 971, 1822, NULL),
(20, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Tacurong City Parole And Probation Office', b'0', NULL, 1822, NULL),
(21, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Lanao Del Sur Parole And Probation Office', b'0', NULL, 1822, NULL),
(22, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Maguindanao Parole And Probation Office', b'0', NULL, 1822, NULL),
(23, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'North Cotabato Parole And Probation Office', b'0', NULL, 1822, NULL),
(24, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sarangani Parole And Probation Office', b'0', NULL, 1822, NULL),
(25, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'South Cotabato Parole And Probation Office', b'0', NULL, 1822, NULL),
(26, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sultan Kudarat Parole And Probation Office', b'0', NULL, 1822, NULL),
(28, NULL, NULL, NULL, '2019-09-10 10:40:29', NULL, NULL, NULL, b'1', 'Iriga City Parole And Probation Office', b'0', 931, 1813, NULL),
(29, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Legaspi City Parole And Probation Office', b'0', NULL, 1813, NULL),
(30, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Ligao City Parole And Probation Office', b'0', NULL, 1813, NULL),
(31, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Masbate City Parole And Probation Office', b'0', NULL, 1813, NULL),
(32, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Naga City Parole And Probation Office', b'0', NULL, 1813, NULL),
(33, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sorsogon City Parole And Probation Office', b'0', NULL, 1813, NULL),
(34, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Tabaco City Parole And Probation Office', b'0', NULL, 1813, NULL),
(35, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Albay Parole And Probation Office', b'0', NULL, 1813, NULL),
(36, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Camarines Norte Parole And Probation Office', b'0', NULL, 1813, NULL),
(37, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Camarines Sur Parole And Probation Office No. 1', b'0', NULL, 1813, NULL),
(38, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Camarines Sur Parole And Probation Office No. 2', b'0', NULL, 1813, NULL),
(39, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Catanduanes Parole And Probation Office', b'0', NULL, 1813, NULL),
(40, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Masbate Province Parole And Probation Office', b'0', NULL, 1813, NULL),
(41, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sorsogon Province Parole And Probation Office', b'0', NULL, 1813, NULL),
(43, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Cauayan City Parole And Probation Office', b'0', NULL, 1809, NULL),
(44, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Ilagan City Parole And Probation Office', b'0', NULL, 1809, NULL),
(45, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Santiago City Parole And Probation Office', b'0', NULL, 1809, NULL),
(46, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Tuguegarao City Parole And Probation Office', b'0', NULL, 1809, NULL),
(47, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Cagayan Parole And Probation Office No. 1', b'0', NULL, 1809, NULL),
(48, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Cagayan Parole And Probation Office No. 2', b'0', NULL, 1809, NULL),
(49, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Isabela Parole And Probation Office', b'0', NULL, 1809, NULL),
(50, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Nueva Vizcaya Parole And Probation Office', b'0', NULL, 1809, NULL),
(51, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Quirino Parole And Probation Office', b'0', NULL, 1809, NULL),
(53, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Calapan City Parole And Probation Office', b'0', NULL, 1812, NULL),
(54, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Puerto Princesa City Parole And Probation Office', b'0', NULL, 1812, NULL),
(55, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Marinduque Parole And Probation Office', b'0', NULL, 1812, NULL),
(56, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Occidental Mindoro Parole And Probation Office', b'0', NULL, 1812, NULL),
(57, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Oriental Mindoro Parole And Probation Office', b'0', NULL, 1812, NULL),
(58, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Palawan Parole And Probation Office No. 1', b'0', NULL, 1812, NULL),
(59, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Palawan Parole And Probation Office No. 2', b'0', NULL, 1812, NULL),
(60, '2019-06-21 07:40:03', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Romblon Parole And Probation Office', b'0', NULL, 1812, NULL),
(62, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Bacolod City Parole And Probation Office No. 1', b'0', NULL, 1814, NULL),
(63, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Bacolod City Parole And Probation Office No. 2', b'0', NULL, 1814, NULL),
(64, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Bago City Parole And Probation Office', b'0', NULL, 1814, NULL),
(65, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Cadiz City Parole And Probation Office', b'0', NULL, 1814, NULL),
(66, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Escalante City Parole And Probation Office', b'0', NULL, 1814, NULL),
(67, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Himamaylan City Parole And Probation Office', b'0', NULL, 1814, NULL),
(68, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Iloilo City Parole And Probation Office', b'0', NULL, 1814, NULL),
(69, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Kabankalan City Parole And Probation Office', b'0', NULL, 1814, NULL),
(70, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'La Carlota City Parole And Probation Office', b'0', NULL, 1814, NULL),
(71, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Passi City Parole And Probation Office', b'0', NULL, 1814, NULL),
(72, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Roxas City Parole And Probation Office', b'0', NULL, 1814, NULL),
(73, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sagay City Parole And Probation Office', b'0', NULL, 1814, NULL),
(74, NULL, NULL, NULL, '2019-08-22 08:41:57', NULL, NULL, NULL, b'1', 'San Carlos City Parole And Probation Office', b'0', NULL, 1807, NULL),
(75, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Silay City Parole And Probation Office', b'0', NULL, 1814, NULL),
(76, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Sipalay City Parole And Probation Office', b'0', NULL, 1814, NULL),
(77, NULL, NULL, NULL, '2019-08-05 14:54:25', NULL, NULL, NULL, b'1', 'Talisay City Parole And Probation Office', b'0', 493, 1816, NULL),
(78, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Victorias City Parole And Probation Office', b'0', NULL, 1814, NULL),
(79, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Aklan Parole And Probation Office', b'0', NULL, 1814, NULL),
(80, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Antique Parole And Probation Office', b'0', NULL, 1814, NULL),
(81, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Capiz Parole And Probation Office', b'0', NULL, 1814, NULL),
(82, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Guimaras Parole And Probation Office', b'0', NULL, 1814, NULL),
(83, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Iloilo Province Parole And Probation Office No. 1', b'0', NULL, 1814, NULL),
(84, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Iloilo Province Parole And Probation Office No. 2', b'0', NULL, 1814, NULL),
(85, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Iloilo Province Parole And Probation Office No. 3', b'0', NULL, 1814, NULL),
(87, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Baguio City Parole And Probation Office', b'0', NULL, 1808, NULL),
(88, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Abra Parole And Probation Office', b'0', NULL, 1808, NULL),
(89, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Apayao Parole And Probation Office', b'0', NULL, 1808, NULL),
(90, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Benguet Parole And Probation Office', b'0', NULL, 1808, NULL),
(91, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Ifugao Parole And Probation Office', b'0', NULL, 1808, NULL),
(92, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Kalinga Parole And Probation Office', b'0', NULL, 1808, NULL),
(93, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Mt. Province Parole And Probation Office', b'0', NULL, 1808, NULL),
(95, NULL, NULL, NULL, '2019-08-08 13:14:11', NULL, '', NULL, b'1', 'Dapitan City Parole And Probation Office', b'0', 513, 1818, NULL),
(96, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 13:26:27', NULL, NULL, NULL, b'1', 'Dipolog City Parole And Probation Office', b'0', 206, 1818, NULL),
(97, '2019-06-21 07:40:04', NULL, NULL, '2019-09-09 13:51:39', NULL, NULL, NULL, b'1', 'Pagadian City Parole And Probation Office', b'0', 742, 1818, NULL),
(98, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 15:14:16', NULL, NULL, NULL, b'1', 'Zamboanga City Parole And Probation Office No. 1', b'0', 97, 1818, NULL),
(99, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 15:14:41', NULL, NULL, NULL, b'1', 'Zamboanga City Parole And Probation Office No. 2', b'0', 826, 1818, NULL),
(100, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 13:36:18', NULL, NULL, NULL, b'1', 'Sulu Parole And Probation Office', b'0', 909, 1818, NULL),
(101, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 15:51:13', NULL, NULL, NULL, b'1', 'Zamboanga Del Sur Parole And Probation Office No. 1', b'0', 98, 1818, NULL),
(102, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Zamboanga Del Sur Parole And Probation Office No. 2', b'0', NULL, 1818, NULL),
(103, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 15:53:28', NULL, NULL, NULL, b'1', 'Zamboanga Sibugay Parole And Probation Office', b'0', 398, 1818, NULL),
(104, '2019-06-21 07:40:04', NULL, NULL, '2019-08-08 15:48:53', NULL, NULL, NULL, b'1', 'Zamboanga Del Norte Parole And Probation Office', b'0', 387, 1818, NULL),
(106, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Cagayan De Oro City Parole And Probation Office', b'0', NULL, 1819, NULL),
(107, '2019-06-21 07:40:04', NULL, NULL, '2019-07-25 10:23:00', NULL, NULL, NULL, b'1', 'Gingoog City Parole And Probation Office', b'0', 671, 1819, NULL),
(108, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Iligan City Parole And Probation Office', b'0', NULL, 1819, NULL),
(109, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Malaybalay City Parole And Probation Office', b'0', NULL, 1819, NULL),
(110, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Oroquieta City Parole And Probation Office', b'0', NULL, 1819, NULL),
(111, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Tangub City Parole And Probation Office', b'0', NULL, 1819, NULL),
(112, '2019-06-21 07:40:04', NULL, NULL, '2019-07-25 13:19:55', NULL, NULL, NULL, b'1', 'Valencia City Parole And Probation Office', b'0', 843, 1819, NULL),
(113, '2019-06-21 07:40:04', NULL, NULL, '2019-07-25 13:39:16', NULL, NULL, NULL, b'1', 'Bukidnon Parole And Probation Office No. 1', b'0', 134, 1819, NULL),
(114, '2019-06-21 07:40:04', NULL, NULL, '2019-07-25 10:53:15', NULL, NULL, NULL, b'1', 'Bukidnon Parole And Probation Office No. 2', b'0', 693, 1819, NULL),
(115, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Camiguin Parole And Probation Office', b'0', NULL, 1819, NULL),
(116, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Lanao Del Norte Parole And Probation Office', b'0', NULL, 1819, NULL),
(117, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Misamis Occidental Parole And Probation Office', b'0', NULL, 1819, NULL),
(118, '2019-06-21 07:40:04', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Misamis Oriental Parole And Probation Office', b'0', 766, 1819, NULL),
(119, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Ozamiz City Parole And Probation Office', b'0', NULL, 1819, NULL),
(121, '2019-06-21 07:40:04', NULL, NULL, '2019-08-22 08:37:02', NULL, NULL, NULL, b'1', 'Alaminos City Parole And Probation Office', b'0', NULL, 1807, NULL),
(122, '2019-06-21 07:40:04', NULL, NULL, '2019-08-20 15:42:28', NULL, NULL, NULL, b'1', 'Candon City Parole And Probation Office', b'0', 744, 1807, NULL),
(123, '2019-06-21 07:40:04', NULL, NULL, '2019-08-20 16:02:06', NULL, NULL, NULL, b'1', 'Dagupan City Parole And Probation Office', b'0', NULL, 1807, NULL),
(124, '2019-06-21 07:40:04', NULL, NULL, '2019-08-22 08:45:29', NULL, NULL, NULL, b'1', 'Laoag City Parole And Probation Office', b'0', NULL, 1807, NULL),
(125, '2019-06-21 07:40:07', NULL, NULL, '2019-08-22 08:40:00', NULL, NULL, NULL, b'1', 'San Fernando City Parole And Probation Office', b'0', 815, 1807, NULL),
(126, '2019-06-21 07:40:07', NULL, NULL, '2019-08-22 08:41:57', NULL, NULL, NULL, b'1', 'Urdaneta City Parole And Probation Office', b'0', 333, 1807, NULL),
(127, '2019-06-21 07:40:07', NULL, NULL, '2019-08-22 08:45:29', NULL, NULL, NULL, b'1', 'Vigan City/Ilocos Sur Parole And Probation Office', b'0', 529, 1807, NULL),
(128, '2019-06-21 07:40:07', NULL, NULL, '2019-08-20 15:58:16', NULL, NULL, NULL, b'1', 'Ilocos Norte Parole And Probation Office', b'0', 251, 1807, NULL),
(129, '2019-06-21 07:40:07', NULL, NULL, '2019-08-20 16:02:06', NULL, NULL, NULL, b'1', 'La Union Province Parole And Probation Office', b'0', 194, 1807, NULL),
(130, '2019-06-21 07:40:07', NULL, NULL, '2019-08-22 08:40:00', NULL, NULL, NULL, b'1', 'Pangasinan Parole And Probation Office No. 1', b'0', NULL, 1807, NULL),
(131, '2019-06-21 07:40:07', NULL, NULL, '2019-08-22 08:34:11', NULL, NULL, NULL, b'1', 'Pangasinan Parole And Probation Office No. 2', b'0', 508, 1807, NULL),
(133, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Bislig City Parole And Probation Office', b'0', 107, 1820, NULL),
(134, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Butuan City Parole And Probation Office', b'0', NULL, 1820, NULL),
(135, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Surigao City Parole And Probation Office', b'0', NULL, 1820, NULL),
(136, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Tandag City Parole And Probation Office', b'0', NULL, 1820, NULL),
(137, NULL, NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Agusan Del Norte Parole And Probation Office', b'0', NULL, 1820, NULL),
(138, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Agusan Del Sur Parole And Probation Office', b'0', NULL, 1820, NULL),
(139, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Surigao Del Norte Parole And Probation Office No. 1', b'0', NULL, 1820, NULL),
(140, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Surigao Del Norte Parole And Probation Office No. 2', b'0', NULL, 1820, NULL),
(141, '2019-06-21 07:40:07', NULL, NULL, '2019-07-22 07:29:48', NULL, NULL, NULL, b'1', 'Surigao Del Sur Parole And Probation Office', b'0', 120, 1820, NULL),
(143, '2019-06-21 07:40:07', NULL, NULL, '2019-08-06 09:54:17', NULL, NULL, NULL, b'1', 'Bais City Parole And Probation Office', b'0', 89, 1816, NULL),
(144, '2019-06-21 07:40:07', NULL, NULL, '2019-08-06 09:55:47', NULL, NULL, NULL, b'1', 'Bayawan City Parole And Probation Office', b'0', 511, 1816, NULL),
(145, '2019-06-21 07:40:07', NULL, NULL, '2019-08-06 10:04:33', NULL, NULL, NULL, b'1', 'Bogo City Parole And Probation Office', b'0', 604, 1816, NULL),
(146, '2019-06-21 07:40:07', NULL, NULL, '2019-08-06 10:39:08', NULL, NULL, NULL, b'1', 'Canlaon City Parole And Probation Office', b'0', 625, 1816, NULL),
(147, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 10:47:50', NULL, NULL, NULL, b'1', 'Carcar City Parole And Probation Office', b'0', 805, 1816, NULL),
(148, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 11:00:30', NULL, NULL, NULL, b'1', 'Cebu City Parole And Probation Office No. 1', b'0', 501, 1816, NULL),
(149, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 11:09:27', NULL, NULL, NULL, b'1', 'Cebu City Parole And Probation Office No. 2', b'0', 25, 1816, NULL),
(150, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 11:25:25', NULL, NULL, NULL, b'1', 'City Of Naga Parole And Probation Office', b'0', 256, 1816, NULL),
(151, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:16:10', NULL, NULL, NULL, b'1', 'Danao City Parole And Probation Office', b'0', 496, 1816, NULL),
(152, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:25:43', NULL, NULL, NULL, b'1', 'Dumaguete City Parole And Probation Office', b'0', 897, 1816, NULL),
(153, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:35:57', NULL, NULL, NULL, b'1', 'Guihulngan City Parole And Probation Office', b'0', 224, 1816, NULL),
(154, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:40:30', NULL, NULL, NULL, b'1', 'Lapu-lapu City Parole And Probation Office', b'0', 681, 1816, NULL),
(155, '2019-06-21 07:40:08', NULL, NULL, '2019-08-05 14:51:40', NULL, NULL, NULL, b'1', 'Mandaue City Parole And Probation Office', b'0', 725, 1816, NULL),
(156, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 14:03:17', NULL, NULL, NULL, b'1', 'Tagbilaran City Parole And Probation Office', b'0', 86, 1816, NULL),
(157, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 14:15:33', NULL, NULL, NULL, b'1', 'Tanjay City Parole And Probation Office', b'0', 121, 1816, NULL),
(158, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 14:18:44', NULL, NULL, NULL, b'1', 'Toledo City Parole And Probation Office', b'0', 903, 1816, NULL),
(159, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 10:15:47', NULL, NULL, NULL, b'1', 'Bohol Province Parole And Probation Office No. 1', b'0', 110, 1816, NULL),
(160, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 10:32:55', NULL, NULL, NULL, b'1', 'Bohol Province Parole And Probation Office No. 2', b'0', 690, 1816, NULL),
(161, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 10:50:06', NULL, NULL, NULL, b'1', 'Cebu Province Parole And Probation Office', b'0', 770, 1816, NULL),
(162, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:54:12', NULL, NULL, NULL, b'1', 'Negros Oriental Province Parole And Probation Office', b'0', 476, 1816, NULL),
(163, '2019-06-21 07:40:08', NULL, NULL, '2019-08-06 13:58:50', NULL, NULL, NULL, b'1', 'Siquijor Province Parole And Probation Office', b'0', 549, 1816, NULL),
(165, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Antipolo City Parole And Probation Office', b'0', NULL, 1811, NULL),
(166, '2019-06-21 07:40:08', NULL, NULL, '2019-08-28 14:55:32', NULL, NULL, NULL, b'1', 'Batangas City Parole And Probation Office', b'0', 347, 1811, NULL),
(167, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Calamba City Parole And Probation Office', b'0', NULL, 1811, NULL),
(168, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Cavite City Parole And Probation Office', b'0', NULL, 1811, NULL),
(169, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:53:18', NULL, NULL, NULL, b'1', 'Lipa City Parole And Probation Office', b'0', 231, 1811, NULL),
(170, '2019-06-21 07:40:08', NULL, NULL, '2019-08-28 16:25:26', NULL, NULL, NULL, b'1', 'Lucena City Parole And Probation Office', b'0', 962, 1811, NULL),
(171, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'San Pablo City Parole And Probation Office', b'0', NULL, 1811, NULL),
(172, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:48:05', NULL, NULL, NULL, b'1', 'Sta. Rosa City Parole And Probation Office', b'0', 371, 1811, NULL),
(173, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:51:39', NULL, NULL, NULL, b'1', 'Tagaytay City Parole And Probation Office', b'0', 761, 1811, NULL),
(174, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:54:30', NULL, NULL, NULL, b'1', 'Tanauan City Parole And Probation Office', b'0', 968, 1811, NULL),
(175, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:56:57', NULL, NULL, NULL, b'1', 'Trece Martires City Parole And Probation Office', b'0', 199, 1811, NULL),
(176, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Batangas Province Parole And Probation Office', b'0', NULL, 1811, NULL),
(177, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Cavite Province Parole And Probation Office', b'0', NULL, 1811, NULL),
(178, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Laguna Province Parole And Probation Office', b'0', NULL, 1811, NULL),
(179, '2019-06-21 07:40:08', NULL, NULL, '2019-08-28 16:39:38', NULL, NULL, NULL, b'1', 'Quezon Province Parole And Probation Office No. 1', b'0', 130, 1811, NULL),
(180, '2019-06-21 07:40:08', NULL, NULL, '2019-08-28 16:40:53', NULL, NULL, NULL, b'1', 'Quezon Province Parole And Probation Office No. 2', b'0', 167, 1811, NULL),
(181, '2019-06-21 07:40:08', NULL, NULL, '2019-08-28 16:45:21', NULL, NULL, NULL, b'1', 'Quezon Province Parole And Probation Office No. 3', b'0', 306, 1811, NULL),
(182, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:40:39', NULL, NULL, NULL, b'1', 'Rizal Parole And Probation Office No. 1', b'0', 406, 1811, NULL),
(183, '2019-06-21 07:40:08', NULL, NULL, '2019-08-29 09:40:39', NULL, NULL, NULL, b'1', 'Rizal Parole And Probation Office No. 2', b'0', NULL, 1811, NULL),
(185, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 09:28:32', NULL, NULL, NULL, b'1', 'Caloocan City Parole And Probation Office', b'0', 853, 1806, NULL),
(186, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Las Pinas City Parole And Probation Office', b'0', NULL, 1806, NULL),
(187, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Makati City Parole And Probation Office', b'0', NULL, 1806, NULL),
(188, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Malabon City/Navotas City Parole And Probation Office', b'0', NULL, 1806, NULL),
(189, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Mandaluyong City/San Juan Parole And Probation Office', b'0', NULL, 1806, NULL),
(190, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 1', b'0', NULL, 1806, NULL),
(191, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 2', b'0', NULL, 1806, NULL),
(192, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 3', b'0', NULL, 1806, NULL),
(193, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 4', b'0', NULL, 1806, NULL),
(194, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 5', b'0', NULL, 1806, NULL),
(195, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 11:23:30', NULL, NULL, NULL, b'1', 'Manila City Parole And Probation Office No. 6', b'0', NULL, 1806, NULL),
(196, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Marikina City Parole And Probation Office', b'0', NULL, 1806, NULL),
(197, '2019-06-21 07:40:08', NULL, NULL, '2019-07-23 08:09:57', NULL, NULL, NULL, b'1', 'Muntinlupa City Parole And Probation Office', b'0', 732, 1806, NULL),
(198, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 20:54:40', NULL, NULL, NULL, b'1', 'Paranaque City Parole And Probation Office', b'0', 381, 1806, NULL),
(199, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Pasay City Parole And Probation Office', b'0', NULL, 1806, NULL),
(200, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Pasig City Parole And Probation Office', b'0', NULL, 1806, NULL),
(201, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Quezon City Parole And Probation Office No. 1', b'0', NULL, 1806, NULL),
(202, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Quezon City Parole And Probation Office No. 2', b'0', NULL, 1806, NULL),
(203, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Quezon City Parole And Probation Office No. 3', b'0', NULL, 1806, NULL),
(204, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Taguig City Parole And Probation Office', b'0', NULL, 1806, NULL),
(205, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Valenzuela City Parole And Probation Office', b'0', NULL, 1806, NULL),
(206, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Central Office HQ', b'0', 595, 1806, NULL),
(208, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao City Parole And Probation Office No. 1', b'0', NULL, 1821, NULL),
(209, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao City Parole And Probation Office No. 2', b'0', NULL, 1821, NULL),
(210, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao City Parole And Probation Office No. 3', b'0', NULL, 1821, NULL),
(211, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Samal Island Parole And Probation Office', b'0', NULL, 1821, NULL),
(212, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Tagum City Parole And Probation Office', b'0', NULL, 1821, NULL),
(213, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Digos City Parole And Probation Office', b'0', NULL, 1821, NULL),
(214, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Province Parole And Probation Office No. 1', b'0', NULL, 1821, NULL),
(215, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Province Parole And Probation Office No. 2', b'0', NULL, 1821, NULL),
(216, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Compostela Valley Province Parole And Probation Office', b'0', NULL, 1821, NULL),
(217, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Del Sur Parole And Probation Office No. 1', b'0', NULL, 1821, NULL),
(218, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Del Sur Parole And Probation Office No. 2', b'0', NULL, 1821, NULL),
(219, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Oriental Parole And Probation Office', b'0', NULL, 1821, NULL),
(221, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:07:18', NULL, NULL, NULL, b'1', 'Angeles City Parole And Probation Office', b'0', NULL, 1810, NULL),
(222, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:07:18', NULL, NULL, NULL, b'1', 'Cabanatuan City Parole And Probation Office', b'0', 563, 1810, NULL),
(223, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Malolos City Parole And Probation Office', b'0', NULL, 1810, NULL),
(224, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:11:16', NULL, NULL, NULL, b'1', 'Olongapo City Parole And Probation Office', b'0', 764, 1810, NULL),
(225, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'San Jose City Parole And Probation Office', b'0', NULL, 1810, NULL),
(226, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:25:51', NULL, NULL, NULL, b'1', 'Tarlac City Parole And Probation Office', b'0', 270, 1810, NULL),
(227, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 19:52:12', NULL, NULL, NULL, b'1', 'Aurora Parole And Probation Office', b'0', 165, 1810, NULL),
(228, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 19:55:38', NULL, NULL, NULL, b'1', 'Bataan Parole And Probation Office', b'0', 847, 1810, NULL),
(229, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:04:16', NULL, NULL, NULL, b'1', 'Bulacan Parole And Probation Office No. 1', b'0', 443, 1810, NULL),
(230, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:06:31', NULL, NULL, NULL, b'1', 'Bulacan Parole And Probation Office No. 2', b'0', 499, 1810, NULL),
(231, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:10:47', NULL, NULL, NULL, b'1', 'Nueva Ecija Parole And Probation Office', b'0', 245, 1810, NULL),
(232, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:27:35', NULL, NULL, NULL, b'1', 'Pampanga Parole And Probation Office', b'0', NULL, 1810, NULL),
(233, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:27:35', NULL, NULL, NULL, b'1', 'Tarlac Province Parole And Probation Office', b'0', 772, 1810, NULL),
(234, '2019-06-21 07:40:09', NULL, NULL, '2019-08-13 20:30:06', NULL, NULL, NULL, b'1', 'Zambales Province Parole And Probation Office', b'0', 91, 1810, NULL),
(235, '2019-06-21 07:40:11', NULL, NULL, '2019-06-21 07:40:11', NULL, NULL, NULL, b'1', 'Northern Samar Parole And Probation Office', b'0', NULL, NULL, NULL),
(236, '2019-06-21 07:40:12', NULL, NULL, '2019-06-21 07:40:12', NULL, NULL, NULL, b'1', 'Island Garden City Of Samal Parole And Probation Office', b'0', NULL, NULL, NULL),
(237, '2019-06-21 07:40:13', NULL, NULL, '2019-06-21 07:40:13', NULL, NULL, NULL, b'1', 'Taguig/Pateros City Parole And Probation Office', b'0', NULL, NULL, NULL),
(238, '2019-08-08 13:19:36', 'techpis', NULL, '2019-08-08 13:24:29', NULL, '', NULL, b'1', 'Basilan Parole and Probation Office', b'0', 697, 1818, NULL),
(239, '2019-08-08 13:19:36', 'techpis', NULL, '2019-08-08 13:24:29', NULL, '', NULL, b'1', 'Panabo City Parole and Probation Office', b'0', NULL, 1818, NULL),
(240, '2019-06-21 07:40:08', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Technical Services Division', b'0', NULL, 1806, NULL),
(241, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Occidental Parole And Probation Office', b'0', NULL, 1821, NULL),
(242, '2019-06-21 07:40:09', NULL, NULL, '2019-07-22 07:29:49', NULL, NULL, NULL, b'1', 'Davao Penal Colony', b'0', NULL, 1821, NULL),
(245, '2021-06-27 07:03:38', '1', NULL, '2021-06-27 07:03:53', NULL, NULL, NULL, b'1', 'Office 10', b'0', NULL, 1830, '2021-06-27 07:12:17'),
(248, '2021-06-30 21:03:35', '1', NULL, '2021-06-30 21:03:51', NULL, NULL, NULL, b'1', 'Test', b'0', NULL, 1829, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `meeting_id` int(11) NOT NULL,
  `meeting_name` varchar(120) NOT NULL,
  `schedule_date` date DEFAULT NULL,
  `schedule_start` time NOT NULL,
  `schedule_end` time NOT NULL,
  `meeting_password` varchar(255) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `closed_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `meetings`
--

INSERT INTO `meetings` (`meeting_id`, `meeting_name`, `schedule_date`, `schedule_start`, `schedule_end`, `meeting_password`, `user_account_id`, `created_at`, `updated_at`, `closed_at`, `deleted_at`) VALUES
(1, 'Sprint Planning', '2021-06-23', '00:00:00', '00:00:00', 'test', 1, '2021-06-24 05:22:45', '2021-07-05 21:08:36', '2021-07-04 09:43:10', NULL),
(2, 'Daily Huddle', '2021-06-24', '05:34:00', '11:34:00', '', 1, '2021-06-24 06:58:33', '2021-07-05 08:01:13', '2021-07-05 08:01:13', NULL),
(3, 'Room', '2021-06-28', '07:03:00', '08:03:00', '', 1, '2021-06-24 07:07:12', '2021-07-04 10:20:52', NULL, NULL),
(4, 'Private Meeting', '2021-06-25', '09:04:00', '13:04:00', 'test', 2, '2021-06-24 07:04:31', '2021-07-01 09:34:58', NULL, NULL),
(5, 'My Meeting', '2021-06-27', '07:18:00', '07:21:00', '', 1, '2021-06-24 07:18:33', '2021-07-04 09:30:48', NULL, NULL),
(6, 'check', '2021-07-19', '21:50:00', '21:55:00', '', 1, '2021-07-19 21:50:21', '2021-07-19 21:52:17', '2021-07-19 21:52:17', NULL),
(7, 'august', '2021-08-17', '07:28:00', '07:30:00', '', 1, '2021-08-17 07:28:19', '2021-08-17 07:30:26', '2021-08-17 07:30:26', NULL),
(8, 'testtt', '2021-09-03', '10:58:00', '11:00:00', '', 7, '2021-09-03 10:58:05', '2021-09-03 10:59:52', '2021-09-03 10:59:52', NULL),
(9, 'dsa', '2021-09-12', '10:00:00', '10:05:00', '123', 1, '2021-09-12 10:00:18', NULL, NULL, NULL),
(10, 'test', '2021-09-22', '17:45:00', '17:49:00', '123', 8, '2021-09-22 17:43:20', NULL, NULL, NULL),
(11, 'Sprint Planning', '2021-09-29', '20:30:00', '21:00:00', '', 1, '2021-09-22 18:55:47', NULL, NULL, NULL),
(12, 'Sprint Planning', '0000-00-00', '20:30:00', '21:00:00', '123', 1, '2021-09-22 18:58:10', NULL, NULL, NULL),
(13, 'Sprint Planning', '0000-00-00', '21:30:00', '21:32:00', '123', 1, '2021-09-22 19:09:01', NULL, NULL, NULL),
(14, 'Sprint Planning', '0000-00-00', '21:33:00', '21:34:00', '123', 1, '2021-09-22 19:09:52', NULL, NULL, NULL),
(15, 'Sprint Planning', '0000-00-00', '21:35:00', '21:36:00', '123', 1, '2021-09-22 19:13:21', NULL, NULL, NULL),
(16, 'Sprint Planning', '0000-00-00', '21:38:00', '21:39:00', '123', 1, '2021-09-22 19:23:54', NULL, NULL, NULL),
(17, 'Sprint Planning', '0000-00-00', '21:40:00', '21:41:00', '123', 1, '2021-09-22 19:24:15', NULL, NULL, NULL),
(18, 'Sprint Planning', '0000-00-00', '21:42:00', '21:43:00', '123', 1, '2021-09-22 19:38:45', NULL, NULL, NULL),
(19, 'Sprint Planning', '0000-00-00', '21:44:00', '21:45:00', '123', 1, '2021-09-22 19:39:44', NULL, NULL, NULL),
(20, 'Sprint Planning', '0000-00-00', '21:46:00', '21:47:00', '123', 1, '2021-09-22 19:40:40', NULL, NULL, NULL),
(21, 'Sprint Planning', '0000-00-00', '21:48:00', '21:49:00', '123', 1, '2021-09-22 19:47:33', NULL, NULL, NULL),
(22, 'Sprint Planning', '0000-00-00', '21:50:00', '21:51:00', '123', 1, '2021-09-22 19:52:24', NULL, NULL, NULL),
(23, 'Sprint Planning', '0000-00-00', '21:52:00', '21:53:00', '123', 1, '2021-09-22 19:53:16', NULL, NULL, NULL),
(24, 'Sprint Planning', '0000-00-00', '21:54:00', '21:55:00', '123', 1, '2021-09-22 20:11:44', NULL, NULL, NULL),
(25, 'Sprint Planning', '0000-00-00', '21:56:00', '21:57:00', '123', 1, '2021-09-22 20:13:05', NULL, NULL, NULL),
(26, 'Sprint Planning', '0000-00-00', '21:58:00', '21:59:00', '123', 1, '2021-09-22 20:14:13', NULL, NULL, NULL),
(27, 'Sprint Planning', '0000-00-00', '22:00:00', '22:01:00', '123', 1, '2021-09-22 20:19:33', NULL, NULL, NULL),
(28, 'Sprint Planning', '0000-00-00', '22:02:00', '22:03:00', '123', 1, '2021-09-22 20:23:11', NULL, NULL, NULL),
(29, 'Sprint Planning', '0000-00-00', '22:04:00', '22:05:00', '123', 1, '2021-09-22 20:24:08', NULL, NULL, NULL),
(30, 'Sprint Planning', '0000-00-00', '22:06:00', '22:07:00', '123', 1, '2021-09-22 20:27:29', NULL, NULL, NULL),
(31, 'Sprint Planning', '0000-00-00', '22:08:00', '22:09:00', '123', 1, '2021-09-22 20:28:14', NULL, NULL, NULL),
(32, 'Sprint Planning', '2021-09-29', '22:11:00', '22:12:00', '123', 1, '2021-09-22 20:38:02', NULL, NULL, NULL),
(33, 'Sprint Planning', '2021-09-29', '22:13:00', '22:14:00', '123', 1, '2021-09-22 20:40:30', NULL, NULL, NULL),
(34, 'Sprint Planning', '2021-09-29', '22:15:00', '22:16:00', '123', 1, '2021-09-22 20:46:16', NULL, NULL, NULL),
(35, 'Sprint Planning', '2021-09-29', '22:17:00', '22:18:00', '123', 1, '2021-09-22 20:47:53', NULL, NULL, NULL),
(36, 'Sprint Planning', '2021-09-29', '22:20:00', '22:21:00', '123', 1, '2021-09-22 21:00:04', NULL, NULL, NULL),
(37, 'Sprint Planning', '2021-09-29', '22:22:00', '22:23:00', '123', 1, '2021-09-22 21:01:07', NULL, NULL, NULL),
(38, 'Sprint Planning', '2021-09-29', '22:24:00', '22:25:00', '123', 1, '2021-09-22 21:01:33', NULL, NULL, NULL),
(39, 'Sprint Planning', '2021-09-29', '22:26:00', '22:27:00', '123', 1, '2021-09-22 21:02:47', NULL, NULL, NULL),
(40, 'Sprint Planning', '2021-09-29', '22:28:00', '22:29:00', '123', 1, '2021-09-22 21:03:32', NULL, NULL, NULL),
(41, 'Sprint Planning', '2021-09-29', '22:31:00', '22:32:00', '123', 1, '2021-09-22 21:04:09', NULL, NULL, NULL),
(42, 'Sprint Planning', '2021-09-29', '22:33:00', '22:34:00', '123', 1, '2021-09-22 21:04:58', NULL, NULL, NULL),
(43, 'Sprint Planning', '2021-09-29', '22:35:00', '22:36:00', '123', 1, '2021-09-22 21:12:09', NULL, NULL, NULL),
(44, 'Sprint Planning', '2021-09-29', '22:37:00', '22:38:00', '123', 1, '2021-09-22 21:17:35', NULL, NULL, NULL),
(45, 'Sprint Planning', '2021-09-29', '22:41:00', '22:42:00', '123', 1, '2021-09-22 21:18:34', NULL, NULL, NULL),
(46, 'Sprint Planning', '2021-09-29', '22:43:00', '22:44:00', '123', 1, '2021-09-22 21:19:41', NULL, NULL, NULL),
(47, 'Sprint Planning', '2021-09-29', '22:45:00', '22:46:00', '123', 1, '2021-09-22 21:21:29', NULL, NULL, NULL),
(48, 'Sprint Planning', '2021-09-29', '22:47:00', '22:48:00', '123', 1, '2021-09-22 21:22:05', NULL, NULL, NULL),
(49, 'Sprint Planning', '2021-09-29', '22:51:00', '22:52:00', '123', 1, '2021-09-22 21:23:27', NULL, NULL, NULL),
(50, 'Sprint Planning', '2021-09-29', '22:53:00', '22:54:00', '123', 1, '2021-09-22 21:24:04', NULL, NULL, NULL),
(51, 'Sprint Planning', '2021-09-29', '22:55:00', '22:56:00', '123', 1, '2021-09-22 21:25:16', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `minutes`
--

CREATE TABLE `minutes` (
  `minutes_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `meeting_venue` text NOT NULL,
  `preliminaries` longtext NOT NULL,
  `reading` longtext NOT NULL,
  `remarks` longtext NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `minutes`
--

INSERT INTO `minutes` (`minutes_id`, `meeting_id`, `meeting_venue`, `preliminaries`, `reading`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Orchid Garden Suites Manila', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. ', 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. \n\nNemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.', 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.', '2021-07-08 17:25:12', '2021-07-12 18:13:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `moderators`
--

CREATE TABLE `moderators` (
  `moderator_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `moderator_type` enum('AUTHOR','REVIEWER','APPROVER') DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `moderators`
--

INSERT INTO `moderators` (`moderator_id`, `meeting_id`, `user_account_id`, `moderator_type`, `created_at`, `deleted_at`) VALUES
(1, 1, 0, 'AUTHOR', '2021-07-08 17:20:03', '2021-07-08 17:21:31'),
(2, 1, 0, 'AUTHOR', '2021-07-08 17:20:03', '2021-07-08 17:21:31'),
(3, 1, 0, 'REVIEWER', '2021-07-08 17:20:03', '2021-07-08 17:21:31'),
(4, 1, 0, 'REVIEWER', '2021-07-08 17:21:31', '2021-07-08 17:23:13'),
(5, 1, 0, 'AUTHOR', '2021-07-08 17:21:31', '2021-07-08 17:23:13'),
(6, 1, 0, '', '2021-07-08 17:21:31', '2021-07-08 17:23:13'),
(7, 1, 0, 'REVIEWER', '2021-07-08 17:23:13', '2021-07-08 17:24:28'),
(8, 1, 0, 'AUTHOR', '2021-07-08 17:23:13', '2021-07-08 17:24:28'),
(9, 1, 0, '', '2021-07-08 17:23:13', '2021-07-08 17:24:28'),
(10, 1, 2, 'AUTHOR', '2021-07-08 17:24:28', '2021-07-08 17:24:42'),
(11, 1, 1, 'REVIEWER', '2021-07-08 17:24:28', '2021-07-08 17:24:42'),
(12, 1, 5, 'APPROVER', '2021-07-08 17:24:28', '2021-07-08 17:24:42'),
(13, 1, 2, 'AUTHOR', '2021-07-08 17:24:42', '2021-07-08 17:25:12'),
(14, 1, 1, 'REVIEWER', '2021-07-08 17:24:42', '2021-07-08 17:25:12'),
(15, 1, 2, 'REVIEWER', '2021-07-08 17:24:42', '2021-07-08 17:25:12'),
(16, 1, 5, 'APPROVER', '2021-07-08 17:24:42', '2021-07-08 17:25:12'),
(17, 1, 2, 'AUTHOR', '2021-07-08 17:25:12', '2021-07-08 17:25:29'),
(18, 1, 1, 'REVIEWER', '2021-07-08 17:25:12', '2021-07-08 17:25:29'),
(19, 1, 2, 'REVIEWER', '2021-07-08 17:25:12', '2021-07-08 17:25:29'),
(20, 1, 5, 'APPROVER', '2021-07-08 17:25:12', '2021-07-08 17:25:29'),
(21, 1, 2, 'AUTHOR', '2021-07-08 17:25:29', '2021-07-08 17:25:44'),
(22, 1, 1, 'REVIEWER', '2021-07-08 17:25:29', '2021-07-08 17:25:44'),
(23, 1, 2, 'REVIEWER', '2021-07-08 17:25:29', '2021-07-08 17:25:44'),
(24, 1, 5, 'APPROVER', '2021-07-08 17:25:29', '2021-07-08 17:25:44'),
(25, 1, 2, 'AUTHOR', '2021-07-08 17:25:44', '2021-07-08 17:26:30'),
(26, 1, 1, 'REVIEWER', '2021-07-08 17:25:44', '2021-07-08 17:26:30'),
(27, 1, 2, 'REVIEWER', '2021-07-08 17:25:44', '2021-07-08 17:26:30'),
(28, 1, 5, 'APPROVER', '2021-07-08 17:25:44', '2021-07-08 17:26:30'),
(29, 1, 2, 'AUTHOR', '2021-07-08 17:26:30', '2021-07-08 17:26:42'),
(30, 1, 1, 'REVIEWER', '2021-07-08 17:26:30', '2021-07-08 17:26:42'),
(31, 1, 2, 'REVIEWER', '2021-07-08 17:26:30', '2021-07-08 17:26:42'),
(32, 1, 5, 'APPROVER', '2021-07-08 17:26:30', '2021-07-08 17:26:42'),
(33, 1, 2, 'AUTHOR', '2021-07-08 17:26:42', '2021-07-08 18:02:22'),
(34, 1, 1, 'REVIEWER', '2021-07-08 17:26:42', '2021-07-08 18:02:22'),
(35, 1, 2, 'REVIEWER', '2021-07-08 17:26:42', '2021-07-08 18:02:22'),
(36, 1, 5, 'APPROVER', '2021-07-08 17:26:42', '2021-07-08 18:02:22'),
(37, 1, 1, 'AUTHOR', '2021-07-08 18:02:22', '2021-07-08 18:26:43'),
(38, 1, 4, 'AUTHOR', '2021-07-08 18:02:22', '2021-07-08 18:26:43'),
(39, 1, 1, 'REVIEWER', '2021-07-08 18:02:22', '2021-07-08 18:26:43'),
(40, 1, 2, 'REVIEWER', '2021-07-08 18:02:22', '2021-07-08 18:26:43'),
(41, 1, 5, 'APPROVER', '2021-07-08 18:02:22', '2021-07-08 18:26:43'),
(42, 1, 1, 'AUTHOR', '2021-07-08 18:26:43', '2021-07-08 18:31:39'),
(43, 1, 4, 'AUTHOR', '2021-07-08 18:26:43', '2021-07-08 18:31:39'),
(44, 1, 1, 'REVIEWER', '2021-07-08 18:26:43', '2021-07-08 18:31:39'),
(45, 1, 2, 'REVIEWER', '2021-07-08 18:26:43', '2021-07-08 18:31:39'),
(46, 1, 5, 'APPROVER', '2021-07-08 18:26:43', '2021-07-08 18:31:39'),
(47, 1, 1, 'AUTHOR', '2021-07-08 18:31:39', '2021-07-08 20:12:30'),
(48, 1, 4, 'AUTHOR', '2021-07-08 18:31:39', '2021-07-08 20:12:30'),
(49, 1, 1, 'REVIEWER', '2021-07-08 18:31:39', '2021-07-08 20:12:30'),
(50, 1, 2, 'REVIEWER', '2021-07-08 18:31:39', '2021-07-08 20:12:30'),
(51, 1, 5, 'APPROVER', '2021-07-08 18:31:39', '2021-07-08 20:12:30'),
(52, 1, 1, 'AUTHOR', '2021-07-08 20:12:30', '2021-07-08 20:14:17'),
(53, 1, 4, 'AUTHOR', '2021-07-08 20:12:30', '2021-07-08 20:14:17'),
(54, 1, 1, 'REVIEWER', '2021-07-08 20:12:30', '2021-07-08 20:14:17'),
(55, 1, 2, 'REVIEWER', '2021-07-08 20:12:30', '2021-07-08 20:14:17'),
(56, 1, 5, 'APPROVER', '2021-07-08 20:12:30', '2021-07-08 20:14:17'),
(57, 1, 1, 'AUTHOR', '2021-07-08 20:14:17', '2021-07-08 20:18:14'),
(58, 1, 4, 'AUTHOR', '2021-07-08 20:14:17', '2021-07-08 20:18:14'),
(59, 1, 1, 'REVIEWER', '2021-07-08 20:14:17', '2021-07-08 20:18:14'),
(60, 1, 2, 'REVIEWER', '2021-07-08 20:14:17', '2021-07-08 20:18:14'),
(61, 1, 5, 'APPROVER', '2021-07-08 20:14:17', '2021-07-08 20:18:14'),
(62, 1, 1, 'AUTHOR', '2021-07-08 20:18:14', '2021-07-12 09:52:48'),
(63, 1, 4, 'AUTHOR', '2021-07-08 20:18:14', '2021-07-12 09:52:48'),
(64, 1, 1, 'REVIEWER', '2021-07-08 20:18:14', '2021-07-12 09:52:48'),
(65, 1, 2, 'REVIEWER', '2021-07-08 20:18:14', '2021-07-12 09:52:48'),
(66, 1, 5, 'APPROVER', '2021-07-08 20:18:14', '2021-07-12 09:52:48'),
(67, 1, 1, 'AUTHOR', '2021-07-12 09:52:48', '2021-07-12 09:57:42'),
(68, 1, 4, 'AUTHOR', '2021-07-12 09:52:48', '2021-07-12 09:57:42'),
(69, 1, 1, 'REVIEWER', '2021-07-12 09:52:48', '2021-07-12 09:57:42'),
(70, 1, 2, 'REVIEWER', '2021-07-12 09:52:48', '2021-07-12 09:57:42'),
(71, 1, 5, 'APPROVER', '2021-07-12 09:52:48', '2021-07-12 09:57:42'),
(72, 1, 1, 'AUTHOR', '2021-07-12 09:57:42', '2021-07-12 17:58:56'),
(73, 1, 4, 'AUTHOR', '2021-07-12 09:57:42', '2021-07-12 17:58:56'),
(74, 1, 1, 'REVIEWER', '2021-07-12 09:57:42', '2021-07-12 17:58:56'),
(75, 1, 2, 'REVIEWER', '2021-07-12 09:57:42', '2021-07-12 17:58:56'),
(76, 1, 5, 'APPROVER', '2021-07-12 09:57:42', '2021-07-12 17:58:56'),
(77, 1, 1, 'AUTHOR', '2021-07-12 17:58:56', '2021-07-12 18:13:14'),
(78, 1, 4, 'AUTHOR', '2021-07-12 17:58:56', '2021-07-12 18:13:14'),
(79, 1, 1, 'REVIEWER', '2021-07-12 17:58:56', '2021-07-12 18:13:14'),
(80, 1, 2, 'REVIEWER', '2021-07-12 17:58:56', '2021-07-12 18:13:14'),
(81, 1, 5, 'APPROVER', '2021-07-12 17:58:56', '2021-07-12 18:13:14'),
(82, 1, 1, 'AUTHOR', '2021-07-12 18:13:14', NULL),
(83, 1, 4, 'AUTHOR', '2021-07-12 18:13:14', NULL),
(84, 1, 1, 'REVIEWER', '2021-07-12 18:13:14', NULL),
(85, 1, 2, 'REVIEWER', '2021-07-12 18:13:14', NULL),
(86, 1, 5, 'APPROVER', '2021-07-12 18:13:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `notification_title` varchar(255) NOT NULL,
  `notification_description` longtext NOT NULL,
  `opened_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `meeting_id`, `sender_id`, `recipient_id`, `notification_title`, `notification_description`, `opened_at`, `created_at`) VALUES
(1, 1, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', '2021-06-24 07:15:22', '2021-06-24 05:22:45'),
(2, 1, 1, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', '2021-06-30 08:19:49', '2021-06-24 05:22:45'),
(3, 2, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', '2021-06-29 09:44:34', '2021-06-24 06:56:18'),
(4, 2, 1, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', NULL, '2021-06-24 06:56:18'),
(5, 4, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', '2021-07-19 13:36:42', '2021-06-24 07:04:31'),
(6, 4, 1, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', NULL, '2021-06-24 07:04:31'),
(7, 3, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test123</strong>', '2021-06-24 07:14:08', '2021-06-24 07:05:20'),
(8, 3, 1, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test123</strong>', NULL, '2021-06-24 07:05:20'),
(9, 3, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', '2021-06-24 07:15:25', '2021-06-24 07:07:12'),
(10, 3, 1, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>test</strong>', NULL, '2021-06-24 07:07:12'),
(11, 5, 2, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>tesst</strong>', '2021-07-19 13:36:38', '2021-06-24 07:18:33'),
(12, 5, 2, 2, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>tesst</strong>', NULL, '2021-06-24 07:18:33'),
(13, 9, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', '2021-09-14 13:40:01', '2021-09-12 10:00:18'),
(14, 9, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-12 10:00:18'),
(15, 10, 8, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 17:43:20'),
(16, 10, 8, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 17:43:20'),
(17, 10, 8, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 17:43:20'),
(18, 11, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 18:55:47'),
(19, 11, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 18:55:47'),
(20, 12, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 18:58:10'),
(21, 12, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 18:58:10'),
(22, 13, 1, 1, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', '2021-09-22 20:29:54', '2021-09-22 19:09:01'),
(23, 13, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 19:09:01'),
(24, 31, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:28:14'),
(25, 31, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:28:14'),
(26, 32, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:38:03'),
(27, 32, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:38:03'),
(28, 33, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:40:30'),
(29, 33, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:40:30'),
(30, 34, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:46:16'),
(31, 34, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 20:46:16'),
(32, 36, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:00:05'),
(33, 36, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:00:05'),
(34, 37, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:01:07'),
(35, 37, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:01:07'),
(36, 38, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:01:34'),
(37, 38, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:01:34'),
(38, 39, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:02:47'),
(39, 39, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:02:47'),
(40, 40, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:03:32'),
(41, 40, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:03:32'),
(42, 41, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:04:09'),
(43, 41, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:04:09'),
(44, 42, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:04:58'),
(45, 42, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:04:58'),
(46, 43, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:12:09'),
(47, 43, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:12:09'),
(48, 44, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:17:36'),
(49, 44, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:17:36'),
(50, 45, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:18:34'),
(51, 45, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:18:34'),
(52, 46, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:19:42'),
(53, 46, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:19:42'),
(54, 47, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:21:29'),
(55, 47, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:21:29'),
(56, 48, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:22:05'),
(57, 48, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:22:05'),
(58, 49, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:23:28'),
(59, 49, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:23:28'),
(60, 50, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:24:04'),
(61, 50, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong></strong>', NULL, '2021-09-22 21:24:04'),
(62, 51, 1, 5, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:25:16'),
(63, 51, 1, 4, 'invited you to join', 'You have been invited to join this meeting. The password is <strong>123</strong>', NULL, '2021-09-22 21:25:16');

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `participant_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`participant_id`, `meeting_id`, `user_account_id`, `created_at`) VALUES
(1, 2, 1, '2021-07-01 09:32:15'),
(2, 2, 2, '2021-07-01 09:35:11'),
(3, 4, 2, '2021-07-01 09:35:18'),
(4, 1, 1, '2021-07-02 20:10:15'),
(5, 4, 1, '2021-07-04 10:07:20'),
(6, 5, 1, '2021-07-04 10:20:41'),
(7, 3, 1, '2021-07-04 10:20:55'),
(8, 1, 2, '2021-07-02 20:10:15'),
(9, 1, 4, '2021-07-02 20:10:15'),
(10, 1, 5, '2021-07-02 20:10:15'),
(11, 1, 5, '2021-07-04 10:20:55'),
(15, 6, 1, '2021-07-19 21:50:24'),
(16, 7, 1, '2021-08-17 07:28:28'),
(17, 8, 7, '2021-09-03 10:58:12'),
(18, 8, 1, '2021-09-03 10:59:05');

-- --------------------------------------------------------

--
-- Table structure for table `position`
--

CREATE TABLE `position` (
  `position_id` int(11) NOT NULL,
  `position_name` varchar(250) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `position`
--

INSERT INTO `position` (`position_id`, `position_name`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Officer', '2021-06-29 10:06:43', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `statements`
--

CREATE TABLE `statements` (
  `statement_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `transcription` longtext NOT NULL,
  `version` enum('ORIGINAL','EDITED') NOT NULL DEFAULT 'ORIGINAL',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `statements`
--

INSERT INTO `statements` (`statement_id`, `meeting_id`, `user_account_id`, `transcription`, `version`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 2, 'hello hello', 'ORIGINAL', '2021-06-24 07:17:43', NULL, NULL),
(2, 5, 2, 'hello hello test search statementss', 'ORIGINAL', '2021-06-24 10:11:35', '2021-07-02 20:08:39', NULL),
(3, 1, 2, 'testetsetdfsdfdf', 'ORIGINAL', '2021-06-24 10:12:40', NULL, '2021-06-24 11:22:20'),
(4, 1, 2, 'testetset', 'ORIGINAL', '2021-06-24 10:12:40', NULL, NULL),
(5, 1, 1, 'Lorem Ipsum', 'ORIGINAL', '2021-06-25 17:54:33', '2021-07-04 22:30:32', NULL),
(8, 1, 2, 'testetset', 'EDITED', '2021-06-24 10:12:40', NULL, NULL),
(9, 1, 1, 'Test edit', 'EDITED', '2021-06-25 17:54:33', '2021-07-04 09:50:06', NULL),
(10, 2, 2, 'hello hellos', 'EDITED', '2021-06-24 07:17:43', '2021-07-05 08:01:44', NULL),
(11, 4, 1, 'hello hello', 'ORIGINAL', '2021-07-08 18:17:22', NULL, NULL),
(12, 4, 1, 'search statements', 'ORIGINAL', '2021-07-08 18:18:35', NULL, NULL),
(13, 4, 1, 'hello', 'ORIGINAL', '2021-07-08 18:19:41', NULL, NULL),
(14, 4, 1, 'regions', 'ORIGINAL', '2021-07-08 18:19:59', NULL, NULL),
(15, 6, 1, 'check check', 'ORIGINAL', '2021-07-19 21:50:28', NULL, NULL),
(16, 6, 1, 'check mic check', 'ORIGINAL', '2021-07-19 21:51:04', NULL, NULL),
(17, 6, 1, 'check check', 'EDITED', '2021-07-19 21:50:28', NULL, NULL),
(18, 6, 1, 'check mic check asds', 'EDITED', '2021-07-19 21:51:04', '2021-07-19 21:53:31', NULL),
(19, 3, 1, 'check my check check', 'ORIGINAL', '2021-07-19 21:56:26', NULL, NULL),
(20, 3, 1, 'check', 'ORIGINAL', '2021-07-19 21:56:36', NULL, NULL),
(21, 3, 1, 'check check', 'ORIGINAL', '2021-07-19 21:58:28', NULL, NULL),
(22, 3, 1, 'check check check check check', 'ORIGINAL', '2021-07-19 22:52:50', NULL, NULL),
(23, 7, 1, 'test test test', 'ORIGINAL', '2021-08-17 07:28:36', NULL, NULL),
(24, 7, 1, 'check check check', 'ORIGINAL', '2021-08-17 07:28:47', NULL, NULL),
(25, 7, 1, 'test test test', 'EDITED', '2021-08-17 07:28:36', NULL, NULL),
(26, 7, 1, 'check check check', 'EDITED', '2021-08-17 07:28:47', NULL, NULL),
(27, 3, 1, 'check check', 'ORIGINAL', '2021-08-17 07:30:38', NULL, NULL),
(28, 3, 1, 'hello check hello check mic check', 'ORIGINAL', '2021-08-26 18:36:00', NULL, NULL),
(29, 8, 1, 'test check mic check', 'ORIGINAL', '2021-09-03 10:59:33', NULL, NULL),
(30, 8, 1, 'edited', 'EDITED', '2021-09-03 10:59:33', '2021-09-09 14:54:39', '2021-09-09 14:54:39'),
(31, 3, 1, 'test', 'ORIGINAL', '2021-09-09 14:54:58', NULL, NULL),
(32, 3, 1, 'test testing', 'ORIGINAL', '2021-09-09 14:55:11', NULL, NULL),
(33, 3, 1, 'hello hi', 'ORIGINAL', '2021-09-09 14:55:32', NULL, NULL),
(34, 3, 1, 'hello hi', 'ORIGINAL', '2021-09-09 14:55:39', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `system_codes`
--

CREATE TABLE `system_codes` (
  `ID` bigint(20) NOT NULL,
  `CREATEDATE` datetime DEFAULT NULL,
  `CREATEDBY` varchar(255) DEFAULT NULL,
  `SCHEMANAME_` varchar(255) DEFAULT NULL,
  `UPDATEDATE` datetime DEFAULT NULL,
  `VERSION` bigint(20) DEFAULT NULL,
  `CATEGORY_` varchar(255) NOT NULL,
  `KEY_` varchar(255) NOT NULL,
  `NUMBER_VALUE` bigint(20) DEFAULT NULL,
  `PARENT_` varchar(255) DEFAULT NULL,
  `SORT_ORDER` int(11) DEFAULT NULL,
  `VALUE_` varchar(255) NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `system_codes`
--

INSERT INTO `system_codes` (`ID`, `CREATEDATE`, `CREATEDBY`, `SCHEMANAME_`, `UPDATEDATE`, `VERSION`, `CATEGORY_`, `KEY_`, `NUMBER_VALUE`, `PARENT_`, `SORT_ORDER`, `VALUE_`, `deleted_at`) VALUES
(1806, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_NCR', NULL, NULL, NULL, 'NCR', NULL),
(1807, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_I', NULL, NULL, NULL, 'Region I', NULL),
(1808, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_CAR', NULL, NULL, NULL, 'CAR', NULL),
(1809, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_II', NULL, NULL, NULL, 'Region II', NULL),
(1810, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_III', NULL, NULL, NULL, 'Region III', NULL),
(1811, '2019-06-21 07:39:51', NULL, NULL, '2019-10-10 09:37:56', NULL, 'REGION', 'REGION_REGION_IV_A', NULL, NULL, NULL, 'Region IV-A', NULL),
(1812, '2019-06-21 07:39:51', NULL, NULL, '2019-10-10 09:38:02', NULL, 'REGION', 'REGION_REGION_IV_B', NULL, NULL, NULL, 'Region IV-B', NULL),
(1813, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_V', NULL, NULL, NULL, 'Region V', NULL),
(1814, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_VI', NULL, NULL, NULL, 'Region VI', NULL),
(1815, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_NIR_OR_REGION_XVIII', NULL, NULL, NULL, 'NIR or Region XVIII', NULL),
(1816, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_VII', NULL, NULL, NULL, 'Region VII', NULL),
(1817, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_VIII', NULL, NULL, NULL, 'Region VIII', NULL),
(1818, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_IX', NULL, NULL, NULL, 'Region IX', NULL),
(1819, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_X', NULL, NULL, NULL, 'Region X', NULL),
(1820, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_XIII', NULL, NULL, NULL, 'Region XIII', NULL),
(1821, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_XI', NULL, NULL, NULL, 'Region XI', NULL),
(1822, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_REGION_XII', NULL, NULL, NULL, 'Region XII', NULL),
(1823, '2019-06-21 07:39:51', NULL, NULL, '2019-06-21 07:39:51', NULL, 'REGION', 'REGION_ARMM', NULL, NULL, NULL, 'ARMM', NULL),
(1825, '2021-06-21 15:33:00', '1', NULL, NULL, NULL, 'REGION', '12', NULL, NULL, NULL, '12', NULL),
(1828, '2021-06-21 15:54:39', '1', NULL, '2021-06-21 16:30:43', NULL, 'REGION', 'region', NULL, NULL, NULL, 'region', NULL),
(1829, '2021-06-25 23:17:45', '1', NULL, '2021-06-27 06:22:18', NULL, 'REGION', 'REGION_REGION_69', NULL, NULL, NULL, 'Region 69', NULL),
(1830, '2021-06-27 06:22:34', '1', NULL, '2021-06-27 06:41:03', NULL, 'REGION', 'REGION_REGION_701', NULL, NULL, NULL, 'Region 701', '2021-06-27 07:18:01'),
(1831, '2021-06-27 06:41:21', '1', NULL, NULL, NULL, 'REGION', 'REGION_REGION_70', NULL, NULL, NULL, 'Region 70', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `topic_id` int(11) NOT NULL,
  `meeting_id` int(11) NOT NULL,
  `subject_matter` text NOT NULL,
  `summary` longtext NOT NULL,
  `resolution` longtext NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`topic_id`, `meeting_id`, `subject_matter`, `summary`, `resolution`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'test', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. ', '2021-07-12 09:45:54', '2021-07-12 17:51:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--

CREATE TABLE `user_accounts` (
  `user_account_id` int(11) NOT NULL,
  `password` varchar(250) NOT NULL,
  `email_address` varchar(250) NOT NULL,
  `user_type_id` int(11) NOT NULL,
  `field_office_id` int(11) DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`user_account_id`, `password`, `email_address`, `user_type_id`, `field_office_id`, `position_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'ab014abd9a4b5586c4589fec00ebe71fec87b31864b57e16db187f098bdd5c50c6993eb406623ea6d7a9cb9ec64fa11e72803703c030b4f47be145c3e91b74f4II4VCAMskvwxOX9gvYk53CpTrD7DRpcSmxHKzhnHg0k=', 'admin@probation.gov.ph', 1, 5, 1, 1, '2021-06-28 19:35:18', '2021-06-30 10:40:30', NULL),
(2, '99fd587a2fc8f3261a87ba14c55e4227110dd565a963278a3f170d2c0cda5e97901dcc404e5373b4e2d239e62fb05744a7d0d83ad7390119c82ce9d90e65a069WwnSqdqJCw6OxMFCIobpgVWcI06MhgChnTP7HeWix3I=', 'user@probation.gov.ph', 2, 239, 1, 1, '2021-06-28 19:35:18', '2021-06-30 09:13:52', NULL),
(4, '8d526cdabf6ddf26498521595a55e9b08091ce75ac2ef074f6152c2992bae6da5314b2e1b4b608b528444104d5f7b08272caa8b99da8940a569a9a5547810987IJV12H9+4WsTHEczKpFpQ0M4whEphgFQd30EzB1N8L0=', 'jssantos@probation.gov.ph', 1, 242, 1, 1, '2021-06-28 19:35:18', '2021-09-22 20:46:04', NULL),
(5, 'e52aaeacb682631ab958ea93bd2ed4289980fe1ee052463c1aaa906e5c6e6fe31f7e0aebba35006cabe0d2e84522a738dd718822ab232a9e60864e74fb078986WjgLHUeBETTm3I3s0FBrLsgLK2lBxBhvwVhHGNQLlKk=', 'notification@probation.gov.ph', 1, 242, 1, 1, '2021-06-28 19:35:18', '2021-09-22 18:02:50', NULL),
(6, '0bd18174d739965103e46ba073466f804234538b4d0872845c3bc660675583c7833c09c0a83a7d38623763315c77e408d0fe5bd05294ab549bced7244310a87agao7anN7CN6dBwV5UM/r3hSaTTPSNb6NYKbfhErFCBA=', 'notification@probation.gov.ph', 2, 6, 1, 1, '2021-06-28 19:35:18', '2021-09-22 18:02:52', NULL),
(7, 'e3c8a65eb230171a4bc3122e91817d32fbaf81fa9f0aceb8c7887bd3d66b7577b8bef778ac2fc71b3e0c682527e2339ba80c5b8bef33ce3e938989f6197b665es45Rnso9Lc9vfdxYjSizD+YCTJ7QjY0W9GUpgRDCqo8=', 'notification@probation.gov.ph', 2, 4, 1, 1, '2021-06-28 19:35:18', '2021-09-22 18:02:47', NULL),
(8, '37b435080f8c2ca33f96aa67d9953042f321f82368491a19a9713df4ef63739c3e0bd44ccd8ff49bbf826b317ef35d21a9aea990bfc5227d585e84023c1b70d6FQ4kRnQIf3+f0lJLo2R6atY7nZ9zv0XJ7P2LRr0Zuk0=', 'notification@probation.gov.ph', 2, 238, 1, 1, '2021-06-28 19:40:28', '2021-09-21 12:08:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `user_detail_id` int(11) NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `first_name` varchar(250) NOT NULL,
  `middle_name` varchar(250) NOT NULL,
  `last_name` varchar(250) NOT NULL,
  `suffix` varchar(3) NOT NULL,
  `contact_number` varchar(250) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`user_detail_id`, `user_account_id`, `first_name`, `middle_name`, `last_name`, `suffix`, `contact_number`, `created_at`, `updated_at`) VALUES
(1, 1, 'Juans', 'Dela', 'Cruz', '', '09066245890', '2021-06-28 11:26:43', '2021-09-13 16:34:19'),
(2, 2, 'Jon', 'Snow', 'Doe', '', '09123123123', '2021-06-28 11:29:44', '2021-07-12 18:36:56'),
(3, 4, 'Miley', 'Doe', 'Cyrus', '', '09066245890', '2021-06-23 08:47:35', '2021-09-22 18:03:07'),
(4, 5, 'Steve', 'Cox', 'Kelly', '', '09066245890', '2021-06-21 03:26:44', '2021-09-22 18:03:06'),
(5, 6, 'Jose', 'Manuel', 'Custodio', '', '09066245890', '2021-06-24 23:19:23', '2021-09-22 18:03:03'),
(6, 7, 'Mary', 'Perez', 'Datu', '', '09066245890', '2021-06-24 23:44:29', '2021-09-22 18:03:05'),
(7, 8, 'Wilma', 'Doesnt', 'Parin', '', '09066245890', '2021-06-28 11:40:28', '2021-09-21 12:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `user_logs`
--

CREATE TABLE `user_logs` (
  `user_log_id` int(11) NOT NULL,
  `user_log_description` longtext NOT NULL,
  `user_account_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `old_values` longtext NOT NULL,
  `new_values` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_logs`
--

INSERT INTO `user_logs` (`user_log_id`, `user_log_description`, `user_account_id`, `created_at`, `old_values`, `new_values`) VALUES
(1, 'User created meeting', 1, '2021-06-13 14:58:28', '', ''),
(2, 'User created meeting', 1, '2021-06-13 14:59:45', '', ''),
(3, 'User created meeting', 1, '2021-06-13 15:01:49', '', ''),
(4, 'User joined meeting', 1, '2021-06-13 17:24:29', '', ''),
(5, 'User opened notification.', 1, '2021-06-13 17:33:43', '1', ''),
(6, 'User joined meeting', 1, '2021-06-13 17:48:16', '', ''),
(7, 'Logged in user', 1, '2021-06-14 11:51:20', '', ''),
(8, 'Logged in user', 1, '2021-06-14 12:13:49', '', ''),
(9, 'Logged in user', 1, '2021-06-14 12:50:17', '', ''),
(10, 'User opened notification.', 1, '2021-06-14 12:50:58', '5', ''),
(11, 'Logged in user', 1, '2021-06-14 13:08:37', '', ''),
(12, 'Logged in user', 1, '2021-06-14 13:14:04', '', ''),
(13, 'User created meeting', 1, '2021-06-14 13:20:23', '', ''),
(14, 'User created meeting', 1, '2021-06-14 13:29:50', '', ''),
(15, 'User created meeting', 1, '2021-06-14 13:30:34', '', ''),
(16, 'User updated meeting', 1, '2021-06-14 13:30:57', 'adsadsa | 2021-06-14 | 13:50:00 | 14:30:00', 'adsadsa | 2021-06-14 | 13:50 | 14:30'),
(17, 'User updated meeting', 1, '2021-06-14 13:31:32', 'adsadsa | 2021-06-14 | 13:50:00 | 14:30:00', 'adsadsa | 2021-06-14 | 14:00 | 14:30'),
(18, 'User updated meeting', 1, '2021-06-14 13:31:44', 'adsadsa | 2021-06-14 | 14:00:00 | 14:30:00', 'adsadsa | 2021-06-15 | 14:00 | 14:30'),
(19, 'User updated meeting', 1, '2021-06-14 13:35:40', 'adsadsa | 2021-06-15 | 00:00:00 | 00:00:00', 'adsadsa | 2021-06-17 | 13:00 | 14:30'),
(20, 'Logged in user', 1, '2021-06-21 10:29:58', '', ''),
(21, 'Logged in user', 1, '2021-06-21 11:01:37', '', ''),
(22, 'New account created', 4, '2021-06-21 11:11:32', '', ''),
(23, 'New account created', 5, '2021-06-21 11:26:44', '', ''),
(24, 'User created meeting', 1, '2021-06-21 15:54:39', '', ''),
(25, 'User updated region', 1, '2021-06-21 16:19:44', '', ''),
(26, 'User updated region', 1, '2021-06-21 16:27:10', '3 | 3', '1 | 1'),
(27, 'User updated region', 1, '2021-06-21 16:30:43', '1 | 1', 'region | region'),
(28, 'User created region', 1, '2021-06-21 17:01:09', '', ''),
(29, 'User updated region', 1, '2021-06-21 17:14:32', ' | ', ' | '),
(30, 'User updated region', 1, '2021-06-21 17:15:19', 'asss | 21', 'haha | 123'),
(31, 'Inserted transcription', 1, '2021-06-21 17:31:29', '', ''),
(32, 'User updated transcription', 1, '2021-06-21 17:55:12', 'hello hello hello hi hi hi hello hello hello hello', 'sdawda'),
(33, 'User created position', 1, '2021-06-21 18:27:54', '', ''),
(34, 'User updated region', 1, '2021-06-21 18:32:49', 'Probation Officer II', 'dsa'),
(35, 'User updated region', 1, '2021-06-21 18:33:20', 'Probation Officer II\r\n', 'Probation Officer II'),
(36, 'Logged in user', 1, '2021-06-22 10:29:30', '', ''),
(37, 'Logged in user', 1, '2021-06-22 10:32:59', '', ''),
(38, 'Logged in user', 1, '2021-06-22 10:34:22', '', ''),
(39, 'Logged in user', 1, '2021-06-22 10:37:51', '', ''),
(40, 'Logged in user', 1, '2021-06-22 10:38:50', '', ''),
(41, 'Logged in user', 1, '2021-06-22 10:39:35', '', ''),
(42, 'Logged in user', 1, '2021-06-22 10:39:36', '', ''),
(43, 'Logged in user', 1, '2021-06-22 10:39:53', '', ''),
(44, 'Logged in user', 1, '2021-06-22 10:40:39', '', ''),
(45, 'Logged in user', 1, '2021-06-22 10:45:26', '', ''),
(46, 'Logged in user', 1, '2021-06-22 10:45:30', '', ''),
(47, 'Logged in user', 1, '2021-06-22 10:45:48', '', ''),
(48, 'Logged in user', 1, '2021-06-22 10:46:29', '', ''),
(49, 'Logged in user', 1, '2021-06-23 09:44:19', '', ''),
(50, 'Logged in user', 1, '2021-06-23 10:10:22', '', ''),
(51, 'Logged in user', 1, '2021-06-23 11:12:54', '', ''),
(52, 'Logged in user', 1, '2021-06-23 11:14:41', '', ''),
(53, 'Logged in user', 1, '2021-06-23 11:16:28', '', ''),
(54, 'Logged in user', 1, '2021-06-23 11:29:49', '', ''),
(55, 'Logged in user', 1, '2021-06-23 11:30:07', '', ''),
(56, 'Logged in user', 1, '2021-06-23 11:30:22', '', ''),
(57, 'Logged in user', 1, '2021-06-23 16:45:55', '', ''),
(58, 'User updated account details', 4, '2021-06-23 16:47:35', '', ''),
(59, 'User updated account details', 4, '2021-06-23 16:47:45', '', ''),
(60, 'User updated region', 1, '2021-06-23 16:58:33', 'Probation Officer II', 'Probation Offiscer II'),
(61, 'User updated region', 1, '2021-06-23 16:58:35', 'Probation Offiscer II', 'Probation Officer II'),
(62, 'User updated profile', 1, '2021-06-23 17:01:55', '', ''),
(63, 'User updated profile', 1, '2021-06-23 17:01:58', '', ''),
(64, 'Logged in user', 1, '2021-06-23 18:43:25', '', ''),
(65, 'Logged in user', 1, '2021-06-24 05:12:46', '', ''),
(66, 'User created meeting', 1, '2021-06-24 05:22:45', '', ''),
(67, 'User joined meeting', 1, '2021-06-24 05:23:02', '', ''),
(68, 'Logged in user', 2, '2021-06-24 05:23:34', '', ''),
(69, 'User opened notification.', 2, '2021-06-24 05:23:46', '2', ''),
(70, 'User joined meeting', 2, '2021-06-24 05:23:50', '', ''),
(71, 'Logged in user', 1, '2021-06-24 05:30:16', '', ''),
(72, 'User created meeting', 1, '2021-06-24 05:34:49', '', ''),
(73, 'User joined meeting', 1, '2021-06-24 05:34:53', '', ''),
(74, 'User updated meeting', 1, '2021-06-24 06:12:25', 'Sprint Planning | 2021-06-25 | 05:22:00 | 10:22:00', 'Sprint Planning | 2021-06-25 | 05:22 | 10:22'),
(75, 'User updated meeting', 1, '2021-06-24 06:47:37', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:34:49\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_name\":\"Daily Huddles\",\"password\":null}'),
(76, 'Logged in user', 1, '2021-06-24 06:50:58', '', ''),
(77, 'User updated meeting', 1, '2021-06-24 06:52:59', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:34:49\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddles\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:52:59am\"}'),
(78, 'User updated meeting', 1, '2021-06-24 06:55:07', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:34:49\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddles\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:55:07am\"}'),
(79, 'User updated meeting', 1, '2021-06-24 06:56:17', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddles\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:55:07\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddles\",\"meeting_password\":\"test\",\"recipients\":[{\"value\":\"1\",\"label\":\"John Doe\"},{\"value\":\"2\",\"label\":\"Jon Snow\"}],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:56:17am\"}'),
(80, 'User updated meeting', 1, '2021-06-24 06:56:43', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddles\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:56:17\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:56:43am\"}'),
(81, 'User updated meeting', 1, '2021-06-24 06:57:54', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:56:43\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:57:54am\"}'),
(82, 'User updated meeting', 1, '2021-06-24 06:58:20', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:57:54\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:58:20am\"}'),
(83, 'User updated meeting', 1, '2021-06-24 06:58:27', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:58:20\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:58:27am\"}'),
(84, 'User updated meeting', 1, '2021-06-24 06:58:33', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"schedule_date\":\"2021-06-24\",\"schedule_start\":\"05:34:00\",\"schedule_end\":\"11:34:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:58:27\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"2\",\"meeting_name\":\"Daily Huddle\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 06:58:33am\"}'),
(85, 'User created meeting', 1, '2021-06-24 07:03:22', '', ''),
(86, 'User created meeting', 1, '2021-06-24 07:04:31', '', ''),
(87, 'User updated meeting', 1, '2021-06-24 07:04:54', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"schedule_date\":\"2021-06-29\",\"schedule_start\":\"00:00:00\",\"schedule_end\":\"00:00:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:03:22\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"schedule_date\":\"2021-06-28\",\"schedule_start\":\"07:03\",\"schedule_end\":\"08:03\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:04:54am\"}'),
(88, 'User updated meeting', 1, '2021-06-24 07:05:20', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"schedule_date\":\"2021-06-28\",\"schedule_start\":\"07:03:00\",\"schedule_end\":\"08:03:00\",\"meeting_password\":\"\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:04:54\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"meeting_password\":\"test123\",\"recipients\":[{\"value\":\"1\",\"label\":\"John Doe\"},{\"value\":\"2\",\"label\":\"Jon Snow\"}],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:05:20am\"}'),
(89, 'User opened notification.', 1, '2021-06-24 07:06:16', '7', ''),
(90, 'User opened notification.', 1, '2021-06-24 07:06:21', '7', ''),
(91, 'User opened notification.', 1, '2021-06-24 07:06:25', '5', ''),
(92, 'User updated meeting', 1, '2021-06-24 07:07:12', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"schedule_date\":\"2021-06-28\",\"schedule_start\":\"07:03:00\",\"schedule_end\":\"08:03:00\",\"meeting_password\":\"test123\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:05:20\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":\"0000-00-00 00:00:00\"}', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"meeting_password\":\"test\",\"recipients\":[{\"value\":\"1\",\"label\":\"John Doe\"},{\"value\":\"2\",\"label\":\"Jon Snow\"}],\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:07:12am\"}'),
(93, 'User opened notification.', 1, '2021-06-24 07:07:20', '9', ''),
(94, 'User opened notification.', 1, '2021-06-24 07:12:06', '1', ''),
(95, 'User opened notification.', 1, '2021-06-24 07:13:06', '1', ''),
(96, 'User opened notification.', 1, '2021-06-24 07:13:19', '3', ''),
(97, 'User opened notification.', 1, '2021-06-24 07:14:08', '7', ''),
(98, 'User opened notification.', 1, '2021-06-24 07:14:34', '9', ''),
(99, 'User opened notification.', 1, '2021-06-24 07:15:22', '1', ''),
(100, 'User opened notification.', 1, '2021-06-24 07:15:25', '9', ''),
(101, 'Logged in user', 2, '2021-06-24 07:17:29', '', ''),
(102, 'User joined meeting', 2, '2021-06-24 07:17:35', '', ''),
(103, 'Inserted transcription', 2, '2021-06-24 07:17:43', '', ''),
(104, 'User created meeting', 2, '2021-06-24 07:18:33', '', ''),
(105, 'Logged in user', 1, '2021-06-24 07:41:22', '', ''),
(106, 'User updated meeting', 1, '2021-06-24 07:41:37', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meeting\",\"schedule_date\":\"2021-06-27\",\"schedule_start\":\"07:18:00\",\"schedule_end\":\"07:21:00\",\"meeting_password\":\"tesst\",\"user_account_id\":\"2\",\"created_at\":\"2021-06-24 07:18:33\",\"updated_at\":\"0000-00-00 00:00:00\",\"deleted_at\":null}', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meetings\",\"meeting_password\":\"tesst\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-06-24 07:41:37am\"}'),
(107, 'User updated meeting', 1, '2021-06-24 07:43:06', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meetings\",\"schedule_date\":\"2021-06-27\",\"schedule_start\":\"07:18:00\",\"schedule_end\":\"07:21:00\",\"meeting_password\":\"tesst\",\"user_account_id\":\"2\",\"created_at\":\"2021-06-24 07:18:33\",\"updated_at\":\"2021-06-24 07:41:37\",\"deleted_at\":null}', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meeting\",\"meeting_password\":\"tesst\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-06-24 07:43:06am\"}'),
(108, 'Logged in user', 2, '2021-06-24 09:58:51', '', ''),
(109, 'User joined meeting', 2, '2021-06-24 10:11:24', '', ''),
(110, 'Inserted transcription', 2, '2021-06-24 10:11:35', '', ''),
(111, 'User updated transcription', 2, '2021-06-24 10:11:50', 'hello hello test search statements', 'hello hello test search statementssd'),
(112, 'Inserted transcription', 2, '2021-06-24 10:12:40', '', ''),
(113, 'User updated transcription', 2, '2021-06-24 10:12:49', 'no results found', 'no results founds'),
(114, 'Logged in user', 1, '2021-06-24 10:27:05', '', ''),
(115, 'User deleted transcription', 1, '2021-06-24 11:19:24', '', '3'),
(116, 'User updated transcription', 1, '2021-06-24 11:22:10', 'testetset', 'testetsetdfsdfdf'),
(117, 'User deleted transcription', 1, '2021-06-24 11:22:20', 'testetsetdfsdfdf', '3'),
(118, 'New account created', 6, '2021-06-25 07:19:23', '', ''),
(119, 'New account created', 7, '2021-06-25 07:35:05', '', ''),
(120, 'User updated account details', 7, '2021-06-25 07:43:32', '', ''),
(121, 'User updated account details', 7, '2021-06-25 07:43:39', '', ''),
(122, 'User updated account details', 7, '2021-06-25 07:43:43', '', ''),
(123, 'User updated account details', 7, '2021-06-25 07:43:51', '', ''),
(124, 'User updated account details', 7, '2021-06-25 07:44:14', '', ''),
(125, 'User updated account details', 7, '2021-06-25 07:44:29', '', ''),
(126, 'User updated account details', 1, '2021-06-25 07:45:30', '', ''),
(127, 'User updated account details', 1, '2021-06-25 07:45:37', '', ''),
(128, 'User updated account details', 2, '2021-06-25 07:45:47', '', ''),
(129, 'User updated account details', 4, '2021-06-25 07:46:12', '', ''),
(130, 'User updated account details', 1, '2021-06-25 07:48:16', '', ''),
(131, 'User updated account details', 1, '2021-06-25 07:48:27', '', ''),
(132, 'Logged in user', 1, '2021-06-25 16:54:46', '', ''),
(133, 'Inserted transcription', 1, '2021-06-25 17:54:33', '', ''),
(134, 'User created region', 1, '2021-06-25 23:17:45', '', ''),
(135, 'Logged in user', 1, '2021-06-26 00:13:53', '', ''),
(136, 'Logged in user', 1, '2021-06-26 00:14:30', '', ''),
(137, 'Admin deleted a Region', 1, '2021-06-26 00:57:00', '1806', ''),
(138, 'Admin deleted a Region', 1, '2021-06-26 00:58:09', '1817', ''),
(139, 'Logged in user', 1, '2021-06-27 05:52:23', '', ''),
(140, 'User updated region', 1, '2021-06-27 06:19:39', 'REGION_REGION_69 | Region 69', 'REGION_REGION_691 | Region 691'),
(141, 'User updated region', 1, '2021-06-27 06:22:18', 'REGION_REGION_691 | Region 691', 'REGION_REGION_69 | Region 69'),
(142, 'User created region', 1, '2021-06-27 06:22:34', '', ''),
(143, 'User updated region', 1, '2021-06-27 06:41:03', 'REGION_REGION_70 | Region 70', 'REGION_REGION_701 | Region 701'),
(144, 'User created region', 1, '2021-06-27 06:41:21', '', ''),
(145, 'User created field office', 1, '2021-06-27 07:03:38', '', ''),
(146, 'User updated field office', 1, '2021-06-27 07:03:53', 'Office 1 | 1831', 'Office 10 | 1830'),
(147, 'User updated account details', 2, '2021-06-27 07:10:46', '', ''),
(148, 'User updated account details', 2, '2021-06-27 07:11:22', '', ''),
(149, 'Admin deleted an office', 1, '2021-06-27 07:12:17', '245', ''),
(150, 'Admin deleted a Region', 1, '2021-06-27 07:18:01', '1830', ''),
(151, 'User updated transcription', 1, '2021-06-27 07:58:25', 'Love Shack Love Shack Baby Love Shack Baby Love Shack Baby Love Shack', 'Love Shack Love Shack Baby Love Shack Baby Love Shack Baby Love Shackd'),
(152, 'User created position', 1, '2021-06-27 08:25:56', '', ''),
(153, 'User updated region', 1, '2021-06-27 08:27:12', 'PPA Office', 'PPA Officer'),
(154, 'User updated account details', 2, '2021-06-27 08:27:37', '', ''),
(155, 'User updated account details', 2, '2021-06-27 08:30:33', '', ''),
(156, 'Admin deleted a position', 1, '2021-06-27 08:30:41', '3', ''),
(157, 'Logged in user', 1, '2021-06-28 07:10:10', '', ''),
(158, 'User created position', 1, '2021-06-28 08:10:48', '', ''),
(159, 'Admin deleted a user', 1, '2021-06-28 08:22:42', '2', ''),
(160, 'Logged in user', 2, '2021-06-28 08:23:32', '', ''),
(161, 'Logged in user', 1, '2021-06-28 08:24:19', '', ''),
(162, 'Logged in user', 1, '2021-06-28 08:43:30', '', ''),
(163, 'User updated account details', 1, '2021-06-28 10:49:30', '', ''),
(164, 'User updated account details', 1, '2021-06-28 10:53:04', '', ''),
(165, 'User updated account details', 1, '2021-06-28 10:54:20', '', ''),
(166, 'User updated account details', 1, '2021-06-28 10:56:10', '', ''),
(167, 'User updated account details', 1, '2021-06-28 19:25:58', '{\"user_account_id\":\"1\",\"password\":\"a8f5eaaeae41d25a3949dd41367a5bc8c2880ec7bc5e9f42a61fdab7710c3a8ac18d6a8f8b877f1d1cad397c4272d93081e27b3964c60398c98d1c4372027b885F75LIqQK63ncrVVoFWwNCP\\/HF26kvG+U0+BRLb9D2Q=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:25:58\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Johns\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"suffix\":\"\",\"contact_number\":\"090909\",\"created_at\":\"2021-06-28 19:25:58\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Johns\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"updated_at\":\"2021-06-28 19:25:58pm\"}'),
(168, 'User updated account details', 1, '2021-06-28 19:26:03', '{\"user_account_id\":\"1\",\"password\":\"a8f5eaaeae41d25a3949dd41367a5bc8c2880ec7bc5e9f42a61fdab7710c3a8ac18d6a8f8b877f1d1cad397c4272d93081e27b3964c60398c98d1c4372027b885F75LIqQK63ncrVVoFWwNCP\\/HF26kvG+U0+BRLb9D2Q=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:26:03\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"suffix\":\"\",\"contact_number\":\"090909\",\"created_at\":\"2021-06-28 19:26:03\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"updated_at\":\"2021-06-28 19:26:03pm\"}'),
(169, 'User updated account details', 1, '2021-06-28 19:26:43', '{\"user_account_id\":\"1\",\"password\":\"1234\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:26:43\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"suffix\":\"\",\"contact_number\":\"090909\",\"created_at\":\"2021-06-28 19:26:43\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"2\",\"password\":\"1234\",\"password_confirmation\":\"1234\",\"updated_at\":\"2021-06-28 19:26:43pm\"}'),
(170, 'Logged in user', 1, '2021-06-28 19:27:20', '', ''),
(171, 'User updated account details', 1, '2021-06-28 19:28:31', '{\"user_account_id\":\"2\",\"password\":\"2ef0c046a6c49f3847d8bceff2d57ab5cbedc5207db68dd3caca973e29fae3556387682c6af549772e8d2af17dfc84271472c03ab06c70bf1b512f2d3317a84cXe7hlKN5W2ihDYJPSdvHmWvvWFxWT0fYaJh4+kuiON4=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"238\",\"position_id\":\"2\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:28:31\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\",\"created_at\":\"2021-06-28 19:28:31\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"238\",\"position_id\":\"2\",\"password\":\"1234\",\"password_confirmation\":\"1234\",\"updated_at\":\"2021-06-28 19:28:31pm\"}'),
(172, 'User updated account details', 1, '2021-06-28 19:28:37', '{\"user_account_id\":\"2\",\"password\":\"68dea77fca7450aadd4d10314e9415de87689e5c5a7c0a66d26fc81c550c501cbbb1184fdaa097ce3e39771cb2fbd43c68b868dc01472f3d5316fbc71183d055en44UtFQ20g+8i1fLDsnrFASKDmfDVEp356+UMkN4hk=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"238\",\"position_id\":\"2\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:28:37\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\",\"created_at\":\"2021-06-28 19:28:37\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"238\",\"position_id\":\"2\",\"password\":\"1234\",\"password_confirmation\":\"1234\",\"updated_at\":\"2021-06-28 19:28:37pm\"}'),
(173, 'Logged in user', 2, '2021-06-28 19:28:46', '', ''),
(174, 'Logged in user', 1, '2021-06-28 19:28:56', '', ''),
(175, 'User updated account details', 1, '2021-06-28 19:29:44', '{\"user_account_id\":\"2\",\"password\":\"68dea77fca7450aadd4d10314e9415de87689e5c5a7c0a66d26fc81c550c501cbbb1184fdaa097ce3e39771cb2fbd43c68b868dc01472f3d5316fbc71183d055en44UtFQ20g+8i1fLDsnrFASKDmfDVEp356+UMkN4hk=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"239\",\"position_id\":\"4\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:29:44\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\",\"created_at\":\"2021-06-28 19:29:44\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"239\",\"position_id\":\"4\",\"updated_at\":\"2021-06-28 19:29:44pm\"}'),
(176, 'User updated account details', 1, '0000-00-00 00:00:00', '{\"user_account_id\":\"2\",\"password\":\"68dea77fca7450aadd4d10314e9415de87689e5c5a7c0a66d26fc81c550c501cbbb1184fdaa097ce3e39771cb2fbd43c68b868dc01472f3d5316fbc71183d055en44UtFQ20g+8i1fLDsnrFASKDmfDVEp356+UMkN4hk=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"239\",\"position_id\":\"4\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:32:53\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\",\"created_at\":\"2021-06-28 19:29:44\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"S\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"239\",\"position_id\":\"4\"}'),
(177, 'User updated account details', 1, '2021-06-28 19:34:19', '{\"user_account_id\":\"2\",\"password\":\"68dea77fca7450aadd4d10314e9415de87689e5c5a7c0a66d26fc81c550c501cbbb1184fdaa097ce3e39771cb2fbd43c68b868dc01472f3d5316fbc71183d055en44UtFQ20g+8i1fLDsnrFASKDmfDVEp356+UMkN4hk=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"239\",\"position_id\":\"4\",\"status\":\"1\",\"updated_at\":\"2021-06-28 19:34:19\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"SS\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\",\"created_at\":\"2021-06-28 19:29:44\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"SS\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"239\",\"position_id\":\"4\"}'),
(178, 'New account created', 8, '2021-06-28 19:40:28', '', ''),
(179, 'Logged in user', 8, '2021-06-28 19:40:45', '', ''),
(180, 'User joined meeting', 8, '2021-06-28 19:40:50', '', ''),
(181, 'Logged in user', 1, '2021-06-28 19:41:03', '', ''),
(182, 'User updated region', 1, '2021-06-28 19:43:56', 'PPA Officer', 'PPA Officerr'),
(183, 'User updated region', 1, '2021-06-28 19:44:02', 'PPA Officerr', 'PPA Officer'),
(184, 'User updated region', 1, '2021-06-28 19:44:08', 'PPA Officer', 'PPA Officerl'),
(185, 'User updated region', 1, '2021-06-28 19:44:19', 'PPA Officerl', '<script>alert(\'test\')</script>'),
(186, 'User updated region', 1, '2021-06-28 19:44:29', '<script>alert(\'test\')</script>', 'test'),
(187, 'Logged in user', 2, '2021-06-29 07:50:31', '', ''),
(188, 'Logged in user', 1, '2021-06-29 08:34:06', '', ''),
(189, 'User opened notification.', 1, '2021-06-29 09:44:34', '3', ''),
(190, 'User created position', 1, '2021-06-29 09:54:53', '', ''),
(191, 'User updated region', 1, '2021-06-29 09:54:59', 'tests', 'test1'),
(192, 'Logged in user', 1, '2021-06-29 09:59:35', '', ''),
(193, 'Admin deleted a position', 1, '2021-06-29 10:00:13', '5', ''),
(194, 'User created position', 1, '2021-06-29 10:06:43', '', ''),
(195, 'User updated account details', 1, '2021-06-30 07:37:35', '{\"user_account_id\":\"1\",\"password\":\"87b8c8f2637e8e0a90a8fabfbedafaa32c99c57fc7dc448a0bc91445ae15418500499a977004f68cc3a80827b1ad274d83400867b9c2d6e5a8fef9a2c4af2aa12wnbY5HjQqKucf29J++bzQeOMZEF+QQqazGiwX1jOOo=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-06-28 19:26:43\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"John\",\"middle_name\":\"Ds\",\"last_name\":\"Doe\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(196, 'User updated account details', 1, '2021-06-30 07:37:44', '{\"user_account_id\":\"2\",\"password\":\"68dea77fca7450aadd4d10314e9415de87689e5c5a7c0a66d26fc81c550c501cbbb1184fdaa097ce3e39771cb2fbd43c68b868dc01472f3d5316fbc71183d055en44UtFQ20g+8i1fLDsnrFASKDmfDVEp356+UMkN4hk=\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"field_office_id\":\"239\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:29:44\",\"updated_at\":\"2021-06-28 19:34:19\",\"deleted_at\":null,\"user_detail_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"SS\",\"last_name\":\"Snow\",\"suffix\":\"\",\"contact_number\":\"09123123123\"}', '{\"user_account_id\":\"2\",\"email_address\":\"user@probation.gov.ph\",\"user_type_id\":\"2\",\"first_name\":\"Jon\",\"middle_name\":\"SS\",\"last_name\":\"Snow\",\"contact_number\":\"09123123123\",\"field_office_id\":\"239\",\"position_id\":\"1\"}'),
(197, 'User updated account details', 1, '2021-06-30 07:43:22', '{\"user_account_id\":\"1\",\"password\":\"87b8c8f2637e8e0a90a8fabfbedafaa32c99c57fc7dc448a0bc91445ae15418500499a977004f68cc3a80827b1ad274d83400867b9c2d6e5a8fef9a2c4af2aa12wnbY5HjQqKucf29J++bzQeOMZEF+QQqazGiwX1jOOo=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-06-30 07:43:22\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(198, 'Logged in user', 1, '2021-06-30 07:53:54', '', ''),
(199, 'Logged in user', 2, '2021-06-30 07:57:11', '', ''),
(200, 'User opened notification.', 2, '2021-06-30 08:19:49', '2', ''),
(201, 'User updated profile', 2, '2021-06-30 08:44:59', '', ''),
(202, 'User updated profile', 2, '2021-06-30 08:45:06', '', ''),
(203, 'User updated profile', 2, '2021-06-30 08:45:11', '', ''),
(204, 'User updated profile', 2, '2021-06-30 08:46:16', '', ''),
(205, 'User updated profile', 2, '2021-06-30 08:46:20', '', ''),
(206, 'User updated profile', 2, '2021-06-30 08:46:26', '', ''),
(207, 'User updated profile', 2, '2021-06-30 08:46:29', '', ''),
(208, 'Logged in user', 1, '2021-06-30 09:17:47', '', ''),
(209, 'Logged in user', 1, '2021-06-30 10:40:39', '', ''),
(210, 'Logged in user', 1, '2021-06-30 14:18:07', '', ''),
(211, 'Logged in user', 1, '2021-06-30 16:56:16', '', ''),
(212, 'Logged in user', 1, '2021-06-30 17:50:25', '', ''),
(213, 'Logged in user', 1, '2021-06-30 18:28:49', '', ''),
(214, 'User updated meeting', 1, '2021-06-30 20:37:46', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning\",\"schedule_date\":\"2021-06-23\",\"schedule_start\":\"00:00:00\",\"schedule_end\":\"00:00:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:22:45\",\"updated_at\":null,\"closed_at\":null,\"deleted_at\":null}', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning Sprint Planning Sprint Planning Sprint Planning\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-06-30 20:37:46pm\"}'),
(215, 'User updated meeting', 1, '2021-06-30 20:38:02', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning Sprint Planning Sprint Planning Sprint Planning\",\"schedule_date\":\"2021-06-23\",\"schedule_start\":\"00:00:00\",\"schedule_end\":\"00:00:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:22:45\",\"updated_at\":\"2021-06-30 20:37:46\",\"closed_at\":null,\"deleted_at\":null}', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-06-30 20:38:02pm\"}'),
(216, 'Logged in user', 2, '2021-06-30 20:48:11', '', ''),
(217, 'Logged in user', 1, '2021-06-30 20:52:29', '', ''),
(218, 'User updated account details', 1, '2021-06-30 21:02:52', '{\"user_account_id\":\"6\",\"password\":\"0bd18174d739965103e46ba073466f804234538b4d0872845c3bc660675583c7833c09c0a83a7d38623763315c77e408d0fe5bd05294ab549bced7244310a87agao7anN7CN6dBwV5UM\\/r3hSaTTPSNb6NYKbfhErFCBA=\",\"email_address\":\"test@gmail.com\",\"user_type_id\":\"2\",\"field_office_id\":\"6\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-25 07:19:23\",\"updated_at\":null,\"deleted_at\":null,\"user_detail_id\":\"5\",\"first_name\":\"test\",\"middle_name\":\"test\",\"last_name\":\"test\",\"suffix\":\"\",\"contact_number\":\"\"}', '{\"user_account_id\":\"6\",\"email_address\":\"test@gmail.com\",\"user_type_id\":\"2\",\"first_name\":\"test\",\"middle_name\":\"test\",\"last_name\":\"test\",\"contact_number\":\"\",\"field_office_id\":\"6\",\"position_id\":\"1\",\"password\":\"123\",\"password_confirmation\":\"123\"}'),
(219, 'User created field office', 1, '2021-06-30 21:03:35', '', ''),
(220, 'User updated field office', 1, '2021-06-30 21:03:51', 'dsfdf | 1829', 'Test | 1829'),
(221, 'Logged in user', 6, '2021-06-30 21:04:11', '', ''),
(222, 'Logged in user', 1, '2021-06-30 21:04:34', '', ''),
(223, 'Logged in user', 1, '2021-07-01 08:43:15', '', ''),
(224, 'Logged in user', 1, '2021-07-01 08:56:09', '', ''),
(225, 'Logged in user', 1, '2021-07-01 08:56:45', '', ''),
(226, 'Logged in user', 1, '2021-07-01 08:58:44', '', ''),
(227, 'User updated meeting', 1, '2021-07-01 09:18:50', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meeting\",\"schedule_date\":\"2021-06-27\",\"schedule_start\":\"07:18:00\",\"schedule_end\":\"07:21:00\",\"meeting_password\":\"tesst\",\"user_account_id\":\"2\",\"created_at\":\"2021-06-24 07:18:33\",\"updated_at\":\"2021-07-01 09:18:28\",\"closed_at\":\"2021-07-06 09:18:27\",\"deleted_at\":null}', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meetings\",\"meeting_password\":\"tesst\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-01 09:18:50am\"}'),
(228, 'User updated meeting', 1, '2021-07-01 09:19:01', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meetings\",\"schedule_date\":\"2021-06-27\",\"schedule_start\":\"07:18:00\",\"schedule_end\":\"07:21:00\",\"meeting_password\":\"tesst\",\"user_account_id\":\"2\",\"created_at\":\"2021-06-24 07:18:33\",\"updated_at\":\"2021-07-01 09:18:50\",\"closed_at\":\"2021-07-06 09:18:27\",\"deleted_at\":null}', '{\"meeting_id\":\"5\",\"meeting_name\":\"My Meeting\",\"meeting_password\":\"tesst\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-01 09:19:01am\"}'),
(229, 'User joined meeting', 1, '2021-07-01 09:30:22', '', ''),
(230, 'User joined meeting', 1, '2021-07-01 09:32:15', '', ''),
(231, 'Logged in user', 2, '2021-07-01 09:34:26', '', ''),
(232, 'User joined meeting', 2, '2021-07-01 09:35:11', '', ''),
(233, 'User joined meeting', 2, '2021-07-01 09:35:18', '', ''),
(234, 'Logged in user', 1, '2021-07-01 09:38:34', '', ''),
(235, 'User updated account details', 1, '2021-07-02 08:39:23', '{\"user_account_id\":\"1\",\"password\":\"ab014abd9a4b5586c4589fec00ebe71fec87b31864b57e16db187f098bdd5c50c6993eb406623ea6d7a9cb9ec64fa11e72803703c030b4f47be145c3e91b74f4II4VCAMskvwxOX9gvYk53CpTrD7DRpcSmxHKzhnHg0k=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-07-02 08:39:23\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Juans\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Juans\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(236, 'User updated account details', 1, '2021-07-02 08:39:29', '{\"user_account_id\":\"1\",\"password\":\"ab014abd9a4b5586c4589fec00ebe71fec87b31864b57e16db187f098bdd5c50c6993eb406623ea6d7a9cb9ec64fa11e72803703c030b4f47be145c3e91b74f4II4VCAMskvwxOX9gvYk53CpTrD7DRpcSmxHKzhnHg0k=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-07-02 08:39:29\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(237, 'Logged in user', 1, '2021-07-02 17:48:41', '', ''),
(238, 'User updated profile', 1, '2021-07-02 17:50:53', '', ''),
(239, 'User updated account details', 1, '2021-07-02 17:51:21', '{\"user_account_id\":\"1\",\"password\":\"ab014abd9a4b5586c4589fec00ebe71fec87b31864b57e16db187f098bdd5c50c6993eb406623ea6d7a9cb9ec64fa11e72803703c030b4f47be145c3e91b74f4II4VCAMskvwxOX9gvYk53CpTrD7DRpcSmxHKzhnHg0k=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-07-02 17:51:21\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Juan\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(240, 'User updated transcription', 1, '2021-07-02 20:08:39', 'hello hello test search statementssd', 'hello hello test search statementss'),
(241, 'User joined meeting', 1, '2021-07-02 20:10:15', '', ''),
(242, 'User updated meeting', 1, '2021-07-02 20:30:45', '{\"meeting_id\":\"3\",\"meeting_name\":\"Test\",\"schedule_date\":\"2021-06-28\",\"schedule_start\":\"07:03:00\",\"schedule_end\":\"08:03:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:07:12\",\"updated_at\":null,\"closed_at\":null,\"deleted_at\":null}', '{\"meeting_id\":\"3\",\"meeting_name\":\"Room\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-02 20:30:45pm\"}'),
(243, 'User deleted a meeting', 1, '2021-07-03 16:16:52', '2', ''),
(244, 'User deleted a meeting', 1, '2021-07-03 16:19:49', '1', ''),
(245, 'User deleted a meeting', 1, '2021-07-03 16:19:55', '5', ''),
(246, 'User deleted a meeting', 1, '2021-07-03 16:20:29', '1', ''),
(247, 'User deleted a meeting', 1, '2021-07-03 16:20:32', '5', ''),
(248, 'User deleted a meeting', 1, '2021-07-03 16:21:48', '1', ''),
(249, 'User deleted a meeting', 1, '2021-07-03 16:21:51', '5', ''),
(250, 'User closed a meeting', 1, '2021-07-03 16:31:18', '1', ''),
(251, 'Logged in user', 1, '2021-07-03 18:36:28', '', ''),
(252, 'User closed a meeting', 1, '2021-07-04 09:31:01', '1', ''),
(253, 'User closed a meeting', 1, '2021-07-04 09:43:10', '1', ''),
(254, 'User updated transcription', 1, '2021-07-04 09:50:06', 'Love Shack Love Shack Baby Love Shack Baby Love Shack Baby Love Shackds', 'Test edit'),
(255, 'User joined meeting', 1, '2021-07-04 10:07:20', '', ''),
(256, 'User joined meeting', 1, '2021-07-04 10:20:41', '', ''),
(257, 'User updated meeting', 1, '2021-07-04 10:20:52', '{\"meeting_id\":\"3\",\"meeting_name\":\"Room\",\"schedule_date\":\"2021-06-28\",\"schedule_start\":\"07:03:00\",\"schedule_end\":\"08:03:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 07:07:12\",\"updated_at\":\"2021-07-02 20:30:45\",\"closed_at\":null,\"deleted_at\":null}', '{\"meeting_id\":\"3\",\"meeting_name\":\"Room\",\"meeting_password\":\"\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-04 10:20:52am\"}'),
(258, 'User joined meeting', 1, '2021-07-04 10:20:55', '', ''),
(259, 'Logged in user', 1, '2021-07-05 08:00:43', '', ''),
(260, 'User updated account details', 1, '2021-07-05 08:00:56', '{\"user_account_id\":\"1\",\"password\":\"ab014abd9a4b5586c4589fec00ebe71fec87b31864b57e16db187f098bdd5c50c6993eb406623ea6d7a9cb9ec64fa11e72803703c030b4f47be145c3e91b74f4II4VCAMskvwxOX9gvYk53CpTrD7DRpcSmxHKzhnHg0k=\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"field_office_id\":\"5\",\"position_id\":\"1\",\"status\":\"1\",\"created_at\":\"2021-06-28 19:26:43\",\"updated_at\":\"2021-07-05 08:00:56\",\"deleted_at\":null,\"user_detail_id\":\"1\",\"first_name\":\"Juans\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"suffix\":\"\",\"contact_number\":\"090909\"}', '{\"user_account_id\":\"1\",\"email_address\":\"admin@probation.gov.ph\",\"user_type_id\":\"1\",\"first_name\":\"Juans\",\"middle_name\":\"Dela\",\"last_name\":\"Cruz\",\"contact_number\":\"090909\",\"field_office_id\":\"5\",\"position_id\":\"1\"}'),
(261, 'User closed a meeting', 1, '2021-07-05 08:01:13', '2', ''),
(262, 'User updated transcription', 1, '2021-07-05 08:01:44', 'hello hello', 'hello hellos'),
(263, 'Logged in user', 2, '2021-07-05 20:39:40', '', ''),
(264, 'Logged in user', 1, '2021-07-05 20:39:59', '', ''),
(265, 'User updated meeting', 1, '2021-07-05 21:06:44', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning\",\"schedule_date\":\"2021-06-23\",\"schedule_start\":\"00:00:00\",\"schedule_end\":\"00:00:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:22:45\",\"updated_at\":\"2021-07-04 09:43:10\",\"closed_at\":\"2021-07-04 09:43:10\",\"deleted_at\":null}', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning Sprint Planning Sprint Planning Sprint Planning\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-05 21:06:44pm\"}'),
(266, 'User updated meeting', 1, '2021-07-05 21:08:36', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning Sprint Planning Sprint Planning Sprint Planning\",\"schedule_date\":\"2021-06-23\",\"schedule_start\":\"00:00:00\",\"schedule_end\":\"00:00:00\",\"meeting_password\":\"test\",\"user_account_id\":\"1\",\"created_at\":\"2021-06-24 05:22:45\",\"updated_at\":\"2021-07-05 21:06:44\",\"closed_at\":\"2021-07-04 09:43:10\",\"deleted_at\":null}', '{\"meeting_id\":\"1\",\"meeting_name\":\"Sprint Planning\",\"meeting_password\":\"test\",\"recipients\":[],\"user_account_id\":\"1\",\"updated_at\":\"2021-07-05 21:08:36pm\"}'),
(267, 'Logged in user', 1, '2021-07-06 21:50:23', '', ''),
(268, 'Logged in user', 1, '2021-07-08 15:06:45', '', ''),
(269, 'Inserted transcription', 1, '2021-07-08 18:17:22', '', ''),
(270, 'Inserted transcription', 1, '2021-07-08 18:18:35', '', ''),
(271, 'Inserted transcription', 1, '2021-07-08 18:19:42', '', ''),
(272, 'Inserted transcription', 1, '2021-07-08 18:19:59', '', ''),
(273, 'Logged in user', 1, '2021-07-12 08:38:23', '', ''),
(274, 'User created topic', 1, '2021-07-12 09:45:54', '', ''),
(275, 'User updated a topic', 1, '2021-07-12 17:51:36', '{\"topic_id\":\"1\",\"meeting_id\":\"1\",\"subject_matter\":\"test\",\"summary\":\"test\\ntest\\n\\n\\n\\n123\",\"resolution\":\"123\\n\\n\\ntets\\ntest\\n\\n\",\"created_at\":\"2021-07-12 09:45:54\",\"updated_at\":null,\"deleted_at\":null}', '{\"topic_id\":\"1\",\"meeting_id\":\"1\",\"subject_matter\":\"test\",\"summary\":\"Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\",\"resolution\":\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. \",\"updated_at\":\"2021-07-12 17:51:36pm\"}'),
(276, 'Logged in user', 1, '2021-07-19 13:36:24', '', ''),
(277, 'User opened notification.', 1, '2021-07-19 13:36:38', '11', ''),
(278, 'User opened notification.', 1, '2021-07-19 13:36:42', '5', ''),
(279, 'Logged in user', 1, '2021-07-19 21:49:49', '', ''),
(280, 'Logged in user', 1, '2021-07-19 21:49:52', '', ''),
(281, 'User created meeting', 1, '2021-07-19 21:50:21', '', ''),
(282, 'User joined meeting', 1, '2021-07-19 21:50:24', '', ''),
(283, 'Inserted transcription', 1, '2021-07-19 21:50:28', '', ''),
(284, 'Inserted transcription', 1, '2021-07-19 21:51:04', '', ''),
(285, 'User closed a meeting', 1, '2021-07-19 21:52:17', '6', ''),
(286, 'User updated transcription', 1, '2021-07-19 21:53:31', 'check mic check', 'check mic check asds'),
(287, 'Inserted transcription', 1, '2021-07-19 21:56:26', '', ''),
(288, 'Inserted transcription', 1, '2021-07-19 21:56:36', '', ''),
(289, 'Inserted transcription', 1, '2021-07-19 21:58:28', '', ''),
(290, 'Inserted transcription', 1, '2021-07-19 22:52:50', '', ''),
(291, 'Logged in user', 1, '2021-08-17 07:26:02', '', ''),
(292, 'Logged in user', 1, '2021-08-17 07:27:49', '', ''),
(293, 'User created meeting', 1, '2021-08-17 07:28:19', '', ''),
(294, 'User joined meeting', 1, '2021-08-17 07:28:28', '', ''),
(295, 'Inserted transcription', 1, '2021-08-17 07:28:36', '', ''),
(296, 'Inserted transcription', 1, '2021-08-17 07:28:47', '', ''),
(297, 'User closed a meeting', 1, '2021-08-17 07:30:26', '7', ''),
(298, 'Inserted transcription', 1, '2021-08-17 07:30:38', '', ''),
(299, 'Logged in user', 1, '2021-08-26 18:35:44', '', ''),
(300, 'Inserted transcription', 1, '2021-08-26 18:36:00', '', ''),
(301, 'Logged in user', 1, '2021-09-03 10:50:40', '', ''),
(302, 'Logged in user', 7, '2021-09-03 10:53:12', '', ''),
(303, 'User created meeting', 7, '2021-09-03 10:58:05', '', ''),
(304, 'User joined meeting', 7, '2021-09-03 10:58:12', '', ''),
(305, 'User joined meeting', 1, '2021-09-03 10:59:05', '', ''),
(306, 'Inserted transcription', 1, '2021-09-03 10:59:33', '', ''),
(307, 'User closed a meeting', 1, '2021-09-03 10:59:52', '8', ''),
(308, 'User updated transcription', 1, '2021-09-03 11:00:43', 'test check mic check', 'edited'),
(309, 'Logged in user', 1, '2021-09-09 14:46:10', '', ''),
(310, 'Logged in user', 1, '2021-09-09 14:46:54', '', ''),
(311, 'Logged in user', 6, '2021-09-09 14:51:08', '', ''),
(312, 'User deleted transcription', 1, '2021-09-09 14:54:39', 'edited', '30'),
(313, 'Inserted transcription', 1, '2021-09-09 14:54:58', '', ''),
(314, 'Inserted transcription', 1, '2021-09-09 14:55:11', '', ''),
(315, 'Inserted transcription', 1, '2021-09-09 14:55:32', '', ''),
(316, 'Inserted transcription', 1, '2021-09-09 14:55:39', '', ''),
(317, 'Logged in user', 1, '2021-09-11 14:20:20', '', ''),
(318, 'Logged in user', 1, '2021-09-11 22:37:10', '', ''),
(319, 'Logged in user', 1, '2021-09-12 09:57:29', '', ''),
(320, 'User created meeting', 1, '2021-09-12 10:00:18', '', ''),
(321, 'Logged in user', 1, '2021-09-13 09:08:08', '', ''),
(322, 'Logged in user', 1, '2021-09-13 11:25:35', '', ''),
(323, 'Logged in user', 1, '2021-09-13 11:48:13', '', ''),
(324, 'Logged in user', 1, '2021-09-14 13:11:58', '', ''),
(325, 'Logged in user', 1, '2021-09-14 13:39:45', '', ''),
(326, 'User opened notification.', 1, '2021-09-14 13:40:01', '13', ''),
(327, 'Logged in user', 1, '2021-09-15 21:54:57', '', ''),
(328, 'Logged in user', 1, '2021-09-16 09:40:49', '', ''),
(329, 'Logged in user', 1, '2021-09-18 00:19:33', '', ''),
(330, 'Logged in user', 1, '2021-09-20 19:28:23', '', ''),
(331, 'Logged in user', 1, '2021-09-20 19:39:37', '', ''),
(332, 'Logged in user', 1, '2021-09-20 19:39:38', '', ''),
(333, 'Logged in user', 1, '2021-09-21 11:33:14', '', ''),
(334, 'Logged in user', 1, '2021-09-21 11:36:02', '', ''),
(335, 'Logged in user', 1, '2021-09-21 11:36:46', '', ''),
(336, 'Logged in user', 1, '2021-09-21 11:41:24', '', ''),
(337, 'Logged in user', 1, '2021-09-21 11:43:06', '', ''),
(338, 'Logged in user', 1, '2021-09-21 12:04:46', '', ''),
(339, 'Logged in user', 1, '2021-09-21 12:06:25', '', ''),
(340, 'Logged in user', 8, '2021-09-21 12:09:33', '', ''),
(341, 'Logged in user', 8, '2021-09-21 12:27:52', '', ''),
(342, 'Logged in user', 1, '2021-09-21 21:05:37', '', ''),
(343, 'Logged in user', 8, '2021-09-21 21:06:42', '', ''),
(344, 'Logged in user', 8, '2021-09-21 22:36:10', '', ''),
(345, 'Logged in user', 8, '2021-09-21 22:39:13', '', ''),
(346, 'Logged in user', 8, '2021-09-22 17:41:23', '', ''),
(347, 'User created meeting', 8, '2021-09-22 17:43:20', '', ''),
(348, 'Logged in user', 1, '2021-09-22 18:55:16', '', ''),
(349, 'User created meeting', 1, '2021-09-22 18:55:47', '', ''),
(350, 'User created meeting', 1, '2021-09-22 18:58:10', '', ''),
(351, 'User created meeting', 1, '2021-09-22 19:09:01', '', ''),
(352, 'Logged in user', 1, '2021-09-22 19:25:10', '', ''),
(353, 'User created meeting', 1, '2021-09-22 20:27:29', '', ''),
(354, 'User created meeting', 1, '2021-09-22 20:28:14', '', ''),
(355, 'User opened notification.', 1, '2021-09-22 20:29:54', '22', ''),
(356, 'User created meeting', 1, '2021-09-22 20:38:03', '', ''),
(357, 'User created meeting', 1, '2021-09-22 20:40:30', '', ''),
(358, 'User created meeting', 1, '2021-09-22 20:46:16', '', ''),
(359, 'User created meeting', 1, '2021-09-22 20:47:53', '', ''),
(360, 'User created meeting', 1, '2021-09-22 21:00:05', '', ''),
(361, 'User created meeting', 1, '2021-09-22 21:01:07', '', ''),
(362, 'User created meeting', 1, '2021-09-22 21:01:34', '', '');
INSERT INTO `user_logs` (`user_log_id`, `user_log_description`, `user_account_id`, `created_at`, `old_values`, `new_values`) VALUES
(363, 'User created meeting', 1, '2021-09-22 21:02:47', '', ''),
(364, 'User created meeting', 1, '2021-09-22 21:03:32', '', ''),
(365, 'User created meeting', 1, '2021-09-22 21:04:09', '', ''),
(366, 'User created meeting', 1, '2021-09-22 21:04:58', '', ''),
(367, 'User created meeting', 1, '2021-09-22 21:12:09', '', ''),
(368, 'User created meeting', 1, '2021-09-22 21:17:36', '', ''),
(369, 'User created meeting', 1, '2021-09-22 21:18:34', '', ''),
(370, 'User created meeting', 1, '2021-09-22 21:19:42', '', ''),
(371, 'User created meeting', 1, '2021-09-22 21:21:29', '', ''),
(372, 'User created meeting', 1, '2021-09-22 21:22:05', '', ''),
(373, 'User created meeting', 1, '2021-09-22 21:23:28', '', ''),
(374, 'User created meeting', 1, '2021-09-22 21:24:04', '', ''),
(375, 'User created meeting', 1, '2021-09-22 21:25:16', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `user_types`
--

CREATE TABLE `user_types` (
  `user_type_id` int(11) NOT NULL,
  `user_type_description` varchar(250) NOT NULL,
  `user_type_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_types`
--

INSERT INTO `user_types` (`user_type_id`, `user_type_description`, `user_type_status`) VALUES
(1, 'Admin', 1),
(2, 'User', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `field_office`
--
ALTER TABLE `field_office`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `UK_o5xoxntj5k014e57wp8a705kl` (`NAME`),
  ADD KEY `FK_cnshmm6a7m7j6wqytbs40qss9` (`CHIEF_FIELD_OFFICER_ID`),
  ADD KEY `FK_5ee8vi9likhx60ql002x46tp1` (`REGION`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`meeting_id`);

--
-- Indexes for table `minutes`
--
ALTER TABLE `minutes`
  ADD PRIMARY KEY (`minutes_id`);

--
-- Indexes for table `moderators`
--
ALTER TABLE `moderators`
  ADD PRIMARY KEY (`moderator_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participant_id`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`position_id`);

--
-- Indexes for table `statements`
--
ALTER TABLE `statements`
  ADD PRIMARY KEY (`statement_id`);

--
-- Indexes for table `system_codes`
--
ALTER TABLE `system_codes`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `UK_1syvlxu4eur8d3jgx76gp2igh` (`KEY_`),
  ADD KEY `UK_4i6muu9fsiwimw4d9eps9qbw0` (`CATEGORY_`),
  ADD KEY `UK_648qwue472oj5sex65wciyyc7` (`CREATEDATE`),
  ADD KEY `FK_4aqo8ppoc7qq9fb9ix1dfrbud` (`PARENT_`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`topic_id`);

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
  ADD PRIMARY KEY (`user_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `field_office`
--
ALTER TABLE `field_office`
  MODIFY `ID` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=249;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `meeting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `minutes`
--
ALTER TABLE `minutes`
  MODIFY `minutes_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `moderators`
--
ALTER TABLE `moderators`
  MODIFY `moderator_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `position`
--
ALTER TABLE `position`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `statements`
--
ALTER TABLE `statements`
  MODIFY `statement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `system_codes`
--
ALTER TABLE `system_codes`
  MODIFY `ID` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1834;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `topic_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `user_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_logs`
--
ALTER TABLE `user_logs`
  MODIFY `user_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=376;

--
-- AUTO_INCREMENT for table `user_types`
--
ALTER TABLE `user_types`
  MODIFY `user_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
