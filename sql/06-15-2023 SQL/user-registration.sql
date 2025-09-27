-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2023 at 08:34 PM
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
-- Database: `user-registration`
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
(34, 'Riz Zapansa', 3, 'Great game, i wish it will have more game chapters.', 1672938882),
(42, 'mark prodz', 5, 'This game is very awesome and the graphics are great!', 1686677059);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_member`
--

CREATE TABLE `tbl_member` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(200) NOT NULL,
  `email` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_member`
--

INSERT INTO `tbl_member` (`id`, `username`, `password`, `email`, `create_at`) VALUES
(1, 'mark prodz', '$2y$10$xeBEc30n7GEUuzUtR93wAOMqQKl2iVuz3FH4Bwb0XAS5SOPQhBoLq', 'markprodz7pro@gmail.com', '2022-11-08 08:51:04'),
(2, 'Riz Zapansa', '$2y$10$F7N7aFtyesx8V63mBmUVI.wkxA85eH5PeNIub004SQyNah7aLsg1m', 'ZapansaRiz@email.com', '2023-01-05 09:43:24'),
(4, 'benz lab', '$2y$10$/mbTHpvQyRn3SRkeAlTzN.NgIpBtle9/AvGcprjiFO65lUpq9znuq', 'benzlab@gmail.com', '2023-03-18 07:57:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `review_table`
--
ALTER TABLE `review_table`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `tbl_member`
--
ALTER TABLE `tbl_member`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `review_table`
--
ALTER TABLE `review_table`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_member`
--
ALTER TABLE `tbl_member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
