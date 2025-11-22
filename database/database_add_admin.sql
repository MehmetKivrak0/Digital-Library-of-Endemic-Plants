-- Add admin functionality to Digital Library
-- Run this in phpMyAdmin after Google OAuth setup

USE digital_library;

-- Add is_admin column to users table
ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0 AFTER picture;

-- Set ertugrul16taskiran@gmail.com as admin
-- Note: This will work after the user logs in at least once via Google OAuth
UPDATE users SET is_admin = 1 WHERE email = 'ertugrul16taskiran@gmail.com';

-- If user hasn't logged in yet, this query won't affect anything
-- After first login, run the UPDATE query again or login will automatically set it

SELECT 'Admin setup complete! If ertugrul16taskiran@gmail.com hasnt logged in yet, they need to login first, then run the UPDATE query again.' as message;

