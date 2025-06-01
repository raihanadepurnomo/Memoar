-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2025 at 04:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `memoar`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `aroma_id` int(11) DEFAULT NULL,
  `custom_text` varchar(255) DEFAULT NULL,
  `custom_image` varchar(255) DEFAULT NULL,
  `preview_image` varchar(255) NOT NULL,
  `qty` int(11) DEFAULT 1,
  `item_price` decimal(10,2) DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Menunggu Konfirmasi Penjual','Diproses','Ditolak','Pengiriman','Selesai') DEFAULT 'Menunggu Konfirmasi Penjual',
  `total_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `status`, `total_price`) VALUES
(11, 1, '2025-05-31 04:53:14', 'Ditolak', 134000.00),
(12, 1, '2025-05-31 06:46:07', 'Selesai', 134000.00),
(13, 1, '2025-05-31 11:24:56', 'Diproses', 72000.00),
(14, 1, '2025-05-31 14:00:41', 'Pengiriman', 72000.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `aroma_id` int(11) DEFAULT NULL,
  `custom_text` varchar(255) DEFAULT NULL,
  `custom_image` varchar(255) DEFAULT NULL,
  `preview_image` varchar(255) NOT NULL,
  `qty` int(11) DEFAULT NULL,
  `item_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `aroma_id`, `custom_text`, `custom_image`, `preview_image`, `qty`, `item_price`) VALUES
(10, 11, 10, NULL, '', '', '', 2, 62000.00),
(11, 12, 11, NULL, '', '', '', 1, 62000.00),
(12, 12, 4, NULL, '', '', '', 1, 62000.00),
(13, 13, 9, NULL, 'Selamat Ulang Tahun UIN Jakarta Yang Ke-65 Tahun', 'custom_14_1748690681.png', 'candle_preview_14_1748690681.png', 1, 62000.00),
(14, 14, 4, NULL, 'HBD FST UIN JAKARTA', 'custom_15_1748699987.png', 'candle_preview_15_1748699987.png', 1, 62000.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_status_log`
--

CREATE TABLE `order_status_log` (
  `log_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `status` enum('Menunggu Konfirmasi Penjual','Diproses','Ditolak','Pengiriman','Selesai') DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by_admin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_log`
--

INSERT INTO `order_status_log` (`log_id`, `order_id`, `status`, `updated_at`, `updated_by_admin`) VALUES
(1, 1, 'Menunggu Konfirmasi Penjual', '2025-05-31 04:04:48', NULL),
(2, 2, 'Menunggu Konfirmasi Penjual', '2025-05-31 04:04:51', NULL),
(3, 3, 'Menunggu Konfirmasi Penjual', '2025-05-31 04:05:09', NULL),
(4, 4, 'Menunggu Konfirmasi Penjual', '2025-05-31 04:11:02', NULL),
(5, 5, 'Menunggu Konfirmasi Penjual', '2025-05-31 04:18:06', NULL),
(11, 12, 'Diproses', '2025-05-31 11:13:19', 1),
(12, 11, 'Ditolak', '2025-05-31 11:18:43', 1),
(13, 12, 'Pengiriman', '2025-05-31 13:23:43', 1),
(14, 13, 'Diproses', '2025-05-31 13:32:03', 1),
(15, 12, 'Selesai', '2025-05-31 13:32:30', 1),
(16, 14, 'Diproses', '2025-05-31 14:01:27', 1),
(17, 14, 'Pengiriman', '2025-05-31 14:01:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `is_seasonal` tinyint(1) DEFAULT 0,
  `seasonal_theme` varchar(100) DEFAULT NULL,
  `seasonal_start` date DEFAULT NULL,
  `seasonal_end` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `description`, `qty`, `price`, `is_seasonal`, `seasonal_theme`, `seasonal_start`, `seasonal_end`, `image`, `created_at`) VALUES
(3, 'Lavender', 'Aroma bunga lavender yang klasik, menenangkan, dan lembut, dengan sentuhan herbal yang menyegarkan. Membawa suasana rileks seperti berada di padang lavender yang luas di bawah langit senja.', 50, 62000.00, 0, '', '0000-00-00', '0000-00-00', 'assets/products/1748575751_lavender.png', '2025-05-29 13:33:38'),
(4, 'Citrus Serenity', 'Perpaduan ceria dari jeruk bergamot yang sedikit pedas dan manisnya grapefruit yang segar. Menciptakan aroma yang membangkitkan semangat, optimisme, dan keceriaan seperti sinar matahari pagi. Aroma ini juga dikenal dapat membantu meredakan stres sambil menjaga semangat.', 48, 62000.00, 0, '', '0000-00-00', '0000-00-00', 'assets/products/1748575769_citrus-serenity.png', '2025-05-29 13:45:44'),
(5, 'Whispering Woods', 'Kombinasi hangat, creamy, dan membumi dari kayu cendana (sandalwood) yang eksotis dengan sentuhan manis vanila. Aroma ini dikenal karena sifatnya yang menenangkan, hangat, dan bersahaja, cocok untuk para pecinta alam atau suasana yang tenang.', 50, 62000.00, 0, '', '0000-00-00', '0000-00-00', 'assets/products/1748575784_whispering-whoods.png', '2025-05-29 13:49:34'),
(6, 'Velvet Bloom', 'Keharuman lembut dan romantis dari kelopak mawar segar berpadu dengan manisnya bunga peony yang merekah. Aroma floral sering dihubungkan dengan sifat feminin.', 50, 62000.00, 0, '', '0000-00-00', '0000-00-00', 'assets/products/1748575795_velvet-bloom.png', '2025-05-29 13:53:01'),
(9, 'Minted Clarity', 'Sensasi dingin menyegarkan dari daun peppermint yang tajam bertemu dengan aroma khas eucalyptus yang membersihkan dan melegakan.', 49, 62000.00, 0, '', '0000-00-00', '0000-00-00', 'assets/products/1748575806_minted-clarity.png', '2025-05-29 14:13:29'),
(10, 'Jegeg Sandya', 'Terinspirasi oleh suasana senja di Bali yang menenangkan, aroma ini merangkai keharuman bunga kamboja (frangipani) dan melati, yang kerap menghiasi upacara adat. Bunga melati—simbol kemurnian, cinta, dan kedamaian di Bali—memperkaya komposisi ini, yang kemudian berpadu dengan sentuhan spiritual dupa cendana. Harmoni ini disempurnakan oleh secercah kesegaran Kopi Kintamani dengan nuansa sitrusnya yang unik.', 48, 62000.00, 1, 'Warna-Warni Nusantara', '2025-04-01', '2025-06-30', 'assets/products/1748576233_jegeg-sandya.png', '2025-05-30 03:37:13'),
(11, 'Sekar Kedhaton', 'Terinspirasi dari keharuman bunga-bunga yang digunakan dalam tradisi Keraton Yogyakarta, seperti melati dan cempaka, yang sering dimanfaatkan para putri keraton untuk perawatan dan sesaji. Ditambah dengan kehangatan aroma cendana yang juga kental dengan nuansa keraton. Bunga-bungaan dan rempah-rempah dalam tradisi siraman di Jogja melambangkan keindahan, keharuman, kehangatan, dan kekuatan.', 49, 62000.00, 1, 'Warna-Warni Nusantara', '2025-04-01', '2025-06-30', 'assets/products/1748576459_sekar-sedhaton.png', '2025-05-30 03:40:59'),
(12, 'Segara Rempah', 'Terinspirasi dari kekayaan Kepulauan Maluku sebagai \"Spice Islands\" yang legendaris, dengan dominasi aroma hangat dan sedikit pedas dari cengkeh dan pala. Cengkeh merupakan rempah asli Maluku dan memiliki aroma yang kuat dan manis. Pala juga berasal dari Maluku dan memiliki manfaat untuk meredakan stres dan memperbaiki mood.', 50, 62000.00, 1, 'Warna-Warni Nusantara', '2025-04-01', '2025-06-30', 'assets/products/1748576518_segara-rempah.png', '2025-05-30 03:41:58');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_options`
--

CREATE TABLE `quiz_options` (
  `option_id` int(11) NOT NULL,
  `question_id` int(11) DEFAULT NULL,
  `option_text` varchar(255) DEFAULT NULL,
  `aroma_result_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `question_id` int(11) NOT NULL,
  `question_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `address`, `created_at`) VALUES
(1, 'Raihan Ade Purnomo', 'raihan@mail.com', '$2y$10$gL92khbGrsbrp9rpsBgcR.pkLxPXG0mv6Uu/h/HGBJemt9/OUUEq.', '081385321390', 'Depok', '2025-05-29 03:10:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `aroma_id` (`aroma_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `aroma_id` (`aroma_id`);

--
-- Indexes for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `updated_by_admin` (`updated_by_admin`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`option_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `aroma_result_id` (`aroma_result_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`question_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_status_log`
--
ALTER TABLE `order_status_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `option_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD CONSTRAINT `order_status_log_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_status_log_ibfk_2` FOREIGN KEY (`updated_by_admin`) REFERENCES `admin` (`admin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
