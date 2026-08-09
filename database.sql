-- ============================================================
-- The Good Deed — database schema
-- Every table is dropped and recreated on each run, so this file is safe
-- to re-import from any state. Does not create or select a database —
-- select the target database first, then run this file against it.
--
-- Schema only, no seed data. After importing, sign up through the site
-- to create a member account, and add a row to the `admins` table
-- directly (via phpMyAdmin) to create an admin account.
--
--   mysql -u root your_database_name < database.sql
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ============================================================
-- contact
-- ============================================================
DROP TABLE IF EXISTS `contact`;
CREATE TABLE `contact` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_message` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- displaced
-- ============================================================
DROP TABLE IF EXISTS `displaced`;
CREATE TABLE `displaced` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_phone` varchar(15) NOT NULL,
  `db_gender` varchar(10) NOT NULL,
  `db_dateOfBirth` date NOT NULL,
  `db_address` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- donate
-- ============================================================
DROP TABLE IF EXISTS `donate`;
CREATE TABLE `donate` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_phone` varchar(15) NOT NULL,
  `db_method` varchar(10) NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- environment
-- ============================================================
DROP TABLE IF EXISTS `environment`;
CREATE TABLE `environment` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_phone` varchar(15) NOT NULL,
  `db_gender` varchar(10) NOT NULL,
  `db_dateOfBirth` date NOT NULL,
  `db_address` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- feedback
-- ============================================================
DROP TABLE IF EXISTS `feedback`;
CREATE TABLE `feedback` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_date` date NOT NULL,
  `db_feedback` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- members (includes avatar/bio/verification/hashed-password columns
-- baked in directly, since this always creates the table fresh)
-- ============================================================
DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_password` varchar(255) NOT NULL,
  `db_gender` varchar(10) NOT NULL,
  `db_birthdate` date NOT NULL,
  `db_avatar` varchar(255) NULL,
  `db_bio` text NULL,
  `db_verified` tinyint(1) NOT NULL DEFAULT 1,
  `db_verify_token` varchar(64) NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- tutoring
-- ============================================================
DROP TABLE IF EXISTS `tutoring`;
CREATE TABLE `tutoring` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_phone` varchar(15) NOT NULL,
  `db_gender` varchar(10) NOT NULL,
  `db_dateOfBirth` date NOT NULL,
  `db_address` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- volunteers
-- ============================================================
DROP TABLE IF EXISTS `volunteers`;
CREATE TABLE `volunteers` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(70) NOT NULL,
  `db_email` varchar(50) NOT NULL,
  `db_phone` varchar(15) NOT NULL,
  `db_gender` varchar(10) NOT NULL,
  `db_dateOfBirth` date NOT NULL,
  `db_address` text NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- admins (not in the original dump — needed for the admin panel)
-- ============================================================
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_email` varchar(50) NOT NULL,
  `db_password` varchar(255) NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- payment (donation payment method options, editable from
-- Admin -> Manage Payment)
-- ============================================================
DROP TABLE IF EXISTS `payment`;
CREATE TABLE `payment` (
  `db_id` int(11) NOT NULL AUTO_INCREMENT,
  `db_payment` varchar(255) NOT NULL,
  PRIMARY KEY (`db_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- images (blog posts — includes poster/date/likes columns baked
-- in directly, since this always creates the table fresh)
-- ============================================================
DROP TABLE IF EXISTS `images`;
CREATE TABLE `images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `db_fullName` varchar(255) NOT NULL,
  `db_caption` text,
  `db_file` varchar(255) NULL,
  `db_memberEmail` varchar(255) NULL,
  `db_datePosted` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `db_likes` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- likes (one row per member who liked a post)
-- ============================================================
DROP TABLE IF EXISTS `likes`;
CREATE TABLE `likes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `post_id` INT NOT NULL,
  `member_email` VARCHAR(255) NOT NULL,
  UNIQUE KEY `unique_like` (`post_id`, `member_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- comments (on blog posts)
-- ============================================================
DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `post_id` INT NOT NULL,
  `member_email` VARCHAR(255) NOT NULL,
  `comment_text` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
