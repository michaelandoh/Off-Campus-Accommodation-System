-- Add booking system tables to homeaway database

-- Bookings table for student property bookings
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    property_id INT NOT NULL,
    landlord_id INT NOT NULL,
    booking_date DATE NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled', 'completed', 'student_confirmed', 'student_rejected') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    message TEXT,
    landlord_response TEXT,
    student_response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_student_bookings (student_id, status),
    INDEX idx_landlord_bookings (landlord_id, status),
    INDEX idx_property_bookings (property_id, status),
    INDEX idx_booking_dates (check_in_date, check_out_date)
);

-- Reservations table for landlord's property availability management
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    landlord_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('available', 'reserved', 'booked', 'maintenance') NOT NULL DEFAULT 'available',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_property_reservations (property_id, start_date, end_date),
    INDEX idx_landlord_reservations (landlord_id, status)
);

-- Booking messages table for communication between students and landlords
CREATE TABLE booking_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    message_type ENUM('booking_request', 'approval', 'rejection', 'cancellation', 'general') NOT NULL DEFAULT 'general',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_booking_messages (booking_id, created_at),
    INDEX idx_sender_receiver (sender_id, receiver_id)
);

-- Add availability field to properties table
ALTER TABLE properties 
ADD COLUMN is_available BOOLEAN DEFAULT TRUE AFTER status,
ADD COLUMN min_stay_days INT DEFAULT 1 AFTER is_available,
ADD COLUMN max_stay_days INT DEFAULT 365 AFTER min_stay_days;

-- Add booking preferences to users table
ALTER TABLE users 
ADD COLUMN booking_notifications BOOLEAN DEFAULT TRUE AFTER reset_expires,
ADD COLUMN message_notifications BOOLEAN DEFAULT TRUE AFTER booking_notifications;
