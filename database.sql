-- Bloom Constructions Database Schema
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS bloom_constructions
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bloom_constructions;

-- Table for storing customer inquiries
CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  service_required VARCHAR(100) NOT NULL,
  message TEXT,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created_at (created_at),
  INDEX idx_service (service_required),
  INDEX idx_email (email)
);

-- Table for admin users
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  last_login TIMESTAMP NULL,
  INDEX idx_username (username)
);

-- Table for email logging
CREATE TABLE IF NOT EXISTS email_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  inquiry_id INT,
  recipient VARCHAR(150),
  subject VARCHAR(200),
  status ENUM('SUCCESS','FAIL') NOT NULL,
  error_message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (inquiry_id) REFERENCES inquiries(id) ON DELETE SET NULL,
  INDEX idx_status (status),
  INDEX idx_created_at (created_at)
);

-- Insert default admin user (password: admin123)
-- Change this password after first login!
INSERT INTO admin_users (username, password_hash) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample data for testing (optional)
INSERT INTO inquiries (name, email, phone, service_required, message, ip_address) VALUES 
('John Doe', 'john@example.com', '+91 9876543210', 'Residential Construction', 'Looking for a 3BHK house construction in Peravurani area.', '127.0.0.1'),
('Jane Smith', 'jane@example.com', '+91 9876543211', 'Commercial Construction', 'Need office space construction for my business.', '127.0.0.1'),
('Mike Johnson', 'mike@example.com', '+91 9876543212', 'Renovation', 'Want to renovate my existing home.', '127.0.0.1');
