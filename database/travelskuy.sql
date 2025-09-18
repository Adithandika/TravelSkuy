-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 27, 2025 at 05:29 AM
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
-- Database: `travelskuy`
--

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` int(11) NOT NULL,
  `operator_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `class` enum('eksekutif','bisnis','ekonomi') NOT NULL,
  `facilities` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `status` enum('active','maintenance','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `operator_id`, `name`, `plate_number`, `capacity`, `class`, `facilities`, `image_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mercedes-Benz O500', 'B 1234 ABC', 45, 'eksekutif', 'AC, WiFi, Toilet, Reclining Seats', NULL, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(2, 1, 'Hino RN285', 'B 5678 DEF', 35, 'bisnis', 'AC, Toilet', NULL, 'maintenance', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(3, 1, 'Scania K360', 'B 9012 GHI', 50, 'eksekutif', 'AC, WiFi, Toilet, Reclining Seats, Entertainment', NULL, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(4, 2, 'Mercedes-Benz O500', 'B 3456 JKL', 45, 'eksekutif', 'AC, WiFi, Toilet, Reclining Seats', NULL, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(5, 3, 'Hino RN285', 'B 7890 MNO', 35, 'bisnis', 'AC, Toilet', NULL, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `seats` text DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `schedule_id`, `quantity`, `seats`, `added_at`) VALUES
(3, 1, 4, 1, '2C', '2025-06-27 02:49:22');

-- --------------------------------------------------------

--
-- Table structure for table `operators`
--

CREATE TABLE `operators` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `operators`
--

INSERT INTO `operators` (`id`, `name`, `address`, `phone`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TravelSkuy', 'Jl. Sudirman No. 123, Jakarta', '021-5551234', 'info@travelskuy.com', 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(2, 'TransJakarta', 'Jl. Thamrin No. 45, Jakarta', '021-5555678', 'info@transjakarta.co.id', 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(3, 'TransBandung', 'Jl. Asia Afrika No. 67, Bandung', '022-5559012', 'info@transbandung.co.id', 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('transfer','credit_card','e_wallet') NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `schedule_id`, `total_amount`, `payment_method`, `payment_status`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 150000.00, 'transfer', 'paid', 'completed', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(2, 1, 2, 150000.00, 'credit_card', 'paid', 'confirmed', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(3, 1, 3, 350000.00, 'e_wallet', 'pending', 'pending', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(4, 1, 2, 150000.00, 'transfer', 'paid', 'confirmed', '2025-06-26 14:49:24', '2025-06-26 14:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `passenger_id` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `seat_number`, `passenger_name`, `passenger_id`, `created_at`) VALUES
(1, 1, 'A1', 'John Doe', 'KTP123456', '2025-06-17 02:14:20'),
(2, 1, 'A2', 'Jane Doe', 'KTP789012', '2025-06-17 02:14:20'),
(3, 2, 'B1', 'Mike Smith', 'KTP345678', '2025-06-17 02:14:20'),
(4, 3, 'C1', 'Sarah Johnson', 'KTP901234', '2025-06-17 02:14:20'),
(5, 4, '4D', 'adithandika', NULL, '2025-06-26 14:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `departure_city` varchar(100) NOT NULL,
  `arrival_city` varchar(100) NOT NULL,
  `distance` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `departure_city`, `arrival_city`, `distance`, `duration`, `price`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Jakarta', 'Bandung', 150, 180, 150000.00, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(2, 'Jakarta', 'Surabaya', 750, 900, 350000.00, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(3, 'Bandung', 'Yogyakarta', 400, 480, 250000.00, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(4, 'Surabaya', 'Malang', 100, 120, 100000.00, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(5, 'Yogyakarta', 'Solo', 60, 90, 75000.00, 'active', '2025-06-17 02:14:20', '2025-06-17 02:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `available_seats` int(11) NOT NULL,
  `status` enum('scheduled','departed','arrived','cancelled') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `bus_id`, `route_id`, `departure_time`, `arrival_time`, `available_seats`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '08:00:00', '11:00:00', 45, 'scheduled', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(2, 2, 1, '10:00:00', '13:00:00', 35, 'scheduled', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(3, 3, 2, '20:00:00', '11:00:00', 50, 'scheduled', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(4, 4, 3, '09:00:00', '17:00:00', 45, 'scheduled', '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(5, 5, 4, '07:00:00', '09:00:00', 35, 'scheduled', '2025-06-17 02:14:20', '2025-06-17 02:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `remember_token` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `phone`, `address`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'TravelSkuy', 'admin@travelskuy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08123456789', NULL, 'admin', NULL, '2025-06-17 02:14:20', '2025-06-17 02:14:20'),
(4, 'adit', 'handika', 'adit@gmail.com', '$2y$10$V9N7YdwKyQLYopjeww23Guzo.orKJAAf3ruySXxeaz/Hc7Kamck/2', '0987654321', NULL, 'user', NULL, '2025-06-26 14:46:04', '2025-06-26 14:46:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plate_number` (`plate_number`),
  ADD KEY `operator_id` (`operator_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_schedule` (`user_id`,`schedule_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `operators`
--
ALTER TABLE `operators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_id` (`bus_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `operators`
--
ALTER TABLE `operators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_ibfk_1` FOREIGN KEY (`operator_id`) REFERENCES `operators` (`id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`),
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
