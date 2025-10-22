-- Run this file in phpMyAdmin or via MySQL client to create tables and sample users

CREATE DATABASE IF NOT EXISTS apex_security_db;
USE apex_security_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample admin (password: Admin@123) and user (password: User@123)
-- Passwords below are bcrypt hashes (generated for demo)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@apex.com', '$2y$10$e0NR6z7xZyq0aHqf2tD1Wu2GfQj1W9xDq6sF6cQx1a/88b6Y0sK9K', 'admin'),
('Normal User', 'user@apex.com', '$2y$10$u1c2oQ0bq9ZQxqJYQqK5NO7b8G1Qj6C1sZK/3vX7T8ePz3a8b9YvS', 'user');
