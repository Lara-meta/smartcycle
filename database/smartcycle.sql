-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2026 at 03:08 AM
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
-- Database: `smartcycle`
--

-- --------------------------------------------------------

--
-- Table structure for table `badge`
--

CREATE TABLE `badge` (
  `BadgeID` int(11) NOT NULL,
  `BadgeName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `ThresholdWeight` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `badge`
--

INSERT INTO `badge` (`BadgeID`, `BadgeName`, `Description`, `ThresholdWeight`) VALUES
(1, 'First Drop', 'Logged your first recycling activity', 0.1),
(2, 'Green Starter', 'Recycled 5kg total', 5),
(3, 'Eco Warrior', 'Recycled 20kg total', 20),
(4, 'Campus Champion', 'Recycled 50kg total', 50);

-- --------------------------------------------------------

--
-- Table structure for table `campaign`
--

CREATE TABLE `campaign` (
  `CampaignID` int(11) NOT NULL,
  `CoordinatorID` int(11) DEFAULT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `StartDate` date DEFAULT NULL,
  `EndDate` date DEFAULT NULL,
  `TargetWeight` float DEFAULT NULL,
  `Status` enum('draft','active','completed') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `campaign`
--

INSERT INTO `campaign` (`CampaignID`, `CoordinatorID`, `Title`, `Description`, `StartDate`, `EndDate`, `TargetWeight`, `Status`) VALUES
(1, 3, 'Plastic Free July', 'Collect and recycle as much plastic as possible during July.', '2026-07-01', '2026-07-31', 150, 'active'),
(2, 3, 'Metal Collection Drive', 'Campus-wide aluminium and metal recycling drive.', '2026-07-10', '2026-07-20', 80, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_participation`
--

CREATE TABLE `campaign_participation` (
  `CampaignID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `DateJoined` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `campaign_participation`
--

INSERT INTO `campaign_participation` (`CampaignID`, `UserID`, `DateJoined`) VALUES
(1, 1, '2026-07-01'),
(2, 1, '2026-07-10');

-- --------------------------------------------------------

--
-- Table structure for table `hub_inventory`
--

CREATE TABLE `hub_inventory` (
  `InventoryID` int(11) NOT NULL,
  `HubID` int(11) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `CurrentWeight` float DEFAULT 0,
  `LastUpdated` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `hub_inventory`
--

INSERT INTO `hub_inventory` (`InventoryID`, `HubID`, `CategoryID`, `CurrentWeight`, `LastUpdated`) VALUES
(1, 1, 1, 45.5, '2026-07-23 16:25:42'),
(2, 1, 2, 12, '2026-07-23 16:25:42'),
(3, 1, 3, 30, '2026-07-23 16:25:42'),
(4, 2, 1, 20, '2026-07-23 16:25:42'),
(5, 2, 4, 8.5, '2026-07-23 16:25:42'),
(6, 3, 2, 15, '2026-07-23 16:25:42'),
(7, 3, 3, 22, '2026-07-23 16:25:42');

-- --------------------------------------------------------

--
-- Table structure for table `material_category`
--

CREATE TABLE `material_category` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `material_category`
--

INSERT INTO `material_category` (`CategoryID`, `CategoryName`, `Description`) VALUES
(1, 'Plastic', 'PET bottles, packaging films, containers'),
(2, 'Aluminium', 'Cans, foil, scrap metal'),
(3, 'Paper', 'Newspapers, cardboard, office paper'),
(4, 'Glass', 'Bottles, jars, broken glass'),
(5, 'E-waste', 'Electronics, batteries, cables');

-- --------------------------------------------------------

--
-- Table structure for table `recycling_activity`
--

CREATE TABLE `recycling_activity` (
  `ActivityID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `HubID` int(11) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `Weight` float NOT NULL,
  `Description` text DEFAULT NULL,
  `PhotoPath` varchar(255) DEFAULT NULL,
  `DateLogged` date NOT NULL,
  `Status` enum('pending','verified','rejected') DEFAULT 'pending',
  `VerifiedBy` int(11) DEFAULT NULL,
  `VerifiedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `recycling_activity`
--

INSERT INTO `recycling_activity` (`ActivityID`, `UserID`, `HubID`, `CategoryID`, `Weight`, `Description`, `PhotoPath`, `DateLogged`, `Status`, `VerifiedBy`, `VerifiedDate`) VALUES
(1, 1, 1, 1, 2.5, NULL, NULL, '2026-07-01', 'verified', 2, '2026-07-02'),
(2, 1, 2, 2, 1, NULL, NULL, '2026-07-03', 'verified', 2, '2026-07-04'),
(3, 1, 1, 3, 3, NULL, NULL, '2026-07-05', 'pending', NULL, NULL),
(4, 1, 3, 4, 0.5, NULL, NULL, '2026-07-06', 'rejected', 2, '2026-07-07');

-- --------------------------------------------------------

--
-- Table structure for table `recycling_hub`
--

CREATE TABLE `recycling_hub` (
  `HubID` int(11) NOT NULL,
  `HubName` varchar(100) NOT NULL,
  `Location` varchar(255) DEFAULT NULL,
  `Capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `recycling_hub`
--

INSERT INTO `recycling_hub` (`HubID`, `HubName`, `Location`, `Capacity`) VALUES
(1, 'B2 Student Centre Hub', 'Block B2 Ground Floor', 500),
(2, 'Library Hub', 'Library Main Entrance', 300),
(3, 'Cafeteria Hub', 'Main Cafeteria Side Door', 400);

-- --------------------------------------------------------

--
-- Table structure for table `tutorial_comment`
--

CREATE TABLE `tutorial_comment` (
  `CommentID` int(11) NOT NULL,
  `TutorialID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `CommentText` text DEFAULT NULL,
  `Rating` int(11) DEFAULT NULL CHECK (`Rating` between 1 and 5),
  `DatePosted` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tutorial_comment`
--

INSERT INTO `tutorial_comment` (`CommentID`, `TutorialID`, `UserID`, `CommentText`, `Rating`, `DatePosted`) VALUES
(1, 1, 2, 'Really easy to follow, great for beginners!', 5, '2026-07-23 16:25:42'),
(2, 1, 3, 'Loved this project, made three of them.', 4, '2026-07-23 16:25:42'),
(3, 2, 4, 'Took me longer than expected but worth it.', 4, '2026-07-23 16:25:42');

-- --------------------------------------------------------

--
-- Table structure for table `upcycling_tutorial`
--

CREATE TABLE `upcycling_tutorial` (
  `TutorialID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `DifficultyLevel` enum('easy','medium','hard') DEFAULT NULL,
  `EstimatedTimeMinutes` int(11) DEFAULT NULL,
  `DateSubmitted` date DEFAULT curdate(),
  `Status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `upcycling_tutorial`
--

INSERT INTO `upcycling_tutorial` (`TutorialID`, `UserID`, `Title`, `Description`, `DifficultyLevel`, `EstimatedTimeMinutes`, `DateSubmitted`, `Status`) VALUES
(1, 1, 'Plastic Bottle Planter', 'Turn old plastic bottles into beautiful plant pots for your dorm room.', 'easy', 30, '2026-07-23', 'approved'),
(2, 1, 'Cardboard Desk Organiser', 'Use old cardboard boxes to build a desk organiser with compartments.', 'medium', 60, '2026-07-23', 'approved'),
(3, 1, 'Aluminium Can Wind Chime', 'Create a decorative wind chime from empty aluminium cans.', 'hard', 90, '2026-07-23', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `ProfilePhoto` varchar(255) DEFAULT NULL,
  `Role` enum('general_user','verifier','coordinator','admin') NOT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`UserID`, `Name`, `Email`, `Password`, `Role`, `CreatedAt`) VALUES
(1, 'Huraima Hassan', 'huraima@gmail.com', 'huraima123', 'general_user', '2026-07-23 16:24:35'),
(2, 'Manisha Shanker', 'manisha@gmail.com', 'manisha123', 'verifier', '2026-07-23 16:24:35'),
(3, 'Daneestha Sunderaj', 'daneestha@gmail.com', 'daneestha123', 'coordinator', '2026-07-23 16:24:35'),
(4, 'Yin Nwe Oo', 'yin@gmail.com', 'yin123', 'admin', '2026-07-23 16:24:35'),
(5, 'lara', 'lara@test.com', '$2y$10$FCiirCfYXVr6UnWWOSTS1e1lTRy8ubn252FTH/rZmCVFuL3OZ6xDG', 'general_user', '2026-07-23 19:05:43'),
(6, 'huraima', 'huraima1@gmail.com', '$2y$10$qWnSspkabHhjn5nozpgTDuTu.pEGdVvbmIGymveD88kqhoYEL0yfW', 'general_user', '2026-08-03 01:36:59');

-- --------------------------------------------------------

--
-- Table structure for table `user_badge`
--

CREATE TABLE `user_badge` (
  `UserID` int(11) NOT NULL,
  `BadgeID` int(11) NOT NULL,
  `DateEarned` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user_badge`
--

INSERT INTO `user_badge` (`UserID`, `BadgeID`, `DateEarned`) VALUES
(1, 1, '2026-07-01'),
(1, 2, '2026-07-05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `badge`
--
ALTER TABLE `badge`
  ADD PRIMARY KEY (`BadgeID`);

--
-- Indexes for table `campaign`
--
ALTER TABLE `campaign`
  ADD PRIMARY KEY (`CampaignID`),
  ADD KEY `CoordinatorID` (`CoordinatorID`);

--
-- Indexes for table `campaign_participation`
--
ALTER TABLE `campaign_participation`
  ADD PRIMARY KEY (`CampaignID`,`UserID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `hub_inventory`
--
ALTER TABLE `hub_inventory`
  ADD PRIMARY KEY (`InventoryID`),
  ADD KEY `HubID` (`HubID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `material_category`
--
ALTER TABLE `material_category`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `recycling_activity`
--
ALTER TABLE `recycling_activity`
  ADD PRIMARY KEY (`ActivityID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `HubID` (`HubID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `VerifiedBy` (`VerifiedBy`);

--
-- Indexes for table `recycling_hub`
--
ALTER TABLE `recycling_hub`
  ADD PRIMARY KEY (`HubID`);

--
-- Indexes for table `tutorial_comment`
--
ALTER TABLE `tutorial_comment`
  ADD PRIMARY KEY (`CommentID`),
  ADD KEY `TutorialID` (`TutorialID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `upcycling_tutorial`
--
ALTER TABLE `upcycling_tutorial`
  ADD PRIMARY KEY (`TutorialID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `user_badge`
--
ALTER TABLE `user_badge`
  ADD PRIMARY KEY (`UserID`,`BadgeID`),
  ADD KEY `BadgeID` (`BadgeID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `badge`
--
ALTER TABLE `badge`
  MODIFY `BadgeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `campaign`
--
ALTER TABLE `campaign`
  MODIFY `CampaignID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hub_inventory`
--
ALTER TABLE `hub_inventory`
  MODIFY `InventoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `material_category`
--
ALTER TABLE `material_category`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `recycling_activity`
--
ALTER TABLE `recycling_activity`
  MODIFY `ActivityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `recycling_hub`
--
ALTER TABLE `recycling_hub`
  MODIFY `HubID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tutorial_comment`
--
ALTER TABLE `tutorial_comment`
  MODIFY `CommentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `upcycling_tutorial`
--
ALTER TABLE `upcycling_tutorial`
  MODIFY `TutorialID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaign`
--
ALTER TABLE `campaign`
  ADD CONSTRAINT `campaign_ibfk_1` FOREIGN KEY (`CoordinatorID`) REFERENCES `user` (`UserID`);

--
-- Constraints for table `campaign_participation`
--
ALTER TABLE `campaign_participation`
  ADD CONSTRAINT `campaign_participation_ibfk_1` FOREIGN KEY (`CampaignID`) REFERENCES `campaign` (`CampaignID`),
  ADD CONSTRAINT `campaign_participation_ibfk_2` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`);

--
-- Constraints for table `hub_inventory`
--
ALTER TABLE `hub_inventory`
  ADD CONSTRAINT `hub_inventory_ibfk_1` FOREIGN KEY (`HubID`) REFERENCES `recycling_hub` (`HubID`),
  ADD CONSTRAINT `hub_inventory_ibfk_2` FOREIGN KEY (`CategoryID`) REFERENCES `material_category` (`CategoryID`);

--
-- Constraints for table `recycling_activity`
--
ALTER TABLE `recycling_activity`
  ADD CONSTRAINT `recycling_activity_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`),
  ADD CONSTRAINT `recycling_activity_ibfk_2` FOREIGN KEY (`HubID`) REFERENCES `recycling_hub` (`HubID`),
  ADD CONSTRAINT `recycling_activity_ibfk_3` FOREIGN KEY (`CategoryID`) REFERENCES `material_category` (`CategoryID`),
  ADD CONSTRAINT `recycling_activity_ibfk_4` FOREIGN KEY (`VerifiedBy`) REFERENCES `user` (`UserID`);

--
-- Constraints for table `tutorial_comment`
--
ALTER TABLE `tutorial_comment`
  ADD CONSTRAINT `tutorial_comment_ibfk_1` FOREIGN KEY (`TutorialID`) REFERENCES `upcycling_tutorial` (`TutorialID`),
  ADD CONSTRAINT `tutorial_comment_ibfk_2` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`);

--
-- Constraints for table `upcycling_tutorial`
--
ALTER TABLE `upcycling_tutorial`
  ADD CONSTRAINT `upcycling_tutorial_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`);

--
-- Constraints for table `user_badge`
--
ALTER TABLE `user_badge`
  ADD CONSTRAINT `user_badge_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`),
  ADD CONSTRAINT `user_badge_ibfk_2` FOREIGN KEY (`BadgeID`) REFERENCES `badge` (`BadgeID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
