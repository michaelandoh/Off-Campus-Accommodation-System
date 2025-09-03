-- Add missing fields to properties table
ALTER TABLE properties 
ADD COLUMN room_type ENUM('Single', 'Shared', 'Studio', 'Apartment') NOT NULL DEFAULT 'Single' AFTER location,
ADD COLUMN amenities TEXT AFTER room_type;

-- Update existing properties to have a default room type
UPDATE properties SET room_type = 'Single' WHERE room_type IS NULL; 