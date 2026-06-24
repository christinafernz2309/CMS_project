-- Run this in phpMyAdmin to set up the database

CREATE DATABASE IF NOT EXISTS appointment_booking;
USE appointment_booking;

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    service VARCHAR(100) NOT NULL,
    appointment_time DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data so admin dashboard isn't empty on demo
INSERT INTO appointments (name, email, service, appointment_time) VALUES
('Alice Johnson', 'alice@example.com', 'Web Development Consultation', '2026-06-26 10:00:00'),
('Bob Smith', 'bob@example.com', 'IT Support', '2026-06-26 11:30:00'),
('Carol White', 'carol@example.com', 'Software Demo', '2026-06-27 14:00:00');
