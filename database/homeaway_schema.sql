CREATE DATABASE homeaway;
USE homeaway;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'landlord', 'admin') NOT NULL DEFAULT 'student',
    status ENUM('active', 'suspended', 'pending_verification') NOT NULL DEFAULT 'active',
    reset_token VARCHAR(64) NULL,
    reset_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reset_token (reset_token)
    -- Add password reset fields to users table
    ALTER TABLE users 
    ADD COLUMN reset_token VARCHAR(64) NULL,
    ADD COLUMN reset_expires TIMESTAMP NULL;

    -- Add index for better performance
    CREATE INDEX idx_reset_token ON users(reset_token); 
);

-- Landlord verification table
CREATE TABLE landlord_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    landlord_id INT NOT NULL,
    verification_type ENUM('identity', 'property_ownership', 'business_license', 'reference') NOT NULL,
    document_path VARCHAR(255) NOT NULL,
    verification_status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    verified_by INT NULL,
    verified_at TIMESTAMP NULL,
    rejection_reason TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id),
    INDEX idx_landlord_status (landlord_id, verification_status)
);

-- Properties table
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    landlord_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    location VARCHAR(255),
    room_type ENUM('Single', 'Shared', 'Studio', 'Apartment') NOT NULL DEFAULT 'Single',
    amenities TEXT,
    image VARCHAR(255),  -- stores image file name
    status ENUM('pending', 'approved', 'suspended') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE
    -- Add missing fields to properties table
    ALTER TABLE properties 
    ADD COLUMN room_type ENUM('Single', 'Shared', 'Studio', 'Apartment') NOT NULL DEFAULT 'Single' AFTER location,
    ADD COLUMN amenities TEXT AFTER room_type;

    -- Update existing properties to have a default room type
    UPDATE properties SET room_type = 'Single' WHERE room_type IS NULL; 
);

-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    property_id INT,
    landlord_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    review_type ENUM('property', 'landlord', 'overall') NOT NULL DEFAULT 'overall',
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id),
    FOREIGN KEY (landlord_id) REFERENCES users(id)
);

-- Messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT,
    receiver_id INT,
    content TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (receiver_id) REFERENCES users(id),
    INDEX idx_sender_receiver (sender_id, receiver_id),
    INDEX idx_receiver_read (receiver_id, is_read)
    -- Add is_read field to messages table
    ALTER TABLE messages 
    ADD COLUMN is_read BOOLEAN DEFAULT FALSE;

    -- Add indexes for better performance
    CREATE INDEX idx_sender_receiver ON messages(sender_id, receiver_id);
    CREATE INDEX idx_receiver_read ON messages(receiver_id, is_read); 
);

-- User feedback table
CREATE TABLE user_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    feedback_type ENUM('bug_report', 'feature_request', 'general', 'complaint', 'praise') NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium',
    status ENUM('open', 'in_progress', 'resolved', 'closed') NOT NULL DEFAULT 'open',
    assigned_to INT NULL,
    resolved_at TIMESTAMP NULL,
    resolution_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX idx_status_priority (status, priority)
);

-- System settings table
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Search filters table (for advanced search)
CREATE TABLE search_filters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    filter_name VARCHAR(100) NOT NULL,
    price_min DECIMAL(10,2) NULL,
    price_max DECIMAL(10,2) NULL,
    location VARCHAR(255) NULL,
    room_type ENUM('Single', 'Shared', 'Studio', 'Apartment') NULL,
    amenities TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User activity log
CREATE TABLE user_activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_action (user_id, action),
    INDEX idx_created_at (created_at)
);
