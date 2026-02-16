-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2025 at 10:37 PM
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
-- Database: `bookingservices`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `cleaning_products` tinyint(1) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `name`, `user_id`, `service_type`, `booking_date`, `booking_time`, `cleaning_products`, `total_amount`) VALUES
(269, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(270, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(271, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(272, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(273, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(274, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(275, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(276, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(277, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(278, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(279, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(280, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(281, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(282, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(283, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(284, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(285, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(286, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(287, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(288, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(289, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(290, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(291, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(292, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(293, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(294, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(295, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(296, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(297, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(298, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(299, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(300, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(301, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(302, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(303, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(304, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(305, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(306, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(307, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(308, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(309, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(310, '', 1, NULL, '2025-01-25', '23:41:00', NULL, 0.00),
(311, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(312, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(313, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(314, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(315, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(316, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(317, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(318, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(319, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(320, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(321, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(322, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(323, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(324, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(325, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(326, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(327, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(328, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(329, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(330, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(331, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(332, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(333, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(334, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(335, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(336, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(337, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(338, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(339, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(340, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(341, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(342, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(343, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(344, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(345, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(346, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(347, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(348, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(349, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00),
(350, '', 1, NULL, '2025-01-18', '05:29:00', NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `payment_method`, `payment_status`) VALUES
(321, 269, 'GCash', 'Pending'),
(322, 271, 'GCash', 'Pending'),
(323, 272, 'GCash', 'Pending'),
(324, 273, 'GCash', 'Pending'),
(325, 274, 'GCash', 'Pending'),
(326, 275, 'GCash', 'Pending'),
(327, 276, 'GCash', 'Pending'),
(328, 277, 'GCash', 'Pending'),
(329, 278, 'GCash', 'Pending'),
(330, 279, 'GCash', 'Pending'),
(331, 280, 'GCash', 'Pending'),
(332, 280, 'GCash', 'Pending'),
(333, 281, 'GCash', 'Pending'),
(334, 282, 'GCash', 'Pending'),
(335, 283, 'GCash', 'Pending'),
(336, 284, 'GCash', 'Pending'),
(337, 285, 'GCash', 'Pending'),
(338, 286, 'GCash', 'Pending'),
(339, 287, 'GCash', 'Pending'),
(340, 288, 'GCash', 'Pending'),
(341, 289, 'GCash', 'Pending'),
(342, 290, 'GCash', 'Pending'),
(343, 291, 'GCash', 'Pending'),
(344, 292, 'GCash', 'Pending'),
(345, 293, 'GCash', 'Pending'),
(346, 294, 'GCash', 'Pending'),
(347, 295, 'GCash', 'Pending'),
(348, 296, 'GCash', 'Pending'),
(349, 297, 'GCash', 'Pending'),
(350, 298, 'GCash', 'Pending'),
(351, 299, 'GCash', 'Pending'),
(352, 301, 'GCash', 'Pending'),
(353, 302, 'GCash', 'Pending'),
(354, 303, 'GCash', 'Pending'),
(355, 304, 'GCash', 'Pending'),
(356, 305, 'GCash', 'Pending'),
(357, 306, 'GCash', 'Pending'),
(358, 307, 'GCash', 'Pending'),
(359, 308, 'GCash', 'Pending'),
(360, 309, 'GCash', 'Pending'),
(361, 310, 'GCash', 'Pending'),
(362, 311, 'GCash', 'Pending'),
(363, 312, 'GCash', 'Pending'),
(364, 313, 'GCash', 'Pending'),
(365, 314, 'GCash', 'Pending'),
(366, 315, 'GCash', 'Pending'),
(367, 316, 'GCash', 'Pending'),
(368, 317, 'GCash', 'Pending'),
(369, 318, 'GCash', 'Pending'),
(370, 319, 'GCash', 'Pending'),
(371, 321, 'GCash', 'Pending'),
(372, 322, 'GCash', 'Pending'),
(373, 323, 'GCash', 'Pending'),
(374, 324, 'GCash', 'Pending'),
(375, 325, 'GCash', 'Pending'),
(376, 326, 'GCash', 'Pending'),
(377, 327, 'GCash', 'Pending'),
(378, 328, 'GCash', 'Pending'),
(379, 329, 'GCash', 'Pending'),
(380, 330, 'GCash', 'Pending'),
(381, 330, 'GCash', 'Pending'),
(382, 331, 'GCash', 'Pending'),
(383, 332, 'GCash', 'Pending'),
(384, 333, 'GCash', 'Pending'),
(385, 334, 'GCash', 'Pending'),
(386, 335, 'GCash', 'Pending'),
(387, 336, 'GCash', 'Pending'),
(388, 337, 'GCash', 'Pending'),
(389, 338, 'GCash', 'Pending'),
(390, 339, 'GCash', 'Pending'),
(391, 341, 'GCash', 'Pending'),
(392, 342, 'GCash', 'Pending'),
(393, 343, 'GCash', 'Pending'),
(394, 344, 'GCash', 'Pending'),
(395, 345, 'GCash', 'Pending'),
(396, 346, 'GCash', 'Pending'),
(397, 347, 'GCash', 'Pending'),
(398, 348, 'GCash', 'Pending'),
(399, 349, 'GCash', 'Pending'),
(400, 350, 'GCash', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`) VALUES
(1, 'testuser', 'testpassword', 'testuser@example.com'),
(2, 'jennbornilla', '$2y$10$b7BUOraClFDulDf6xQHxw.b0cmItk54KXs0LV9wPAxoRCdKSU6t76', 'jennbornilla@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=351;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
