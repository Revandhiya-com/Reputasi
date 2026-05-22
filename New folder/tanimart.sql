-- SQL Dump for TaniMart E-Commerce
-- Database: tanimart

-- Create database if it does not exist and select it
CREATE DATABASE IF NOT EXISTS `tanimart`;
USE `tanimart`;

-- Disable foreign key checks to allow dropping and recreating tables cleanly
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Drop Existing Tables to Ensure Clean Import
-- --------------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user', -- admin, user, penjual
  `address` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT 'default_avatar.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Users (Password is 'password123')
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `address`, `profile_picture`) VALUES
(1, 'Administrator', 'admin@tanimart.com', '$2y$10$eE0mB/w80j/bC55y.Qz8F.wX20XyXp6s5D7.gq09oK15K.GZpUvlm', 'admin', 'Kantor TaniMart Pusat', 'default_avatar.png'),
(2, 'Budi Petani', 'budi@example.com', '$2y$10$eE0mB/w80j/bC55y.Qz8F.wX20XyXp6s5D7.gq09oK15K.GZpUvlm', 'user', 'Jl. Kebun Raya No 1', 'default_avatar.png'),
(3, 'Toko Tani Berkah', 'penjual@tanimart.com', '$2y$10$eE0mB/w80j/bC55y.Qz8F.wX20XyXp6s5D7.gq09oK15K.GZpUvlm', 'penjual', 'Pasar Induk Kramat Jati', 'default_avatar.png');

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Sayuran', 'sayuran'),
(2, 'Buah', 'buah'),
(3, 'Bumbu', 'bumbu'),
(4, 'Beras', 'beras');

-- --------------------------------------------------------
-- Table: products
-- --------------------------------------------------------
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `weight` int(11) NOT NULL DEFAULT 1000, -- in grams
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `seller_id` int(11) DEFAULT 3, -- Default ke penjual
  `badge` varchar(50) DEFAULT NULL,
  `farmer_name` varchar(100) DEFAULT 'Petani Lokal',
  `harvest_region` varchar(100) DEFAULT 'Indonesia',
  `growing_method` varchar(50) DEFAULT 'Organik',
  `harvest_date` date DEFAULT NULL,
  `farmer_share_pct` int(11) DEFAULT 80,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `seller_id` (`seller_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Products
INSERT INTO `products` (`id`, `name`, `description`, `price`, `discount_price`, `weight`, `stock`, `image`, `category_id`, `seller_id`, `badge`, `farmer_name`, `harvest_region`, `growing_method`, `harvest_date`, `farmer_share_pct`) VALUES
(1, 'Sayur Bayam Segar', 'Bayam hijau segar pilihan yang ditanam secara hidroponik di lingkungan bersih dan terkontrol. Kaya akan zat besi, vitamin A, dan mineral penting lainnya.', '5000.00', NULL, 250, 50, 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&auto=format&fit=crop&q=60', 1, 3, 'Baru', 'Budi Petani', 'Lembang, Bandung', 'Hidroponik', '2026-05-20', 85),
(2, 'Apel Merah Washington', 'Apel merah manis, renyah, dan berair tinggi yang langsung didatangkan dari perkebunan apel mitra terbaik.', '25000.00', '22000.00', 1000, 20, 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=500&auto=format&fit=crop&q=60', 2, 3, 'Best Seller', 'Apul Barus', 'Batu, Malang', 'Organik', '2026-05-18', 75),
(3, 'Cabai Rawit Merah', 'Cabai rawit pilihan super pedas dengan tingkat kesegaran tinggi. Dipanen saat kematangan optimal untuk menghasilkan rasa pedas yang berkarakter kuat.', '30000.00', NULL, 500, 15, 'https://images.unsplash.com/photo-1588012891124-749e75525413?w=500&auto=format&fit=crop&q=60', 3, 3, 'Best Seller', 'Pak Karto', 'Boyolali, Jawa Tengah', 'Konvensional', '2026-05-21', 80),
(4, 'Tomat Cherry Premium', 'Tomat cherry organik berukuran mungil dengan warna merah merona dan rasa manis-asam segar yang seimbang.', '15000.00', NULL, 250, 30, 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=500&auto=format&fit=crop&q=60', 1, 3, 'Organik', 'Bu Siti', 'Pangalengan, Bandung', 'Organik', '2026-05-20', 80),
(5, 'Alpukat Mentega Super', 'Alpukat mentega pilihan berukuran super dengan daging buah yang tebal, bertekstur lembut, creamy, dan tidak berserat.', '35000.00', '32000.00', 1000, 20, 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&auto=format&fit=crop&q=60', 2, 3, 'Best Seller', 'Pak Nyoman', 'Singaraja, Bali', 'Organik', '2026-05-17', 70),
(6, 'Bawang Merah Brebes', 'Bawang merah asli dari Brebes dengan aroma pekat, rasa yang gurih dan renyah jika digoreng.', '28000.00', NULL, 500, 40, 'https://images.unsplash.com/photo-1618512496248-a07fe83aa8cb?w=500&auto=format&fit=crop&q=60', 3, 3, 'Best Seller', 'Pak Slamet', 'Brebes, Jawa Tengah', 'Bebas Pestisida', '2026-05-19', 85),
(7, 'Jeruk Sunkist Navel', 'Jeruk sunkist lokal pilihan tanpa biji dengan rasa manis berlimpah dan air melimpah.', '45000.00', NULL, 1000, 25, 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?w=500&auto=format&fit=crop&q=60', 2, 3, 'Baru', 'Toko Buah Jaya', 'Medan, Sumatera Utara', 'Konvensional', '2026-05-18', 75),
(8, 'Selada Air Hidroponik', 'Selada air hidroponik segar, berdaun hijau rimbun dan bebas dari pestisida kimia berbahaya.', '12000.00', NULL, 250, 10, 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?w=500&auto=format&fit=crop&q=60', 1, 3, 'Baru', 'Budi Petani', 'Lembang, Bandung', 'Hidroponik', '2026-05-21', 90),
(9, 'Wortel Lokal Organik', 'Wortel lokal manis dan renyah. Dipanen dalam kondisi prima dari tanah subur vulkanik, bebas dari pupuk kimia sintetis.', '14000.00', NULL, 500, 40, 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=500&auto=format&fit=crop&q=60', 1, 3, 'Organik', 'Pak Joko', 'Sukabumi, Jawa Barat', 'Organik', '2026-05-20', 82),
(10, 'Brokoli Segar Pangalengan', 'Brokoli hijau segar kualitas super dengan kuntum yang padat dan bersih. Kaya akan serat makanan, vitamin C, dan senyawa pelindung tubuh.', '18000.00', NULL, 500, 25, 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=500&auto=format&fit=crop&q=60', 1, 3, 'Baru', 'Bu Sri', 'Pangalengan, Bandung', 'Bebas Pestisida', '2026-05-20', 80),
(11, 'Mangga Harum Manis Super', 'Mangga Harum Manis matang pohon yang memiliki rasa manis legit yang khas dan aroma wangi menggugah selera.', '28000.00', '24000.00', 1000, 35, 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=500&auto=format&fit=crop&q=60', 2, 3, 'Best Seller', 'Pak Herman', 'Probolinggo, Jawa Timur', 'Konvensional', '2026-05-19', 78),
(12, 'Pisang Cavendish Premium', 'Pisang Cavendish dengan kulit berwarna kuning cerah mulus tanpa cacat. Daging buahnya padat, manis lembut, dan beraroma harum alami.', '22000.00', NULL, 1000, 50, 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500&auto=format&fit=crop&q=60', 2, 3, 'Baru', 'Pak Nyoman', 'Jembrana, Bali', 'Konvensional', '2026-05-19', 72),
(13, 'Jahe Merah Segar Pilihan', 'Jahe merah segar berkualitas dengan sensasi pedas dan hangat yang kuat. Sangat baik digunakan untuk bahan dasar wedang jahe.', '15000.00', NULL, 250, 30, 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=500&auto=format&fit=crop&q=60', 3, 3, 'Organik', 'Pak Karto', 'Wonogiri, Jawa Tengah', 'Organik', '2026-05-16', 88),
(14, 'Bawang Putih Kating', 'Bawang putih jenis Kating pilihan dengan siung yang besar dan padat. Memiliki aroma bumbu yang jauh lebih tajam.', '18000.00', NULL, 500, 45, 'https://images.unsplash.com/photo-1540148426945-6cf22a6b2383?w=500&auto=format&fit=crop&q=60', 3, 3, NULL, 'Pak Slamet', 'Temanggung, Jawa Tengah', 'Konvensional', '2026-05-17', 76),
(15, 'Beras Merah Organik Cianjur', 'Beras merah sehat berkualitas organik tinggi dari dataran tinggi Cianjur. Diproses alami tanpa pewarna buatan maupun pengawet.', '32000.00', NULL, 1000, 40, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500&auto=format&fit=crop&q=60', 4, 3, 'Organik', 'Pak Asep', 'Cianjur, Jawa Barat', 'Organik', '2026-05-15', 85),
(16, 'Beras Pandan Wangi Premium', 'Beras putih varietas Pandan Wangi asli Cianjur dengan kualitas premium teratas. Bulir beras bulat bersih, menghasilkan nasi yang sangat pulen.', '85000.00', '79000.00', 5000, 20, 'https://images.unsplash.com/photo-1536304997881-a372c179924b?w=500&auto=format&fit=crop&q=60', 4, 3, 'Best Seller', 'Pak Asep', 'Cianjur, Jawa Barat', 'Bebas Pestisida', '2026-05-14', 82),
(17, 'Kentang Granola Lembang', 'Kentang granola pilihan berkulit kuning bersih dan mulus. Bertekstur padat dan lembut setelah dimasak.', '16000.00', NULL, 1000, 35, 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&auto=format&fit=crop&q=60', 1, 3, NULL, 'Bu Sri', 'Lembang, Bandung', 'Bebas Pestisida', '2026-05-19', 80),
(18, 'Stroberi Ciwidey Segar', 'Stroberi lokal segar berukuran pas dengan perpaduan rasa asam-manis segar. Dipetik segar langsung dari pertanian hidroponik.', '20000.00', NULL, 250, 15, 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=500&auto=format&fit=crop&q=60', 2, 3, 'Baru', 'Pak Ujang', 'Ciwidey, Bandung', 'Hidroponik', '2026-05-21', 88),
(19, 'Kunyit Bubuk Murni 100%', 'Bubuk kunyit murni berkualitas super yang diolah higienis dari rimpang kunyit pilihan perkebunan mitra.', '12000.00', NULL, 100, 60, 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=500&auto=format&fit=crop&q=60', 3, 3, 'Organik', 'Pak Karto', 'Wonogiri, Jawa Tengah', 'Organik', '2026-05-13', 90),
(20, 'Madu Hutan Liar Sumbawa', 'Madu murni 100% yang dipanen langsung secara lestari dari sarang lebah hutan liar Apis Dorsata.', '95000.00', '88000.00', 500, 18, 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=500&auto=format&fit=crop&q=60', 2, 3, 'Best Seller', 'Pak Roni', 'Sumbawa, NTB', 'Organik', '2026-05-07', 85);

-- --------------------------------------------------------
-- Table: carts
-- --------------------------------------------------------
CREATE TABLE `carts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `status` enum('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `shipping_courier` varchar(50) DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `payment_proof` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: order_items
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: wishlists
-- --------------------------------------------------------
CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  UNIQUE KEY `user_product` (`user_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: reviews
-- --------------------------------------------------------
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
