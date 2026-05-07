-- Cơ sở dữ liệu cho dự án Quản lý Người dùng
CREATE DATABASE IF NOT EXISTS `bai12_crud`;
USE `bai12_crud`;

-- Tạo bảng users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0: User, 1: Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thêm dữ liệu mẫu (mật khẩu mặc định là 123456 đã được băm)
-- 123456 hash (password_hash) = $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO `users` (`username`, `password`, `fullname`, `email`, `avatar`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Quản trị viên', 'admin@example.com', NULL, 1),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Người dùng 1', 'user1@example.com', NULL, 0),
('user2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Người dùng 2', 'user2@example.com', NULL, 0);

-- Tạo bảng categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tạo bảng products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thêm dữ liệu mẫu cho categories
INSERT INTO `categories` (`name`, `description`) VALUES
('Điện thoại', 'Các dòng điện thoại thông minh mới nhất'),
('Laptop', 'Máy tính xách tay phục vụ công việc và giải trí'),
('Phụ kiện', 'Tai nghe, sạc, bao da và các phụ kiện khác');

-- Thêm dữ liệu mẫu cho products
INSERT INTO `products` (`category_id`, `name`, `price`, `quantity`, `description`) VALUES
(1, 'iPhone 15 Pro Max', 34990000, 10, 'Siêu phẩm mới nhất từ Apple'),
(1, 'Samsung Galaxy S24 Ultra', 29990000, 15, 'Flagship đỉnh cao từ Samsung'),
(2, 'MacBook Air M2', 26990000, 5, 'Laptop mỏng nhẹ, hiệu năng cao'),
(3, 'AirPods Pro 2', 5990000, 20, 'Tai nghe chống ồn chủ động');

