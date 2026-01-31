-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2024 at 07:52 AM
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
-- Database: `gamingsociety`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(99) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `event_avenue` varchar(99) DEFAULT NULL,
  `event_image` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `event_date`, `event_time`, `event_avenue`, `event_image`) VALUES
(45, 'LEAGUE OF LEGENDS', '2024-05-17', '13:00:00', 'BLOCK B', '663f002b2f020.jpg'),
(47, 'MOBILE LEGENDS', '2024-05-13', '13:25:00', 'BLOCK Z', '663f00ea51a84.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `merch`
--

CREATE TABLE `merch` (
  `merchid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` mediumtext NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `merch`
--

INSERT INTO `merch` (`merchid`, `name`, `price`, `description`, `image`) VALUES
(27, 'Yone Figure', 77.70, '\"What does one do with an abundance of masks?\"\r\n\r\nOnce a firm believer in honor and duty, Yone\'s death at the hands of his brother Yasuo and subsequent re-awakening from the spirit realm have turned him into something not quite human and not quite demon.\r\n\r\nNow, Yone traverses in search of azakana and new masks to add to his collection, existing solely to cut through the mystery of his newfound life and uncover the truth of his brother\'s actions.\r\n\r\nFeatures:\r\n\r\nExclusive summoner icon\r\nSeries and style numbering\r\nApproximate Dimensions:\r\n\r\nHeight: 4.9 in / 12.5 cm\r\nWidth: 3.1 in / 8 cm\r\nDepth: 3.5 in / 9 cm', '663ef96412546.jpg'),
(28, 'Miss Fortune Figure', 67.70, '\"Anima Squad gets the job done!\"\r\n\r\nIn a world where humankind is on its last legs, Sarah Fortune takes on the title of Anima Squad Commander to push back the Primordians.\r\n\r\nDrive the deep sea threat back where they came from with Miss Fortune\'s dual bunny blasters because this bunny doesn\'t go down without a fight!\r\n\r\nFeatures:\r\n\r\nSpecial edition Anima Squad thematic packaging with gold foiling\r\nExclusive summoner icon\r\nSeries and style numbering', '663ef9f0ae169.jpg'),
(29, 'Baron Figure', 50.60, 'No one is immune from the excitement of Worlds, not even Baron! Dressed to the nines in stunning white, gold, and blue, our limited edition Championship Baron Nashor Figure is at the ready for the ultimate League of Legends competition.\r\n\r\nFeatures:\r\n\r\nSpecial Worlds edition packaging with gold foiling\r\nExclusive summoner icon\r\nSeries and style numbering\r\nApproximate Measurements:\r\n\r\nHeight: 12.5 cm / 4.9 in\r\nWidth: 11.9 cm / 4.7 in\r\nLength: 11 cm / 4.3 in', '663efa2d92202.jpg'),
(30, 'Jack Tew', 0.90, 'a collection for JACK', '663f01b5e4519.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `participant_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `usersID` int(11) DEFAULT NULL,
  `seat_id` int(11) DEFAULT NULL,
  `dateJoined` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`participant_id`, `event_id`, `usersID`, `seat_id`, `dateJoined`) VALUES
(130, 45, 9, 160, '2024-05-11 05:17:21'),
(131, 45, 9, 161, '2024-05-11 05:17:21'),
(132, 45, 9, 162, '2024-05-11 05:17:21'),
(133, 45, 9, 163, '2024-05-11 05:17:21'),
(134, 45, 9, 164, '2024-05-11 05:17:21'),
(135, 47, 9, 165, '2024-05-11 05:24:21'),
(136, 47, 9, 166, '2024-05-11 05:24:21'),
(137, 47, 9, 167, '2024-05-11 05:24:21'),
(138, 47, 9, 168, '2024-05-11 05:24:21'),
(139, 47, 9, 169, '2024-05-11 05:24:21'),
(140, 47, 9, 170, '2024-05-11 05:24:21'),
(141, 47, 9, 171, '2024-05-11 05:24:21'),
(142, 47, 9, 172, '2024-05-11 05:24:21'),
(143, 47, 9, 173, '2024-05-11 05:24:21'),
(144, 47, 9, 174, '2024-05-11 05:24:21'),
(145, 47, 9, 175, '2024-05-11 05:24:21'),
(146, 47, 9, 176, '2024-05-11 05:24:21'),
(147, 47, 9, 177, '2024-05-11 05:24:21'),
(148, 47, 9, 178, '2024-05-11 05:24:21'),
(149, 47, 9, 179, '2024-05-11 05:24:21'),
(150, 47, 9, 180, '2024-05-11 05:24:21'),
(151, 45, 5, 181, '2024-05-11 05:25:28'),
(152, 45, 5, 182, '2024-05-11 05:25:28'),
(153, 45, 5, 183, '2024-05-11 05:25:28'),
(154, 45, 5, 184, '2024-05-11 05:25:28'),
(155, 45, 5, 185, '2024-05-11 05:25:28'),
(156, 45, 5, 186, '2024-05-11 05:25:28'),
(157, 45, 5, 187, '2024-05-11 05:25:28'),
(158, 45, 5, 188, '2024-05-11 05:25:28'),
(159, 45, 5, 189, '2024-05-11 05:25:28'),
(160, 45, 5, 190, '2024-05-11 05:25:28'),
(161, 45, 5, 191, '2024-05-11 05:25:28'),
(162, 45, 5, 192, '2024-05-11 05:25:28'),
(163, 45, 5, 193, '2024-05-11 05:25:28'),
(164, 45, 5, 194, '2024-05-11 05:25:28'),
(165, 45, 5, 195, '2024-05-11 05:25:28'),
(166, 45, 5, 196, '2024-05-11 05:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `seat`
--

CREATE TABLE `seat` (
  `seat_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `usersId` int(11) DEFAULT NULL,
  `seat_number` int(11) DEFAULT NULL,
  `dateBooked` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat`
--

INSERT INTO `seat` (`seat_id`, `event_id`, `usersId`, `seat_number`, `dateBooked`) VALUES
(160, 45, 9, 34, '2024-05-11 05:17:21'),
(161, 45, 9, 35, '2024-05-11 05:17:21'),
(162, 45, 9, 43, '2024-05-11 05:17:21'),
(163, 45, 9, 44, '2024-05-11 05:17:21'),
(164, 45, 9, 45, '2024-05-11 05:17:21'),
(165, 47, 9, 1, '2024-05-11 05:24:21'),
(166, 47, 9, 2, '2024-05-11 05:24:21'),
(167, 47, 9, 3, '2024-05-11 05:24:21'),
(168, 47, 9, 4, '2024-05-11 05:24:21'),
(169, 47, 9, 5, '2024-05-11 05:24:21'),
(170, 47, 9, 6, '2024-05-11 05:24:21'),
(171, 47, 9, 7, '2024-05-11 05:24:21'),
(172, 47, 9, 8, '2024-05-11 05:24:21'),
(173, 47, 9, 14, '2024-05-11 05:24:21'),
(174, 47, 9, 18, '2024-05-11 05:24:21'),
(175, 47, 9, 24, '2024-05-11 05:24:21'),
(176, 47, 9, 28, '2024-05-11 05:24:21'),
(177, 47, 9, 34, '2024-05-11 05:24:21'),
(178, 47, 9, 38, '2024-05-11 05:24:21'),
(179, 47, 9, 44, '2024-05-11 05:24:21'),
(180, 47, 9, 48, '2024-05-11 05:24:21'),
(181, 45, 5, 3, '2024-05-11 05:25:28'),
(182, 45, 5, 4, '2024-05-11 05:25:28'),
(183, 45, 5, 5, '2024-05-11 05:25:28'),
(184, 45, 5, 7, '2024-05-11 05:25:28'),
(185, 45, 5, 8, '2024-05-11 05:25:28'),
(186, 45, 5, 9, '2024-05-11 05:25:28'),
(187, 45, 5, 13, '2024-05-11 05:25:28'),
(188, 45, 5, 15, '2024-05-11 05:25:28'),
(189, 45, 5, 17, '2024-05-11 05:25:28'),
(190, 45, 5, 19, '2024-05-11 05:25:28'),
(191, 45, 5, 23, '2024-05-11 05:25:28'),
(192, 45, 5, 24, '2024-05-11 05:25:28'),
(193, 45, 5, 25, '2024-05-11 05:25:28'),
(194, 45, 5, 27, '2024-05-11 05:25:28'),
(195, 45, 5, 28, '2024-05-11 05:25:28'),
(196, 45, 5, 29, '2024-05-11 05:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `usersId` int(11) NOT NULL,
  `usersName` varchar(128) NOT NULL,
  `usersEmail` varchar(128) NOT NULL,
  `usersUid` varchar(128) NOT NULL,
  `usersPassword` varchar(128) NOT NULL,
  `usersType` varchar(128) DEFAULT NULL,
  `profilePicture` varchar(128) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`usersId`, `usersName`, `usersEmail`, `usersUid`, `usersPassword`, `usersType`, `profilePicture`) VALUES
(5, 'admin', 'admin@gmail.com', 'admin', '$2y$10$monlopID4qRXY9feltk7MOD.PDycClj0dBTP430MDObU5NOeS1Yee', 'admin', '66379fc5c55fc.png'),
(9, 'jee', 'jeeshen3390@gmail.com', 'jees', '$2y$10$42JknunOwjoGbhnJTJJO5u6P6yheDIWloCjukIaHXyJpbnrKUCjKq', 'user', '663efe98e1f40.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `merch`
--
ALTER TABLE `merch`
  ADD PRIMARY KEY (`merchid`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD KEY `participantEventId` (`event_id`),
  ADD KEY `participantSeatId` (`seat_id`),
  ADD KEY `participantUserId` (`usersID`);

--
-- Indexes for table `seat`
--
ALTER TABLE `seat`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `eventId` (`event_id`),
  ADD KEY `eventUserId` (`usersId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`usersId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `merch`
--
ALTER TABLE `merch`
  MODIFY `merchid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `seat`
--
ALTER TABLE `seat`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `usersId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participantEventId` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `participantSeatId` FOREIGN KEY (`seat_id`) REFERENCES `seat` (`seat_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `participantUserId` FOREIGN KEY (`usersID`) REFERENCES `users` (`usersId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `seat`
--
ALTER TABLE `seat`
  ADD CONSTRAINT `eventId` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `eventUserId` FOREIGN KEY (`usersId`) REFERENCES `users` (`usersId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
