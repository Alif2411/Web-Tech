-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 28, 2025 at 05:01 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `EmployeeManagement`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcement`
--

CREATE TABLE `Announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Content` text NOT NULL,
  `PublishDate` datetime DEFAULT current_timestamp(),
  `E_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Announcement`
--

INSERT INTO `Announcement` (`AnnouncementID`, `Title`, `Content`, `PublishDate`, `E_ID`) VALUES
(1, 'Office Closure', 'The office will be closed next Monday for maintenance.', '2025-06-14 16:03:19', 1),
(2, 'New Health Benefits', 'We are introducing new health benefits starting next month. Details to follow.', '2025-06-14 16:03:19', 1),
(3, 'Holiday Party', 'Join us for the annual holiday party on December 15th at 6 PM in the main hall.', '2025-06-14 16:03:19', 1),
(4, 'alif', 'asddf', '2025-06-26 09:05:07', 1);

-- --------------------------------------------------------

--
-- Table structure for table `Employee`
--

CREATE TABLE `Employee` (
  `E_ID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `PhoneNumber` varchar(20) DEFAULT NULL,
  `Designation` varchar(50) DEFAULT NULL,
  `ManagerID` int(11) DEFAULT NULL,
  `UID` int(11) DEFAULT NULL,
  `IsHR` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Employee`
--

INSERT INTO `Employee` (`E_ID`, `FullName`, `Address`, `Email`, `PhoneNumber`, `Designation`, `ManagerID`, `UID`, `IsHR`) VALUES
(1, 'Alif Al Sufian', 'Dakshinkhan,Dhaka', 'alif241101@gmail.com', '01978523855', 'HR', NULL, 1, 1),
(2, 'Khalid', 'Dhaka', 'khalid1@gmail.com', '12345678910', 'Manager', NULL, 2, 0),
(3, 'Niamul', 'Dhaka', 'ni@ni.com', '01234567890', 'HR', NULL, 3, 0),
(4, 'amtaz', 'mirpur', 'am@am.com', '01234567890', 'Manager', NULL, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `LeaveRequest`
--

CREATE TABLE `LeaveRequest` (
  `LeaveRequestID` int(11) NOT NULL,
  `E_ID` int(11) NOT NULL,
  `LeaveTypeID` int(11) NOT NULL,
  `LeaveStart` date NOT NULL,
  `LeaveEnd` date NOT NULL,
  `Status` varchar(20) DEFAULT NULL,
  `Comment` text DEFAULT NULL,
  `DecisionDate` datetime DEFAULT NULL,
  `RequestDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `LeaveRequest`
--

INSERT INTO `LeaveRequest` (`LeaveRequestID`, `E_ID`, `LeaveTypeID`, `LeaveStart`, `LeaveEnd`, `Status`, `Comment`, `DecisionDate`, `RequestDate`) VALUES
(1, 1, 2, '2025-06-16', '2025-06-17', 'Approved', 'I have severe headache for sometime so i have to see a doctor and take rest.', '2025-06-14 15:51:31', '2025-06-14 16:14:48'),
(2, 1, 3, '2025-06-27', '2025-06-28', 'Approved', 'aprove me please', '2025-06-26 09:04:46', '2025-06-26 09:04:29'),
(3, 1, 7, '2025-06-27', '2025-06-27', 'Approved', 'drug dealing', '2025-06-26 13:56:29', '2025-06-26 13:56:07');

-- --------------------------------------------------------

--
-- Table structure for table `LeaveType`
--

CREATE TABLE `LeaveType` (
  `LeaveTypeID` int(11) NOT NULL,
  `LeaveTypeName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `LeaveType`
--

INSERT INTO `LeaveType` (`LeaveTypeID`, `LeaveTypeName`) VALUES
(1, 'Vacation'),
(2, 'Sick Leave'),
(3, 'Personal Leave'),
(4, 'Bereavement Leave'),
(5, 'Maternity Leave'),
(6, 'Paternity Leave'),
(7, 'Jury Duty');

-- --------------------------------------------------------

--
-- Table structure for table `User`
--

CREATE TABLE `User` (
  `UID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Status` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `User`
--

INSERT INTO `User` (`UID`, `Username`, `Password`, `Status`) VALUES
(1, 'alif', '$2y$10$KOSVibdg4wVVFukE8.DsWOreRgIrRYgTs2Gx1NpPFFv8/FFw9iCKK', 'Approved'),
(2, 'khalid', '$2y$10$nIZDnQiB/zT2.qsw1rqNue9m1XOg4h0Dw7Frh.Ki.T1633K/4WXx6', 'Approved'),
(3, 'niamul', '$2y$10$yoh0TKLBtvvzg8ZTISGTX.lgaTbf7B8amXs0aogHifkBYJMmVgE/C', 'Approved'),
(4, 'amtaz', '$2y$10$HdQvC2w0MYHEi44v9fvFduIkQzgY8oSf6MBQ7lT8/wZle9m/4O0fG', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD PRIMARY KEY (`AnnouncementID`),
  ADD KEY `E_ID` (`E_ID`);

--
-- Indexes for table `Employee`
--
ALTER TABLE `Employee`
  ADD PRIMARY KEY (`E_ID`),
  ADD KEY `ManagerID` (`ManagerID`),
  ADD KEY `UID` (`UID`);

--
-- Indexes for table `LeaveRequest`
--
ALTER TABLE `LeaveRequest`
  ADD PRIMARY KEY (`LeaveRequestID`),
  ADD KEY `E_ID` (`E_ID`),
  ADD KEY `LeaveTypeID` (`LeaveTypeID`);

--
-- Indexes for table `LeaveType`
--
ALTER TABLE `LeaveType`
  ADD PRIMARY KEY (`LeaveTypeID`);

--
-- Indexes for table `User`
--
ALTER TABLE `User`
  ADD PRIMARY KEY (`UID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcement`
--
ALTER TABLE `Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Employee`
--
ALTER TABLE `Employee`
  MODIFY `E_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `LeaveRequest`
--
ALTER TABLE `LeaveRequest`
  MODIFY `LeaveRequestID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `LeaveType`
--
ALTER TABLE `LeaveType`
  MODIFY `LeaveTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `User`
--
ALTER TABLE `User`
  MODIFY `UID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD CONSTRAINT `announcement_ibfk_1` FOREIGN KEY (`E_ID`) REFERENCES `Employee` (`E_ID`);

--
-- Constraints for table `Employee`
--
ALTER TABLE `Employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`ManagerID`) REFERENCES `Employee` (`E_ID`),
  ADD CONSTRAINT `employee_ibfk_2` FOREIGN KEY (`UID`) REFERENCES `User` (`UID`);

--
-- Constraints for table `LeaveRequest`
--
ALTER TABLE `LeaveRequest`
  ADD CONSTRAINT `leaverequest_ibfk_1` FOREIGN KEY (`E_ID`) REFERENCES `Employee` (`E_ID`),
  ADD CONSTRAINT `leaverequest_ibfk_2` FOREIGN KEY (`LeaveTypeID`) REFERENCES `LeaveType` (`LeaveTypeID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
