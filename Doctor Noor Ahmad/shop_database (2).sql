-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 19, 2024 at 10:08 AM
-- Server version: 5.7.21
-- PHP Version: 5.6.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `addnewpoor`
--

DROP TABLE IF EXISTS `addnewpoor`;
CREATE TABLE IF NOT EXISTS `addnewpoor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(90) DEFAULT NULL,
  `jans_name` varchar(100) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `gives` int(11) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `addnewpoor`
--

INSERT INTO `addnewpoor` (`id`, `name`, `jans_name`, `qty`, `price`, `gives`, `phone`) VALUES
(1, 'Ú«Ù„ Ø§ØºØ§', 'Mobiles', 10, 20000, 5000, '0703416305'),
(2, 'Manif Fardin', 'note book', 50, 8, 200, '0703416305'),
(3, 'Sami ullah', 'paracetamol', 12, 10, 20, '0703416305');

-- --------------------------------------------------------

--
-- Stand-in structure for view `addnewpoors`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `addnewpoors`;
CREATE TABLE IF NOT EXISTS `addnewpoors` (
`id` int(11)
,`name` varchar(90)
,`jans_name` varchar(100)
,`qty` int(11)
,`price` int(11)
,`gives` int(11)
,`Total` bigint(21)
,`phone` varchar(25)
);

-- --------------------------------------------------------

--
-- Table structure for table `ajnaas`
--

DROP TABLE IF EXISTS `ajnaas`;
CREATE TABLE IF NOT EXISTS `ajnaas` (
  `jans_id` int(11) NOT NULL AUTO_INCREMENT,
  `jans_name` varchar(200) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quility` varchar(100) DEFAULT NULL,
  `location` varchar(90) DEFAULT NULL,
  PRIMARY KEY (`jans_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ajnaas`
--

INSERT INTO `ajnaas` (`jans_id`, `jans_name`, `qty`, `price`, `quility`, `location`) VALUES
(1, 'Mobile', 4, 10000, 'Hight Quility', 'Dobui'),
(2, 'Computer', 10, 5000, 'Highest', 'Helmand Afghanistan');

-- --------------------------------------------------------

--
-- Stand-in structure for view `ajnasses`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `ajnasses`;
CREATE TABLE IF NOT EXISTS `ajnasses` (
`jans_id` int(11)
,`jans_name` varchar(200)
,`qty` int(11)
,`price` int(11)
,`Total` bigint(21)
,`quility` varchar(100)
,`location` varchar(90)
);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `userName` varchar(40) DEFAULT NULL,
  `passwords` varchar(40) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`userName`, `passwords`) VALUES
('admin', 'admin'),
('finance', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

DROP TABLE IF EXISTS `notes`;
CREATE TABLE IF NOT EXISTS `notes` (
  `notes_id` int(11) NOT NULL AUTO_INCREMENT,
  `note` varchar(255) DEFAULT NULL,
  `noteDate` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`notes_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`notes_id`, `note`, `noteDate`) VALUES
(1, 'Hello today i want to meet with master Esmat ullah Afghan He is The CEO of awcc ', '2024-06-14'),
(2, 'Ù†Ù† Ø¯Ø®ÛŒØ±Ù‡ Ø³Ø±Ù‡ Ø¯ Ø®Ø§Ø±Ø¬ÛŒ Ù¾Ù„Ø§ÙˆÙ‡ Ø³Ø±Ù‡ Ø¯ Ú©Ø§Ø±ÙˆØ¨Ø§Ø± Ù¾Ù‡ Ù‡Ú«Ù„Ù‡ Ù…Ù„Ø§Ù‚Ø§Øª', '2024-07-24');

-- --------------------------------------------------------

--
-- Table structure for table `productinformation`
--

DROP TABLE IF EXISTS `productinformation`;
CREATE TABLE IF NOT EXISTS `productinformation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `productName` varchar(100) DEFAULT NULL,
  `productQty` int(11) DEFAULT NULL,
  `productPrice` int(11) DEFAULT NULL,
  `datas` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `productinformation`
--

INSERT INTO `productinformation` (`id`, `productName`, `productQty`, `productPrice`, `datas`) VALUES
(1, 'Mobile', 5, 40000, '2024-05-05 07:00:00'),
(2, 'Computer', 10, 5000, '2024-05-09 07:00:00'),
(3, 'Chair', 10, 120, '2024-05-13 07:00:00'),
(4, 'NoteBook', 120, 10, '2024-06-14 07:00:00'),
(5, 'Kolar', 5, 1200, '2024-07-24 07:00:00');

-- --------------------------------------------------------

--
-- Stand-in structure for view `productinformations`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `productinformations`;
CREATE TABLE IF NOT EXISTS `productinformations` (
`id` int(11)
,`productName` varchar(100)
,`productQty` int(11)
,`productPrice` int(11)
,`Total` bigint(21)
,`datas` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `usersinformation`
--

DROP TABLE IF EXISTS `usersinformation`;
CREATE TABLE IF NOT EXISTS `usersinformation` (
  `userId` int(11) NOT NULL AUTO_INCREMENT,
  `userName` varchar(60) DEFAULT NULL,
  `userLastName` varchar(80) DEFAULT NULL,
  `userFatherName` varchar(80) DEFAULT NULL,
  `userPhone` varchar(80) DEFAULT NULL,
  `userLocation` varchar(80) DEFAULT NULL,
  `userImage` text,
  `userJob` varchar(80) DEFAULT NULL,
  `userSalary` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`userId`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `usersinformation`
--

INSERT INTO `usersinformation` (`userId`, `userName`, `userLastName`, `userFatherName`, `userPhone`, `userLocation`, `userImage`, `userJob`, `userSalary`) VALUES
(1, 'Ahsan ullah', 'Afghan', 'zabi ullah', '0703416305', 'helmand Afghanistan', 'image/kl.jpg', 'leader', '40000'),
(2, 'Gull Agha', 'Sahaar', 'Haji Mirza', '0706480409', 'Helmand Basharan', 'image/g.jpg', 'Ù…Ù†Ø´ÛŒ', '4000');

-- --------------------------------------------------------

--
-- Structure for view `addnewpoors`
--
DROP TABLE IF EXISTS `addnewpoors`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `addnewpoors`  AS  select `addnewpoor`.`id` AS `id`,`addnewpoor`.`name` AS `name`,`addnewpoor`.`jans_name` AS `jans_name`,`addnewpoor`.`qty` AS `qty`,`addnewpoor`.`price` AS `price`,`addnewpoor`.`gives` AS `gives`,(`addnewpoor`.`qty` * `addnewpoor`.`price`) AS `Total`,`addnewpoor`.`phone` AS `phone` from `addnewpoor` ;

-- --------------------------------------------------------

--
-- Structure for view `ajnasses`
--
DROP TABLE IF EXISTS `ajnasses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ajnasses`  AS  select `ajnaas`.`jans_id` AS `jans_id`,`ajnaas`.`jans_name` AS `jans_name`,`ajnaas`.`qty` AS `qty`,`ajnaas`.`price` AS `price`,(`ajnaas`.`qty` * `ajnaas`.`price`) AS `Total`,`ajnaas`.`quility` AS `quility`,`ajnaas`.`location` AS `location` from `ajnaas` ;

-- --------------------------------------------------------

--
-- Structure for view `productinformations`
--
DROP TABLE IF EXISTS `productinformations`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `productinformations`  AS  select `productinformation`.`id` AS `id`,`productinformation`.`productName` AS `productName`,`productinformation`.`productQty` AS `productQty`,`productinformation`.`productPrice` AS `productPrice`,(`productinformation`.`productQty` * `productinformation`.`productPrice`) AS `Total`,`productinformation`.`datas` AS `datas` from `productinformation` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
