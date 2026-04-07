SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Database: `gaming vault`
-- --------------------------------------------------------

-- Drop table if exists (optional)
DROP TABLE IF EXISTS `games`;

-- Create table ready for dynamic inserts
CREATE TABLE `games` (
  `Game_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Game_Name` varchar(255) NOT NULL,
  `Platform` enum('Pc','Mobile','console') NOT NULL DEFAULT 'Pc',
  `genre` varchar(255) DEFAULT NULL,
  `release_year` int(4) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `games_played` enum('Completed','Not Completed','In Progress') NOT NULL DEFAULT 'Not Completed',
  PRIMARY KEY (`Game_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;