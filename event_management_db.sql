-- event_management_db.sql
-- Creates database and tables for Event Management System
-- Charset utf8mb4 to support wide characters

DROP DATABASE IF EXISTS event_management_db;
CREATE DATABASE event_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE event_management_db;

-- events table
CREATE TABLE events (
  event_id INT AUTO_INCREMENT PRIMARY KEY,
  event_name VARCHAR(255) NOT NULL,
  event_date DATE NOT NULL,
  event_venue VARCHAR(255) NOT NULL,
  event_description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- clients table
CREATE TABLE clients (
  client_id INT AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(255) NOT NULL,
  client_contact VARCHAR(100) NOT NULL,
  client_email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- bookings table with foreign keys (cascade deletes)
CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  event_id INT NOT NULL,
  booking_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY uniq_client_event (client_id, event_id)
) ENGINE=InnoDB;

-- Sample data
INSERT INTO events (event_name, event_date, event_venue, event_description) VALUES
('Sample Conference', '2025-11-15', 'Main Hall', 'Annual company conference'),
('Music Night', '2025-12-05', 'Open Arena', 'Concert with local artists'),
('Product Launch', '2025-10-30', 'Grand Ballroom', 'New product launch event');

INSERT INTO clients (client_name, client_contact, client_email) VALUES
('John Doe', '+94 77 123 4567', 'john@example.com'),
('Jane Smith', '+94 77 987 6543', 'jane@example.com');

-- create a sample booking
INSERT INTO bookings (client_id, event_id, booking_date) VALUES
(1, 1, CURDATE());
