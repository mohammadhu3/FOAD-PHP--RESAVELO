-- ======================================
-- Database: resavelo
-- ======================================
DROP DATABASE IF EXISTS `resavelo`;
CREATE DATABASE IF NOT EXISTS `resavelo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `resavelo`;

-- ======================================
-- Table: velos
-- ======================================
DROP TABLE IF EXISTS `velos`;
CREATE TABLE `velos` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `price` FLOAT NOT NULL,
    `quantity` INT NOT NULL,
    `description` TEXT,
    `image_url` VARCHAR(255),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for velos
INSERT INTO `velos` (`name`, `price`, `quantity`, `description`, `image_url`) VALUES
('Vélo Ville', 10.50, 5, 'Vélo confortable pour la ville', 'imgs/velo1.jpg'),
('Vélo Sport', 15.00, 3, 'Vélo léger pour sportifs', 'imgs/velo2.jpg'),
('Vélo Électrique', 20.00, 2, 'Vélo électrique avec assistance', 'imgs/velo3.jpg');

-- ======================================
-- Table: reservations
-- ======================================
DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `velo_id` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `total_price` FLOAT NOT NULL,
    `status` ENUM('pending','confirmed','canceled') DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`velo_id`) REFERENCES `velos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for reservations
INSERT INTO `reservations` (`velo_id`, `start_date`, `end_date`, `total_price`, `status`) VALUES
(1, '2026-01-10', '2026-01-12', 21.00, 'confirmed'),
(2, '2026-01-15', '2026-01-16', 30.00, 'pending'),
(3, '2026-01-20', '2026-01-22', 60.00, 'canceled');
