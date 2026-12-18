-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2026 at 02:03 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kapalyuk`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `schedule_id` int DEFAULT NULL,
  `booking_code` varchar(20) DEFAULT NULL,
  `total_price` decimal(12,2) DEFAULT NULL,
  `payment_status` enum('unpaid','paid','expired','refunded') DEFAULT 'unpaid',
  `booking_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `schedule_id`, `booking_code`, `total_price`, `payment_status`, `booking_date`) VALUES
(1, 6, 1, 'BOOK6A3BCC9A1D239', 70000.00, 'paid', '2026-06-24 12:24:58'),
(2, 6, 1, 'BOOK6A3BCCECBC5A6', 70000.00, 'paid', '2026-06-24 12:26:20'),
(3, 6, 3, 'BOOK6A3F6F69125EE', 120000.00, 'unpaid', '2026-06-27 06:36:25'),
(4, 6, 3, 'BOOK6A3F6F7175561', 120000.00, 'unpaid', '2026-06-27 06:36:33'),
(5, 6, 3, 'BOOK6A3F7015D60FB', 120000.00, 'unpaid', '2026-06-27 06:39:17'),
(6, 6, 3, 'BOOK6A3F704617E37', 120000.00, 'unpaid', '2026-06-27 06:40:06'),
(7, 6, 3, 'BOOK6A3F7100E352F', 120000.00, 'paid', '2026-06-27 06:43:12'),
(8, 6, 3, 'BOOK6A3F75CD23E64', 120000.00, 'paid', '2026-06-27 07:03:41'),
(9, 9, 3, 'BOOK6A3F98898B36F', 120000.00, 'paid', '2026-06-27 09:31:53'),
(12, 9, 3, 'BOOK6A510AD38217C', 182100.00, 'paid', '2026-07-10 15:08:03'),
(13, 11, 4, 'BOOK6A51E91F468B0', 227853.00, 'paid', '2026-07-11 06:56:31'),
(14, 12, 4, 'BOOK6A51EABBC4F76', 20000.00, 'paid', '2026-07-11 07:03:23');

-- --------------------------------------------------------

--
-- Table structure for table `booking_vehicles`
--

CREATE TABLE `booking_vehicles` (
  `id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `vehicle_type_id` int DEFAULT NULL,
  `vehicle_group_id` int DEFAULT NULL,
  `plate_number` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking_vehicles`
--

INSERT INTO `booking_vehicles` (`id`, `booking_id`, `vehicle_type_id`, `vehicle_group_id`, `plate_number`, `price`) VALUES
(3, 12, 2, NULL, 'a 3879 pw', 62100.00),
(4, 13, 3, NULL, 'a 56789 aw', 187853.00);

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `id_number` varchar(30) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `category` enum('dewasa','lansia','anak','bayi') NOT NULL DEFAULT 'dewasa',
  `is_adult` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`id`, `booking_id`, `full_name`, `id_number`, `age`, `category`, `is_adult`) VALUES
(1, 1, 'didit sudi', '781012829', 28, 'dewasa', 1),
(2, 2, 'didit sudi', '781012829', 28, 'dewasa', 1),
(3, 3, 'badra', '891027489', 20, 'dewasa', 1),
(4, 4, 'badra', '891027489', 20, 'dewasa', 1),
(5, 5, 'badra', '03109391130', 20, 'dewasa', 1),
(6, 6, 'badra', '2010903109', 20, 'dewasa', 1),
(7, 7, 'badra', '2010903109', 20, 'dewasa', 1),
(8, 8, 'badra', '0130901', 20, 'dewasa', 1),
(9, 9, 'badra', '0130901', 20, 'dewasa', 1),
(12, 12, 'badra', '0130901', 29, 'dewasa', 1),
(13, 13, 'surti', '71829', 20, 'dewasa', 1),
(14, 13, 'tarto', '89998', 20, 'dewasa', 1),
(15, 14, 'surti', '89132911', 25, 'dewasa', 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `payment_method` varchar(30) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ports`
--

CREATE TABLE `ports` (
  `id` int NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ports`
--

INSERT INTO `ports` (`id`, `code`, `name`, `city`) VALUES
(1, '01', 'Bakauheni', 'Lampung'),
(2, '02', 'Gilimanuk', 'Bali'),
(3, '03', 'Merak', 'Banten'),
(4, '04', 'Ketapang', 'Jawa Timur');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'customer');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int NOT NULL,
  `origin_port_id` int DEFAULT NULL,
  `destination_port_id` int DEFAULT NULL,
  `distance_km` decimal(5,1) DEFAULT NULL,
  `est_duration_minutes` int DEFAULT NULL,
  `est_duration` int NOT NULL DEFAULT '0' COMMENT 'estimasi durasi dalam menit'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `origin_port_id`, `destination_port_id`, `distance_km`, `est_duration_minutes`, `est_duration`) VALUES
(1, 1, 3, 30.0, NULL, 150),
(2, 2, 4, 6.0, NULL, 45);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int NOT NULL,
  `ship_id` int DEFAULT NULL,
  `route_id` int DEFAULT NULL,
  `departure_time` datetime DEFAULT NULL,
  `arrival_time` datetime DEFAULT NULL,
  `base_price` decimal(10,2) DEFAULT NULL,
  `service_class` enum('reguler','express') NOT NULL DEFAULT 'reguler',
  `status` enum('scheduled','boarding','departed','cancelled') DEFAULT 'scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `ship_id`, `route_id`, `departure_time`, `arrival_time`, `base_price`, `service_class`, `status`) VALUES
(1, 1, 1, '2026-06-24 19:22:00', '2026-06-24 21:24:00', 70000.00, 'reguler', 'scheduled'),
(2, 1, 1, '2026-06-24 20:00:00', '2026-06-24 21:35:00', 140000.00, 'express', 'departed'),
(3, 1, 1, '2026-06-25 18:35:00', '2026-06-25 18:35:00', 120000.00, 'reguler', 'scheduled'),
(4, 3, 2, '2026-07-11 13:45:00', '2026-07-11 14:25:00', 20000.00, 'express', 'scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `ships`
--

CREATE TABLE `ships` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `capacity_passenger` int DEFAULT NULL,
  `capacity_vehicle` int DEFAULT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ships`
--

INSERT INTO `ships` (`id`, `name`, `capacity_passenger`, `capacity_vehicle`, `description`) VALUES
(1, 'Balakuda', 200, 130, NULL),
(2, 'Balakuda', 200, 130, NULL),
(3, 'ARTIK', 1000, 200, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `role_id` int DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `created_at`) VALUES
(3, 1, 'Admin', 'admin@ferizy.local', 'admin123', NULL, NULL),
(6, 2, 'didit', 'didit@gmail.co.id', 'diditatmin', '083325678905', NULL),
(7, 2, 'badra ramadan', 'badra@gmail.co.id', 'badra123', '083325678988', NULL),
(8, 2, 'badra ramadani', 'badrar@gmail.co.id', '$2y$10$KUgeovVdO1EObg4U7mRjhuvGQif2ILJVItjaGTaj2M0d1eHpt8fl6', '083325678989', NULL),
(9, 2, 'badraku', 'badraku@gmail.co.id', 'badraku', '083325678912', NULL),
(10, 2, 't', 't@gg.com', '123456', '123', NULL),
(11, 2, 'muhamad badra', 'anjay@gmail.com', '12345', '089167891455', NULL),
(12, 2, 'surti', 'surti@gmail.com', 'surti123', '09876541455', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_groups`
--

CREATE TABLE `vehicle_groups` (
  `id` int NOT NULL,
  `group_code` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `price_reguler` decimal(12,2) NOT NULL DEFAULT '0.00',
  `price_express` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vehicle_groups`
--

INSERT INTO `vehicle_groups` (`id`, `group_code`, `name`, `description`, `price`, `price_reguler`, `price_express`, `created_at`, `updated_at`) VALUES
(1, 'I', 'Golongan I', 'Sepeda kayuh', 10000.00, 26500.00, 85000.00, '2026-06-25 12:06:27', '2026-06-25 12:28:30'),
(2, 'II', 'Golongan II', 'Sepeda motor di bawah 500cc dan gerobak dorong', 20000.00, 62100.00, 129677.00, '2026-06-25 12:06:27', '2026-06-25 12:30:56'),
(3, 'III', 'Golongan III', 'Sepeda motor di atas 500cc dan kendaraan roda tiga', 35000.00, 133000.00, 187853.00, '2026-06-25 12:06:27', '2026-06-25 12:31:34'),
(4, 'IVA', 'Golongan IV A', 'Kendaraan penumpang (mobil, jeep, sedan, minicab, minibus, mikrolet, station wagon) < 5 meter', 50000.00, 481800.00, 749128.00, '2026-06-25 12:06:27', '2026-06-25 12:32:02'),
(5, 'IVB', 'Golongan IV B', 'Kendaraan barang (pick up) < 5 meter', 60000.00, 447800.00, 491800.00, '2026-06-25 12:06:27', '2026-06-25 12:33:06'),
(6, 'VA', 'Golongan V A', 'Kendaraan penumpang (mobil, bus sedang) < 7 meter', 150000.00, 963800.00, 1225928.00, '2026-06-25 12:06:27', '2026-06-25 12:33:29'),
(7, 'VB', 'Golongan V B', 'Kendaraan barang (mobil/truk barang/tangki) < 7 meter', 200000.00, 835300.00, 904923.00, '2026-06-25 12:06:27', '2026-06-25 12:34:20'),
(8, 'VIA', 'Golongan VI A', 'Kendaraan penumpang (mobil, bus besar) < 10 meter', 250000.00, 1594800.00, 2015985.00, '2026-06-25 12:06:27', '2026-06-25 12:34:53'),
(9, 'VIB', 'Golongan VI B', 'Kendaraan barang (mobil, truk barang/tangki, kereta penarik tanpa gandengan) < 10 meter', 300000.00, 1285200.00, 1366620.00, '2026-06-25 12:06:27', '2026-06-25 12:35:24'),
(10, 'VII', 'Golongan VII', 'Kendaraan (mobil barang, truk tronton, tangki, kereta penarik dengan gandengan, kendaraan alat berat) < 12 meter', 400000.00, 1860400.00, 1975580.00, '2026-06-25 12:06:27', '2026-06-25 12:36:00'),
(11, 'VIII', 'Golongan VIII', 'Kendaraan (mobil barang, truk tronton, tangki, kereta penarik dengan gandengan, kendaraan alat berat) < 16 meter', 500000.00, 2452400.00, 2619845.00, '2026-06-25 12:06:27', '2026-06-25 12:36:28'),
(12, 'IX', 'Golongan IX', 'Kendaraan (mobil barang, truk tronton, tangki, kereta penarik dengan gandengan, kendaraan alat berat) > 16 meter', 600000.00, 3755000.00, 3998920.00, '2026-06-25 12:06:27', '2026-06-25 12:36:57');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_types`
--

CREATE TABLE `vehicle_types` (
  `id` int NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `price_multiplier` decimal(4,2) DEFAULT '1.00',
  `base_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `booking_vehicles`
--
ALTER TABLE `booking_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `booking_vehicles_ibfk_2` (`vehicle_type_id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `ports`
--
ALTER TABLE `ports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `origin_port_id` (`origin_port_id`),
  ADD KEY `destination_port_id` (`destination_port_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ship_id` (`ship_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `ships`
--
ALTER TABLE `ships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `vehicle_groups`
--
ALTER TABLE `vehicle_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `group_code` (`group_code`);

--
-- Indexes for table `vehicle_types`
--
ALTER TABLE `vehicle_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `booking_vehicles`
--
ALTER TABLE `booking_vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ports`
--
ALTER TABLE `ports`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ships`
--
ALTER TABLE `ships`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vehicle_groups`
--
ALTER TABLE `vehicle_groups`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vehicle_types`
--
ALTER TABLE `vehicle_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`);

--
-- Constraints for table `booking_vehicles`
--
ALTER TABLE `booking_vehicles`
  ADD CONSTRAINT `booking_vehicles_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `booking_vehicles_ibfk_2` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_groups` (`id`);

--
-- Constraints for table `passengers`
--
ALTER TABLE `passengers`
  ADD CONSTRAINT `passengers_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`);

--
-- Constraints for table `routes`
--
ALTER TABLE `routes`
  ADD CONSTRAINT `routes_ibfk_1` FOREIGN KEY (`origin_port_id`) REFERENCES `ports` (`id`),
  ADD CONSTRAINT `routes_ibfk_2` FOREIGN KEY (`destination_port_id`) REFERENCES `ports` (`id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`ship_id`) REFERENCES `ships` (`id`),
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
