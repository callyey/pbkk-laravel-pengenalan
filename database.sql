-- Skema & Data Awal MySQL/MariaDB untuk PBKK Pengenalan Framework Laravel
-- Database: db_pbkk_laravel

CREATE DATABASE IF NOT EXISTS `db_pbkk_laravel` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_pbkk_laravel`;

CREATE TABLE IF NOT EXISTS `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `price` INT UNSIGNED NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `description` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `registrants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `nrp` VARCHAR(30) NOT NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `kelas` VARCHAR(20) NOT NULL,
  `telepon` VARCHAR(25) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`name`, `category`, `price`, `stock`, `description`) VALUES
('Laptop DevBook Pro 14', 'Elektronik', 12500000, 14, 'Laptop ringan bertenaga untuk pengembangan web Laravel, Docker, dan kompilasi proyek.'),
('Mechanical Keyboard Tactile', 'Aksesoris', 785000, 28, 'Keyboard mekanikal 75% hot-swappable nyaman untuk sesi ngoding panjang.'),
('Monitor IPS 27" QHD', 'Elektronik', 3490000, 9, 'Layar lega beresolusi 2560x1440 untuk split-screen IDE dan browser.'),
('Mouse Ergonomis Wireless', 'Aksesoris', 420000, 35, 'Desain ergonomis multi-device Bluetooth & 2.4GHz dengan baterai tahan lama.'),
('Buku Panduan Clean Code Laravel', 'Literatur', 145000, 40, 'Referensi praktis arsitektur MVC, Eloquent ORM, Blade, dan validasi form Laravel.'),
('Headset Studio Noise Cancelling', 'Audio', 1190000, 18, 'Audio jernih dengan peredam bising aktif untuk fokus belajar dan meeting daring.');
