-- Database: `hire_labour_db`

-- --------------------------------------------------------

-- Table structure for table `admins`
-- Only one admin usually, but structure allows more if needed.
CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Storing plain text as requested
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;

-- Insert a default admin user (change password later if desired)
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', 'admin123');

-- --------------------------------------------------------

-- Table structure for table `labours`
CREATE TABLE IF NOT EXISTS `labours` (
  `labour_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Storing plain text as requested
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `phone` varchar(15) NOT NULL,
  `service_offered` varchar(100) NOT NULL, -- E.g., Plumbing, Carpentry, Electrician
  `address` text, -- Optional address field
  `registration_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`labour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- Table structure for table `publics`
CREATE TABLE IF NOT EXISTS `publics` (
  `public_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Storing plain text as requested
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
  `rating` int(1) NOT NULL, -- Example: 1 to 5 stars
  `comment` text NOT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`feedback_id`),
  KEY `public_id` (`public_id`),
  KEY `labour_id` (`labour_id`)
  -- If using InnoDB, you can add foreign key constraints
  -- CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`public_id`) REFERENCES `publics` (`public_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  -- CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`labour_id`) REFERENCES `labours` (`labour_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;