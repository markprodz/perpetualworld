-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2023 at 10:30 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `testing`
--

-- --------------------------------------------------------

--
-- Table structure for table `review_table`
--

CREATE TABLE `review_table` (
  `review_id` int(11) NOT NULL,
  `user_name` varchar(200) NOT NULL,
  `user_rating` int(1) NOT NULL,
  `user_review` text NOT NULL,
  `datetime` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `review_table`
--

INSERT INTO `review_table` (`review_id`, `user_name`, `user_rating`, `user_review`, `datetime`) VALUES
(20, 'Mark Prodz', 4, 'This is Such a great game.', 1672895843),
(21, 'benz Labonete', 2, 'the graphics is very good i hope i can play it in a higher specs computer.', 1672895906),
(22, 'Riz Zapansa', 4, 'wow. It is such a good game with fun adventures.', 1672895969),
(23, 'Ryan Figueroa', 3, 'I will recommend this game to my friends.', 1672896021),
(24, 'Sherwin villagracia', 5, 'this game is very helpful in the Environment.', 1672896128),
(25, 'Roniel Ecube', 5, 'such a great rPG makes my free time more exciting.', 1672896202),
(26, 'Misuelo eldilyn', 5, 'wow. im so amazed with this RPG.', 1672896259),
(27, 'rengie decena', 1, 'the previous version is so lag. but the updated game is good for me.', 1672896355),
(28, 'Patricia Ramos', 5, 'I really enjoy playing this RPG, gives me more knowledge about our world specially in our environment.', 1672896524),
(31, 'mark prodz', 4, 'ow shi mic drop', 1672910907);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `review_table`
--
ALTER TABLE `review_table`
  ADD PRIMARY KEY (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `review_table`
--
ALTER TABLE `review_table`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
