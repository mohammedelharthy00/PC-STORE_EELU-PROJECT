-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 07:58 PM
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
-- Database: `pc_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'mouse'),
(2, 'keyboard'),
(3, 'laptop'),
(4, 'monitor');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','processing','shipped','completed','canceled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `image`, `category_id`) VALUES
(7, 'Laptop Gaming Lenovo LOQ 15IRX9', 'Laptop Gaming Lenovo LOQ 15IRX9, Intel Core i5‑13450HX, 16GB DDR5 RAM, 512GB SSD, RTX 3050 6GB, 15.6‑inch FHD 144Hz, DOS, Luna Grey (Arabic Keyboard) Luna Grey', 48000.00, 49, '1777844303_Screenshot 2026-04-24 035353.png', 3),
(9, 'Mouse Adjustable', 'RGB Wired Gaming Mouse Adjustable DPI 4 Button Computer Office Laptop Accessory', 1500.00, 0, '1777831665_Screenshot 2026-04-30 003947.png', 1),
(10, 'Curved Gaming Monitor 30', 'Curved Gaming Monitor 30 \" Ultra Wide Slim HDMI Display port Build In Speakers', 12999.00, 0, '1777844334_Screenshot 2026-04-30 022250.png', 4),
(11, 'MSI Cyborg 15 A2RUDX', 'MSI Cyborg 15 A2RUDX Gaming Laptop, Intel Core 7 240H Processor, 15.6 Inch FHD Display, 512 GB SSD, 16 GB RAM DDR5, NVIDIA GeForce RTX 3050 6 GB Graphics, Win11 Home, Translucent Black - 9S7-15K111-2081', 53499.00, 50, '1777831574_Screenshot 2026-04-27 215104.png', 3),
(12, 'Hp Victus Gaming Laptop', 'Click to see full view\r\nHp Victus Gaming Laptop 15-fa1082wm - 13th Intel Core i5-13420H, NVIDIA GeForce RTX 4050 6GB GDDR6 Graphics, 16GB RAM, 512GB SSD, 15.6\" FHD (1920x1080) 144 Hz IPS, Backlit, Windows 11 - Mica Silver', 47990.00, 19, '1777844165_Screenshot 2026-05-04 003422.png', 3),
(13, 'ASUS TUF Gaming A15', 'ASUS TUF Gaming A15 FA506NCQ-HN167W - AMD Ryzen 7 170 - NVIDIA GeForce RTX 3050 4GB - 16GB DDR5 4800Hz - 512GB Nvme GEN 4 - 15.6\" IPS FHD 144Hz 45% NTSC - Windows 11', 43000.00, 22, '1777844583_Screenshot 2026-05-04 004036.png', 3),
(14, 'EPOMAKER AULA F75', 'EPOMAKER AULA F75 Wireless Mechanical Gaming Keyboard, 75% Layout with Knob, Creamy Gasekt-Mount with Sound-Dampening, RGB, Hot-Swap, Bluetooth/2.4Ghz (Black Gradient, LEOBOG Reaper Switch) Through', 5500.00, 30, '1777845098_Screenshot 2026-05-04 004916.png', 2),
(15, 'Redragon Wireless Gaming Mouse', 'Redragon Wireless Gaming Mouse, Ergonomic Mouse 16000 DPI with Rapid Fire Key, 9 Macro Buttons, 170-Hour Durable Power Capacity and RGB Backlight Wired/Wireless Mouse for Laptop/Mac/PC', 1999.00, 21, '1777845176_Screenshot 2026-04-30 001725.png', 1),
(16, 'Samsung 32\" Gaming Monitor', 'Samsung 32\" Gaming Monitor G8 G81F Odyssey OLED 4K (3,840 x 2,160) 240Hz Refresh Rate 0.03Ms Response Time, Silver Matte, Height Adjustable and Pivot, LS32FG810SMXUE', 37000.00, 48, '1777845312_Screenshot 2026-05-04 005403.png', 4),
(25, 'keybord', 'fdsfvsfvsvsdvdsssvsdfvf', 500.00, 0, '1777496817_Screenshot 2026-04-29 234802.png', 2),
(26, 'pc store is the bset', 'ldjaodaldkadpojadad;ldajdpo;', 600.00, 59, '1777497496_Screenshot 2026-04-30 001725.png', 1),
(27, 'pc store is the bset', 'dlkdklfofhiwepojedkewhewjewlj', 60000.00, 11, '1777500421_Screenshot 2026-04-24 035353.png', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'mohamed', 'eng.mohammed.kh99@gmail.com', '$2y$10$MSMSHawM1ZabVmuVRJTn8eYxzx2/FInxlO6o.wdb9oNzhReYETbI6', 'admin'),
(8, 'mohamed', 'eng.mohammed.kh9@gmail.com', '$2y$10$nPogONCWERZRbaE7IfErsOHbjCiKVloI.7.MttpiM02RWrofwCkhS', 'user'),
(9, 'mohamed', 'eng.mohammedlsll.kh99@gmail.com', '$2y$10$LDZd8Bc3/GJ6BPLkuSbbkORkE13b5Q3nR7SDpl4VJMd.L.eh.nVPK', 'user'),
(10, 'zizopop', 'kkll.kh99@gmail.com', '$2y$10$KcpPFzKEiRA1oT7WfwjCS.Bbkn5LRUbIQZtlHDNnogdzEGr1ipAdS', 'user'),
(11, 'zizopop', 'eng.55mohammed.kh99@gmail.com', '$2y$10$gVq6dXyF5bt0wF2p8Y/Xc.V05KeUfyAD6FJ9Gz.CL10XOYnXAOQBe', 'user'),
(12, 'mohamed', 'eng.mohammed.kh911@gmail.com', '$2y$10$HNOcv6QQy2Uc1Vs9WpFijuBq/ypv9kFM7cxfxgxDNZHWkAAQL9dVi', 'user'),
(13, 'mohamed', 'eng.mohammed.kh1@gmail.com', '$2y$10$XQX/0FYIF8RuiRyJMijzh.zsREuK6xpVumFOyAIlOGPU7O4M3Pf/q', 'user'),
(14, 'pop22', 'eng.lofy.kh99@gmail.com', '$2y$10$VqqcNaAF8zcxONplSLAOIeqB46bUq6wSrfVeSbVuLntnXUnJf5q7S', 'user'),
(15, 'mohamed', 'eng.pop.kh99@gmail.com', '$2y$10$P03yhCtmJG2jpjKTPNgi7.aCvCvmnC0MOQbZXgreWOTW1CSAS/ecK', 'user'),
(16, 'mohamed', 'eng.mokokopp@gmail.com', '$2y$10$C2SZ/vnnJfuNmIEZtgRyJ.AqL0UzLw6E.oaxwFOC3U/nX1pqH8vWO', 'user'),
(17, 'mohamed', 'eng.popmpo.kh99@gmail.com', '$2y$10$AkouSUL1Jmx/mzRQ7QflSevavqADrbCbYswLTLVGub/kiZRo3APvq', 'user'),
(18, 'zizopop', 'eng.mohammedlofy.kh99@gmail.com', '$2y$10$6vPs.6ofx7u/WhFsmaVcVOU.PWm5C1nAAz3IoUi/wq0bY.5dOltG6', 'user'),
(19, 'zizopop', 'eng.mmm.kh99@gmail.com', '$2y$10$p5uAvOEJ6NQrA28VJkBsAeIfaT4w21AcNKJky//OYNWnsIL.Q4ARa', 'user'),
(20, 'zizo', 'eng.mohammed.kh99@gmail.pop', '$2y$10$BO0KfwPPmZfHCo5kEtCM..Ota1UEj8bl1Q8JaF.dbm7B5YJOGTEXi', 'user'),
(21, 'zizo', 'eng.mohappppp9@gmail.com', '$2y$10$Vv0DNv8ZZjHjsRJwkdqyfOWkAz6l51sVXhFFNidRdEhrfIgwU5biC', 'user'),
(22, 'zizo', 'eng.mohammed.kh99@gmail.c', '$2y$10$yzaoM9HmQUCfkbxYY2tQG.IHOIDf4nZ8hpRpU/WA4y0T0xpXQGRou', 'user'),
(23, 'zizo', 'mohmenpop2010@gmail.com', '$2y$10$o3XEjkQRPtNxcgE7H8P7f.evOaFxfmchcv711tvnwjlJjmT/WijX2', 'user'),
(24, 'turki', 'turki@gmil.com', '$2y$10$RXhAibJoDThefJtpgkrTm.iBF7n/nMBIZD1CBZXuag96DPA/lgxE2', 'user'),
(25, 'Mohamed', 'eng.lofypop@gmail.com', '$2y$10$Ht3Zv5VT7NXSZ/TZv1s1g.ioKI21R4U5ltYHGKglALi1t28CVhWgi', 'user'),
(26, 'Mohamed', 'eng.lofypop2@gmail.com', '$2y$10$S4nyA38co7/mjW.eDeHFeenS58X4It.Bi6/tOp2UC8sXy/Ie4gkz6', 'user'),
(27, 'Mohamed', 'eng.lofypo2@gmail.com', '$2y$10$7HmwLSt4ko77NqmfZHdxd.Wwse1/0HAR8ZyI.1IUc5EXHeZ2gBbv.', 'user'),
(28, 'mohammedalharthy', 'mohammedalharthy@gmail.com', '$2y$10$QUOtADk6YEMdUdHAz0TjZObtKlLP/Mb4g776iOM5m1dcnzroI15oC', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
