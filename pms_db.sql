-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1
-- Timp de generare: mart. 14, 2026 la 10:51 AM
-- Versiune server: 10.4.32-MariaDB
-- Versiune PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `availability_date` date DEFAULT NULL,
  `in_stock` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `availability_date`, `in_stock`) VALUES
(3, 'iPhone 16 Pro Black', 'APPLE iPhone 16 Pro 5G, 128GB, Black Titanium', 1099.00, '1773478495_1337110627.apple-iphone-16-pro-128gb.jpg', '2026-03-17', 1),
(4, 'iPhone 17 Green', 'APPLE iPhone 17 5G, 128GB, Green', 1200.00, '1773478612_1470425935.apple-iphone-17-256gb.jpg', '2026-03-24', 1),
(5, 'iPhone 17 Black', 'APPLE iPhone 17 5G, 128GB, Black Titanium', 1199.00, '1773478656_iphone_17_black_pdp_image_position_1_ce_ww_0b402891.webp', '2026-03-16', 1),
(13, 'Diesel AirFlow Intake', '', 120.00, '1773481443_diesel_air_flow_intake.jpg', '2026-03-14', 1);

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
