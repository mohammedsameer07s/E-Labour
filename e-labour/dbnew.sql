-- Run this if you have already created the labours table:
ALTER TABLE `labours` ADD COLUMN `profile_image` VARCHAR(255) NULL DEFAULT NULL AFTER `address`;

-- --- OR ---

-- If creating the tables from scratch, use this updated CREATE statement:

-- Database: `hire_labour_db`
-- (Ensure you create the database first: CREATE DATABASE hire_labour_db;)

-- --------------------------------------------------------
-- Table structure for table `admins`
CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;

INSERT INTO `admins` (`username`, `password`) VALUES ('admin', 'admin123');

-- --------------------------------------------------------
-- Table structure for table `labours`
CREATE TABLE IF NOT EXISTS `labours` (
  `labour_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `phone` varchar(15) NOT NULL,
  `service_offered` varchar(100) NOT NULL,
  `address` text,
  `city` varchar(100) NOT NULL,
  `profile_image` VARCHAR(255) NULL DEFAULT NULL, -- Added for image filename
  `registration_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`labour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;

-- --------------------------------------------------------
-- Table structure for table `publics`
CREATE TABLE IF NOT EXISTS `publics` (
  `public_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `phone` varchar(15) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`public_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;

-- --------------------------------------------------------
-- Table structure for table `feedback`
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `public_id` int(11) NOT NULL,
  `labour_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL,
  `comment` text NOT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`feedback_id`),
  KEY `public_id` (`public_id`),
  KEY `labour_id` (`labour_id`)
  -- Optional FOREIGN KEY constraints if using InnoDB
  -- CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`public_id`) REFERENCES `publics` (`public_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  -- CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`labour_id`) REFERENCES `labours` (`labour_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;