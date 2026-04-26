-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 28, 2025 at 08:36 AM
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
-- Database: `Flexwell_DB`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp(),
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `isPublished` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`AnnouncementID`, `Title`, `Description`, `Created_At`, `start_time`, `end_time`, `isPublished`) VALUES
(5, ' New Year, New You: Special Offers!', ' Start your fitness journey with us this New Year! Enjoy a 20% discount on all personalized workout plans and consultations. Offer valid until January 31st.', '2024-11-24 14:21:34', NULL, NULL, 0),
(6, 'Meet Our New Fitness Trainer!', 'We are thrilled to welcome [Trainer Namdgkke] to our team! Mrs.Chandani specializes in strength training and weight management. Book a session today!', '2024-11-24 21:41:23', NULL, NULL, 0),
(11, 'Black Friday Offfer!', 'For Beginer plan ', '2024-11-28 18:04:19', NULL, NULL, 1),
(13, 'Valentine Package Offer', 'Lorem kjdljd;a', '2025-02-26 13:30:41', NULL, NULL, 1),
(14, 'New Year! New Offer', ' Start your fitness journey with us this New Year! Enjoy a 20% discount on all personalized workout plans and consultations. Offer valid until January 31st.', '2025-04-22 02:34:05', '2025-04-23 23:10:00', '2025-04-29 23:10:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `category` enum('Nutrition','Workout','Motivation','Lifestyle') NOT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `trainer_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `summary`, `content`, `cover_image`, `category`, `status`, `trainer_id`, `created_at`, `updated_at`) VALUES
(1, 'The text one', 'vkbc;v k;;;', 'rhjbnml;\'./', NULL, 'Nutrition', 'published', 1, '2025-04-25 14:58:14', '2025-04-26 11:26:05'),
(2, 'title', 'summary', 'content', 'uploads/articles/680caaf069ac5.png', 'Nutrition', 'draft', 1, '2025-04-25 15:12:01', '2025-04-26 11:44:16'),
(10, 'Nutrition for Athletes', 'Key dietary tips for optimal athletic performance.', 'Athletes require a balanced diet rich in proteins, carbs, and healthy fats to fuel their performance...', 'uploads/articles/680b77cbe68a1.jpg', 'Lifestyle', 'published', 1, '2025-04-25 13:53:47', '2025-04-26 10:11:21'),
(11, ' Benefits of Strength Training', 'Exploring the advantages of strength training for overall health.', 'Strength training improves muscle mass, boosts metabolism, and enhances bone density...', 'uploads/articles/680c64972fba1.jpg', 'Workout', 'published', 1, '2025-04-26 06:44:07', '2025-04-26 06:44:07'),
(12, '5 Effective Home Workouts to Build Strength', 'This article provides a list of 5 effective exercises that clients can perform at home to build strength without the need for gym equipment. Each exercise is described with proper form and technique.', 'Key Points:\r\n\r\nPush-ups: Benefits and variations (incline, decline, and wide grip).\r\n\r\nSquats: How to perform proper squats and the benefits for lower body strength.\r\n\r\nPlanks: Core strengthening and its importance.\r\n\r\nLunges: Why lunges are effective for leg and glute development.', 'uploads/articles/680c9ce531f43.png', 'Workout', 'published', 1, '2025-04-26 10:44:21', '2025-04-26 13:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `Assignments`
--

CREATE TABLE `Assignments` (
  `AssignmentID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `TrainerID` int(11) NOT NULL,
  `AssignedDate` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Assignments`
--

INSERT INTO `Assignments` (`AssignmentID`, `ClientID`, `TrainerID`, `AssignedDate`) VALUES
(1, 1, 1, '2025-04-21'),
(2, 3, 1, '2025-04-21'),
(3, 5, 2, '2025-04-21'),
(4, 8, 3, '2025-04-25'),
(5, 8, 2, '2025-04-25'),
(6, 9, 3, '2025-04-25'),
(7, 1, 1, '2025-04-25'),
(8, 1, 2, '2025-04-25'),
(9, 1, 3, '2025-04-25'),
(10, 1, 1, '2025-04-27'),
(11, 1, 2, '2025-04-28');

-- --------------------------------------------------------

--
-- Table structure for table `available_slots`
--

CREATE TABLE `available_slots` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `available_date` date NOT NULL,
  `available_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `available_slots`
--

INSERT INTO `available_slots` (`id`, `doctor_id`, `available_date`, `available_time`) VALUES
(1, 1, '2023-11-10', '09:00:00'),
(2, 1, '2023-11-10', '10:00:00'),
(3, 1, '2023-11-11', '11:00:00'),
(4, 1, '2023-11-11', '12:00:00'),
(5, 1, '2023-11-12', '13:00:00'),
(6, 1, '2023-11-13', '14:00:00'),
(7, 1, '2023-11-13', '15:00:00'),
(8, 1, '2023-11-14', '16:00:00'),
(9, 1, '2023-11-07', '17:00:00'),
(10, 1, '2023-11-14', '18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `Categories`
--

CREATE TABLE `Categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT 'None'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Categories`
--

INSERT INTO `Categories` (`CategoryID`, `CategoryName`, `Description`) VALUES
(20, 'Foundation Workouts', 'Basic exercises aimed at building essential strength, mobility, and movement patterns.'),
(21, 'Beginner Level Calisthenics', 'Entry-level bodyweight exercises designed to improve control, flexibility, and foundational strength without the need for equipment. '),
(24, 'Cardio Workouts', 'Exercises that elevate heart rate and breathing to boost cardiovascular health and burn calories. '),
(28, 'Strength / Resistance Training', 'Exercises focused on building muscle strength and endurance by resisting force.'),
(29, 'Cardio / Aerobic', 'Exercises that increase your heart rate and breathing to improve cardiovascular endurance.'),
(30, 'Flexibility / Mobility', ' Exercises that improve the range of motion in joints and lengthen muscles.'),
(31, 'Balance / Stability', 'Exercises that enhance coordination, core control, and balance.'),
(32, 'Plyometrics / Power', 'High-intensity exercises that involve explosive movements to develop power.'),
(33, 'Core Training', 'Exercises targeting the abdominal, oblique, and lower back muscles.'),
(34, 'Stretching / Recovery', 'Low-intensity movements meant to relax the body and reduce muscle soreness.'),
(35, 'Endurance Training', 'Exercises designed to sustain prolonged physical activity, focusing on stamina.'),
(36, 'Functional Training', ' Exercises that mimic everyday activities to improve strength and coordination for daily life.'),
(37, 'HIIT (High-Intensity Interval Training)', 'Workouts involving short bursts of intense effort followed by brief recovery periods.');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`, `is_read`) VALUES
(1, 1, 5, 'hi', '2025-02-28 12:56:07', 1),
(2, 1, 5, 'hi', '2025-02-28 17:16:30', 1),
(3, 1, 5, 'hi', '2025-02-28 17:21:15', 1),
(4, 1, 5, 'hi', '2025-02-28 17:21:46', 1),
(5, 1, 5, 'hgi', '2025-02-28 17:21:58', 1),
(6, 1, 5, 'hi', '2025-02-28 17:30:28', 1),
(7, 1, 5, 'hello', '2025-02-28 17:30:36', 1),
(8, 1, 5, 'hi', '2025-02-28 17:58:02', 1),
(9, 1, 5, 'hi', '2025-02-28 18:03:54', 1),
(10, 1, 5, 'gi', '2025-02-28 17:07:55', 1),
(11, 1, 5, 'hi', '2025-02-28 22:38:39', 1),
(12, 5, 1, 'hi', '2025-02-28 22:39:59', 1),
(13, 1, 5, 'hi', '2025-02-28 23:01:08', 1),
(14, 5, 1, 'hi', '2025-02-28 23:08:39', 1),
(15, 5, 1, 'hi', '2025-02-28 23:14:19', 0),
(16, 2, 1, 'hi', '2025-02-28 23:15:50', 1),
(17, 2, 1, 'hi', '2025-02-28 23:40:57', 1),
(18, 1, 2, 'hi', '2025-02-28 23:41:17', 1),
(19, 1, 2, 'hi', '2025-02-28 23:42:47', 1),
(20, 32, 5, 'Hi, Im Miniq22', '2025-04-26 16:43:25', 1),
(21, 12, 5, 'hi', '2025-04-26 18:53:45', 1),
(22, 5, 12, 'Hiiii admin', '2025-04-28 01:06:40', 1);

-- --------------------------------------------------------

--
-- Table structure for table `Client`
--

CREATE TABLE `Client` (
  `ClientID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Fname` varchar(255) DEFAULT NULL,
  `Lname` varchar(255) DEFAULT NULL,
  `CliContactNo` varchar(20) DEFAULT NULL,
  `Gender` varchar(255) DEFAULT NULL,
  `CliMedCondition` text DEFAULT NULL,
  `CliFitnessGoal` text DEFAULT NULL,
  `TargetWeight` decimal(5,2) DEFAULT NULL,
  `ActivityLevel` text DEFAULT NULL,
  `Image` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Client`
--

INSERT INTO `Client` (`ClientID`, `UserID`, `Fname`, `Lname`, `CliContactNo`, `Gender`, `CliMedCondition`, `CliFitnessGoal`, `TargetWeight`, `ActivityLevel`, `Image`) VALUES
(1, 4, 'Minha', 'Quadir', '0766122477', 'female', NULL, 'I wanna win the world\r\n', 56.00, 'Sedentary (little or no exercise)', 0x75706c6f6164732f70726f66696c652f636c69656e7473363830623965656265613232352e6a706567),
(3, 28, 'Ahamed', 'Huzaim', '0771234567', 'male', NULL, '', 60.00, 'moderate', ''),
(5, 30, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, '', ''),
(7, 32, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(8, 33, 'Ahamed', 'Ifham', '0771234567', 'male', NULL, '', 60.00, 'active', ''),
(9, 34, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(10, 35, 'Chethana', 'Kawmini', '', 'female', NULL, '', NULL, 'Lightly active (light exercise 1-3 days/week)', 0x75706c6f6164732f70726f66696c652f636c69656e7473363830623635306334663039302e61766966),
(13, 40, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ClientDesserts`
--

CREATE TABLE `ClientDesserts` (
  `ClientDessertID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `DessertID` int(11) NOT NULL,
  `Amount` varchar(50) DEFAULT NULL,
  `MealtimeID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientDesserts`
--

INSERT INTO `ClientDesserts` (`ClientDessertID`, `ClientPlanID`, `DessertID`, `Amount`, `MealtimeID`) VALUES
(1, 2, 4, '2', 1),
(2, 40, 3, NULL, 2),
(3, 40, 2, NULL, 3),
(4, 41, 2, NULL, 3),
(5, 41, 2, NULL, 4),
(6, 2, 4, '1', 8),
(7, 2, 4, NULL, 3),
(8, 50, 2, NULL, 2),
(9, 50, 3, NULL, 5),
(10, 54, 4, NULL, 2),
(11, 54, 4, NULL, 4);

-- --------------------------------------------------------

--
-- Table structure for table `ClientDietGoals`
--

CREATE TABLE `ClientDietGoals` (
  `GoalID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `MealPDay` int(11) NOT NULL,
  `Calories` int(11) NOT NULL,
  `Protein` int(11) NOT NULL,
  `Carbs` int(11) NOT NULL,
  `Fat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientDietGoals`
--

INSERT INTO `ClientDietGoals` (`GoalID`, `ClientPlanID`, `MealPDay`, `Calories`, `Protein`, `Carbs`, `Fat`) VALUES
(1, 40, 3, 123, 13, 123, 123),
(2, 41, 3, 123, 123, 13, 23),
(3, 4, 4, 1234, 123, 31, 41),
(4, 2, 2, 1000, 145, 31, 52),
(5, 50, 2, 1200, 50, 50, 50),
(6, 54, 3, 12, 31, 23, 12);

-- --------------------------------------------------------

--
-- Table structure for table `ClientDietLogs`
--

CREATE TABLE `ClientDietLogs` (
  `LogID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `PlanID` int(11) NOT NULL,
  `MealID` int(11) DEFAULT NULL,
  `DessertID` int(11) DEFAULT NULL,
  `LogDate` date NOT NULL DEFAULT current_timestamp(),
  `IsCompleted` tinyint(1) NOT NULL,
  `IsDessert` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientDietLogs`
--

INSERT INTO `ClientDietLogs` (`LogID`, `ClientID`, `PlanID`, `MealID`, `DessertID`, `LogDate`, `IsCompleted`, `IsDessert`) VALUES
(9, 1, 2, 1, NULL, '2025-04-18', 1, 0),
(13, 1, 2, NULL, 1, '2025-04-18', 1, 1),
(14, 1, 2, 1, NULL, '2025-04-19', 1, 0),
(15, 1, 2, 2, NULL, '2025-04-19', 1, 0),
(16, 1, 2, 3, NULL, '2025-04-19', 1, 0),
(17, 1, 2, NULL, 1, '2025-04-19', 1, 1),
(18, 1, 2, 5, NULL, '2025-04-19', 1, 0),
(20, 1, 2, NULL, 1, '2025-04-20', 1, 1),
(21, 1, 2, NULL, 1, '2025-04-20', 1, 1),
(22, 1, 2, NULL, 1, '2025-04-20', 1, 1),
(23, 1, 2, NULL, 4, '2025-04-20', 1, 1),
(24, 1, 2, 1, NULL, '2025-04-20', 1, 0),
(25, 9, 50, 9, NULL, '2025-04-25', 1, 0),
(26, 1, 2, 1, NULL, '2025-04-27', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `ClientHeight`
--

CREATE TABLE `ClientHeight` (
  `ClientHID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `ClientHeight` decimal(5,2) DEFAULT NULL,
  `UpdatedDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientHeight`
--

INSERT INTO `ClientHeight` (`ClientHID`, `ClientID`, `ClientHeight`, `UpdatedDate`) VALUES
(1, 1, 152.00, '2025-04-09 14:33:12'),
(2, 1, 153.00, '2025-04-17 14:33:38'),
(3, 1, 156.00, '2025-04-21 00:00:00'),
(4, 1, 142.00, '2025-04-21 00:00:00'),
(8, 1, 160.00, '2025-04-23 00:00:00'),
(9, 3, 170.00, '2025-04-23 00:00:00'),
(10, 8, 160.00, '2025-04-25 00:00:00'),
(11, 10, 145.00, '2025-04-25 00:00:00'),
(12, 1, 160.00, '2025-04-27 00:00:00'),
(13, 1, 160.00, '2025-04-27 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `ClientMeals`
--

CREATE TABLE `ClientMeals` (
  `ClientMealID` int(11) NOT NULL,
  `ClientPlanID` int(11) DEFAULT NULL,
  `MealID` int(11) DEFAULT NULL,
  `MealtimeID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientMeals`
--

INSERT INTO `ClientMeals` (`ClientMealID`, `ClientPlanID`, `MealID`, `MealtimeID`) VALUES
(1, 2, 1, 1),
(2, 2, 2, 2),
(3, 2, 3, 1),
(4, 2, 8, 5),
(5, 2, 5, 9),
(6, 40, 3, 2),
(7, 40, 5, 3),
(8, 41, 2, 3),
(9, 41, 3, 4),
(10, 50, 9, 2),
(11, 50, 3, 5),
(12, 54, 3, 2),
(13, 54, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `ClientPackages`
--

CREATE TABLE `ClientPackages` (
  `PackageID` int(11) NOT NULL,
  `PackageName` varchar(255) NOT NULL,
  `PackageType` enum('Workout','Diet') DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Duration` int(11) NOT NULL,
  `DurationUnit` enum('Day(s)','Week(s)','Month(s)','Year(s)') NOT NULL,
  `Description` text DEFAULT NULL,
  `Status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `CreatedOn` timestamp NOT NULL DEFAULT current_timestamp(),
  `CreatedBy` int(11) DEFAULT NULL,
  `ModifiedOn` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ModifiedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientPackages`
--

INSERT INTO `ClientPackages` (`PackageID`, `PackageName`, `PackageType`, `Price`, `Duration`, `DurationUnit`, `Description`, `Status`, `CreatedOn`, `CreatedBy`, `ModifiedOn`, `ModifiedBy`) VALUES
(1, 'Weight loss', 'Workout', 5000.00, 1, 'Month(s)', 'We arrange a meeting with you and discuss about your weight loss goals, Your current lifestyle and eating habits and your medical history. Then we will provide a diet plan, intermittent fasting plan. We gradually update your plans along with your progress. We are tracking your progress until you reach your goals. 24/7 online consultation available you can ask anything at anytime. We will help you to stay on track.Guiding available in both English and Sinhala languages. Any doubts? Please ask 🫶\n\n *BYE FAT-ONLINE* \n *By FlexWell*', 'Active', '2025-03-02 18:33:06', NULL, '2025-04-25 05:22:47', NULL),
(2, 'Weight loss', 'Workout', 3000.00, 1, 'Month(s)', 'workout bla bla', 'Active', '2025-03-02 18:33:06', NULL, '2025-03-03 03:36:33', NULL),
(3, 'Weigh Gain', 'Workout', 5000.00, 1, 'Month(s)', 'Weigh Gain bla bla', 'Active', '2025-03-02 18:33:06', NULL, '2025-03-03 03:36:37', NULL),
(4, 'PCOS', 'Diet', 3000.00, 1, 'Month(s)', 'PCOS bla bla', 'Active', '2025-03-02 18:33:06', NULL, '2025-03-03 03:36:40', NULL),
(5, 'Couple Package', 'Diet', 3000.00, 1, 'Month(s)', 'For couples', 'Active', '2025-03-02 18:33:06', NULL, '2025-03-03 03:36:43', NULL),
(6, 'Wedding Package', 'Diet', 15000.00, 1, 'Month(s)', 'Newly Wedded', 'Active', '2025-03-02 18:33:06', NULL, '2025-03-03 03:36:47', NULL),
(7, 'Package 1', 'Workout', 4000.00, 3, 'Month(s)', 'Description', 'Active', '2025-04-26 13:19:09', 12, '2025-04-26 13:19:09', 12),
(8, 'Package 2', 'Diet', 2000.00, 3, 'Month(s)', 'Package 2 description', 'Active', '2025-04-26 13:23:23', 12, '2025-04-26 13:23:23', 12),
(9, 'package 3', 'Workout', 4000.00, 3, 'Month(s)', 'package 3 description', 'Active', '2025-04-26 13:29:38', 12, '2025-04-26 13:29:38', 12),
(10, 'Weight Lodd', 'Workout', 2500.00, 1, 'Month(s)', 'This is our *online* package. We arrange a WhatsApp meeting with you and discuss about your weight loss goals, Your current *lifestyle* and *eating habits* and your *medical history.* Then we will provide a *diet plan,* *intermittent* *fasting plan* We gradually update your plans along with your progress. We are tracking your progress until you reach your goals. *24/7 online consultation* available you can ask anything at anytime. We will help you to stay on track.Guiding available in both English and Sinhala languages. ', 'Active', '2025-04-26 13:35:11', 12, '2025-04-26 13:35:11', 12);

-- --------------------------------------------------------

--
-- Table structure for table `ClientPlanInstrucs`
--

CREATE TABLE `ClientPlanInstrucs` (
  `ClientPlanInstrucsID` int(11) NOT NULL,
  `ClientPlanID` int(11) DEFAULT NULL,
  `InstrucStatus` enum('Normal','Important') DEFAULT NULL,
  `InstrucNo` int(11) DEFAULT NULL,
  `InstrucText` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientPlanInstrucs`
--

INSERT INTO `ClientPlanInstrucs` (`ClientPlanInstrucsID`, `ClientPlanID`, `InstrucStatus`, `InstrucNo`, `InstrucText`) VALUES
(1, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(2, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(3, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(4, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(5, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(6, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(7, 2, 'Normal', 7, 'Combine this diet plan with regular exercise and sufficient sleep\nfor best results.\n'),
(8, 41, 'Normal', 1, 'dsfsfsef'),
(9, 50, 'Normal', 1, 'note 1'),
(10, 54, 'Normal', 1, 'note 1');

-- --------------------------------------------------------

--
-- Table structure for table `ClientPlans`
--

CREATE TABLE `ClientPlans` (
  `PlanID` int(11) NOT NULL,
  `PlanName` varchar(50) NOT NULL,
  `StartDate` date NOT NULL,
  `EndDate` date NOT NULL,
  `Level` enum('Beginner','Intermediate','Advanced','') DEFAULT NULL,
  `PlanType` enum('Workout','Diet') DEFAULT NULL,
  `PackageID` int(11) DEFAULT NULL,
  `TrainerID` int(11) DEFAULT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `CreatedDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedDate` date DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Status` enum('Active','Completed') DEFAULT NULL,
  `RoutineExample` text DEFAULT NULL,
  `FinalNote` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientPlans`
--

INSERT INTO `ClientPlans` (`PlanID`, `PlanName`, `StartDate`, `EndDate`, `Level`, `PlanType`, `PackageID`, `TrainerID`, `ClientID`, `CreatedDate`, `UpdatedDate`, `Description`, `Status`, `RoutineExample`, `FinalNote`) VALUES
(1, '', '0000-00-00', '0000-00-00', 'Beginner', 'Workout', 1, 1, 1, '2025-03-17 05:57:28', '0000-00-00', NULL, NULL, NULL, ''),
(2, 'Diet Plan', '2025-04-23', '2025-04-30', 'Beginner', 'Diet', 1, 1, 1, '2025-04-12 06:17:31', '0000-00-00', 'Workout plan', 'Active', NULL, ''),
(3, 'Weight Loss Program', '2025-04-08', '2025-05-30', 'Beginner', 'Workout', 3, 1, 1, '2025-03-25 05:00:00', '2025-03-25', 'A 12-week program designed to help beginners lose weight through progressive resistance training and cardio.', 'Active', '3 days of strength training, 2 days of cardio, and 2 days of active recovery.', 'final noteeeeee'),
(4, 'Bulking Diet Plan', '2025-04-15', '2025-07-15', 'Intermediate', 'Diet', 4, 1, 1, '2025-04-10 09:15:00', '2025-04-10', 'A 3-month diet plan focused on clean bulking with high protein intake and controlled carbohydrate timing.', 'Completed', 'Daily caloric surplus of 300-500 calories with 2g protein per kg of bodyweight.', ''),
(27, 'Workout Routine', '2025-04-16', '2025-05-01', 'Beginner', 'Workout', 2, 1, 1, '2025-04-16 00:49:20', '2025-04-16', 'Refer the youtube videos for the correct method of doing the exercises', 'Completed', 'Push day 01, \r\nBeginner Calisthenics\r\nPush day 02\r\nBeginner Calisthenics\r\nPull day\r\nBeginnner Calisthenics', ''),
(28, 'Workout Routine', '2025-04-16', '2025-05-01', 'Beginner', 'Workout', 2, 1, 1, '2025-04-16 00:55:49', '2025-04-16', 'Refer the youtube videos for the correct method of doing the exercises', 'Completed', 'Push day 01, \r\nBeginner Calisthenics\r\nPush day 02\r\nBeginner Calisthenics\r\nPull day\r\nBeginnner Calisthenics', ''),
(32, 'Workout Routine', '2025-04-16', '2025-05-01', 'Intermediate', 'Workout', 2, 1, 1, '2025-04-16 01:04:07', '2025-04-16', 'Watch YouTube clips for learning the correct method of doing exercises you\r\nhave never done', 'Completed', '• Push day 01\r\n• Beginner Calisthenics\r\n• Push day 02\r\n• Beginner Calisthenics\r\n• Pull day\r\n• Beginner Calisthenics', ''),
(36, 'Summer Strength Program', '2025-04-16', '2025-04-30', 'Beginner', 'Workout', 2, 1, 1, '2025-04-16 01:24:50', '2025-04-16', 'Watch YouTube clips for learning the correct method of doing exercises you\r\nhave never done', 'Completed', '', ''),
(40, 'Diet plan 1', '2025-04-17', '2025-05-01', 'Beginner', 'Diet', 2, 1, 1, '2025-04-17 02:03:45', '2025-04-17', 'Note 1', 'Completed', 'routine', ''),
(41, 'Diet plan 1', '2025-04-18', '2025-05-01', 'Beginner', 'Diet', 2, 1, 1, '2025-04-17 02:08:37', '2025-04-17', 'note 1', 'Completed', 'routine', ''),
(42, 'Summer Strength Program', '2025-04-26', '2025-05-09', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 07:26:30', '2025-04-19', 'asdawd', 'Completed', 'awdawd', 'note'),
(43, 'Summer Strength Program', '2025-04-26', '2025-05-09', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 07:30:11', '2025-04-19', 'asdawd', 'Active', 'awdawd', ''),
(44, 'Summer Strength Program', '2025-04-26', '2025-05-10', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 08:11:26', '2025-04-19', 'test duplicate entry', 'Active', 'test duplicate entry', ''),
(45, 'Summer Strength Program', '2025-04-26', '2025-05-10', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 08:11:53', '2025-04-19', 'test duplicate entry', 'Active', 'test duplicate entry', ''),
(46, 'Summer Strength Program', '2025-04-26', '2025-05-10', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 08:12:14', '2025-04-19', 'test duplicate entry', 'Active', 'test duplicate entry', ''),
(47, 'Summer Strength Program', '2025-04-26', '2025-05-10', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 08:12:41', '2025-04-19', 'test duplicate entry', 'Active', 'test duplicate entry', ''),
(48, 'Summer Strength Program', '2025-04-26', '2025-05-09', 'Beginner', 'Workout', 2, 1, 1, '2025-04-19 08:15:52', '2025-04-19', 'duplicate test', 'Active', 'duplicate test', ''),
(49, 'Summer Strength Program', '2025-05-01', '2025-05-14', 'Intermediate', 'Workout', 2, 2, 5, '2025-04-20 17:39:02', '2025-04-20', 'workout plan test', 'Active', 'test routine', NULL),
(50, 'Diet plan 1', '2025-04-26', '2025-05-09', 'Beginner', 'Diet', 2, 3, 9, '2025-04-25 02:38:54', '2025-04-25', '', 'Active', '', NULL),
(51, 'Summer Strength Program', '2025-04-26', '2025-05-09', 'Beginner', 'Workout', 2, 1, 3, '2025-04-25 02:53:19', '2025-04-25', '', 'Active', '', NULL),
(52, 'Summer Strength Program', '2025-04-26', '2025-05-03', 'Beginner', 'Workout', 2, 1, 1, '2025-04-26 21:17:05', '2025-04-27', '', 'Active', '', NULL),
(53, 'Summer Strength Program', '2025-04-27', '2025-05-11', 'Beginner', 'Workout', 2, 1, 1, '2025-04-26 21:18:56', '2025-04-27', 'general notes', 'Active', '', NULL),
(54, 'Diet plan 1', '2025-04-17', '2025-05-11', 'Beginner', 'Diet', 2, 1, 1, '2025-04-26 21:31:23', '2025-04-27', '', 'Active', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ClientSubscriptions`
--

CREATE TABLE `ClientSubscriptions` (
  `SubscriptionID` int(11) NOT NULL,
  `PackageID` int(11) DEFAULT NULL,
  `OrderID` varchar(255) DEFAULT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `CreatedOn` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientSubscriptions`
--

INSERT INTO `ClientSubscriptions` (`SubscriptionID`, `PackageID`, `OrderID`, `ClientID`, `Status`, `CreatedOn`) VALUES
(1, 2, 'ORDER_67fba410ab728', 1, 'Active', '2025-04-13 08:16:34'),
(2, 2, 'ORDER_68055f32ab6f9', 3, 'Active', '2025-04-20 17:25:50'),
(3, 2, 'ORDER_680561ce62c8b', 5, 'Active', '2025-04-20 17:36:42'),
(4, 2, 'ORDER_680aed4e8a0d2', 8, 'Active', '2025-04-24 22:33:35'),
(5, 2, 'ORDER_680b25b74d41e', 9, 'Active', '2025-04-25 02:34:13'),
(6, 10, 'ORDER_680e623796aff', 1, 'Active', '2025-04-27 13:29:04'),
(7, 10, 'ORDER_680e84a7c86f4', 1, 'Active', '2025-04-27 15:55:56');

-- --------------------------------------------------------

--
-- Table structure for table `ClientWeight`
--

CREATE TABLE `ClientWeight` (
  `ClientWID` int(11) NOT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `Weight` decimal(5,2) DEFAULT NULL,
  `UpdatedDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWeight`
--

INSERT INTO `ClientWeight` (`ClientWID`, `ClientID`, `Weight`, `UpdatedDate`) VALUES
(2, 1, 41.00, '2025-04-02 09:01:04'),
(3, 1, 45.00, '2025-04-17 09:37:23'),
(4, 1, 46.00, '2025-04-17 09:37:23'),
(5, 1, 60.00, '2025-04-17 09:37:40'),
(7, 1, 48.00, '2024-12-10 09:39:02'),
(8, 1, 52.00, '2025-04-17 09:41:27'),
(9, 1, 41.00, '2025-04-17 09:41:58'),
(10, 1, 45.00, '2025-04-20 18:30:00'),
(11, 1, 45.00, '2025-04-20 18:30:00'),
(12, 1, 62.00, '2025-04-20 18:30:00'),
(13, 1, 42.00, '2025-04-20 18:30:00'),
(15, 1, 56.00, '2025-04-22 18:30:00'),
(16, 3, 70.00, '2025-04-22 18:30:00'),
(17, 8, 75.00, '2025-04-24 18:30:00'),
(18, 10, 21.00, '2025-04-24 18:30:00'),
(19, 1, 45.00, '2025-04-26 18:30:00'),
(20, 1, 45.00, '2025-04-26 18:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `ClientWorkoutCategories`
--

CREATE TABLE `ClientWorkoutCategories` (
  `CategoryID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Frequency` varchar(50) NOT NULL,
  `Note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWorkoutCategories`
--

INSERT INTO `ClientWorkoutCategories` (`CategoryID`, `ClientPlanID`, `Name`, `Frequency`, `Note`) VALUES
(1, 3, 'Upper Body', '2 times per week', 'Focus on push/pull movements with progressive overload.'),
(2, 3, 'Lower Body', '2 times per week', 'Mix of compound movements and isolation exercises for all major leg muscles.'),
(3, 3, 'Cardio', '3 times per week', 'Mix of HIIT and steady-state cardio to maximize fat loss.'),
(7, 27, 'Beginner Level Calisthenics', '3 days per week', NULL),
(8, 27, 'Beginner Level Calisthenics', '3 days per week', NULL),
(9, 27, 'Beginner Level Calisthenics', '3 days per week', NULL),
(10, 27, 'Beginner Level Calisthenics', '3 days per week', NULL),
(12, 32, 'Beginner level Calisthenics exercises', '3 days per week ', NULL),
(13, 32, 'Beginner level Calisthenics exercises', '3 days per week ', NULL),
(14, 32, 'Beginner level Calisthenics exercises', '3 days per week ', NULL),
(20, 42, 'sdfsdf', '2', NULL),
(21, 42, 'sdfsdf', '2', NULL),
(22, 44, 'test duplicate category', '', NULL),
(23, 44, 'test duplicate category', '', NULL),
(24, 44, 'test duplicate category', '', NULL),
(25, 44, 'test duplicate category', '', NULL),
(26, 42, 'duplicate test', '3', NULL),
(27, 49, 'Upper Body', '', NULL),
(28, 51, 'Upper Body ', '2 times per week ', NULL),
(29, 52, '', '', NULL),
(30, 53, 'Upper Body', '2* times per week', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ClientWorkoutExercises`
--

CREATE TABLE `ClientWorkoutExercises` (
  `ExerciseID` int(11) NOT NULL,
  `ClientExerciseID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `SectionID` int(11) DEFAULT NULL,
  `Name` varchar(50) NOT NULL,
  `Sets` int(11) NOT NULL,
  `Reps` int(11) NOT NULL,
  `Duration` varchar(50) NOT NULL,
  `RestTime` varchar(50) NOT NULL,
  `Notes` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWorkoutExercises`
--

INSERT INTO `ClientWorkoutExercises` (`ExerciseID`, `ClientExerciseID`, `ClientPlanID`, `SectionID`, `Name`, `Sets`, `Reps`, `Duration`, `RestTime`, `Notes`) VALUES
(1, 10, 3, 1, 'Dumbbell Bench Press', 3, 12, '30 seconds', '60 seconds', 'Maintain flat back and controlled movement'),
(2, 11, 3, 1, 'Seated Row', 3, 12, '30 seconds', '60 seconds', 'Focus on squeezing shoulder blades together'),
(3, 12, 3, 1, 'Shoulder Press', 3, 10, '30 seconds', '90 seconds', 'Start with lighter weight and perfect form'),
(4, 13, 3, 1, 'Goblet Squats', 4, 15, '45 seconds', '60 seconds', 'Keep chest up and go to parallel depth'),
(5, 14, 3, 1, 'Romanian Deadlift', 3, 12, '45 seconds', '90 seconds', 'Focus on hip hinge, not lower back'),
(6, 15, 3, 1, 'Treadmill Intervals', 10, 1, '30 seconds sprint/90 seconds walk', '0 seconds', 'Start with 5 min warm-up at moderate pace'),
(10, 1, 32, 1, 'Toe Touches', 3, 0, '30s', '', ''),
(11, 2, 32, 1, 'Incline Pushups', 3, 15, '', '', ''),
(12, 3, 32, 1, 'Toe Touches', 3, 0, '30s', '', ''),
(13, 4, 32, 1, 'Incline Pushups', 3, 15, '', '', ''),
(20, 10, 42, 17, 'Dumbbell Bench Press', 3, 1, '13', '41', 'xfvfvxfv'),
(21, 1, 44, 19, 'Bench Press', 3, 2, '', '', ''),
(22, 14, 42, 20, 'Romanian Deadlift', 3, 1, '12', '31', 'duplicate test'),
(23, 3, 49, 21, 'Bench Press', 3, 4, '12', '41', 'test'),
(24, 4, 51, 22, 'Bench Press', 3, 8, '30 sec', '', ''),
(25, 25, 53, 23, 'Bench Press', 3, 5, '30 sec', '60', '');

-- --------------------------------------------------------

--
-- Table structure for table `ClientWorkoutLogs`
--

CREATE TABLE `ClientWorkoutLogs` (
  `LogID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `PlanID` int(11) NOT NULL,
  `ExerciseID` int(11) NOT NULL,
  `LogDate` date NOT NULL DEFAULT current_timestamp(),
  `IsCompleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWorkoutLogs`
--

INSERT INTO `ClientWorkoutLogs` (`LogID`, `ClientID`, `PlanID`, `ExerciseID`, `LogDate`, `IsCompleted`) VALUES
(2, 1, 3, 10, '2025-04-19', 1),
(3, 1, 3, 11, '2025-04-19', 1),
(4, 1, 3, 12, '2025-04-19', 1),
(5, 1, 3, 13, '2025-04-19', 1),
(10, 1, 3, 14, '2025-04-19', 1),
(11, 1, 3, 15, '2025-04-19', 1),
(12, 1, 3, 10, '2025-04-20', 1),
(13, 1, 3, 11, '2025-04-20', 1),
(14, 5, 49, 3, '2025-04-20', 1),
(15, 5, 49, 3, '2025-04-21', 1),
(16, 1, 42, 14, '2025-04-24', 1),
(17, 3, 51, 4, '2025-04-25', 1),
(18, 1, 42, 14, '2025-04-26', 1),
(19, 1, 3, 10, '2025-04-27', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ClientWorkoutNotes`
--

CREATE TABLE `ClientWorkoutNotes` (
  `NoteID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `Content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWorkoutNotes`
--

INSERT INTO `ClientWorkoutNotes` (`NoteID`, `ClientPlanID`, `Content`) VALUES
(1, 3, 'Client has previous knee injury, avoid deep squats and lunges. Focus on proper form before increasing weights. Client prefers morning workouts for better adherence.'),
(2, 4, 'Client is lactose intolerant. Alternative protein sources have been included in the meal plans. Client should aim to eat every 3-4 hours for optimal protein synthesis and recovery.'),
(9, 32, 'Rest for 1-2 minutes between sets.'),
(10, 32, 'Perform each exercise with proper form to avoid injury.'),
(11, 32, 'Rest for 1-2 minutes between sets.'),
(12, 32, 'Perform each exercise with proper form to avoid injury.'),
(16, 42, 'sdsfefsef'),
(17, 44, 'test duplicate'),
(18, 42, 'duplicate test'),
(19, 49, 'test note 1'),
(20, 49, 'test note 2'),
(21, 51, 'Note 1'),
(22, 53, 'note 1');

-- --------------------------------------------------------

--
-- Table structure for table `ClientWorkoutSections`
--

CREATE TABLE `ClientWorkoutSections` (
  `SectionID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `ClientPlanID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ClientWorkoutSections`
--

INSERT INTO `ClientWorkoutSections` (`SectionID`, `CategoryID`, `ClientPlanID`, `Name`, `Description`) VALUES
(1, 1, 3, 'Chest & Triceps', 'Focus on controlled movements and full range of motion'),
(5, 1, 27, '', ''),
(6, 1, 27, '', ''),
(7, 1, 27, '', ''),
(8, 1, 27, '', ''),
(9, 1, 32, '', ''),
(10, 12, 32, '', ''),
(11, 12, 32, '', ''),
(17, 20, 42, 'dsvsv', 'sdvxdv'),
(18, 20, 42, 'dsvsv', 'sdvxdv'),
(19, 25, 44, 'test duplicate section', 'test'),
(20, 26, 42, 'duplicate test', 'duplicate test'),
(21, 27, 49, 'Chest', 'test'),
(22, 28, 51, 'Arms', ''),
(23, 30, 53, 'Triceps', '');

-- --------------------------------------------------------

--
-- Table structure for table `consultant_availability`
--

CREATE TABLE `consultant_availability` (
  `id` int(11) NOT NULL,
  `consultant_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_booked` tinyint(4) DEFAULT 0,
  `client_id` int(11) DEFAULT NULL,
  `meeting_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consultant_availability`
--

INSERT INTO `consultant_availability` (`id`, `consultant_id`, `date`, `start_time`, `end_time`, `is_booked`, `client_id`, `meeting_id`, `created_at`) VALUES
(1, 1, '2025-04-23', '06:00:00', '06:15:00', 0, NULL, NULL, '2025-04-23 01:34:05'),
(2, 1, '2025-04-23', '06:30:00', '06:45:00', 0, NULL, NULL, '2025-04-23 02:29:31'),
(3, 1, '2025-04-24', '06:00:00', '06:15:00', 0, NULL, NULL, '2025-04-23 02:30:34'),
(4, 1, '2025-04-24', '07:00:00', '07:30:00', 0, NULL, NULL, '2025-04-24 00:12:09'),
(5, 1, '2025-04-25', '06:15:00', '07:30:00', 0, NULL, NULL, '2025-04-24 00:12:16'),
(6, 14, '2025-04-24', '06:00:00', '06:30:00', 0, NULL, NULL, '2025-04-24 01:27:58'),
(7, 1, '2025-04-24', '09:45:00', '10:15:00', 0, NULL, NULL, '2025-04-24 06:25:41'),
(8, 1, '2025-04-26', '10:30:00', '11:30:00', 1, NULL, NULL, '2025-04-24 21:58:06'),
(9, 1, '2025-04-27', '06:00:00', '06:30:00', 1, NULL, NULL, '2025-04-26 09:06:09'),
(10, 1, '2025-04-28', '06:00:00', '06:15:00', 1, NULL, NULL, '2025-04-26 09:07:57'),
(11, 1, '2025-04-27', '07:00:00', '07:15:00', 1, NULL, NULL, '2025-04-26 09:10:11'),
(12, 1, '2025-04-28', '08:00:00', '08:30:00', 1, NULL, NULL, '2025-04-26 13:36:53'),
(13, 1, '2025-04-30', '09:00:00', '10:00:00', 1, NULL, NULL, '2025-04-27 06:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `Consultations`
--

CREATE TABLE `Consultations` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `consultation_date` date DEFAULT NULL,
  `consultation_time` time DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` enum('Scheduled','Completed','Cancelled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Desserts`
--

CREATE TABLE `Desserts` (
  `DessertID` int(11) NOT NULL,
  `DessertName` varchar(50) NOT NULL,
  `Image` blob DEFAULT NULL,
  `Calories` float NOT NULL,
  `Carbs` int(11) NOT NULL,
  `Fat` int(11) NOT NULL,
  `Protein` int(11) NOT NULL,
  `PortionDescription` varchar(100) NOT NULL,
  `PortionWeight` int(11) NOT NULL,
  `UpdatedDate` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Desserts`
--

INSERT INTO `Desserts` (`DessertID`, `DessertName`, `Image`, `Calories`, `Carbs`, `Fat`, `Protein`, `PortionDescription`, `PortionWeight`, `UpdatedDate`) VALUES
(1, 'Apple, raw', 0x75706c6f6164732f64657373657274732f6170706c652e61766966, 61, 15, 0, 0, '1 small (165g)', 165, '2025-04-26'),
(2, 'Orange, raw', 0x75706c6f6164732f64657373657274732f6f72616e67652e77656270, 50, 12, 0, 1, '1 cup (180g)', 180, '2025-04-26'),
(3, 'Almonds, unroasted', 0x75706c6f6164732f64657373657274732f616c6d6f6e732e77656270, 626, 20, 51, 21, '1 cup (141g)', 141, '2025-04-26'),
(4, 'Apple, raw', 0x75706c6f6164732f64657373657274732f6170706c652e61766966, 61, 15, 0, 0, '1 small', 100, '2025-04-26'),
(8, 'Banana, raw', 0x75706c6f6164732f64657373657274732f436176656e646973685f42616e616e615f44532e6a7067, 97, 23, 0, 1, '1 cup, mashed', 100, '2025-04-26'),
(9, 'Apple, dried', NULL, 243, 66, 0, 1, 'Quantity not specified (40g)', 40, '2025-04-26'),
(10, 'Avocado, raw', NULL, 240, 13, 22, 3, '1 fruit (150g)', 150, '2025-04-26'),
(11, 'Pistachio nuts, NFS', NULL, 331.8, 16, 27, 12, '1 cup, NFS (58g)', 58, '2025-04-26'),
(12, 'Papaya, raw', NULL, 98.9, 25, 1, 1, '1 cup, mashed (230g)', 230, '2025-04-26'),
(13, 'Pineapple, raw', NULL, 33.6, 8, 0, 0, '1 slice (56g)', 56, '2025-04-26'),
(14, 'Grapes, raw', NULL, 5.8, 1, 0, 0, '1 grape (7g)', 7, '2025-04-26'),
(15, 'Mandarin, seedless, peeled, raw', NULL, 55.6, 13, 1, 1, '100g (Default)', 100, '2025-04-26'),
(16, 'Yogurt, plain, whole milk', NULL, 77.3, 6, 5, 4, '100g (Default)', 100, '2025-04-26'),
(17, 'Kiwi fruit, raw', 0x75706c6f6164732f64657373657274732f4b6977692d66727569742e77656270, 48, 11, 0, 1, '1 fruit (75g)', 75, '2025-04-26'),
(18, 'Strawberries, raw', 0x75706c6f6164732f64657373657274732f737472617762657272792e6a706567, 6.5, 1, 0, 0, '1 fruit (18g)', 18, '2025-04-26'),
(19, 'Blackberries, raw', NULL, 2.2, 1, 0, 0, '1 blackberry (5g)', 5, '2025-04-26'),
(22, 'Blueberries, raw', 0x75706c6f6164732f64657373657274732f626c756562657272792e6a7067, 1.3, 0, 0, 0, '1 berry (2g)', 2, '2025-04-26');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization_id`) VALUES
(1, 'Dr. John Smith', 1),
(2, 'Dr. Alice Brown', 2),
(3, 'Dr. Michael Green', 3),
(4, 'Dr. Sarah White', 4),
(5, 'Dr. James Black', 5),
(6, 'Dr. Anil Doe', 6);

-- --------------------------------------------------------

--
-- Table structure for table `Equipments`
--

CREATE TABLE `Equipments` (
  `EquipmentID` int(11) NOT NULL,
  `EquipmentName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Equipments`
--

INSERT INTO `Equipments` (`EquipmentID`, `EquipmentName`, `Description`, `Image`) VALUES
(1, 'Dumbell', 'Dumbbells are versatile free weights used for various exercises, targeting individual muscles or multiple muscle groups simultaneously', 0x75706c6f6164732f65717569706d656e74732f363830333438353563343762622e6a706567),
(2, 'Flat Bench', 'A gym bench is a piece of fitness equipment used to support the body during weight training exercises, primarily for building upper body strength.', 0x75706c6f6164732f65717569706d656e74732f363830626431346130633362322e77656270),
(3, 'Resistance Band', 'Resistance bands are elastic bands used for strength training, flexibility, and rehabilitation by providing resistance during exercise.', 0x75706c6f6164732f65717569706d656e74732f363830626431356162323133622e77656270),
(4, 'Treadmill', 'A treadmill is a versatile piece of exercise equipment used for walking, running, or jogging in place.', 0x75706c6f6164732f65717569706d656e74732f363830333461663435366465652e77656270),
(5, 'Exercise Bikes', 'Exercise bikes are primarily used for cardiovascular health, providing a low-impact way to improve stamina and endurance, while also strengthening leg muscles.', 0x75706c6f6164732f65717569706d656e74732f363830333435306539633531382e6a7067),
(7, 'Seated Cable Row Machine ', 'The Seated Cable Row machine is a fixed cable machine with a bench and footplates, designed to work back and arm muscles. ', 0x75706c6f6164732f65717569706d656e74732f363830333736356336316665362e706e67),
(8, 'Handle', 'Gym handles are used as attachments on machines or cables to modify the grip and range of motion for various exercises.', 0x75706c6f6164732f65717569706d656e74732f363830333736623261323962362e6a7067),
(9, 'Barbell', 'A barbell is a long, straight metal bar with weight plates that attach to each end, used for strength training exercises.', 0x75706c6f6164732f65717569706d656e74732f363830333736663533333132662e6a7067),
(10, 'Kettlebell', 'Kettlebells are versatile, cannonball-shaped weights with a handle, used for a wide range of dynamic exercises that combine strength, power, and cardiovascular training.', 0x75706c6f6164732f65717569706d656e74732f363830626431363463633865352e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `ExerciseEquipment`
--

CREATE TABLE `ExerciseEquipment` (
  `ID` int(11) NOT NULL,
  `ExerciseID` int(11) NOT NULL,
  `EquipmentID` int(11) NOT NULL,
  `Status` enum('Required','Optional') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ExerciseEquipment`
--

INSERT INTO `ExerciseEquipment` (`ID`, `ExerciseID`, `EquipmentID`, `Status`) VALUES
(8, 23, 2, 'Optional'),
(9, 10, 1, 'Required'),
(10, 10, 2, 'Required'),
(12, 25, 2, 'Required'),
(13, 25, 3, 'Optional'),
(14, 27, 2, 'Required'),
(15, 27, 3, 'Required'),
(16, 28, 3, 'Required'),
(20, 1, 2, 'Required');

-- --------------------------------------------------------

--
-- Table structure for table `Exercises`
--

CREATE TABLE `Exercises` (
  `ExerciseID` int(11) NOT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `ExerciseName` varchar(100) DEFAULT NULL,
  `PrimaryMuscleGroup` varchar(50) DEFAULT NULL,
  `Attachment` varchar(255) DEFAULT NULL,
  `EquipmentID` int(11) DEFAULT NULL,
  `Description` text NOT NULL,
  `Difficulty` enum('Beginner','Intermediate','Advanced') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Exercises`
--

INSERT INTO `Exercises` (`ExerciseID`, `CategoryID`, `ExerciseName`, `PrimaryMuscleGroup`, `Attachment`, `EquipmentID`, `Description`, `Difficulty`) VALUES
(1, 20, 'Bench Press', 'Chest', 'https://www.youtube.com/embed/SCVCLChPQFY', 1, 'This is the description', 'Intermediate'),
(2, 20, 'test 1', 'Forearms', '', 2, 'edit\r\n', 'Beginner'),
(3, 20, 'Bench Press', 'Chest', NULL, 2, '', 'Intermediate'),
(4, 20, 'Bench Press', 'Forearms', 'https://www.youtube.com/embed/VmB1G1K7v94', 2, '', 'Intermediate'),
(10, 28, 'Dumbbell Bench Press', 'Chest', 'https://www.youtube.com/embed/VmB1G1K7v94', 2, 'The Dumbbell Bench Press is a strength training exercise that targets the chest, shoulders, and triceps. Performed while lying on a bench, it involves pressing a pair of dumbbells upward from chest level and lowering them in a controlled motion. It promotes muscle balance and range of motion compared to the barbell version.', 'Intermediate'),
(11, 28, 'Seated Row', 'Back', 'https://www.youtube.com/embed/GZbfZ033f74', 7, '', 'Intermediate'),
(12, 28, 'Shoulder Press', 'Shoulders', 'https://www.youtube.com/embed/0JfYxMRsUCQ', 9, '', 'Beginner'),
(13, 28, 'Goblet Squats', 'Quadriceps', 'https://www.youtube.com/embed/MeIiIdhvXT4', 10, '', 'Advanced'),
(14, 28, 'Romanian Deadlift', 'Lower Back', 'https://www.youtube.com/embed/7j-2w4-P14I', 1, 'The Romanian Deadlift (RDL) is a compound exercise that primarily targets the hamstrings, glutes, and lower back. Performed with a slight knee bend, it involves hinging at the hips to lower the barbell or dumbbells down the front of the legs, then returning to a standing position. It emphasizes hip mobility and posterior chain strength.', 'Advanced'),
(15, 37, 'Treadmill Intervals', 'Full Body', 'https://www.youtube.com/embed/ufhM_9eLU-s', 4, '', 'Beginner'),
(19, 30, 'test dd', 'Biceps', 'https://www.youtube.com/embed/SCVCLChPQFY', 4, 'description', 'Beginner'),
(21, 21, 'status test', 'Shoulders', 'https://www.youtube.com/embed/hWbUlkb5Ms4', NULL, 'asdasdasd', 'Beginner'),
(22, 24, 'status test 2', 'Shoulders', 'https://www.youtube.com/embed/SCVCLChPQFY', NULL, 'sdfsdf', 'Advanced'),
(23, 24, 'status test 2', 'Shoulders', 'https://www.youtube.com/embed/SCVCLChPQFY', NULL, 'sdfsdf', 'Advanced'),
(25, 21, 'Bench Press', 'Biceps', 'https://www.youtube.com/embed/hWbUlkb5Ms4', NULL, 'Description', 'Beginner'),
(26, 24, 'Bench Press', 'Shoulders', NULL, NULL, 'description', 'Intermediate'),
(27, 28, '123', 'Shoulders', 'https://www.youtube.com/embed/hWbUlkb5Ms4', NULL, '123', 'Intermediate'),
(28, 31, '123', 'Shoulders', 'https://www.youtube.com/embed/hWbUlkb5Ms4', NULL, '123', 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Ingredient`
--

CREATE TABLE `Ingredient` (
  `IngredientID` int(11) NOT NULL,
  `IngredientName` varchar(100) DEFAULT NULL,
  `PortionDescription` varchar(100) DEFAULT NULL,
  `PortionWeight` int(11) NOT NULL,
  `Calories` float DEFAULT NULL,
  `Carbs` int(11) DEFAULT NULL,
  `Fat` int(11) DEFAULT NULL,
  `Protein` int(11) DEFAULT NULL,
  `UpdatedDate` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Ingredient`
--

INSERT INTO `Ingredient` (`IngredientID`, `IngredientName`, `PortionDescription`, `PortionWeight`, `Calories`, `Carbs`, `Fat`, `Protein`, `UpdatedDate`) VALUES
(1, 'Salt', 'Tsp', 0, 747, 12, 73, 10, '2025-04-20'),
(2, 'Chicken feet', '1 foot (35g)', 35, 75.25, 0, 5, 7, '2025-04-25'),
(3, 'Apple, raw', '1 small (165g)', 165, 100.65, 24, 0, 0, '2025-04-20'),
(4, 'Sugar, brown', '1 teaspoon, NFS (4.6g)', 5, 380, 98, 0, 0, '2025-04-20'),
(5, 'Rice, white, medium-grain, raw, enriched', '100g (Reference)', 100, 1506, 79, 1, 7, '2025-04-17'),
(6, 'Oats, raw', '1 cup (80g)', 80, 379, 68, 7, 13, '2025-04-20'),
(7, 'Milk, whole', '1 cup (244g)', 244, 61, 5, 3, 3, '2025-04-20'),
(8, 'Spinach, raw', '1 cup (25g)', 25, 6.8, 1, 0, 1, '2025-04-17'),
(9, 'Tomatoes, raw', '1 whole (125g)', 125, 20, 4, 0, 1, '2025-04-20'),
(10, 'Onions, raw', '1 cup (160g)', 160, 38, 8, 0, 1, '2025-04-20'),
(11, 'Fish, salmon, canned', '1 small can (75g)', 75, 136, 0, 4, 25, '2025-04-20'),
(12, 'Lentils, mature seeds, cooked, boiled, without salt', '100g (Reference)', 100, 487, 20, 0, 9, '2025-04-17'),
(13, 'Carrots, raw', '1 regular carrot (60g)', 60, 26.4, 6, 0, 1, '2025-04-17'),
(15, 'Olive oil', '1 tablespoon (14g)', 14, 126, 0, 14, 0, '2025-04-17'),
(16, 'Broccoli, raw', '1 cup (90g)', 90, 35.1, 6, 0, 2, '2025-04-17'),
(17, 'Peas, green, raw', 'No description (145g)', 145, 491.6, 21, 1, 8, '2025-04-17'),
(18, 'Soy sauce', '1 tablespoon (16g)', 16, 8.5, 1, 0, 1, '2025-04-17'),
(19, 'Fish, white, mixed species, grilled', '1 large fillet (135g)', 135, 168.8, 0, 5, 30, '2025-04-17'),
(20, 'Avocado, raw', '1 cup, mashed or pureed (230g)', 230, 368, 20, 34, 5, '2025-04-17'),
(21, 'Beans, black, mature seeds, raw', '100g (Reference)', 100, 1425, 62, 1, 22, '2025-04-17'),
(22, 'Garlic, raw', '1 cup (135g)', 135, 193.1, 38, 1, 9, '2025-04-17'),
(23, 'Tomato chili sauce', '1 tablespoon (17g)', 17, 15.6, 3, 0, 0, '2025-04-17'),
(24, 'Chickpeas, NFS', '1 cup (185g)', 185, 390.4, 47, 17, 15, '2025-04-17'),
(25, 'Spices, curry powder', 'No description (2g)', 2, 27.2, 1, 0, 0, '2025-04-17'),
(26, 'Cabbage, raw', '100g (Reference)', 100, 103, 6, 0, 1, '2025-04-17'),
(27, 'Pumpkin, raw', '100g (Reference)', 100, 109, 7, 0, 1, '2025-04-17'),
(29, 'Salt, table', 'No description (6g)', 6, 0, 0, 0, 0, '2025-04-17'),
(30, 'Olives, green', '1 olive (4g)', 4, 5.8, 0, 1, 0, '2025-04-17'),
(31, 'Celery, raw', '1 cup (120g)', 120, 20.4, 4, 0, 1, '2025-04-17'),
(32, 'Rice, brown, long grain, unenriched, raw', '100g (Default)', 100, 368.4, 77, 3, 7, '2025-04-17'),
(33, 'Cucumber, raw', '1 miniature (65g)', 65, 10.4, 2, 0, 0, '2025-04-17'),
(34, 'Beef, roast', '1 cup (135g)', 135, 278.1, 0, 13, 39, '2025-04-18'),
(35, 'Beef, ground', '1 cup (125g)', 125, 326.3, 0, 21, 32, '2025-04-20'),
(36, 'Wild rice, dry, raw', '100g (Default)', 100, 358.6, 76, 2, 13, '2025-04-24'),
(37, 'Sugar, cinnamon', '1 teaspoon (4.2g)', 4, 16.4, 4, 0, 0, '2025-04-24'),
(38, 'Chicken, tail', '1 tail (30g)', 30, 136.2, 0, 12, 6, '2025-04-24'),
(39, 'Apple cider', '1 fl oz (no ice) (31g)', 31, 14.3, 4, 0, 0, '2025-04-24'),
(40, 'Apple, dried', 'Quantity not specified (40g)', 40, 97.2, 26, 0, 0, '2025-04-24'),
(41, 'Cashews, salted', '1 package (50g)', 50, 289, 16, 24, 7, '2025-04-24'),
(42, 'Fried broccoli', '1 floweret (13g)', 13, 29, 3, 2, 1, '2025-04-24'),
(43, 'Noodles, cooked', '1 cup, cooked (160g)', 160, 219.2, 40, 3, 7, '2025-04-24'),
(44, 'Apple, candied', 'Quantity not specified (320g)', 320, 428.8, 95, 7, 4, '2025-04-25'),
(45, 'Soup, chicken', '1 cup (245g)', 245, 98, 10, 3, 8, '2025-04-25');

-- --------------------------------------------------------

--
-- Table structure for table `Instructions`
--

CREATE TABLE `Instructions` (
  `InstructionID` int(11) NOT NULL,
  `ExerciseID` int(11) DEFAULT NULL,
  `StepNumber` int(11) DEFAULT NULL,
  `InstructionText` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Instructions`
--

INSERT INTO `Instructions` (`InstructionID`, `ExerciseID`, `StepNumber`, `InstructionText`) VALUES
(2, 7, 1, 'Step 1'),
(3, NULL, 1, 'step 2'),
(5, 8, 1, 'latest2'),
(8, 9, 1, 'latest 2'),
(9, 9, 2, 'latest 3'),
(10, 9, 3, 'latest 4'),
(15, 11, 1, 'Sit upright, grasp the handle with arms extended.'),
(16, 11, 2, 'Pull the handle toward your torso, squeezing your shoulder blades.'),
(17, 11, 3, 'Slowly return to the start position.'),
(18, 11, 4, 'Keep core tight and back straight.'),
(19, 12, 1, 'Hold dumbbells at shoulder height, palms facing forward.'),
(20, 12, 2, 'Press the weights overhead until your arms are straight.'),
(21, 12, 3, 'Lower back with control to the starting position.'),
(22, 12, 4, 'Keep core engaged and avoid arching your back.  4'),
(23, 13, 1, 'Hold the weight close to your chest with both hands.'),
(24, 13, 2, 'Squat down, pushing your hips back and bending your knees.'),
(25, 13, 3, 'Go as low as comfortable, keeping your chest up.'),
(26, 13, 4, 'Push through your heels to return to standing.'),
(31, 15, 1, 'Start with a 5-minute warm-up walk or jog.'),
(32, 15, 2, 'Run or sprint for 30–60 seconds at high speed.'),
(33, 15, 3, 'Walk or jog for 1–2 minutes for recovery.'),
(34, 15, 4, 'Repeat intervals for 15–30 minutes.'),
(35, 15, 5, 'End with a 5-minute cool-down walk.'),
(36, 16, 1, '12eqwe'),
(37, 17, 1, 'SVSE'),
(42, 19, 1, 'adadwa'),
(43, 19, 2, 'awdawdawd'),
(48, 14, 1, 'Hold weights in front of your thighs, feet hip-width apart.'),
(49, 14, 2, 'Hinge at the hips, keeping your back straight as you lower the weights.'),
(50, 14, 3, 'Lower until you feel a stretch in your hamstrings.'),
(51, 14, 4, 'Return to the start by pushing hips forward.'),
(54, 2, 1, 'strerf'),
(55, 21, 1, 'dawdawd'),
(58, 22, 1, 'sfsefsef'),
(59, 22, 1, 'sfsefsef'),
(64, 23, 1, 'ufyguguyg'),
(65, 10, 1, 'Lie flat on a bench with a dumbbell in each hand, held above your chest.'),
(66, 10, 2, 'Lower the dumbbells slowly to chest level.'),
(67, 10, 3, 'Press the dumbbells upward until your arms are fully extended.'),
(68, 10, 4, 'Repeat for the desired reps.'),
(70, 25, 1, 'step 1'),
(71, 25, 2, 'step 2'),
(72, 27, 1, '123'),
(73, 28, 1, '123'),
(77, 1, 1, 'step 1');

-- --------------------------------------------------------

--
-- Table structure for table `JoinUs`
--

CREATE TABLE `JoinUs` (
  `Email` varchar(255) NOT NULL,
  `FirstName` varchar(100) DEFAULT NULL,
  `LastName` varchar(100) DEFAULT NULL,
  `Profession` enum('Trainer','Medical Practitioner') DEFAULT NULL,
  `Document` blob DEFAULT NULL,
  `Approval` tinyint(1) DEFAULT NULL,
  `Credentials` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `JoinUs`
--

INSERT INTO `JoinUs` (`Email`, `FirstName`, `LastName`, `Profession`, `Document`, `Approval`, `Credentials`) VALUES
('fathumaminha@gmail.com', 'Minha', 'Quadir', 'Trainer', 0x68747470733a2f2f64726976652e676f6f676c652e636f6d2f66696c652f642f317371547a66707077554d37454f36327136486769734571525a775474386b44612f76696577, 1, '1');

-- --------------------------------------------------------

--
-- Table structure for table `Meal`
--

CREATE TABLE `Meal` (
  `MealID` int(11) NOT NULL,
  `MealName` varchar(100) DEFAULT NULL,
  `MCategoryID` int(11) DEFAULT NULL,
  `MealImage` varchar(255) DEFAULT NULL,
  `Calories` decimal(10,2) DEFAULT 0.00,
  `Carbs` decimal(10,2) DEFAULT 0.00,
  `Fat` decimal(10,2) DEFAULT 0.00,
  `Protein` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Meal`
--

INSERT INTO `Meal` (`MealID`, `MealName`, `MCategoryID`, `MealImage`, `Calories`, `Carbs`, `Fat`, `Protein`) VALUES
(1, 'Meal 1', 2, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/67fa5e0648174.png', 747.00, 12.00, 73.00, 10.00),
(2, 'Rice', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/67fa5e356004f.webp', 1642.00, 79.00, 5.00, 32.00),
(3, 'Oat Meal', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/6801316303c1f.webp', 440.00, 73.00, 10.00, 16.00),
(4, 'Rice and Curry', 2, '', 1516.40, 81.00, 1.00, 7.00),
(5, 'Biriyani', 2, '', 3514.00, 181.00, 3.00, 22.00),
(8, 'Test meal 2 ', 2, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/67fa5c27eb31e.png', 0.00, 0.00, 0.00, 0.00),
(9, 'Noodles', 2, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/6800c9b30e4f0.jpeg', 0.00, 0.00, 0.00, 0.00),
(11, 'Brown Rice and Vegetables', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/68014f9f1bcab.jpeg', 511.20, 91.50, 3.00, 9.00),
(12, 'Pumpkin fishy salad', 1, NULL, 160.00, 7.00, 1.50, 10.50),
(14, 'Tomatoe and Carrot salad', 1, NULL, 123.20, 25.00, 0.00, 3.00),
(16, 'Cucumber Salad', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/68032f83427f6.jpeg', 10.40, 2.00, 0.00, 0.00),
(17, 'Vege Salad', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/68087a3f4b31f.webp', 385.20, 23.00, 34.00, 6.00),
(18, 'Mediterranean Brown Rice Salad', 1, '/Applications/XAMPP/xamppfiles/htdocs/Flexwell/public/uploads/meals/680ca6977c8f4.jpg', 1058.60, 130.00, 51.00, 23.00),
(19, '123', 1, NULL, 75.25, 0.00, 5.00, 7.00);

-- --------------------------------------------------------

--
-- Table structure for table `MealCategories`
--

CREATE TABLE `MealCategories` (
  `MCategoryID` int(11) NOT NULL,
  `MCategoryName` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MealCategories`
--

INSERT INTO `MealCategories` (`MCategoryID`, `MCategoryName`) VALUES
(1, 'Veg'),
(2, 'Non Veg');

-- --------------------------------------------------------

--
-- Table structure for table `MealIngredient`
--

CREATE TABLE `MealIngredient` (
  `MealIngID` int(11) NOT NULL,
  `MealID` int(11) DEFAULT NULL,
  `IngredientID` int(11) DEFAULT NULL,
  `IngredientQuantity` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MealIngredient`
--

INSERT INTO `MealIngredient` (`MealIngID`, `MealID`, `IngredientID`, `IngredientQuantity`) VALUES
(12, 8, 1, 1),
(15, 9, 1, 12),
(44, 14, 9, 2),
(45, 14, 23, 3),
(46, 14, 13, 1),
(52, NULL, 1, 1),
(53, NULL, 1, 1),
(54, NULL, 6, 1),
(55, NULL, 1, 1),
(56, NULL, 5, 2),
(86, 12, 11, 0.5),
(87, 12, 27, 1),
(88, 11, 32, 1),
(89, 11, 33, 1),
(90, 11, 26, 0.5),
(91, 11, 13, 1),
(92, 11, 27, 0.5),
(117, 4, 33, 1),
(118, 4, 5, 1),
(119, 5, 1, 1),
(120, 5, 5, 2),
(121, 5, 33, 1),
(122, 5, 17, 1),
(125, 16, 33, 1),
(126, 16, 29, 2),
(127, 2, 29, 1),
(128, 2, 11, 1),
(129, 2, 5, 1),
(133, 17, 8, 1),
(134, 17, 20, 1),
(135, 17, 33, 1),
(138, 18, 32, 1),
(139, 18, 24, 1),
(140, 18, 9, 1),
(141, 18, 33, 1),
(142, 18, 30, 3),
(143, 18, 15, 2),
(144, 19, 2, 1),
(145, 3, 6, 1),
(146, 3, 7, 1),
(147, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `MealInstructions`
--

CREATE TABLE `MealInstructions` (
  `MealInstrID` int(11) NOT NULL,
  `MealID` int(11) DEFAULT NULL,
  `StepNumber` int(11) DEFAULT NULL,
  `InstrucText` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MealInstructions`
--

INSERT INTO `MealInstructions` (`MealInstrID`, `MealID`, `StepNumber`, `InstrucText`) VALUES
(9, 8, 0, '2'),
(12, 9, 0, 'Boil Water'),
(24, 14, 1, 'Boil the water and cook the carrot'),
(25, 14, 2, 'Top with tomatoe sauce and tomatoe cubes'),
(40, 12, 1, 'Boil water and add pumpkin'),
(41, 11, 1, 'Cook brown rice with pumpkin, cabbage and carrot'),
(61, 4, 1, 'adawdawd'),
(62, 4, 2, 'Cook the rice'),
(63, 5, 1, 'Boil water and cook'),
(66, 16, 1, 'Cut the cucumber into slices'),
(67, 16, 2, 'Add salt and mix well'),
(68, 2, 1, 'edit 3'),
(69, 2, 2, 'instruction 2'),
(72, 17, 1, 'Cut the vegetables'),
(73, 17, 2, 'mix them with salt and pepper'),
(76, 18, 1, 'Mix cooked brown rice with chickpeas, cherry tomatoes, cucumbers, and olives.'),
(77, 18, 2, 'Dress with olive oil.'),
(78, 19, 1, '1'),
(79, 3, 1, 'Boil the milk'),
(80, 3, 2, 'Add 1 cup of oats'),
(81, 1, 1, 'edit 3');

-- --------------------------------------------------------

--
-- Table structure for table `MealTimes`
--

CREATE TABLE `MealTimes` (
  `MealTimeID` int(11) NOT NULL,
  `MealTime` varchar(50) NOT NULL,
  `MealTimeDescription` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MealTimes`
--

INSERT INTO `MealTimes` (`MealTimeID`, `MealTime`, `MealTimeDescription`) VALUES
(1, 'Early Morning', '6:00 AM - 7:00 AM: Light meal to kickstart your metabolism'),
(2, 'Breakfast', '8:00 AM - 9:00 AM : Most important meal of the day'),
(3, 'Mid-Morning', '10:30 AM - 11:30 AM : Light snack to maintain energy'),
(4, 'Lunch', '1:00 PM - 2:00 PM : Balanced meal for sustained energy'),
(5, 'Evening Snack', '4:00 PM - 5:00 PM : Small portion to avoid hunger'),
(6, 'Pre-Workout', '30-45 minutes before exercise : Energy boosting meal'),
(7, 'Post-Workout', 'Within 30 minutes after exercise : Recovery nutrition'),
(8, 'Dinner', '7:00 PM - 8:00 PM : Light and nutritious evening meal'),
(9, 'Late Night', '9:00 PM - 10:00 PM : Very light if needed, optional');

-- --------------------------------------------------------

--
-- Table structure for table `medical_consultant`
--

CREATE TABLE `medical_consultant` (
  `McID` int(11) NOT NULL,
  `Specialization` enum('exercise','nutrition','both') NOT NULL,
  `UserID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_consultant`
--

INSERT INTO `medical_consultant` (`McID`, `Specialization`, `UserID`) VALUES
(1, 'both', 14);

-- --------------------------------------------------------

--
-- Table structure for table `medical_meetings`
--

CREATE TABLE `medical_meetings` (
  `ID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `ConsultantID` int(11) NOT NULL,
  `Date` datetime NOT NULL,
  `Status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `Specialization` enum('exercise','nutrition','both') NOT NULL,
  `Notes` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_meetings`
--

INSERT INTO `medical_meetings` (`ID`, `UserID`, `ConsultantID`, `Date`, `Status`, `Specialization`, `Notes`, `link`, `created_at`, `updated_at`) VALUES
(1, 31, 1, '2025-04-24 06:00:00', 'completed', 'exercise', '', NULL, '2025-04-24 10:23:28', '2025-04-25 00:05:22'),
(2, 31, 1, '2025-04-24 06:00:00', 'completed', 'exercise', '', NULL, '2025-04-24 11:01:11', '2025-04-25 00:05:08'),
(3, 31, 1, '2025-04-25 06:15:00', 'completed', 'exercise', '', NULL, '2025-04-24 23:54:42', '2025-04-27 09:46:27'),
(4, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', NULL, '2025-04-25 01:29:54', '2025-04-26 06:27:56'),
(5, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:34:00', '2025-04-26 06:28:05'),
(6, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:35:59', '2025-04-26 06:28:13'),
(7, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:36:21', '2025-04-26 06:28:20'),
(8, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:38:01', '2025-04-26 06:28:27'),
(9, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:42:43', '2025-04-26 06:28:37'),
(10, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:43:43', '2025-04-27 09:46:27'),
(11, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:47:59', '2025-04-27 09:46:27'),
(12, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:48:11', '2025-04-27 09:46:27'),
(13, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/new?meeting_id=d34fd29ca1', '2025-04-26 03:49:08', '2025-04-27 09:46:27'),
(14, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/kiz-qgwi-rcv', '2025-04-26 04:45:59', '2025-04-27 09:46:27'),
(15, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/zmw-qfyt-pdq', '2025-04-26 07:48:02', '2025-04-27 09:46:27'),
(16, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/eph-scnk-rpp', '2025-04-26 12:22:55', '2025-04-27 09:46:27'),
(17, 31, 1, '2025-04-26 10:30:00', 'completed', 'exercise', '', 'https://meet.google.com/yqs-cafy-doj', '2025-04-26 12:32:50', '2025-04-27 09:46:27'),
(18, 31, 1, '2025-04-27 06:00:00', 'completed', 'exercise', '', 'https://meet.google.com/sab-dvkt-mjy', '2025-04-26 12:36:27', '2025-04-27 09:46:27'),
(19, 31, 1, '2025-04-28 06:00:00', 'completed', 'exercise', '', 'https://meet.google.com/qxg-csgr-udr', '2025-04-26 12:38:08', '2025-04-28 01:06:19'),
(20, 31, 1, '2025-04-27 07:00:00', 'completed', 'exercise', '', 'https://meet.google.com/mew-zzcy-oad', '2025-04-26 12:40:21', '2025-04-27 09:46:27'),
(21, 31, 1, '2025-04-28 08:00:00', 'completed', 'exercise', '', 'https://meet.google.com/zmc-qatc-ppi', '2025-04-26 17:10:41', '2025-04-28 02:31:27'),
(22, 4, 1, '2025-04-30 09:00:00', 'pending', 'exercise', '', 'https://meet.google.com/cyn-zzbn-odc', '2025-04-27 10:25:43', '2025-04-27 10:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Body` text NOT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp(),
  `IsRead` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `client_id`, `order_id`, `package_id`, `amount`, `status`, `payment_id`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'ORDER_67c526eb67b9e', 2, 3000.00, 'pending', 'PAY_67c526eb6808f', '2025-03-02 23:20:03', '0000-00-00 00:00:00'),
(2, 4, 1, 'ORDER_67c52759a6d68', 2, 3000.00, 'pending', 'PAY_67c52759a6d6a', '2025-03-02 23:21:53', '0000-00-00 00:00:00'),
(3, 4, 1, 'ORDER_67d7b7a8522c2', 2, 3000.00, 'pending', 'PAY_67d7b7a8523d1', '2025-03-17 01:18:24', '0000-00-00 00:00:00'),
(4, 4, 1, 'ORDER_67d7c2f1d7f13', 2, 3000.00, 'pending', 'PAY_67d7c2f1d80b6', '2025-03-17 02:06:33', '0000-00-00 00:00:00'),
(5, 4, 1, 'ORDER_67d7c350812e2', 1, 5000.00, 'pending', 'PAY_67d7c350812e7', '2025-03-17 02:08:08', '0000-00-00 00:00:00'),
(6, 4, 1, 'ORDER_67d7c366a1dc3', 2, 3000.00, 'pending', 'PAY_67d7c366a2069', '2025-03-17 02:08:30', '0000-00-00 00:00:00'),
(7, 4, 1, 'ORDER_67f51c4194c6a', 2, 3000.00, 'pending', 'PAY_67f51c4194d1a', '2025-04-08 09:23:21', '0000-00-00 00:00:00'),
(8, 4, 1, 'ORDER_67f5311140099', 4, 3000.00, 'pending', 'PAY_67f5311140218', '2025-04-08 10:52:09', '0000-00-00 00:00:00'),
(9, 4, 1, 'ORDER_67f5311909204', 5, 3000.00, 'pending', 'PAY_67f531190979c', '2025-04-08 10:52:17', '0000-00-00 00:00:00'),
(10, 4, 1, 'ORDER_67f535b571bed', 5, 3000.00, 'pending', 'PAY_67f535b571bf3', '2025-04-08 11:11:57', '0000-00-00 00:00:00'),
(11, 4, 1, 'ORDER_67f92d8524873', 2, 3000.00, 'pending', 'PAY_67f92d85249d3', '2025-04-11 11:26:05', '0000-00-00 00:00:00'),
(12, 4, 1, 'ORDER_67fb45a23d41a', 4, 3000.00, 'pending', 'PAY_67fb45a23d420', '2025-04-13 01:33:30', '0000-00-00 00:00:00'),
(13, 4, 1, 'ORDER_67fb60670257b', 5, 3000.00, 'pending', 'PAY_67fb606702a55', '2025-04-13 03:27:43', '0000-00-00 00:00:00'),
(14, 4, 1, 'ORDER_67fb606ce70d1', 6, 15000.00, 'pending', 'PAY_67fb606ce7385', '2025-04-13 03:27:48', '0000-00-00 00:00:00'),
(15, 4, 1, 'ORDER_67fb774a7a193', 1, 5000.00, 'pending', 'PAY_67fb774a7a3d9', '2025-04-13 05:05:22', '0000-00-00 00:00:00'),
(16, 4, 1, 'ORDER_67fb7811dc4ea', 3, 5000.00, 'pending', 'PAY_67fb7811dc6ee', '2025-04-13 05:08:41', '0000-00-00 00:00:00'),
(17, 4, 1, 'ORDER_67fb7a41a1057', 2, 3000.00, 'pending', 'PAY_67fb7a41a10ed', '2025-04-13 05:18:01', '0000-00-00 00:00:00'),
(18, 4, 1, 'ORDER_67fb7be1e69fa', 2, 3000.00, 'pending', 'PAY_67fb7be1e6b27', '2025-04-13 05:24:57', '0000-00-00 00:00:00'),
(19, 4, 1, 'ORDER_67fb7cca30fb4', 1, 5000.00, 'pending', 'PAY_67fb7cca31101', '2025-04-13 05:28:50', '0000-00-00 00:00:00'),
(20, 4, 1, 'ORDER_67fb7d88138d2', 1, 5000.00, 'pending', 'PAY_67fb7d8813cdc', '2025-04-13 05:32:00', '0000-00-00 00:00:00'),
(21, 4, 1, 'ORDER_67fb7f5506362', 2, 3000.00, 'pending', 'PAY_67fb7f5508937', '2025-04-13 05:39:41', '0000-00-00 00:00:00'),
(22, 4, 1, 'ORDER_67fb87c2566f7', 2, 3000.00, 'pending', 'PAY_67fb87c2566fc', '2025-04-13 06:15:38', '0000-00-00 00:00:00'),
(23, 4, 1, 'ORDER_67fb8840eda3d', 3, 5000.00, 'pending', 'PAY_67fb8840edc61', '2025-04-13 06:17:44', '0000-00-00 00:00:00'),
(24, 4, 1, 'ORDER_67fb8eb13a568', 2, 3000.00, 'pending', 'PAY_67fb8eb13a56c', '2025-04-13 06:45:13', '0000-00-00 00:00:00'),
(25, 4, 1, 'ORDER_67fb91971b785', 2, 3000.00, 'pending', 'PAY_67fb91971b789', '2025-04-13 06:57:35', '0000-00-00 00:00:00'),
(26, 4, 1, 'ORDER_67fb93260b8e3', 6, 15000.00, 'pending', 'PAY_67fb93260bf8d', '2025-04-13 07:04:14', '0000-00-00 00:00:00'),
(27, 4, 1, 'ORDER_67fb944664949', 2, 3000.00, 'pending', 'PAY_67fb944664958', '2025-04-13 07:09:02', '0000-00-00 00:00:00'),
(28, 4, 1, 'ORDER_67fb94b01755d', 2, 3000.00, 'pending', 'PAY_67fb94b017565', '2025-04-13 07:10:48', '0000-00-00 00:00:00'),
(29, 4, 1, 'ORDER_67fb9533778f7', 2, 3000.00, 'pending', 'PAY_67fb9533778fb', '2025-04-13 07:12:59', '0000-00-00 00:00:00'),
(30, 4, 1, 'ORDER_67fb96c990f01', 2, 3000.00, 'pending', 'PAY_67fb96c990f07', '2025-04-13 07:19:45', '0000-00-00 00:00:00'),
(31, 4, 1, 'ORDER_67fb970b185e6', 2, 3000.00, 'pending', 'PAY_67fb970b185ea', '2025-04-13 07:20:51', '0000-00-00 00:00:00'),
(32, 4, 1, 'ORDER_67fb9a8bcfc6f', 2, 3000.00, 'pending', 'PAY_67fb9a8bcfc71', '2025-04-13 07:35:47', '0000-00-00 00:00:00'),
(33, 4, 1, 'ORDER_67fb9cdace92b', 2, 3000.00, 'pending', 'PAY_67fb9cdace930', '2025-04-13 07:45:38', '0000-00-00 00:00:00'),
(34, 4, 1, 'ORDER_67fb9d058a6ba', 5, 3000.00, 'pending', 'PAY_67fb9d058a6c0', '2025-04-13 07:46:21', '0000-00-00 00:00:00'),
(35, 4, 1, 'ORDER_67fb9d0ec2c54', 2, 3000.00, 'pending', 'PAY_67fb9d0ec2c59', '2025-04-13 07:46:30', '0000-00-00 00:00:00'),
(36, 4, 1, 'ORDER_67fb9d2ebc6fa', 2, 3000.00, 'pending', 'PAY_67fb9d2ebc6fe', '2025-04-13 07:47:02', '0000-00-00 00:00:00'),
(37, 4, 1, 'ORDER_67fb9d5cdfe88', 2, 3000.00, 'pending', 'PAY_67fb9d5cdfe8f', '2025-04-13 07:47:48', '0000-00-00 00:00:00'),
(38, 4, 1, 'ORDER_67fb9d7ef035d', 2, 3000.00, 'pending', 'PAY_67fb9d7ef03f6', '2025-04-13 07:48:22', '0000-00-00 00:00:00'),
(39, 4, 1, 'ORDER_67fb9db98b509', 2, 3000.00, 'pending', 'PAY_67fb9db98b50c', '2025-04-13 07:49:21', '0000-00-00 00:00:00'),
(40, 4, 1, 'ORDER_67fb9dc20e8cd', 5, 3000.00, 'pending', 'PAY_67fb9dc2104c1', '2025-04-13 07:49:30', '0000-00-00 00:00:00'),
(41, 4, 1, 'ORDER_67fb9dcc5bda5', 6, 15000.00, 'pending', 'PAY_67fb9dcc5bdae', '2025-04-13 07:49:40', '0000-00-00 00:00:00'),
(42, 4, 1, 'ORDER_67fb9e4739888', 2, 3000.00, 'pending', 'PAY_67fb9e473988f', '2025-04-13 07:51:43', '0000-00-00 00:00:00'),
(43, 4, 1, 'ORDER_67fb9ea40cedb', 2, 3000.00, 'pending', 'PAY_67fb9ea40ec1e', '2025-04-13 07:53:16', '0000-00-00 00:00:00'),
(44, 4, 1, 'ORDER_67fb9eb9cf5c4', 2, 3000.00, 'pending', 'PAY_67fb9eb9cf5ca', '2025-04-13 07:53:37', '0000-00-00 00:00:00'),
(45, 4, 1, 'ORDER_67fb9ee59e656', 2, 3000.00, 'pending', 'PAY_67fb9ee59e65c', '2025-04-13 07:54:21', '0000-00-00 00:00:00'),
(46, 4, 1, 'ORDER_67fb9ef3cd4ad', 2, 3000.00, 'pending', 'PAY_67fb9ef3cd4b6', '2025-04-13 07:54:35', '0000-00-00 00:00:00'),
(47, 4, 1, 'ORDER_67fb9f2781b1b', 2, 3000.00, 'pending', 'PAY_67fb9f2781b21', '2025-04-13 07:55:27', '0000-00-00 00:00:00'),
(48, 4, 1, 'ORDER_67fba0f835d1d', 2, 3000.00, 'pending', 'PAY_67fba0f835e0d', '2025-04-13 08:03:12', '0000-00-00 00:00:00'),
(49, 4, 1, 'ORDER_67fba31e0ad20', 2, 3000.00, 'pending', 'PAY_67fba31e0ae15', '2025-04-13 08:12:22', '0000-00-00 00:00:00'),
(50, 4, 1, 'ORDER_67fba3cd0f6e0', 2, 3000.00, 'pending', 'PAY_67fba3cd12276', '2025-04-13 08:15:17', '0000-00-00 00:00:00'),
(51, 4, 1, 'ORDER_67fba410ab728', 2, 3000.00, 'pending', 'PAY_67fba410ab72c', '2025-04-13 08:16:24', '0000-00-00 00:00:00'),
(52, 28, 3, 'ORDER_68055c4cefd8d', 2, 3000.00, 'pending', 'PAY_68055c4ceff9a', '2025-04-20 17:12:52', '0000-00-00 00:00:00'),
(53, 28, 3, 'ORDER_68055d4a1fc93', 2, 3000.00, 'pending', 'PAY_68055d4a1fd5b', '2025-04-20 17:17:06', '0000-00-00 00:00:00'),
(54, 28, 3, 'ORDER_68055db30fb15', 2, 3000.00, 'pending', 'PAY_68055db3103ec', '2025-04-20 17:18:51', '0000-00-00 00:00:00'),
(55, 28, 3, 'ORDER_68055eb584498', 2, 3000.00, 'pending', 'PAY_68055eb5844c9', '2025-04-20 17:23:09', '0000-00-00 00:00:00'),
(56, 28, 3, 'ORDER_68055ed5406bd', 2, 3000.00, 'pending', 'PAY_68055ed541d81', '2025-04-20 17:23:41', '0000-00-00 00:00:00'),
(57, 28, 3, 'ORDER_68055f11ae1f0', 4, 3000.00, 'pending', 'PAY_68055f11ae2ac', '2025-04-20 17:24:41', '0000-00-00 00:00:00'),
(58, 28, 3, 'ORDER_68055f32ab6f9', 2, 3000.00, 'pending', 'PAY_68055f32ab710', '2025-04-20 17:25:14', '0000-00-00 00:00:00'),
(59, 30, 5, 'ORDER_680561ce62c8b', 2, 3000.00, 'pending', 'PAY_680561ce62ca7', '2025-04-20 17:36:22', '0000-00-00 00:00:00'),
(60, 33, 8, 'ORDER_680aecfd60705', 2, 3000.00, 'pending', 'PAY_680aecfd608fa', '2025-04-24 22:31:33', '0000-00-00 00:00:00'),
(61, 33, 8, 'ORDER_680aed4e8a0d2', 2, 3000.00, 'pending', 'PAY_680aed4e8a708', '2025-04-24 22:32:54', '0000-00-00 00:00:00'),
(62, 34, 9, 'ORDER_680b25b74d41e', 2, 3000.00, 'pending', 'PAY_680b25b74d651', '2025-04-25 02:33:35', '0000-00-00 00:00:00'),
(63, 4, 1, 'ORDER_680b3e3859a29', 2, 3000.00, 'pending', 'PAY_680b3e3859af3', '2025-04-25 04:18:08', '0000-00-00 00:00:00'),
(64, 4, 1, 'ORDER_680b3ee2b3bb2', 2, 3000.00, 'pending', 'PAY_680b3ee2b3bc3', '2025-04-25 04:20:58', '0000-00-00 00:00:00'),
(65, 4, 1, 'ORDER_680b41e372356', 2, 3000.00, 'pending', 'PAY_680b41e37377f', '2025-04-25 04:33:47', '0000-00-00 00:00:00'),
(66, 4, 1, 'ORDER_680e623796aff', 10, 2500.00, 'pending', 'PAY_680e623796b7a', '2025-04-27 13:28:31', '0000-00-00 00:00:00'),
(67, 4, 1, 'ORDER_680e84a7c86f4', 10, 2500.00, 'pending', 'PAY_680e84a7c88fd', '2025-04-27 15:55:27', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `PlanFeedback`
--

CREATE TABLE `PlanFeedback` (
  `FeedbackID` int(11) NOT NULL,
  `PlanID` int(11) DEFAULT NULL,
  `TrainerID` int(11) DEFAULT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `FeedbackContent` text DEFAULT NULL,
  `FeedbackDate` date DEFAULT NULL,
  `Rating` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `PlanFeedback`
--

INSERT INTO `PlanFeedback` (`FeedbackID`, `PlanID`, `TrainerID`, `ClientID`, `FeedbackContent`, `FeedbackDate`, `Rating`) VALUES
(1, 3, 1, 1, 'Great workout plan', '2025-04-27', 3);

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `consultation_date` date NOT NULL,
  `medication_name` varchar(255) NOT NULL,
  `dosage` varchar(50) NOT NULL,
  `frequency` varchar(50) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `instructions` text DEFAULT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `specialization` varchar(255) NOT NULL,
  `meeting_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `client_name`, `age`, `gender`, `consultation_date`, `medication_name`, `dosage`, `frequency`, `duration`, `instructions`, `doctor_name`, `specialization`, `meeting_id`, `created_at`) VALUES
(1, 'client', 25, 'Male', '2025-04-24', 'wvc', 'aefv', 'avf', 'vafe', 'vae', 'MC', 'both', 1, '2025-04-26 02:00:30'),
(2, 'client', 25, 'Male', '2025-04-24', 'erge', 'rg', 'egr', 'gre', 'egr', 'MC', 'both', 1, '2025-04-26 02:01:30'),
(3, 'client', 25, 'Male', '2025-04-24', 'ad ', 'adc ', 'a d', 'a d', 'a d', 'MC', 'both', 1, '2025-04-26 02:02:35'),
(4, 'client', 25, 'Male', '2025-04-24', 'fdva', 'fdv', 'avf', 'vd', 'ad', 'MC', 'both', 1, '2025-04-26 02:47:58'),
(5, 'client', 25, 'Male', '2025-04-24', 'dcs', 'cascd', 'cd', 'a', 'cads', 'MC', 'both', 1, '2025-04-26 02:49:25'),
(6, 'client', 25, 'Male', '2025-04-24', 'dfc', 'daca', 'ccda', 'dc', 'adc', 'MC', 'both', 1, '2025-04-26 04:00:55'),
(7, 'client', 25, 'Male', '2025-04-24', 'sdc', 'cds', 'csd', 'cds', 'c', 'MC', 'both', 1, '2025-04-26 04:10:36'),
(8, 'client', 25, 'Male', '2025-04-26', 'Paracetamol', '2', '3', '6', 'Take Paracetamol after every 6 hours', 'MC', 'both', 4, '2025-04-26 14:32:09'),
(9, 'client', 25, 'Male', '2025-04-26', 'Paracetamol', '1', '2', '6', 'Take Paracetamol if you have pain only', 'MC', 'both', 4, '2025-04-26 14:35:03'),
(10, 'client', 25, 'Male', '2025-04-26', 'Panadol', '2', '3', '6', 'Take Paracetamol every 6 hours', 'MC', 'both', 5, '2025-04-26 14:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `request_meeting`
--

CREATE TABLE `request_meeting` (
  `Meeting_Id` int(11) NOT NULL,
  `UserId` int(50) NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `specializations`
--

CREATE TABLE `specializations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specializations`
--

INSERT INTO `specializations` (`id`, `name`) VALUES
(1, 'Cardiology'),
(2, 'Dermatology'),
(3, 'Neurology'),
(5, 'Orthopedics'),
(4, 'Pediatrics'),
(6, 'Psychiatrist');

-- --------------------------------------------------------

--
-- Table structure for table `Trainer`
--

CREATE TABLE `Trainer` (
  `TrainerID` int(11) NOT NULL,
  `TrainerSpecialize` varchar(255) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `Qualifications` varchar(255) NOT NULL,
  `Experience` int(11) NOT NULL,
  `Image` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Trainer`
--

INSERT INTO `Trainer` (`TrainerID`, `TrainerSpecialize`, `UserID`, `Qualifications`, `Experience`, `Image`) VALUES
(1, 'No', 5, 'ACE', 2, 0x75706c6f6164732f70726f66696c652f747261696e6572363830646231666362336233612e6a706567),
(2, NULL, 29, '', 0, ''),
(3, NULL, 32, '', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `TrainerAvailability`
--

CREATE TABLE `TrainerAvailability` (
  `TrainerAvailabilityID` int(11) NOT NULL,
  `TrainerID` int(11) DEFAULT NULL,
  `Date` date DEFAULT NULL,
  `StartTime` time DEFAULT NULL,
  `IsBooked` tinyint(1) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trainer_availability`
--

CREATE TABLE `trainer_availability` (
  `id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_booked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_availability`
--

INSERT INTO `trainer_availability` (`id`, `trainer_id`, `date`, `start_time`, `end_time`, `is_booked`, `created_at`, `updated_at`) VALUES
(13, 1, '2025-03-02', '06:00:00', '07:00:00', 0, '2025-03-02 15:12:58', '2025-03-02 15:13:43'),
(14, 2, '2025-03-02', '06:00:00', '07:00:00', 1, '2025-03-02 15:14:13', '2025-03-02 15:16:23'),
(15, 2, '2025-03-04', '06:00:00', '07:00:00', 1, '2025-03-04 16:31:57', '2025-03-04 16:32:32'),
(16, 2, '2025-03-17', '06:00:00', '07:00:00', 1, '2025-03-17 11:56:04', '2025-03-17 11:57:27'),
(17, 5, '2025-04-22', '06:00:00', '06:15:00', 0, '2025-04-08 00:08:30', '2025-04-08 00:08:30'),
(18, 5, '2025-04-23', '06:30:00', '07:00:00', 0, '2025-04-08 00:10:23', '2025-04-08 00:10:23'),
(21, 5, '2025-04-23', '08:30:00', '09:30:00', 0, '2025-04-08 00:18:32', '2025-04-08 00:18:32'),
(22, 5, '2025-04-30', '06:15:00', '06:45:00', 1, '2025-04-08 00:26:01', '2025-04-28 07:31:43'),
(23, 5, '2025-04-29', '06:15:00', '06:45:00', 1, '2025-04-08 00:27:33', '2025-04-28 07:32:17'),
(24, 5, '2025-05-13', '06:30:00', '07:00:00', 0, '2025-04-08 00:32:46', '2025-04-08 00:32:46');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_client_assignments`
--

CREATE TABLE `trainer_client_assignments` (
  `Assignment_Id` int(11) NOT NULL,
  `TrainerId` int(11) NOT NULL,
  `ClientId` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_client_assignments`
--

INSERT INTO `trainer_client_assignments` (`Assignment_Id`, `TrainerId`, `ClientId`, `created_at`) VALUES
(1, 2, 1, '2025-03-01 02:14:47');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_meetings`
--

CREATE TABLE `trainer_meetings` (
  `Meeting_Id` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `ClientId` int(11) NOT NULL,
  `TrainerId` int(11) NOT NULL,
  `MeetingLink` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_meetings`
--

INSERT INTO `trainer_meetings` (`Meeting_Id`, `Date`, `Time`, `ClientId`, `TrainerId`, `MeetingLink`, `created_at`) VALUES
(4, '2025-04-15', '06:30:30', 9, 5, 'https://meet.google.com/acf7cf12bdbf', '2025-04-07 23:48:19'),
(7, '2025-04-30', '06:30:30', 1, 2, 'https://meet.google.com/acf7cf12bdbf', '2025-04-27 22:44:34'),
(8, '2025-03-02', '06:00:00', 1, 5, 'https://meet.google.com/57a54c4b2989', '2025-03-02 15:16:48'),
(9, '2025-03-04', '06:00:00', 1, 5, 'https://meet.google.com/5cd9a0212755', '2025-03-04 16:32:57'),
(10, '2025-03-17', '06:00:00', 1, 2, 'https://meet.google.com/acf7cf12bdbf', '2025-03-17 11:58:49'),
(11, '2025-04-29', '06:15:00', 4, 5, 'https://meet.google.com/ypd-owzn-qpn', '2025-04-28 07:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `UserRoles`
--

CREATE TABLE `UserRoles` (
  `RoleID` int(11) NOT NULL,
  `Role` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `UserRoles`
--

INSERT INTO `UserRoles` (`RoleID`, `Role`, `Description`) VALUES
(1, 'Admin', 'Has full access to manage system settings, users, and content.'),
(2, 'Manager', 'Oversees and manages specific areas or teams within the system'),
(3, 'Trainer', 'Responsible for creating, updating, and managing training content or programs and articles'),
(4, 'Medical Consultant', 'Has access to view and manage client medical histories, assessments, and treatment plans'),
(5, 'Client', 'Has access to personal account information, training programs, or health plans assigned');

-- --------------------------------------------------------

--
-- Table structure for table `Users`
--

CREATE TABLE `Users` (
  `UserID` int(11) NOT NULL,
  `UserName` varchar(255) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `RoleID` int(11) DEFAULT NULL,
  `StartDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `DOB` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Users`
--

INSERT INTO `Users` (`UserID`, `UserName`, `Password`, `Email`, `RoleID`, `StartDate`, `DOB`) VALUES
(1, 'Minha', '$2y$10$x8AdVGvLB1wVryKi3DcvbeXztXEKVHbEHjiRffsCAQxcF8XDAMAf2', 'fathumaminha@gmail.com', 1, '2025-03-03 02:23:19', NULL),
(2, 'Miniq', '$2y$10$dg/I5xcwxi03DwgGbjXWpOriQSVwOhaQllUw4oYsH.0./43LxtmvO', 'fathumaminha@gmail.com', 1, '2025-03-03 02:23:19', NULL),
(3, 'bla bla', '$2y$10$EFEvIhQvyMR8ObdSfAiT4OPXANrD9vCDGNbW4Xon10THPd.q89zWy', 'blabla@gmail.com', 2, '2025-03-03 02:23:19', NULL),
(4, 'John', '$2y$10$TTD8giZHYWQlWj3MSdfdjuZbo0boz4xRzeYLSiOQrNqKnQ2bZsxSy', 'fathumaminha@gmail.com', 5, '2025-03-03 02:23:19', '2002-12-16'),
(5, 'Sunil', '$2y$10$7CRlf3/bqArr23DJcc26Su1r56Xe99AHxxOHAuS6vg4KgfnoWCbum', 'sunil@gmail.com', 3, '2025-03-03 02:23:19', NULL),
(6, 'Nimal', '$2y$10$1Gx4jXrI/Q1nRTzV2t8nQ..2jtvTRapDpCYPzLXQ7Jfvt0bd.kMSG', 'nimal@gmail.com', 3, '2025-03-03 02:23:19', NULL),
(7, 'Client6', '$2y$10$sv57DsD0jo4F0whRZxeFEOyWYnq60y4pBnLgWEaqYYAyjcnlEDm8W', 'client6@gmail.com', 5, '2025-03-03 02:23:19', NULL),
(8, 'John D', '$2y$10$GzGVRl/IMQsW9y3Jizr7Ze9Wh5Lqt6kzgcpGNZmb1gZ5ZRddKtbyy', 'johnd@gmail.com', 5, '2025-03-03 02:23:19', NULL),
(9, 'Tharushi', '$2y$10$7IIMBfA812XfAg294UT1HOc44kQXt9LkXhcd8/2tj8fs/g76hO/3O', 't@gmail.com', 5, '2025-03-03 02:23:19', NULL),
(10, 'qwe', '$2y$10$jT.I697LP4g5UMMDbKon0u8LMHyijw5IoAeKN3YnqxPcThReCaPiq', 'qwe@gmail.com', 5, '2025-03-03 02:23:19', NULL),
(11, 'Manager', '$2y$10$WUKCyehi9hCV1N6t.6b8duKu9Nfy4Zt4MaULrnHHJwKF5E5GUmPEe', 'manager@gmail.com', 2, '2025-03-03 02:23:19', NULL),
(12, 'Admin', '$2y$10$ujk6Pj1pF85x.aCYg8kzG.dIeNw3n6WjEwkP2vxhnrJKFYrAht0ii', 'admin@gmail.com', 1, '2025-03-03 02:23:19', NULL),
(13, 'Trainer', '$2y$10$HCbwF0LTfvf/tqiQCjCZJeZQPKla.iDQAfiDzj/aVV0ANv7fWO6/W', 'trainer@gmail.com', 3, '2025-03-03 02:23:19', NULL),
(14, 'MC', '$2y$10$8RwvjiO3bPWBgzHvRPDq4uG7lANb3hlcYC.g0CyKpS4bcfS4s.mc2', 'mc@gmail.com', 4, '2025-03-03 02:23:19', NULL),
(15, 'USER', '$2y$10$NtSU6BhWGKq8h36CtJyeaO0irJ8cB.5iB9KnWEU8KeycfmKBhvZju', 'email@email.com', 5, '2025-03-03 02:23:19', NULL),
(28, 'Huzaim', '$2y$10$emx9KqBCqQThiZcrLr/GP.3IhfG3Z/uHhTsvIjefadSGAEQm4A3r.', 'fathumaminha@gmail.com', 5, '2025-04-20 20:42:27', NULL),
(29, 'trainer test', '$2y$10$P2jkH0LF17nqLmt1vuWCfeQXU9mqX1hWCvFZn.bhM8GWt9vkzOEr6', 'trainer@gmail.com', 3, '2025-04-20 21:03:28', NULL),
(30, 'user test', '$2y$10$.ZQKEVu3M/mzOgYd8l5cmeghK8lFEmtW6D7wRD8Mh4lAwVfxe/pj.', 'user@gmail.com', 5, '2025-04-20 21:05:21', NULL),
(31, 'John', '$2y$10$c6WjehtoOcTd5xKCvug5XOyB1b8h8Uc4Dmsdk48hqXEHepMJ8znq.', 'fathumaminha@gmail.com', 5, '2025-04-23 05:46:49', NULL),
(32, 'Miniq22', '$2y$10$13e.8Idkgu0u9MTjFfqSTOvMzbsC81AvE0G7enaAtqLLnoOGmwJXe', 'miniq22@gmail.com', 3, '2025-04-24 17:08:15', NULL),
(33, 'Ifham', '$2y$10$PeVDtJCzXqiaU8JG9cuo4u6Z6hUHUV6rXpRoaUEh1nuBX668jaGOa', 'iffi@gmail.com', 5, '2025-04-25 02:01:09', '2008-02-07'),
(34, 'tharushi123', '$2y$10$lDY9RK3SaSxlvDQAFRSzuu0KQ7ZigdNvdOgZhsUFcBw2ZZ.1oU/za', 'tharushi@gmail.com', 5, '2025-04-25 06:02:50', NULL),
(35, 'Chethana', '$2y$10$3TeaRvAP.UkSdB5ODEbrZ.zpg9YCRHDB4vpE5qFNEXjLylQ0jxTnK', 'chethana@gmail.com', 5, '2025-04-25 08:26:52', '2002-02-14'),
(36, 'Admin', 'admin', 'admin@gmail.com', 1, '2025-04-25 10:52:35', NULL),
(40, 'John123', '$2y$10$nJgRTz.xs2IIQZk5uO9/xuKXIGfJbJtcqdglKT0HxzOLfIQmvmJ06', 'john@gmail.com', 5, '2025-04-26 16:37:26', NULL),
(41, 'MC', 'mc', NULL, NULL, '2025-04-27 10:17:04', NULL),
(42, 'fathumaminha@gmail.com', '$2y$10$XplL4WjPkRGAe0mK8JgwAej.rkHJ/OPz2XI.LJMWR/XTg5hdVWAi6', 'fathumaminha@gmail.com', 3, '2025-04-27 10:28:43', NULL),
(43, 'fathumaminha@gmail.com', '$2y$10$jcKFUNFNnGJ3Vydr77Ys8.OExn8n8Ey0nTmLLrxQgbyYihtd5EJ2m', 'fathumaminha@gmail.com', 3, '2025-04-27 11:17:16', NULL),
(44, 'fathumaminha@gmail.com', '$2y$10$vSyeQar2BPu7DJj300p1DOneLiSflBPuaiSSYjl7/XZlWIAFKSSCK', 'fathumaminha@gmail.com', 3, '2025-04-27 11:20:07', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `Assignments`
--
ALTER TABLE `Assignments`
  ADD PRIMARY KEY (`AssignmentID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `TrainerID` (`TrainerID`);

--
-- Indexes for table `available_slots`
--
ALTER TABLE `available_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Categories`
--
ALTER TABLE `Categories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Client`
--
ALTER TABLE `Client`
  ADD PRIMARY KEY (`ClientID`),
  ADD UNIQUE KEY `Client_UserID` (`UserID`);

--
-- Indexes for table `ClientDesserts`
--
ALTER TABLE `ClientDesserts`
  ADD PRIMARY KEY (`ClientDessertID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`),
  ADD KEY `MealtimeID` (`MealtimeID`),
  ADD KEY `DessertID` (`DessertID`);

--
-- Indexes for table `ClientDietGoals`
--
ALTER TABLE `ClientDietGoals`
  ADD PRIMARY KEY (`GoalID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`);

--
-- Indexes for table `ClientDietLogs`
--
ALTER TABLE `ClientDietLogs`
  ADD PRIMARY KEY (`LogID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `PlanID` (`PlanID`),
  ADD KEY `MealID` (`MealID`);

--
-- Indexes for table `ClientHeight`
--
ALTER TABLE `ClientHeight`
  ADD PRIMARY KEY (`ClientHID`),
  ADD KEY `ClientID` (`ClientID`);

--
-- Indexes for table `ClientMeals`
--
ALTER TABLE `ClientMeals`
  ADD PRIMARY KEY (`ClientMealID`),
  ADD KEY `MealID` (`MealID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`),
  ADD KEY `MealtimeID` (`MealtimeID`);

--
-- Indexes for table `ClientPackages`
--
ALTER TABLE `ClientPackages`
  ADD PRIMARY KEY (`PackageID`);

--
-- Indexes for table `ClientPlanInstrucs`
--
ALTER TABLE `ClientPlanInstrucs`
  ADD PRIMARY KEY (`ClientPlanInstrucsID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`);

--
-- Indexes for table `ClientPlans`
--
ALTER TABLE `ClientPlans`
  ADD PRIMARY KEY (`PlanID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `PackageID` (`PackageID`),
  ADD KEY `TrainerID` (`TrainerID`);

--
-- Indexes for table `ClientSubscriptions`
--
ALTER TABLE `ClientSubscriptions`
  ADD PRIMARY KEY (`SubscriptionID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `PackageID` (`PackageID`),
  ADD KEY `OrderID` (`OrderID`);

--
-- Indexes for table `ClientWeight`
--
ALTER TABLE `ClientWeight`
  ADD PRIMARY KEY (`ClientWID`),
  ADD KEY `ClientID` (`ClientID`);

--
-- Indexes for table `ClientWorkoutCategories`
--
ALTER TABLE `ClientWorkoutCategories`
  ADD PRIMARY KEY (`CategoryID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`);

--
-- Indexes for table `ClientWorkoutExercises`
--
ALTER TABLE `ClientWorkoutExercises`
  ADD PRIMARY KEY (`ExerciseID`) USING BTREE,
  ADD KEY `ClientPlanID` (`ClientPlanID`),
  ADD KEY `SectionID` (`SectionID`),
  ADD KEY `ClientExerciseID` (`ClientExerciseID`);

--
-- Indexes for table `ClientWorkoutLogs`
--
ALTER TABLE `ClientWorkoutLogs`
  ADD PRIMARY KEY (`LogID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `PlanID` (`PlanID`),
  ADD KEY `ExerciseID` (`ExerciseID`);

--
-- Indexes for table `ClientWorkoutNotes`
--
ALTER TABLE `ClientWorkoutNotes`
  ADD PRIMARY KEY (`NoteID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`);

--
-- Indexes for table `ClientWorkoutSections`
--
ALTER TABLE `ClientWorkoutSections`
  ADD PRIMARY KEY (`SectionID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `ClientPlanID` (`ClientPlanID`);

--
-- Indexes for table `consultant_availability`
--
ALTER TABLE `consultant_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `consultant_id` (`consultant_id`),
  ADD KEY `date` (`date`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `meeting_id` (`meeting_id`);

--
-- Indexes for table `Consultations`
--
ALTER TABLE `Consultations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Desserts`
--
ALTER TABLE `Desserts`
  ADD PRIMARY KEY (`DessertID`);

--
-- Indexes for table `Equipments`
--
ALTER TABLE `Equipments`
  ADD PRIMARY KEY (`EquipmentID`);

--
-- Indexes for table `ExerciseEquipment`
--
ALTER TABLE `ExerciseEquipment`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ExerciseID` (`ExerciseID`),
  ADD KEY `EquipmentID` (`EquipmentID`);

--
-- Indexes for table `Exercises`
--
ALTER TABLE `Exercises`
  ADD PRIMARY KEY (`ExerciseID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `EquipmentID` (`EquipmentID`);

--
-- Indexes for table `Ingredient`
--
ALTER TABLE `Ingredient`
  ADD PRIMARY KEY (`IngredientID`);

--
-- Indexes for table `Instructions`
--
ALTER TABLE `Instructions`
  ADD PRIMARY KEY (`InstructionID`),
  ADD KEY `ExerciseID` (`ExerciseID`);

--
-- Indexes for table `JoinUs`
--
ALTER TABLE `JoinUs`
  ADD PRIMARY KEY (`Email`);

--
-- Indexes for table `Meal`
--
ALTER TABLE `Meal`
  ADD PRIMARY KEY (`MealID`);

--
-- Indexes for table `MealCategories`
--
ALTER TABLE `MealCategories`
  ADD PRIMARY KEY (`MCategoryID`);

--
-- Indexes for table `MealIngredient`
--
ALTER TABLE `MealIngredient`
  ADD PRIMARY KEY (`MealIngID`),
  ADD KEY `MealID` (`MealID`),
  ADD KEY `IngredientID` (`IngredientID`);

--
-- Indexes for table `MealInstructions`
--
ALTER TABLE `MealInstructions`
  ADD PRIMARY KEY (`MealInstrID`);

--
-- Indexes for table `MealTimes`
--
ALTER TABLE `MealTimes`
  ADD PRIMARY KEY (`MealTimeID`);

--
-- Indexes for table `medical_consultant`
--
ALTER TABLE `medical_consultant`
  ADD PRIMARY KEY (`McID`);

--
-- Indexes for table `medical_meetings`
--
ALTER TABLE `medical_meetings`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `ConsultantID` (`ConsultantID`),
  ADD KEY `Date` (`Date`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orderID` (`order_id`);

--
-- Indexes for table `PlanFeedback`
--
ALTER TABLE `PlanFeedback`
  ADD PRIMARY KEY (`FeedbackID`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request_meeting`
--
ALTER TABLE `request_meeting`
  ADD PRIMARY KEY (`Meeting_Id`);

--
-- Indexes for table `Trainer`
--
ALTER TABLE `Trainer`
  ADD PRIMARY KEY (`TrainerID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `TrainerAvailability`
--
ALTER TABLE `TrainerAvailability`
  ADD PRIMARY KEY (`TrainerAvailabilityID`);

--
-- Indexes for table `trainer_availability`
--
ALTER TABLE `trainer_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_slot` (`trainer_id`,`date`,`start_time`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `trainer_meetings`
--
ALTER TABLE `trainer_meetings`
  ADD PRIMARY KEY (`Meeting_Id`),
  ADD KEY `ClientId` (`ClientId`),
  ADD KEY `TrainerId` (`TrainerId`);

--
-- Indexes for table `UserRoles`
--
ALTER TABLE `UserRoles`
  ADD PRIMARY KEY (`RoleID`);

--
-- Indexes for table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `Assignments`
--
ALTER TABLE `Assignments`
  MODIFY `AssignmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `available_slots`
--
ALTER TABLE `available_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `Categories`
--
ALTER TABLE `Categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `Client`
--
ALTER TABLE `Client`
  MODIFY `ClientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ClientDesserts`
--
ALTER TABLE `ClientDesserts`
  MODIFY `ClientDessertID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `ClientDietGoals`
--
ALTER TABLE `ClientDietGoals`
  MODIFY `GoalID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ClientDietLogs`
--
ALTER TABLE `ClientDietLogs`
  MODIFY `LogID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `ClientHeight`
--
ALTER TABLE `ClientHeight`
  MODIFY `ClientHID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ClientMeals`
--
ALTER TABLE `ClientMeals`
  MODIFY `ClientMealID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ClientPackages`
--
ALTER TABLE `ClientPackages`
  MODIFY `PackageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ClientPlanInstrucs`
--
ALTER TABLE `ClientPlanInstrucs`
  MODIFY `ClientPlanInstrucsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ClientPlans`
--
ALTER TABLE `ClientPlans`
  MODIFY `PlanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `ClientSubscriptions`
--
ALTER TABLE `ClientSubscriptions`
  MODIFY `SubscriptionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ClientWeight`
--
ALTER TABLE `ClientWeight`
  MODIFY `ClientWID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ClientWorkoutCategories`
--
ALTER TABLE `ClientWorkoutCategories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `ClientWorkoutExercises`
--
ALTER TABLE `ClientWorkoutExercises`
  MODIFY `ExerciseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ClientWorkoutLogs`
--
ALTER TABLE `ClientWorkoutLogs`
  MODIFY `LogID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `ClientWorkoutNotes`
--
ALTER TABLE `ClientWorkoutNotes`
  MODIFY `NoteID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `ClientWorkoutSections`
--
ALTER TABLE `ClientWorkoutSections`
  MODIFY `SectionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `consultant_availability`
--
ALTER TABLE `consultant_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `Consultations`
--
ALTER TABLE `Consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Desserts`
--
ALTER TABLE `Desserts`
  MODIFY `DessertID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `Equipments`
--
ALTER TABLE `Equipments`
  MODIFY `EquipmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `ExerciseEquipment`
--
ALTER TABLE `ExerciseEquipment`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `Exercises`
--
ALTER TABLE `Exercises`
  MODIFY `ExerciseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `Ingredient`
--
ALTER TABLE `Ingredient`
  MODIFY `IngredientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `Instructions`
--
ALTER TABLE `Instructions`
  MODIFY `InstructionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `Meal`
--
ALTER TABLE `Meal`
  MODIFY `MealID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `MealCategories`
--
ALTER TABLE `MealCategories`
  MODIFY `MCategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `MealIngredient`
--
ALTER TABLE `MealIngredient`
  MODIFY `MealIngID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `MealInstructions`
--
ALTER TABLE `MealInstructions`
  MODIFY `MealInstrID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `MealTimes`
--
ALTER TABLE `MealTimes`
  MODIFY `MealTimeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `medical_consultant`
--
ALTER TABLE `medical_consultant`
  MODIFY `McID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `medical_meetings`
--
ALTER TABLE `medical_meetings`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `PlanFeedback`
--
ALTER TABLE `PlanFeedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `request_meeting`
--
ALTER TABLE `request_meeting`
  MODIFY `Meeting_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Trainer`
--
ALTER TABLE `Trainer`
  MODIFY `TrainerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `TrainerAvailability`
--
ALTER TABLE `TrainerAvailability`
  MODIFY `TrainerAvailabilityID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trainer_availability`
--
ALTER TABLE `trainer_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `trainer_meetings`
--
ALTER TABLE `trainer_meetings`
  MODIFY `Meeting_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `UserRoles`
--
ALTER TABLE `UserRoles`
  MODIFY `RoleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Users`
--
ALTER TABLE `Users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`UserID`),
  ADD CONSTRAINT `articles_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainer` (`TrainerID`);

--
-- Constraints for table `Assignments`
--
ALTER TABLE `Assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`),
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`TrainerID`) REFERENCES `Trainer` (`TrainerID`);

--
-- Constraints for table `Client`
--
ALTER TABLE `Client`
  ADD CONSTRAINT `client_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`);

--
-- Constraints for table `ClientDesserts`
--
ALTER TABLE `ClientDesserts`
  ADD CONSTRAINT `clientdesserts_ibfk_1` FOREIGN KEY (`MealtimeID`) REFERENCES `MealTimes` (`MealTimeID`),
  ADD CONSTRAINT `clientdesserts_ibfk_2` FOREIGN KEY (`DessertID`) REFERENCES `Desserts` (`DessertID`);

--
-- Constraints for table `ClientDietGoals`
--
ALTER TABLE `ClientDietGoals`
  ADD CONSTRAINT `clientdietgoals_ibfk_1` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`);

--
-- Constraints for table `ClientDietLogs`
--
ALTER TABLE `ClientDietLogs`
  ADD CONSTRAINT `clientdietlogs_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`),
  ADD CONSTRAINT `clientdietlogs_ibfk_2` FOREIGN KEY (`PlanID`) REFERENCES `ClientPlans` (`PlanID`),
  ADD CONSTRAINT `clientdietlogs_ibfk_3` FOREIGN KEY (`MealID`) REFERENCES `ClientMeals` (`MealID`),
  ADD CONSTRAINT `clientdietlogs_ibfk_4` FOREIGN KEY (`MealID`) REFERENCES `Meal` (`MealID`);

--
-- Constraints for table `ClientMeals`
--
ALTER TABLE `ClientMeals`
  ADD CONSTRAINT `clientmeals_ibfk_1` FOREIGN KEY (`MealID`) REFERENCES `Meal` (`MealID`),
  ADD CONSTRAINT `clientmeals_ibfk_2` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`),
  ADD CONSTRAINT `clientmeals_ibfk_3` FOREIGN KEY (`MealtimeID`) REFERENCES `MealTimes` (`MealTimeID`);

--
-- Constraints for table `ClientPlanInstrucs`
--
ALTER TABLE `ClientPlanInstrucs`
  ADD CONSTRAINT `clientplaninstrucs_ibfk_1` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`);

--
-- Constraints for table `ClientPlans`
--
ALTER TABLE `ClientPlans`
  ADD CONSTRAINT `clientplans_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`),
  ADD CONSTRAINT `clientplans_ibfk_2` FOREIGN KEY (`PackageID`) REFERENCES `ClientPackages` (`PackageID`),
  ADD CONSTRAINT `clientplans_ibfk_3` FOREIGN KEY (`TrainerID`) REFERENCES `Trainer` (`TrainerID`);

--
-- Constraints for table `ClientSubscriptions`
--
ALTER TABLE `ClientSubscriptions`
  ADD CONSTRAINT `clientsubscriptions_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`),
  ADD CONSTRAINT `clientsubscriptions_ibfk_2` FOREIGN KEY (`PackageID`) REFERENCES `ClientPackages` (`PackageID`),
  ADD CONSTRAINT `clientsubscriptions_ibfk_3` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `ClientWeight`
--
ALTER TABLE `ClientWeight`
  ADD CONSTRAINT `clientweight_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`);

--
-- Constraints for table `ClientWorkoutCategories`
--
ALTER TABLE `ClientWorkoutCategories`
  ADD CONSTRAINT `clientworkoutcategories_ibfk_1` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`);

--
-- Constraints for table `ClientWorkoutExercises`
--
ALTER TABLE `ClientWorkoutExercises`
  ADD CONSTRAINT `clientworkoutexercises_ibfk_2` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`),
  ADD CONSTRAINT `clientworkoutexercises_ibfk_3` FOREIGN KEY (`SectionID`) REFERENCES `ClientWorkoutSections` (`SectionID`),
  ADD CONSTRAINT `clientworkoutexercises_ibfk_4` FOREIGN KEY (`ClientExerciseID`) REFERENCES `Exercises` (`ExerciseID`),
  ADD CONSTRAINT `clientworkoutexercises_ibfk_5` FOREIGN KEY (`ClientExerciseID`) REFERENCES `Exercises` (`ExerciseID`);

--
-- Constraints for table `ClientWorkoutLogs`
--
ALTER TABLE `ClientWorkoutLogs`
  ADD CONSTRAINT `clientworkoutlogs_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `Client` (`ClientID`),
  ADD CONSTRAINT `clientworkoutlogs_ibfk_2` FOREIGN KEY (`PlanID`) REFERENCES `ClientPlans` (`PlanID`),
  ADD CONSTRAINT `clientworkoutlogs_ibfk_3` FOREIGN KEY (`ExerciseID`) REFERENCES `Exercises` (`ExerciseID`),
  ADD CONSTRAINT `clientworkoutlogs_ibfk_5` FOREIGN KEY (`ExerciseID`) REFERENCES `Exercises` (`ExerciseID`);

--
-- Constraints for table `ClientWorkoutNotes`
--
ALTER TABLE `ClientWorkoutNotes`
  ADD CONSTRAINT `clientworkoutnotes_ibfk_1` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`);

--
-- Constraints for table `ClientWorkoutSections`
--
ALTER TABLE `ClientWorkoutSections`
  ADD CONSTRAINT `clientworkoutsections_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `ClientWorkoutCategories` (`CategoryID`),
  ADD CONSTRAINT `clientworkoutsections_ibfk_2` FOREIGN KEY (`ClientPlanID`) REFERENCES `ClientPlans` (`PlanID`);

--
-- Constraints for table `ExerciseEquipment`
--
ALTER TABLE `ExerciseEquipment`
  ADD CONSTRAINT `exerciseequipment_ibfk_1` FOREIGN KEY (`ExerciseID`) REFERENCES `Exercises` (`ExerciseID`),
  ADD CONSTRAINT `exerciseequipment_ibfk_2` FOREIGN KEY (`EquipmentID`) REFERENCES `Equipments` (`EquipmentID`);

--
-- Constraints for table `Exercises`
--
ALTER TABLE `Exercises`
  ADD CONSTRAINT `exercises_ibfk_1` FOREIGN KEY (`EquipmentID`) REFERENCES `Equipments` (`EquipmentID`),
  ADD CONSTRAINT `exercises_ibfk_2` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`);

--
-- Constraints for table `MealIngredient`
--
ALTER TABLE `MealIngredient`
  ADD CONSTRAINT `mealingredient_ibfk_1` FOREIGN KEY (`MealID`) REFERENCES `Meal` (`MealID`),
  ADD CONSTRAINT `mealingredient_ibfk_2` FOREIGN KEY (`IngredientID`) REFERENCES `Ingredient` (`IngredientID`);

--
-- Constraints for table `Trainer`
--
ALTER TABLE `Trainer`
  ADD CONSTRAINT `trainer_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`);

--
-- Constraints for table `trainer_availability`
--
ALTER TABLE `trainer_availability`
  ADD CONSTRAINT `trainer_availability_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `update_completed_meetings` ON SCHEDULE EVERY 15 MINUTE STARTS '2025-04-26 22:01:27' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE medical_meetings 
  SET Status = 'completed' 
  WHERE Date < NOW() AND Status != 'completed'$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
