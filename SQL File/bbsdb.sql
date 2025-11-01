-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 09:17 AM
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
-- Database: `bbsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `firstname`, `lastname`, `email`, `contact`, `message`) VALUES
(3, 'MITESH', 'JOGANI', 'Mitesh14@gmail.com', '1234567890', 'good website'),
(4, 'svp', 'clg', 'svp@gmail.com', '1234567890', '\"I need a boat for 2 people on 11/09/2035. Please send details.\"'),
(5, 'krisha', 'jetani', 'krishu@gmail.com', '1234567890', 'good website'),
(6, 'zeel', 'hirpara', 'zeel@gmail.com', '1234567890', 'abc');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(11) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `AdminuserName` varchar(20) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp(),
  `UserType` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `AdminuserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`, `UserType`) VALUES
(2, 'Admin', 'admin', 8956565656, 'admin@gmail.com', '$2y$10$SpHr/zEsK0oI3jhIGbCTWeF6KHxhDZDtSr9sNR/abCriUoT8wea7O', '2025-09-02 04:50:21', 1),
(9, 'mitesh jogani', 'miteshjogani', 1234567890, 'mitesh14@gmail.com', '$2y$10$XSt/nex4DqTSr.f8iVSWAO/PGuPcTqUwFw7tU3oPQwAYEy4BxsSLW', '2025-08-18 03:53:20', 0),
(10, 'krishu', 'jetanikrishu', 1290347856, 'krishu8@gmail.com', '$2y$10$.4vJ3ig.cCh.Wk.ElH/bK.WL1Lhp2W6P1AJIzG0LtAnlDYN.79.L2', '2025-08-18 12:06:34', 0),
(17, 'zeel hirpara', 'zeel', 1234567890, 'zeel15@gmail.com', '$2y$10$ciRDDaIl88e7LytN0Gr7wOq2.u5K07TCGmoMA3HeP58vTGYq1h9gC', '2025-08-22 12:57:17', 0),
(18, 'svp_clg', 'svp', 1234567890, 'svp@gmail.com', '$2y$10$DuMklJcfFO1iVNGpAqFBnuhBRDexaD..jhKS8q3Lc1sXYa10K4272', '2025-09-05 11:15:55', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblboat`
--

CREATE TABLE `tblboat` (
  `ID` int(5) NOT NULL,
  `BoatName` varchar(250) DEFAULT NULL,
  `BoatTypeID` int(11) DEFAULT NULL,
  `Image` varchar(250) DEFAULT NULL,
  `Size` varchar(100) DEFAULT NULL,
  `Capacity` varchar(100) DEFAULT NULL,
  `Source` varchar(250) DEFAULT NULL,
  `Destination` varchar(250) DEFAULT NULL,
  `Route` varchar(250) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `AddedBy` int(5) DEFAULT NULL,
  `LastUpdatedBy` int(11) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `BoatImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblboat`
--

INSERT INTO `tblboat` (`ID`, `BoatName`, `BoatTypeID`, `Image`, `Size`, `Capacity`, `Source`, `Destination`, `Route`, `Price`, `Description`, `AddedBy`, `LastUpdatedBy`, `CreationDate`, `BoatImage`) VALUES
(2, 'Pedal Boat / Kayak', 2, '82e4aceff3cada8dd03618404e723b69.jpg', 'Small', '4', 'Pookode Lake Boating Point', 'Circular route on the freshwater lake ', 'On Pookode Lake ', 200.00, 'A peaceful boating experience on a natural freshwater lake nestled amidst evergreen forests in the scenic hills of Wayanad.', 2, 2, '2024-09-25 06:34:28', NULL),
(3, 'Public Vehicle Ferry', 2, '8db1980810a8e75a465e541b83e3cc50.jpg', 'Medium', '50', 'Ribandar', 'Chorao Island', 'Mainland to Chorao Island', 0.00, 'An essential ferry service connecting to Chorao Island, which is home to the Salim Ali Bird Sanctuary.', 2, 17, '2024-09-25 06:35:33', NULL),
(4, 'Oberoi Motor Vessel Vrinda', 2, 'd4496a366a0469ed681917f6cbbd67c7.jpg', 'Large', '16', 'Vembanad Lake Jetty, Alleppey', 'Circular route ', 'Vembanad Lake & Alleppey backwaters circuit', 2500.00, 'A super-luxury cruising vessel offering an exquisite experience of the Kerala backwaters.', 2, 10, '2024-09-25 06:36:33', NULL),
(16, 'Traditional Shikara', NULL, 'e5321a939d431e38ad488efd886c0ed5.jpg', 'Small', '4', 'Any Ghat on Dal Lake, Srinagar', 'Char Chinar, Floating Market', 'Dal Lake sightseeing', 500.00, 'A classic, relaxing ride on a vibrantly decorated wooden boat with stunning mountain views.', 10, 9, '2025-08-19 18:26:27', NULL),
(17, 'Makruzz Gold', NULL, '567fe7e7f9d8b1c56ea1bab062f9d1a4.jpg', 'Large', '2', 'Haddo Wharf, Port Blair', 'Havelock Island (Swaraj Dweep)', 'Port Blair to Havelock Island', 1500.00, 'A high-speed, air-conditioned ferry for comfortable travel between Andaman\'s major islands.', 10, 2, '2025-08-19 18:27:19', NULL),
(18, 'Bajra (Wooden Boat)', NULL, 'f612069d653b3f7c6c6f0670a5eb4474.jpg', 'Medium', '30', 'Dashashwamedh Ghat', 'Circular ride past major ghats', 'Evening tour of the Ghats during Aarti', 400.00, 'A memorable boat ride on the sacred Ganges to witness the spectacular evening \'Ganga Aarti\'.', 10, 17, '2025-08-19 18:28:22', NULL),
(19, 'Dinner Cruise', NULL, 'bbbc07e91ad84acf8605f9ee8fc38a96.jpg', 'Medium', '22', 'Guwahati, Assam', 'Jorhat, near Majuli Island', 'Guwahati to Jorhat (Upstream) ', 5000.00, 'An expedition-style luxury cruise exploring wildlife, monasteries, and tea gardens.', 10, 10, '2025-08-19 18:32:22', NULL),
(20, 'Tourist Boat', NULL, 'a88166e5c22a69078407768a09eec859.jpg', 'Medium', '700', 'City Palace Jetty', 'Jagmandir Island Palace', 'Lake Pichola sightseeing', 400.00, 'Adventure awaits on every wave!A scenic public boat ride offering majestic views of the City Palace, Lake Palace, and Jagmandir.', 10, 2, '2025-08-19 18:42:11', NULL),
(21, 'Deltin Royale', NULL, 'fddf67d90f793c128aef1bc2238ac158.jpg', 'Large', '250', 'Panjim Jetty', 'Anchored in Mandovi River', 'Stationary on Mandovi River', 2500.00, 'A premium floating casino vessel offering gaming, live entertainment, and dining.', 10, 9, '2025-08-19 18:44:05', NULL),
(22, ' Coracle (Teppa)', NULL, '9f714b5ba1588ecfb839028bd5e35a09.jpg', 'Small', '4', 'Tungabhadra River Ghat', 'Cross-river to Anegundi village', 'River crossing and sightseeing', 800.00, 'A unique and ancient form of travel in a round, basket-like boat.', 10, 17, '2025-08-19 18:47:05', NULL),
(23, 'Thekkady Queen (KTDC)', NULL, '5bf5a4eedfa0ab67efb43f585fd33466.jpg', 'Large', '120', 'Thekkady Boat Landing', 'Circular route inside the sanctuary lake', 'Periyar Wildlife Sanctuary Lake Tour', 350.00, 'A popular wildlife-spotting boat tour to see elephants, deer, and birds on the banks.', 10, 10, '2025-08-19 18:51:56', NULL),
(24, 'M2M-1', NULL, 'ec7845156172a74bd222e4d6dabe8542.jpg', 'Large', '200', 'Ferry Wharf, Mumbai', 'Mandwa Jetty', 'Mumbai to Mandwa (Alibaug)', 300.00, 'A Roll-on/Roll-off ferry that transports passengers and their vehicles.', 10, 9, '2025-08-19 19:06:14', NULL),
(25, 'Motor Boat', NULL, '7407a602bd62a4df75e988f5d01ce78d.jpg', 'Small', '10', ' Gopi Talav Boating Jetty, Surat', 'Gopi Talav Boating Jetty, Surat', 'Circular ride within Gopi Talav', 70.00, ' recreational boating facility in a historically significant and redeveloped lake in the heart of Surat, offering a fun activity for families and friends.', 10, 2, '2025-08-19 19:08:13', NULL),
(26, 'Ekta Cruise', NULL, '407a909e47cbce7c1bb1c7067cb85097.jpg', 'Medium', '70', 'Shrestha Bharat Bhavan Jetty, Statue of Unity', 'Circular route with views of the Statue of Unity', 'A 45-minute cruise on the Narmada River', 430.00, ' A scenic cruise offering a magnificent water-level perspective of the world\'s tallest statue, the Statue of Unity, along the Narmada River.', 10, 17, '2025-08-19 19:10:49', NULL),
(27, 'Voyage Express', NULL, 'c5e5ec7546ab56734c9fb96f0a030432.jpg', 'Medium', '20', 'Adani Hazira Port, Surat', 'Ghogha Port, Bhavnagar', 'Connects South Gujarat with Saurashtra', 900.00, 'A crucial ferry service that drastically reduces travel time between Surat and Saurashtra.', 10, 10, '2025-08-19 19:12:19', NULL),
(28, 'Karwar Coastal Boat', NULL, '8b7cb49f6bc22a549f1adc91b7aa2336.jpg', 'Small', '15', 'Karwar Port', 'Oyster Rock Island', 'Karwar Port to Oyster Rock Island', 600.00, 'A trip to an island featuring a historic lighthouse with panoramic views of the Arabian Sea.', 10, 9, '2025-08-19 19:15:35', NULL),
(29, 'Glass Bottom Boat', NULL, 'a4e832c988f62bc36136a46bc3c39657.jpg', 'Small', '10', 'Pamban, Rameswaram', 'Coral reef viewing points', 'Pamban Bridge coastal area', 200.00, 'A boat with a transparent glass bottom that allows tourists to view the underwater coral reefs and marine life.', 10, 2, '2025-08-19 19:22:44', NULL),
(30, 'Chunnambar Boat House Ferry', NULL, '439ed7993bdf295c5d8d1319ddb02101.jpg', 'Medium', '40', 'Chunnambar Boat House', 'Paradise Beach', 'Backwaters to the beach', 850.00, 'A short, scenic ferry ride across the Chunnambar backwaters to reach the isolated and beautiful Paradise Beach.', 10, 17, '2025-08-19 19:24:06', NULL),
(31, 'Kachuberia Ferry', NULL, 'd1b29ee0cbcfc155047feff03a692b33.jpg', 'Small', '8', 'Lot No. 8, Kakdwip', 'Kachuberia, Sagar Island', 'Mainland to Sagar Island', 30.00, 'The main ferry service for pilgrims traveling to the holy site of Gangasagar Mela on Sagar Island.', 10, 10, '2025-08-19 19:27:35', NULL),
(32, 'MV Alaknanda-Kashi', NULL, 'f88ce63bf33af7dc44406685c52a385d.jpg', 'Medium', '60', 'Alaknanda Jetty, Assi Ghat ', 'Circular tour of all major ghats', '84 Ghats Darshan Tour', 1700.00, 'A luxury cruise on the Ganges offering tours of Varanasi\'s ghats with commentary.', 10, 9, '2025-08-19 19:30:23', NULL),
(33, 'Belur Math Ferry', NULL, 'ced261b2a110519d50c7d2c3b24066ff.jpg', 'Medium', '40', 'Dakshineswar Kali Temple Ghat', 'Belur Math Ghat', 'Dakshineswar to Belur Math', 125.00, 'A convenient ferry service connecting two major spiritual centers on opposite banks of the Hooghly.', 10, 2, '2025-08-20 01:00:13', NULL),
(34, 'Row Boat ', NULL, '09f01c3434238b660b0ba9717f7d1d4c.jpg', 'Small', '6', 'Satapada', 'Sea Mouth and Rajhans Island', 'Search for Irrawaddy Dolphins', 200.00, 'A boat safari in Asia\'s largest brackish water lagoon, famous for spotting Irrawaddy dolphins.', 10, 17, '2025-08-20 01:02:23', NULL),
(35, 'Safari Motorboat', NULL, '89c4153310638b6e10629e5b0047cc58.jpg', 'Medium', '8', 'Palighat, near Ranthambore ', 'Along the sanctuary river stretch ', 'National Chambal Sanctuary Safari ', 1300.00, 'A unique river safari offering excellent opportunities to see critically endangered Gharials.', 10, 10, '2025-08-20 01:05:07', NULL),
(36, 'APTDC River Launch', NULL, '5db4d882e94c5006069a26c5004f7fa0.jpg', 'Large', '100', 'Pathala Ganga, Srisailam ', 'Akkamahadevi Caves', 'Through the Nallamala Forest', 500.00, 'A boat journey on the Krishna River through the dense Nallamala Forest.', 10, 9, '2025-08-20 01:23:17', NULL),
(37, 'Bhitarkanika National Park Boat ', NULL, '79d1b7167e99719aba461a7613dc9465.jpg', 'Medium', '15', 'Gupti / Khola Jetty', 'Dangmal Core Area', 'Exploring creeks of the national park ', 2000.00, 'A thrilling boat safari in a national park famous for its giant saltwater crocodiles.', 10, 2, '2025-08-20 01:25:58', NULL),
(38, 'Sailboat / Yacht', NULL, '91e23703c904d0b89dfae4fe37a261a9.jpg', 'Small', '2', 'Nainital Boat Club ', ' Circular sailing route ', 'Sailing across Naini Lake', 1100.00, 'A serene sailing experience on the beautiful Naini Lake.', 10, 17, '2025-08-20 01:29:39', NULL),
(39, 'Jet Ski / Speedboat ', NULL, '1ae8f02f9ee551222e85269005f56a4b.jpg', 'Small', '8', 'Tehri Lake Watersports Institute', 'Circular high-speed route', 'High-speed ride on Tehri Lake ', 500.00, ' An adrenaline-pumping speedboat ride on the massive reservoir of the Tehri Dam.', 10, 10, '2025-08-20 01:33:47', NULL),
(40, 'Pedal Boat', NULL, '25c8eca2d9412ea309e62f9cba32c48b.jpg', 'Small', '2', 'Nakki Lake Boating Point', 'Circular route', 'On Nakki Lake', 375.00, 'A must-do activity at the only hill station in Rajasthan, boating on a sacred lake. ', 10, 9, '2025-08-20 01:36:09', NULL),
(41, 'Mechanised Boat / Pontoon Boat', NULL, 'a450f46d969f9047758e783fad216efd.jpg', 'Medium', '25', ' Durgam Cheruvu Boating Point', 'Circular route with bridge view', 'On Durgam Cheruvu Lake', 780.00, 'A modern boating facility offering stunning views of Hyderabad\'s iconic Cable Bridge.', 10, 2, '2025-08-20 01:39:44', NULL),
(42, 'Chundan Vallam', NULL, 'a0632f1fb46acafdddb5c6cdec919965.jpg', 'Large', '120', 'Alappuzha', 'Finishing point of race', 'Race courses like Punnamada Lake ', 1900.00, 'A traditional war canoe of Kerala, used today for the famous snake boat races.', 10, 2, '2025-08-20 01:41:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblbookings`
--

CREATE TABLE `tblbookings` (
  `ID` int(5) NOT NULL,
  `BoatId` int(10) DEFAULT NULL,
  `BookingNumber` bigint(12) DEFAULT NULL,
  `FullName` varchar(250) DEFAULT NULL,
  `EmailId` varchar(250) DEFAULT NULL,
  `PhoneNumber` bigint(12) DEFAULT NULL,
  `BookingDateFrom` varchar(250) DEFAULT NULL,
  `BookingDateTo` varchar(250) DEFAULT NULL,
  `BookingTime` varchar(100) DEFAULT NULL,
  `NumberOfPeople` int(5) DEFAULT NULL,
  `TotalAmount` decimal(10,2) DEFAULT 0.00,
  `Notes` mediumtext DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `AdminRemark` varchar(250) DEFAULT NULL,
  `BookingStatus` varchar(250) DEFAULT 'New',
  `UpdationDate` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbookings`
--

INSERT INTO `tblbookings` (`ID`, `BoatId`, `BookingNumber`, `FullName`, `EmailId`, `PhoneNumber`, `BookingDateFrom`, `BookingDateTo`, `BookingTime`, `NumberOfPeople`, `TotalAmount`, `Notes`, `postingDate`, `AdminRemark`, `BookingStatus`, `UpdationDate`, `Price`) VALUES
(10, 3, 598972055, 'dax', 'dax@gmail.com', 9654321098, '2025-08-28', '2025-08-29', '21:30', 1, 0.00, NULL, '2025-08-19 16:00:48', 'ZZz', 'Accepted', '2025-08-19 16:01:10', 0.00),
(14, 2, 632261497, 'vishu', 'vishu@gmail.com', 9876512345, '2025-08-21', '2025-08-22', '21:00', 2, 0.00, NULL, '2025-08-21 17:05:46', 'thank you..', 'Accepted', '2025-08-22 13:32:48', 0.00),
(16, 16, 624085422, 'krishuu', 'krishu123@gmail.com', 9988776655, '2025-08-21', '2025-08-22', '22:00', 1, 0.00, NULL, '2025-08-21 17:24:47', 'sorry..', 'Rejected', '2025-08-22 13:32:28', 0.00),
(17, 18, 455045391, 'ravi', 'ravi@gmail.com', 9123498765, '2025-08-21', '2025-08-22', '13:00', 2, 0.00, NULL, '2025-08-21 17:27:06', 'sorry sir..', 'Rejected', '2025-08-22 13:34:00', 0.00),
(18, 42, 215541452, 'darshak', 'darshak@gmail.com', 9101020203, '2025-08-22', '2025-08-24', '19:00', 7, 0.00, NULL, '2025-08-22 13:30:14', 'thank you\r\n', 'Accepted', '2025-08-22 13:30:38', 0.00),
(23, 20, 231270348, 'aastha', 'aastha@gmail.com', 1234567890, '2025-08-30', '2025-08-31', '22:09', 5, 0.00, NULL, '2025-08-23 04:40:33', 'thank you..', 'Accepted', '2025-08-23 04:41:37', 0.00),
(24, 40, 923853528, 'khushi', 'khushi@gmail.com', 1234567890, '2025-09-01', '2025-09-02', '01:22', 2, 0.00, NULL, '2025-08-23 04:50:48', 'thank you', 'Accepted', '2025-08-23 04:52:31', 0.00),
(25, 3, 544694864, 'mitesh', 'mitesh@gmail.com', 1234567890, '2025-09-02', '2025-09-03', '05:01', 10, 0.00, NULL, '2025-09-02 11:31:12', 'thank you', 'Accepted', '2025-09-02 11:36:43', 0.00),
(26, 2, 984068847, 'meer', 'meer@gmail.com', 1234567890, '2025-09-03', '2025-09-04', '18:33', 4, 0.00, NULL, '2025-09-03 13:03:19', 'thank you', 'Accepted', '2025-09-03 13:03:36', 0.00),
(27, 3, 411835732, 'parth vekariya', 'parth@gmail.com', 1234567890, '2025-09-04', '2025-09-05', '18:47', 10, 0.00, NULL, '2025-09-03 13:17:44', 'thank you', 'Accepted', '2025-09-03 13:18:08', 0.00),
(28, 4, 741867517, 'neej', 'neej@gmail.com', 1234567890, '2025-09-03', '2025-09-04', '18:48', 1, 0.00, NULL, '2025-09-03 13:18:46', 'thank you', 'Accepted', '2025-09-03 13:19:03', 0.00),
(29, 17, 614528322, 'harmi', 'harmi@gmail.com', 1234567890, '2025-09-04', '2025-09-05', '06:16', 2, 0.00, NULL, '2025-09-04 12:46:32', 'thank you', 'Accepted', '2025-09-04 12:57:22', 0.00),
(30, 3, 825310690, 'siya', 'siya@gmail.com', 1234567890, '2025-09-06', '2025-09-07', '06:18', 10, 0.00, NULL, '2025-09-04 12:48:54', 'sorry sir', 'Rejected', '2025-09-04 12:57:41', 0.00),
(31, 3, 708804379, 'pavan', 'pavan@gmail.com', 1234567890, '2025-09-07', '2025-09-08', '06:21', 50, 0.00, NULL, '2025-09-04 12:52:13', 'thank you', 'Accepted', '2025-09-04 12:57:01', 0.00),
(32, 18, 629361306, 'kush', 'kush@gmail.com', 1234567890, '2025-09-04', '2025-09-05', '21:24', 2, 0.00, NULL, '2025-09-04 12:52:51', 'sorry sir', 'Rejected', '2025-09-04 12:57:58', 0.00),
(33, 18, 850856782, 'riyan', 'riyan@gmail.com', 1234567890, '2025-09-13', '2025-09-14', '06:28', 2, 0.00, NULL, '2025-09-04 12:58:34', 'thank you', 'Accepted', '2025-09-04 12:58:50', 0.00),
(34, 22, 205567089, 'meet', 'meet@gmail.com', 1234567890, '2025-09-27', '2025-09-28', '06:30', 1, 0.00, NULL, '2025-09-04 13:00:34', 'thank you', 'Accepted', '2025-09-04 13:00:52', 0.00),
(35, 41, 794387777, 'savan', 'savan@gmail.com', 1234567890, '2025-09-05', '2025-09-06', '12:04', 2, 0.00, NULL, '2025-09-05 06:34:58', 'sorry sir', 'Rejected', '2025-09-05 06:40:26', 0.00),
(37, 16, 672146247, 'abhi', 'abhi@gmail.com', 1234567890, '2025-09-05', '2025-09-06', '12:08', 2, 0.00, NULL, '2025-09-05 06:39:10', 'thank you', 'Accepted', '2025-09-05 06:39:30', 0.00),
(38, 18, 592848831, 'fenil', 'fenil@gmail.com', 1234567890, '2025-09-05', '2025-09-06', '00:10', 30, 0.00, NULL, '2025-09-05 06:41:31', 'sorry sir', 'Rejected', '2025-09-05 06:41:50', 0.00),
(40, 25, 929651221, 'teju', 'teju@gmail.com', 1234567890, '2025-09-06', '2025-09-07', '10:32', 10, 0.00, NULL, '2025-09-06 05:03:36', 'thank you', 'Accepted', '2025-09-06 05:05:37', 0.00),
(41, 38, 619254194, 'ankit', 'ankit@gmail.com', 1234567890, '2025-09-11', '2025-09-12', '22:33', 2, 0.00, NULL, '2025-09-06 05:04:46', 'thank you', 'Accepted', '2025-09-06 05:05:25', 0.00),
(43, 40, 879157238, 'svp_clg', 'svp@gmail.com', 1234567890, '2025-09-07', '2025-09-08', '03:30', 2, 0.00, NULL, '2025-09-07 10:00:33', 'thank you', 'Accepted', '2025-09-07 10:05:31', 0.00),
(45, 4, 385542646, 'ronak', 'ronak@gmail.com', 1234567890, '2025-09-30', '2025-10-01', '15:44', 4, 0.00, NULL, '2025-09-07 10:15:24', 'sorry', 'Rejected', '2025-09-07 10:18:35', 0.00),
(46, 16, 280670427, 'zeel', 'zeel@gmail.com', 1234567890, '2025-09-07', '2025-09-08', '03:50', 1, 0.00, NULL, '2025-09-07 10:20:17', 'thank you', 'Accepted', '2025-09-07 10:20:33', 0.00),
(47, 3, 291410293, 'nevu', 'nevu@gmail.com', 1234567890, '2025-09-09', '2025-09-10', '03:59', 20, 0.00, NULL, '2025-09-07 10:31:03', 'thank you', 'Accepted', '2025-09-07 10:31:30', 0.00),
(48, 18, 702977196, 'shubh', 'shubh@gmail.com', 1234567890, '2025-09-11', '2025-09-12', '04:01', 20, 0.00, NULL, '2025-09-07 10:32:45', 'sorry\r\n', 'Rejected', '2025-09-07 10:33:00', 0.00),
(49, 3, 445171003, 'brij', 'brij@gmail.com', 1234567890, '2025-09-13', '2025-09-14', '04:03', 25, 0.00, NULL, '2025-09-07 10:34:23', 'sorroy', 'Rejected', '2025-09-07 10:34:41', 0.00),
(50, 3, 120436316, 'darshan', 'darshan@gmail.com', 1234567890, '2025-09-20', '2025-09-21', '21:12', 45, 0.00, NULL, '2025-09-07 10:37:07', 'thank you', 'Accepted', '2025-09-07 10:37:22', 0.00),
(51, 42, 668722344, 'bhargav', 'bhargav@gmail.com', 1234567890, '2025-09-08', '2025-09-09', '03:58', 1, 0.00, NULL, '2025-09-08 10:30:24', 'thank you', 'Accepted', '2025-09-08 10:31:25', 0.00),
(52, 3, 143595703, 'dhurv', 'dhurv@gmail.com', 1234567890, '2025-09-27', '2025-09-28', '04:05', 29, 0.00, NULL, '2025-09-08 10:37:10', 'thank you..', 'Accepted', '2025-09-08 11:12:08', 0.00),
(53, 17, 619705055, 'milan', 'milan@gmail.com', 1234567890, '2025-09-27', '2025-09-28', '04:40', 1, 0.00, NULL, '2025-09-08 11:11:03', 'thank you', 'Rejected', '2025-09-08 11:11:18', 0.00),
(54, 35, 166128031, 'het', 'het@gmail.com', 1234567890, '2025-09-28', '2025-09-29', '04:43', 1, 0.00, NULL, '2025-09-08 11:13:45', 'thank you', 'Accepted', '2025-09-08 11:15:15', 0.00),
(55, 3, 932621938, 'lav', 'lav@gmail.com', 1234567890, '2025-09-17', '2025-09-19', '20:02', 50, 0.00, NULL, '2025-09-08 14:34:21', 'thank you', 'Accepted', '2025-09-08 14:35:34', 0.00),
(56, 3, 846060682, 'harsh', 'harsh@gmail.com', 1234567890, '2025-09-23', '2025-09-24', '00:34', 10, 0.00, NULL, '2025-09-09 04:04:50', 'thank you', 'Accepted', '2025-09-09 04:05:38', 0.00),
(57, 3, 758551017, 'karan', 'karan@gmail.com', 1234567890, '2025-09-25', '2025-09-26', '09:41', 30, 0.00, NULL, '2025-09-09 04:07:39', 'thank you', 'Accepted', '2025-09-09 04:33:40', 0.00),
(58, 4, 775371673, 'neel', 'neel@gmail.com', 1234567890, '2025-09-10', '2025-09-12', '09:40', 1, 0.00, NULL, '2025-09-09 04:08:41', 'thank you', 'Accepted', '2025-09-09 04:09:12', 0.00),
(59, 3, 883213579, 'ved', 'ved@gmail.com', 1234567890, '2025-09-22', '2025-09-22', '09:44', 47, 0.00, NULL, '2025-09-09 04:11:28', 'thank you', 'Accepted', '2025-09-09 04:33:24', 0.00),
(60, 32, 289442368, 'abhi', 'abhi@gmail.com', 1234567890, '2025-09-09', '2025-09-10', '00:44', 1, 0.00, NULL, '2025-09-09 04:12:51', 'thank you', 'Accepted', '2025-09-09 04:13:17', 0.00),
(61, 22, 927858599, 'nikhil', 'nikhil@gmail.com', 1234567890, '2025-09-09', '2025-09-10', '21:44', 1, 0.00, NULL, '2025-09-09 04:14:36', 'thank you', 'Accepted', '2025-09-09 04:14:58', 0.00),
(62, 19, 627310843, 'krish', 'krish@gmail.com', 1234567890, '2025-09-12', '2025-09-18', '22:10', 2, 0.00, NULL, '2025-09-09 04:40:39', 'sorry', 'Rejected', '2025-09-09 04:40:57', 0.00),
(63, 30, 661871688, 'henil', 'henil@gmail.com', 1234567890, '2025-09-12', '2025-09-13', '22:11', 5, 0.00, NULL, '2025-09-09 04:43:16', 'sorry', 'Rejected', '2025-09-09 04:43:39', 0.00),
(64, 3, 472128919, 'vishwa', 'vishwa@gmail.com', 1234567890, '2025-11-06', '2025-11-07', '01:16', 40, 0.00, NULL, '2025-09-09 04:45:33', 'thank you', 'Accepted', '2025-09-09 04:45:54', 0.00),
(65, 3, 852462853, 'vidhi', 'vidhi@gmail.com', 1234567890, '2025-11-08', '2025-11-09', '03:23', 50, 0.00, NULL, '2025-09-09 04:55:01', 'thank you', 'Accepted', '2025-09-09 04:55:31', 0.00),
(66, 3, 951138763, 'ami', 'ami@gmail.com', 1234567890, '2025-11-01', '2025-11-02', '18:39', 3, 0.00, NULL, '2025-09-10 13:10:15', 'thank you', 'Accepted', '2025-09-10 13:11:05', 0.00),
(67, 3, 191467819, 'hetvi', 'hetvi@gmail.com', 1234567890, '2025-10-16', '2025-10-24', '22:43', 50, 0.00, NULL, '2025-09-10 13:12:27', 'sorry', 'Rejected', '2025-09-10 13:14:15', 0.00),
(68, 33, 874667127, 'maitra', 'maitra@gmail.com', 1234567890, '2025-09-10', '2025-09-11', '23:45', 10, 0.00, NULL, '2025-09-10 13:13:59', 'thank you', 'Accepted', '2025-09-10 13:14:27', 0.00),
(69, 40, 963120228, 'hemansi', 'hemansi@gmail.com', 1234567890, '2025-09-27', '2025-09-28', '06:47', 2, 0.00, NULL, '2025-09-10 13:19:08', 'thank you', 'Accepted', '2025-09-10 13:19:28', 0.00),
(70, 3, 395816292, 'kripa', 'kripa@gmail.com', 1234567890, '2025-09-12', '2025-09-13', '09:35', 50, 0.00, NULL, '2025-09-11 04:03:11', 'thank you', 'Accepted', '2025-09-11 04:04:37', 0.00),
(71, 41, 646597779, 'shrushti', 'shrushti@gmail.com', 1234567890, '2025-09-11', '2025-09-12', '21:40', 2, 0.00, NULL, '2025-09-11 04:11:06', 'thank you', 'Accepted', '2025-09-11 04:11:49', 0.00),
(72, 3, 675936096, 'yogi', 'yogi@gmail.com', 1234567890, '2025-09-30', '2025-10-01', '09:46', 20, 0.00, NULL, '2025-09-11 04:15:04', 'thank you', 'Accepted', '2025-11-01 07:45:46', 0.00),
(73, 35, 336497848, 'svp_clg', 'svp@gmail.com', 1234567890, '2025-09-11', '2025-09-12', '01:11', 2, 0.00, NULL, '2025-09-11 07:42:41', 'thank you', 'Accepted', '2025-09-11 07:43:38', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phoneno` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT 'default.png',
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phoneno`, `password`, `profile_image`, `last_login`) VALUES
(5, 'teju', 'teju@gmail.com', '9812345678', '19ab8ec1f514a15e38de0051e73f9d0a', 'default.png', '2025-08-19 19:40:17'),
(9, 'krishu', 'krishu@gmail.com', '0987654321', '$2y$10$aLxfIyhsOWd5ezNd0W3mmOY1htPLsj0nScUlR9F8fcOc7.GTnmAyS', 'default.png', '2025-08-19 21:03:39'),
(16, 'vishu', 'vishu@gmail.com', '9876512345', '$2y$10$LRSzaRfBdixSLpVjHMwOVe3pjYSqhzudlAQW47NdlsDvUgv.FJVSu', 'default.png', '2025-08-21 21:50:18'),
(19, 'ravi', 'ravi@gmail.com', '9123498765', '$2y$10$cwKdj6lwITn33NR0Q/ZQqusbm9DVgr0dxwEitxHucZEkNL3YJlY0S', 'default.png', '2025-08-21 22:55:51'),
(20, 'darshak', 'darshak@gmail.com', '1234567890', '$2y$10$vBvBzIA6WVx6ZI.lWK0FiemQNKGPb4J4NbHrXTbQw5Bvd.lyyY/EC', 'default.png', '2025-08-22 18:59:34'),
(21, 'dax', 'daxkhunt@gmail.com', '1234567890', '$2y$10$XwZDnBLy9Tz30GLF4f7DHeaRQ/WDG2ZRGFzV9oINuqzgJAXlhYz4a', 'default.png', '2025-08-22 19:05:08'),
(22, 'om', 'om@gmail.com', '1234567890', '$2y$10$EsWo3ISvb1JLCTFb6T0sROZVCkM/D.oJnt9s52UTegG1iDastbDp.', 'default.png', '2025-08-22 19:19:00'),
(23, 'mitesh', 'mitesh@gmail.com', '1234567890', '$2y$10$EX.2ZQGJGiiDQRQLORgdFOyuDYumy/z4dgGmRjtNBmf0H3qeoQ1cy', 'default.png', '2025-09-11 13:10:47'),
(24, 'ram', 'ram@gmail.com', '1234567890', '$2y$10$bx2AKFBo3JxR7yfF693SauUbBsPP6VT.EeVRyUn1BCLgxr8OY6ZcG', 'default.png', '2025-08-23 09:46:21'),
(25, 'aastha', 'aastha@gmail.com', '1234567890', '$2y$10$2MtIuFu.zDm5Hh4feZdruOYILy0Fxy1I90xQOaWXiMVMts..b/flW', 'default.png', '2025-08-23 10:08:55'),
(26, 'khushi', 'khushi@gmail.com', '1234567890', '$2y$10$8q08/8jhwtBj9ADqsdwG.eXza6.CywqYpAzEqX8V7LtuPtdyJHFgy', 'default.png', '2025-08-23 10:24:47'),
(28, 'svpclg', 'svp@gmail.com', '1234567890', '$2y$10$ZyuTnmh7uFigyzCkTBJzTeWnIqRwWH9iwzpdXTZQYRHxWELjZnQs2', 'default.png', '2025-09-07 15:27:56'),
(29, 'kripa', 'kripa@gmail.com', '1234567890', '$2y$10$S3iOZDKgUZkTJOt2YHVBEe4NAXZDZghV5A7iLdEhLEhDR26Bu6FCm', 'default.png', '2025-09-11 09:23:57'),
(30, 'abc', 'abc@gmail.com', '1234567890', '$2y$10$3tTg5b7Srv5WKjpMB9vtR.Y9XwQWr7WTRxeMIR7gx9h8DDKAnDMjq', 'default.png', '2025-10-20 16:49:41'),
(31, 'sunita', 'sunita@gmail.com', '1234567890', '$2y$10$ZORomG4440.vp1FDgDzvc.YU0ubu2h5F7pvkI1Zng8cVr3jhOBXW2', 'default.png', '2025-11-01 13:16:49'),
(32, 'abcd', 'abcd@gmail.com', '1234567890', '$2y$10$N8K/1oK2T4F3fhPBbsobGuGnaDJsgfLl9iOOfqs2IB9X3n8TrS6fm', 'default.png', '2025-11-01 13:42:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblboat`
--
ALTER TABLE `tblboat`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_boattype` (`BoatTypeID`);

--
-- Indexes for table `tblbookings`
--
ALTER TABLE `tblbookings`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `bid` (`BoatId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tblboat`
--
ALTER TABLE `tblboat`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tblbookings`
--
ALTER TABLE `tblbookings`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
