-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 11:41 AM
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
-- Database: `event_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `payment_method` enum('bank','card','cod') NOT NULL,
  `payment_status` enum('pending','paid','cod') NOT NULL DEFAULT 'pending',
  `bank_slip` varchar(255) DEFAULT NULL,
  `card_number` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `status` enum('รอจัดส่ง','จัดส่งแล้ว','คืนแล้ว') NOT NULL DEFAULT 'รอจัดส่ง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `start_date`, `end_date`, `address`, `phone`, `payment_method`, `payment_status`, `bank_slip`, `card_number`, `created_at`, `updated_at`, `status`) VALUES
(3, 1, '2025-10-08', '2025-10-09', 'Lat:13.748285, Lng:100.525873', '0808200345', 'cod', 'pending', NULL, '', '2025-10-07 13:25:08', '2025-10-07 14:27:53', 'คืนแล้ว'),
(4, 1, '2025-10-11', '2025-10-12', 'Lat:13.751557, Lng:100.500934', '0808200345', 'bank', 'pending', 'uploads/slips/1759824781_552396772_1855215588714239_6841101465142287503_n.jpg', '', '2025-10-07 15:13:01', '2025-10-07 15:13:30', 'จัดส่งแล้ว'),
(5, 1, '2025-10-09', '2025-10-12', 'Lat:13.745221, Lng:100.544214', '0808200345', 'bank', 'pending', 'uploads/slips/1759825103_552527115_641938372087879_6573046845279279114_n.jpg', '', '2025-10-07 15:18:23', '2025-10-07 15:18:55', 'จัดส่งแล้ว'),
(6, 2, '2025-10-12', '2028-07-08', 'Lat:46.195042, Lng:26.279297', '0808200345', 'cod', 'pending', NULL, '', '2025-10-07 15:27:51', '2025-10-07 15:29:33', 'คืนแล้ว'),
(7, 1, '2026-06-12', '2026-06-20', 'Lat:13.712120, Lng:100.523250', '0808200345', 'cod', 'pending', NULL, '', '2026-05-20 13:53:28', '2026-05-20 13:53:28', 'รอจัดส่ง'),
(8, 2, '2026-06-02', '2026-06-06', 'Lat:13.769398, Lng:100.512972', '0808200345', 'cod', 'pending', NULL, '', '2026-06-02 16:10:56', '2026-06-02 16:10:56', 'รอจัดส่ง');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `days` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price_per_day`, `days`, `subtotal`) VALUES
(6, 3, 2, 2, 1500.00, 1, 3000.00),
(7, 4, 1, 1, 500.00, 1, 500.00),
(8, 4, 3, 1, 300.00, 1, 300.00),
(9, 5, 2, 2, 1500.00, 3, 9000.00),
(10, 5, 3, 1, 300.00, 3, 900.00),
(11, 6, 5, 1, 15000.00, 1000, 15000000.00),
(12, 6, 6, 20, 300.00, 1000, 6000000.00),
(13, 6, 7, 10, 450.00, 1000, 4500000.00),
(14, 6, 9, 3, 100.00, 1000, 300000.00),
(15, 6, 10, 3, 400.00, 1000, 1200000.00),
(16, 6, 11, 1, 10000.00, 1000, 10000000.00),
(17, 7, 1, 1, 500.00, 8, 4000.00),
(18, 7, 6, 4, 300.00, 8, 9600.00),
(19, 7, 9, 1, 100.00, 8, 800.00),
(20, 8, 6, 1, 300.00, 4, 1200.00),
(21, 8, 7, 1, 450.00, 4, 1800.00),
(22, 8, 11, 1, 10000.00, 4, 40000.00);

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`id`, `name`, `username`, `password`, `created_at`) VALUES
(1, 'เจ้าของร้าน', 'owner', '5678', '2025-10-06 14:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `detail`, `price`, `stock`, `profile_image`, `created_at`) VALUES
(1, 'ไมโครโฟนไร้สาย', 'ไมโครโฟนคุณภาพสูงสำหรับงานอีเวนต์', 500.00, 10, 'mic.jpg', '2025-10-06 14:59:20'),
(2, 'โปรเจกเตอร์', 'โปรเจกเตอร์ความละเอียดสูง', 1500.00, 5, 'projecter.jpg', '2025-10-06 14:59:20'),
(3, 'ไฟเวที ', 'ไฟ sportlight สำหรับเวทีงาน', 300.00, 20, 'sportlight2.jpg', '2025-10-06 14:59:20'),
(4, 'พัดลมไอเย็น', 'พัดลมไอเย็นขนาดกลาง เหมาะสำหรับงานกลางแจ้ง', 1500.00, 3, 'fan2.jpg', '2025-10-07 07:45:12'),
(5, 'เต๊นท์และโครงสร้าง', 'เต็นท์ขนาดใหญ่ไว้สำหรับจัดงานอีเวนท์ที่มีขนาดใหญ่', 15000.00, 2, 'tent2.jpg', '2025-10-07 07:46:47'),
(6, 'เก้าอี้', 'เก้าอี้จัดเลี้ยงมีผ้าคลุม', 300.00, 20, 'chair2.jpg', '2025-10-07 07:47:55'),
(7, 'โต๊ะ', 'โต๊ะกลมจัดงานเลี้ยง มีผ้าคลุมให้พร้อม', 450.00, 13, 'table2.jpg', '2025-10-07 07:48:55'),
(8, 'ลำโพงตั้งพื้น', 'ลำโพงระบบเสียงตั้งพื้นกลางแจ้ง ขนาด 12 นิ้ว พร้อมขาตั้ง', 1000.00, 5, 'speaker2.jpg\r\n', '2025-10-07 07:50:36'),
(9, 'พรมปูพื้น', 'พรมปูพื้น สำหรับตกแต่งงานอีเว้นท์ ', 100.00, 30, 'rug2.jpg', '2025-10-07 07:52:32'),
(10, 'เตาอุ่นอาหาร ', 'เตาอุ่นอาหารบุฟเฟต์', 400.00, 4, 'food.jpg', '2025-10-07 07:52:32'),
(11, 'ระบบเครื่องเสียงขนาดใหญ่', 'ระบบเครื่องเสียงสำหรับจัดคอนเสิร์ต', 10000.00, 5, 'concert.jpg\r\n', '2025-10-07 07:53:49'),
(12, 'เครื่องสแกนQR Code', 'เครื่องสแกน QR Code แบบตั้งโต๊ะหรือมือถือ', 300.00, 800, 'qr_scanner.jpg', '2025-10-07 07:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `phone`, `created_at`) VALUES
(1, 'นฤภร กองอาษา', 'nnrpp', 'love2546', '0808200345', '2025-10-06 23:33:35'),
(2, 'พอใจ ', 'porjai', '1234', '123456789', '2025-10-07 05:39:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
