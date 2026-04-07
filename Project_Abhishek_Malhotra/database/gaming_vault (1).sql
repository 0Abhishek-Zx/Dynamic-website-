-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 02:34 AM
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
-- Database: `gaming vault`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `Game_Id` int(11) NOT NULL,
  `Game_Name` varchar(255) NOT NULL,
  `Platform` enum('Pc','Mobile','console','') NOT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL,
  `rating` decimal(10,0) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `games_played` enum('Completed','Not Completed','In Progress') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`Game_Id`, `Game_Name`, `Platform`, `genre`, `release_year`, `rating`, `photo_path`, `games_played`) VALUES
(23, 'Honkai Impact 3rd', 'Pc', 'Action, Adventure, RPG, Free To Play', 2004, 4, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1671200/header.jpg?t=1750911481', 'Completed'),
(24, 'God of War Ragnarök', 'Pc', 'Action, Adventure, RPG', 2007, 7, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2322010/header.jpg?t=1750909504', 'Completed'),
(28, 'Black Myth: Wukong', 'Pc', 'Action, Adventure, RPG', 2023, 6, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2358720/header.jpg?t=1749182199', 'Completed'),
(29, 'SILENT HILL 2', 'Pc', 'Action, Adventure', 2024, 6, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2124490/header.jpg?t=1744248682', 'Completed'),
(31, 'Digimon Story Cyber Sleuth: Complete Edition', 'Pc', 'RPG', 2005, 6, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1042550/header.jpg?t=1718968953', 'Completed'),
(44, 'Asphalt Legends', 'console', 'Action, Adventure, Racing, Sports, Free To Play', 2022, 9, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1815780/ca3f877d7025d41dbba839f75b422e8101e8978f/header_alt_assets_0.jpg?t=1753713838', 'In Progress'),
(45, 'ONE PIECE Bounty Rush', 'Pc', 'Action, Free To Play', 2024, 8, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2918150/header.jpg?t=1749691413', 'Not Completed'),
(46, 'HITMAN World of Assassination', 'Mobile', 'Action, Adventure', 2022, 6, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1659040/3b6274a8341565597f41ab756285f56a20d99b5e/header_alt_assets_10.jpg?t=1753373761', 'In Progress'),
(47, 'Call of Duty®: Modern Warfare® II', 'Pc', 'Action', 2022, 7, 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/3595230/ce4d5e53b36cb9d3c4309d1df72bf8663bbbc7ef/header.jpg?t=1753807694', 'In Progress');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`Game_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `Game_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
