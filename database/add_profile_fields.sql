-- Add profile fields to users table
ALTER TABLE users 
ADD COLUMN phone VARCHAR(20) NULL AFTER email,
ADD COLUMN profile_photo VARCHAR(255) NULL AFTER phone,
ADD COLUMN bio TEXT NULL AFTER profile_photo,
ADD COLUMN date_of_birth DATE NULL AFTER bio,
ADD COLUMN gender ENUM('male', 'female', 'other', 'prefer_not_to_say') NULL AFTER date_of_birth,
ADD COLUMN address TEXT NULL AFTER gender,
ADD COLUMN city VARCHAR(100) NULL AFTER address,
ADD COLUMN country VARCHAR(100) DEFAULT 'Ghana' AFTER city,
ADD COLUMN emergency_contact_name VARCHAR(100) NULL AFTER country,
ADD COLUMN emergency_contact_phone VARCHAR(20) NULL AFTER emergency_contact_name,
ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

-- Add indexes for better performance
CREATE INDEX idx_phone ON users(phone);
CREATE INDEX idx_city ON users(city);
CREATE INDEX idx_updated_at ON users(updated_at); 