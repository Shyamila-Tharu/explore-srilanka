-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 17, 2026 at 09:34 AM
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
-- Database: `explore_srilanka_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cultural_events`
--

CREATE TABLE IF NOT EXISTS `cultural_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `status` varchar(50) DEFAULT 'upcoming',
  `day` int(11) NOT NULL DEFAULT 1,
  `month` varchar(10) NOT NULL,
  `duration` varchar(10) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT 'images/maligawa.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cultural_events`
--

INSERT INTO `cultural_events` (`id`, `name`, `category`, `status`, `day`, `month`, `duration`, `location`, `description`, `image`, `created_at`) VALUES
(1, 'Kandy Esala Perahera', 'religious', 'upcoming', 10, 'Aug', '10 Days', 'Kandy', 'The Festival of the Tooth is a grand festival celebrated with elegant costumes and traditional dances.', 'images/maligawa.jpg', '2026-05-15 15:32:14'),
(2, 'Tai Pongal Festival', 'festival', 'upcoming', 14, 'Jan', '1 Day', 'Colombo', 'A traditional Tamil harvest festival dedicated to the Sun God.', 'images/hero-sri-lanka.jpg', '2026-05-15 15:32:14');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
