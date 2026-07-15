-- Run this in phpMyAdmin (SQL tab, foodrescue database) AFTER schema_update.sql.
-- Adds donor/NGO roles and password-reset support.

ALTER TABLE users
  ADD COLUMN role ENUM('donor','ngo') NOT NULL DEFAULT 'donor' AFTER password;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL,
  token VARCHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (token)
);
