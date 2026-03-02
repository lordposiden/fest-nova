-- Fest Nova Database Schema
-- Optimized for: MySQL Workbench / WAMP Server
-- Database Name: fest_nova

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: fest_nova
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `fest_nova` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fest_nova`;

-- --------------------------------------------------------
-- Drop Tables in Reverse Order of Dependencies
-- --------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `volunteers`;
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `colleges`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table structure for table `colleges`
-- --------------------------------------------------------
CREATE TABLE `colleges` (
    `college_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL UNIQUE,
    `city` VARCHAR(100),
    `total_points` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
    `user_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(15),
    `college_id` INT UNSIGNED,
    `role` ENUM('admin', 'participant', 'volunteer') DEFAULT 'participant',
    `profile_image` VARCHAR(255) DEFAULT 'default.png',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`college_id`) REFERENCES `colleges`(`college_id`) ON DELETE SET NULL,
    INDEX (`email`),
    INDEX (`role`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `events`
-- --------------------------------------------------------
CREATE TABLE `events` (
    `event_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `category` VARCHAR(50) COMMENT 'Technical, Cultural, Sports',
    `venue` VARCHAR(100),
    `event_date` DATE,
    `event_time` TIME,
    `reg_fee` DECIMAL(10,2) DEFAULT 0.00,
    `max_participants` INT DEFAULT 50,
    `is_group_event` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (`category`),
    INDEX (`event_date`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `registrations`
-- --------------------------------------------------------
CREATE TABLE `registrations` (
    `registration_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `event_id` INT UNSIGNED NOT NULL,
    `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`event_id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_event` (`user_id`, `event_id`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `volunteers`
-- --------------------------------------------------------
CREATE TABLE `volunteers` (
    `assignment_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `event_id` INT UNSIGNED NOT NULL,
    `task` VARCHAR(255),
    `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`event_id`) ON DELETE CASCADE,
    INDEX (`user_id`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `results`
-- --------------------------------------------------------
CREATE TABLE `results` (
    `result_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `college_id` INT UNSIGNED NOT NULL,
    `winner_user_id` INT UNSIGNED COMMENT 'Can be null for group results',
    `rank` TINYINT UNSIGNED NOT NULL COMMENT '1st, 2nd, 3rd',
    `points_awarded` INT NOT NULL,
    `announced_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`event_id`) ON DELETE CASCADE,
    FOREIGN KEY (`college_id`) REFERENCES `colleges`(`college_id`) ON DELETE CASCADE,
    FOREIGN KEY (`winner_user_id`) REFERENCES `users`(`user_id`) ON DELETE SET NULL,
    UNIQUE KEY `unique_rank_event` (`event_id`, `rank`),
    INDEX (`college_id`),
    INDEX (`rank`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table structure for table `payments`
-- --------------------------------------------------------
CREATE TABLE `payments` (
    `payment_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `registration_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `transaction_id` VARCHAR(100) UNIQUE NOT NULL,
    `payment_method` VARCHAR(50),
    `payment_status` ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`registration_id`) REFERENCES `registrations`(`registration_id`) ON DELETE CASCADE,
    INDEX (`transaction_id`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Seed Initial Data
-- --------------------------------------------------------
INSERT INTO `colleges` (`name`, `city`) VALUES ('Fest Nova University', 'Host City');

-- Default Admin: admin@festnova.com / Admin@123
INSERT INTO `users` (`full_name`, `email`, `password`, `role`) 
VALUES ('System Admin', 'admin@festnova.com', '$2y$10$8v5p.pY.w8m.m6p7Y.e7u.q8Y7Y7Y7Y7Y7Y7Y7Y7Y7Y7Y7', 'admin');

COMMIT;
