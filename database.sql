-- ============================================
-- CRUD APPLICATION DATABASE SETUP
-- ============================================
-- 
-- INSTRUCTIONS:
-- 1. Open phpMyAdmin: http://localhost/phpmyadmin
-- 2. Click on "SQL" tab at the top
-- 3. Copy and paste this entire file content
-- 4. Click "Go" button
-- 
-- OR
-- 
-- 1. Open phpMyAdmin
-- 2. Click "Import" tab
-- 3. Choose this file (database.sql)
-- 4. Click "Go"
-- ============================================

-- Create the database (if it doesn't exist)
CREATE DATABASE IF NOT EXISTS `crud_app` 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_general_ci;

-- Use the database (select it for table creation)
USE `crud_app`;

-- Create the users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- EXPLANATION OF THE TABLE STRUCTURE:
-- ============================================
-- 
-- id (INT AUTO_INCREMENT PRIMARY KEY)
--   - Unique number for each user (1, 2, 3, ...)
--   - Automatically increases
--   - Primary key = unique identifier
-- 
-- name (VARCHAR(100) NOT NULL)
--   - User's full name
--   - Maximum 100 characters
--   - NOT NULL = required field
-- 
-- email (VARCHAR(100) NOT NULL)
--   - User's email address
--   - Maximum 100 characters
--   - NOT NULL = required field
--   - UNIQUE = no duplicate emails allowed
-- 
-- phone (VARCHAR(20) NOT NULL)
--   - User's phone number
--   - Maximum 20 characters
--   - NOT NULL = required field
-- 
-- created_at (TIMESTAMP)
--   - Automatically records when user was created
--   - Default = current date/time
-- 
-- ============================================
-- OPTIONAL: Insert Sample Data (for testing)
-- ============================================
-- 
-- Uncomment the lines below if you want sample data:
-- 
-- INSERT INTO `users` (`name`, `email`, `phone`) VALUES
-- ('John Doe', 'john@example.com', '+1234567890'),
-- ('Jane Smith', 'jane@example.com', '+0987654321'),
-- ('Bob Johnson', 'bob@example.com', '+1122334455');
-- 
-- ============================================
