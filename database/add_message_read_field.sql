-- Add is_read field to messages table
ALTER TABLE messages 
ADD COLUMN is_read BOOLEAN DEFAULT FALSE;

-- Add indexes for better performance
CREATE INDEX idx_sender_receiver ON messages(sender_id, receiver_id);
CREATE INDEX idx_receiver_read ON messages(receiver_id, is_read); 