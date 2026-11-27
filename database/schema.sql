-- Online Nail & Makeup Studio System (3NF)
CREATE DATABASE IF NOT EXISTS nail_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nail_studio;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('client','staff','admin') NOT NULL DEFAULT 'client',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  reset_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  CONSTRAINT fk_reset_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  INDEX idx_reset_expiry (expires_at)
) ENGINE=InnoDB;

CREATE TABLE services (
  service_id       INT AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL,
  category         ENUM('nail','makeup') NOT NULL,
  price            DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  duration_minutes SMALLINT UNSIGNED NOT NULL CHECK (duration_minutes > 0)
) ENGINE=InnoDB;

CREATE TABLE staff (
  staff_id       INT AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  phone          VARCHAR(20)  NOT NULL,
  specialization VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE appointments (
  appointment_id   INT AUTO_INCREMENT PRIMARY KEY,
  client_name      VARCHAR(100) NOT NULL,
  client_phone     VARCHAR(20)  NOT NULL,
  client_user_id   INT NULL,
  service_id       INT NOT NULL,
  staff_id         INT NOT NULL,
  appointment_time DATETIME NOT NULL,
  status           ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_appt_service FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE RESTRICT,
  CONSTRAINT fk_appt_staff   FOREIGN KEY (staff_id)   REFERENCES staff(staff_id)     ON DELETE RESTRICT,
  CONSTRAINT fk_appt_client FOREIGN KEY (client_user_id) REFERENCES users(user_id) ON DELETE SET NULL,
  INDEX idx_staff_time (staff_id, appointment_time)
) ENGINE=InnoDB;
