-- Update bookings table to support student confirmation/rejection
-- Run this after the initial booking system is set up

-- Add new statuses to the ENUM
ALTER TABLE bookings 
MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'cancelled', 'completed', 'student_confirmed', 'student_rejected') NOT NULL DEFAULT 'pending';

-- Add response fields for landlord and student
ALTER TABLE bookings 
ADD COLUMN landlord_response TEXT AFTER message,
ADD COLUMN student_response TEXT AFTER landlord_response;

-- Add indexes for better performance
ALTER TABLE bookings 
ADD INDEX idx_booking_status_updated (status, updated_at);
