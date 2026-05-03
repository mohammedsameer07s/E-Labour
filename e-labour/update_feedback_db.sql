-- Update job_reviews table to allow NULL booking_id for direct feedback (not tied to a specific booking)
ALTER TABLE `job_reviews` MODIFY COLUMN `booking_id` int(11) NULL;

-- This allows feedback submitted directly from view_labour.php to be stored with booking_id = NULL
-- while still supporting booking-based reviews with a booking_id value
