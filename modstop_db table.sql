-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 16, 2026 at 03:57 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `modstop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `created_at`) VALUES
(5, 9, '2026-07-13 05:53:44'),
(6, 10, '2026-07-13 15:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int NOT NULL,
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `product_id`, `quantity`, `subtotal`) VALUES
(29, 5, 27, 1, 239.90);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Brake System', NULL),
(2, 'Engine Parts', NULL),
(3, 'Suspension', NULL),
(4, 'Lighting', NULL),
(5, 'Lubricants', NULL),
(6, 'Battery', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_price` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Processing','Shipped','Completed','Cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_price`, `payment_method`, `status`) VALUES
(11, 9, '2026-07-13 05:54:12', 719.80, 'Cash On Delivery', 'Completed'),
(12, 10, '2026-07-13 17:55:17', 249.90, 'Cash On Delivery', 'Completed'),
(13, 9, '2026-07-15 03:51:02', 149.90, 'Cash On Delivery', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(11, 11, 14, 2, 359.90, 719.80),
(12, 12, 26, 1, 249.90, 249.90),
(13, 13, 15, 1, 149.90, 149.90);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int NOT NULL,
  `order_id` int NOT NULL,
  `payment_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `payment_reference` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `category_id` int NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `stock` int DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `price`, `stock`, `image`, `status`, `created_at`) VALUES
(14, 1, 'Brembo Premium Front Brake Disc', 'Premium ventilated brake disc offering superior heat dissipation, improved braking stability and long-lasting performance for daily and performance driving.', 359.90, 40, 'brembo-brake-disc.png', 'active', '2026-07-13 05:36:56'),
(15, 1, 'Bosch Rear Brake Shoe Set', 'High-quality rear brake shoe set engineered for reliable stopping power, reduced brake noise and extended service life.', 149.90, 57, 'bosch-brake-shoe.png', 'active', '2026-07-13 05:36:56'),
(16, 1, 'TRW Brake Fluid DOT 4', 'High-performance DOT 4 brake fluid providing excellent thermal stability and consistent braking performance under demanding conditions.', 39.90, 120, 'trw-brake-fluid.png', 'active', '2026-07-13 05:36:56'),
(17, 2, 'K&N High Performance Air Filter', 'Washable and reusable air filter designed to improve airflow, throttle response and engine efficiency.', 289.90, 34, 'kn-air-filter.png', 'active', '2026-07-13 05:36:56'),
(18, 2, 'Bosch Oil Filter', 'Premium oil filter designed to trap contaminants and maintain clean engine oil for longer engine life.', 35.90, 140, 'bosch-oil-filter.png', 'active', '2026-07-13 05:36:56'),
(19, 2, 'NGK Iridium Spark Plug', 'Iridium spark plug delivering faster ignition, smoother acceleration and improved fuel efficiency.', 69.90, 180, 'ngk-iridium.png', 'active', '2026-07-13 05:36:56'),
(20, 3, 'KYB Excel-G Front Shock Absorber', 'Gas shock absorber engineered for enhanced ride comfort, stability and precise handling.', 329.90, 28, 'kyb-shock.png', 'active', '2026-07-13 05:36:56'),
(21, 3, 'Tein Lowering Spring Kit', 'Performance spring kit offering improved cornering stability with a comfortable driving experience.', 599.90, 18, 'tein-spring.png', 'active', '2026-07-13 05:36:56'),
(22, 3, 'SuperPro Suspension Bush Kit', 'Polyurethane suspension bush kit designed for improved durability and steering response.', 249.90, 32, 'superpro-bush.png', 'active', '2026-07-13 05:36:56'),
(23, 4, 'Philips X-tremeVision LED H7', 'Premium LED headlight bulbs providing brighter illumination and longer service life.', 199.90, 72, 'philips-h7.png', 'active', '2026-07-13 05:36:56'),
(24, 4, 'Osram LED Fog Lamp', 'Compact LED fog lamp delivering excellent visibility during rain and fog conditions.', 129.90, 61, 'osram-foglamp.png', 'active', '2026-07-13 05:36:56'),
(25, 4, 'Sequential LED Side Indicator', 'Dynamic sequential side indicator designed for a modern appearance and enhanced road visibility.', 89.90, 85, 'led-indicator.png', 'active', '2026-07-13 05:36:56'),
(26, 5, 'Castrol EDGE 5W-30 Fully Synthetic 4L', 'Advanced fully synthetic engine oil providing maximum engine protection and outstanding performance.', 249.90, 89, 'castrol-edge.png', 'active', '2026-07-13 05:36:56'),
(27, 5, 'Shell Helix Ultra 5W-40 4L', 'Premium synthetic lubricant formulated to reduce engine wear and improve fuel economy.', 239.90, 74, 'shell-helix.png', 'active', '2026-07-13 05:36:56'),
(28, 5, 'Liqui Moly Engine Flush', 'Professional engine flush solution helping remove sludge deposits before oil replacement.', 59.90, 115, 'liqui-moly-flush.png', 'active', '2026-07-13 05:36:56'),
(29, 6, 'Century Marathoner Battery NS60', 'Maintenance-free automotive battery delivering reliable starting power and long service life.', 429.90, 30, 'century-battery.png', 'active', '2026-07-13 05:36:56'),
(30, 6, 'Amaron Go Battery DIN55', 'Premium calcium battery offering excellent durability and consistent cold starting performance.', 459.90, 26, 'amaron-battery.png', 'active', '2026-07-13 05:36:56'),
(31, 6, 'Bosch S5 Car Battery', 'High-capacity maintenance-free battery suitable for modern passenger vehicles with enhanced electrical demand.', 519.90, 22, 'bosch-battery.png', 'active', '2026-07-13 05:36:56');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role_id` int NOT NULL DEFAULT '2'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `phone`, `address`, `created_at`, `role_id`) VALUES
(9, 'Irfan akmal', 'akmalirfan04@gmail.com', '$2y$10$ncPsVfljY4ZF0CMQVts38O2ulHCYA2aGFAZiJZNfrVPOvAnosuBoC', '0123456789', 'Sungai Buloh', '2026-07-13 05:53:03', 2),
(10, 'Muhammad Akmal Zakri', 'akmalzakri09@gmail.com', '$2y$10$FidBJSQg3fsa/kZ8Xz80NuVRCZiy/70N.kO6iJobc9tis0xUD.bAe', '0176768442', 'Puchong Selangor', '2026-07-13 15:00:25', 2),
(11, 'Iman Raziq', 'manjiqq04@gmail.com', '$2y$10$BetD3HKUtjTaomjjR2IKoOAhtBjP4a9yDLhWnmb15FopHgHTu/SvG', '0123456789', 'Shah Alam', '2026-07-13 18:08:42', 2),
(12, 'Akmalz', 'akmalzakri04@gmail.com', '$2y$10$GwuBvpapSsS4t.sTQzu4/eM9g7ZYjtdY.b3A9WksrcGxn8nFWaC.O', '0176768442', 'Pulau Meranti', '2026-07-13 18:46:08', 2),
(13, 'Akmal Bin Zakri', 'akmalz66@gmail.com', '$2y$10$HVaIbfOQ3DKl5.2.pqRmK.Z6Ud9si2NJqxhmkyapvftMiQfpstjHy', '0176098416', 'Malaysia Jepun\r\n', '2026-07-13 18:47:39', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `uq_cart_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD UNIQUE KEY `uq_cart_product` (`cart_id`,`product_id`),
  ADD KEY `fk_cartitems_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_orderitems_product` (`product_id`),
  ADD KEY `fk_orderitems_order` (`order_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payment_order` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_roles` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cartitems_cart` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cartitems_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_orderitems_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orderitems_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
