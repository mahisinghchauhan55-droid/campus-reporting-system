-- ============================================================================
-- Campus Reporting System - MySQL Database Schema
-- Database Name: campus_reporting_system
-- Compatible with MySQL 5.7+ / 8.0+ and MariaDB (XAMPP / phpMyAdmin)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `campus_reporting_system`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `campus_reporting_system`;

-- ----------------------------------------------------------------------------
-- 1. Students Table
-- Stores registered student accounts.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `students` (
  `student_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `enrollment_number` VARCHAR(40) NOT NULL,
  `department` VARCHAR(80) NOT NULL,
  `semester` VARCHAR(30) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `uq_students_email` (`email`),
  UNIQUE KEY `uq_students_enrollment` (`enrollment_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Admins Table
-- Stores administrator accounts (no public registration).
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Categories Table
-- Stores predefined campus complaint categories.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_categories_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Complaints Table
-- Stores complaints submitted by students.
-- Links to students (student_id) and categories (category_id).
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `complaints` (
  `complaint_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `campus_location` VARCHAR(120) NOT NULL,
  `room_number` VARCHAR(40) DEFAULT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Pending', 'In Progress', 'Resolved', 'Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`complaint_id`),
  KEY `idx_complaints_student` (`student_id`),
  KEY `idx_complaints_category` (`category_id`),
  KEY `idx_complaints_status` (`status`),
  CONSTRAINT `fk_complaints_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_complaints_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Complaint Updates Table
-- Maintains full audit trail / history of status changes and admin remarks.
-- Links to complaints (complaint_id) and admins (admin_id).
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `complaint_updates` (
  `update_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` INT UNSIGNED NOT NULL,
  `admin_id` INT UNSIGNED NOT NULL,
  `previous_status` ENUM('Pending', 'In Progress', 'Resolved', 'Rejected') NOT NULL,
  `new_status` ENUM('Pending', 'In Progress', 'Resolved', 'Rejected') NOT NULL,
  `remarks` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`update_id`),
  KEY `idx_updates_complaint` (`complaint_id`),
  KEY `idx_updates_admin` (`admin_id`),
  CONSTRAINT `fk_updates_complaint`
    FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`complaint_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_updates_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Seed Default Complaint Categories
-- ----------------------------------------------------------------------------
INSERT INTO `categories` (`category_id`, `category_name`) VALUES
  (1, 'Classroom and Infrastructure'),
  (2, 'Electricity'),
  (3, 'Water Supply'),
  (4, 'Washroom and Cleanliness'),
  (5, 'Laboratory Equipment'),
  (6, 'Library Facilities'),
  (7, 'Internet and Wi-Fi'),
  (8, 'Furniture and Maintenance'),
  (9, 'Hostel Facilities'),
  (10, 'Parking'),
  (11, 'Other Issues')
ON DUPLICATE KEY UPDATE `category_name` = VALUES(`category_name`);

-- ----------------------------------------------------------------------------
-- Seed Initial Administrator Account
-- Default Login -> Email: admin@campus.edu | Password: Admin@123
-- (No public admin registration page is provided for security.)
-- ----------------------------------------------------------------------------
INSERT INTO `admins` (`admin_id`, `name`, `email`, `password`) VALUES
  (1, 'College Administrator', 'admin@campus.edu', '$2y$12$5/Ag9JmDTp.enVDy6V5lu.Za9Qs.PeNkwCElZ.xiQBWeigviZO6Vu')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);
