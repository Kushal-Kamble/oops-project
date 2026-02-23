-- =============================================
-- OOPS PHP Project - Database Setup
-- Run this in phpMyAdmin or MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS `oops-dummy-name` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `oops-dummy-name`;

-- Students Table
CREATE TABLE IF NOT EXISTS `students` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `course`     VARCHAR(100) NOT NULL,
    `grade`      ENUM('A','B','C','D','F') DEFAULT 'C',
    `fees_paid`  DECIMAL(10,2) DEFAULT 0.00,
    `total_fees` DECIMAL(10,2) DEFAULT 50000.00,
    `status`     ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Payments Table (for Polymorphism demo)
CREATE TABLE IF NOT EXISTS `payments` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `student_id`   INT NOT NULL,
    `amount`       DECIMAL(10,2) NOT NULL,
    `method`       ENUM('upi','card','cash','netbanking') NOT NULL,
    `reference`    VARCHAR(100),
    `status`       ENUM('success','failed','pending') DEFAULT 'pending',
    `paid_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Activity Logs Table
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `action`     VARCHAR(200) NOT NULL,
    `details`    TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample Data
INSERT INTO `students` (`name`, `email`, `course`, `grade`, `fees_paid`, `total_fees`) VALUES
('Arjun Sharma',   'arjun@example.com',   'PHP + OOPS',      'A', 45000, 50000),
('Priya Patel',    'priya@example.com',   'Web Development', 'B', 30000, 50000),
('Rahul Verma',    'rahul@example.com',   'Full Stack',      'C', 15000, 60000),
('Sneha Gupta',    'sneha@example.com',   'PHP + OOPS',      'A', 50000, 50000),
('Vikram Singh',   'vikram@example.com',  'Database Design', 'B', 25000, 45000);

INSERT INTO `payments` (`student_id`, `amount`, `method`, `reference`, `status`) VALUES
(1, 45000, 'upi',        'UPI-TXN-001', 'success'),
(2, 30000, 'card',       'CARD-TXN-002','success'),
(3, 15000, 'cash',       'CASH-001',    'success'),
(4, 50000, 'netbanking', 'NB-TXN-004',  'success'),
(5, 25000, 'upi',        'UPI-TXN-005', 'success');