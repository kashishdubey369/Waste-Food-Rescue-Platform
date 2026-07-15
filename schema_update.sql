-- Run this once in phpMyAdmin (SQL tab, foodrescue database) before using the new features.

ALTER TABLE donate
  ADD COLUMN user_id INT NULL AFTER id,
  ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'available' AFTER image;

CREATE TABLE IF NOT EXISTS pickup_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donation_id INT NOT NULL,
  requester_name VARCHAR(100) NOT NULL,
  requester_email VARCHAR(100) NOT NULL,
  status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (donation_id) REFERENCES donate(id) ON DELETE CASCADE
);
