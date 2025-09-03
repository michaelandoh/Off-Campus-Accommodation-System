-- Add password reset fields to users table
ALTER TABLE users 
ADD COLUMN reset_token VARCHAR(64) NULL,
ADD COLUMN reset_expires TIMESTAMP NULL;

-- Add index for better performance
CREATE INDEX idx_reset_token ON users(reset_token); 