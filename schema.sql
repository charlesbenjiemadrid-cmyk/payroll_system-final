-- SQL schema for Payroll System
CREATE DATABASE IF NOT EXISTS payroll_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE payroll_system;

-- users table
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','employee') NOT NULL DEFAULT 'employee',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- employees table
CREATE TABLE IF NOT EXISTS employees (
  emp_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  emp_code VARCHAR(50) NOT NULL UNIQUE,
  position VARCHAR(120) NOT NULL,
  rate DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_employees_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- payroll_entries table
CREATE TABLE IF NOT EXISTS payroll_entries (
  payroll_id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id INT NOT NULL,
  payroll_period DATE NOT NULL,
  base_salary DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  absences DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  overtime DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  sss DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  tax DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  other_deductions DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  net_salary DECIMAL(10,2) AS (base_salary + overtime - (absences + sss + tax + other_deductions)) STORED,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payroll_emp FOREIGN KEY (emp_id) REFERENCES employees(emp_id) ON DELETE CASCADE,
  INDEX idx_payroll_period (payroll_period)
) ENGINE=InnoDB;

-- sample admin user (password: Admin@123)
INSERT INTO users (full_name, email, password, role)
VALUES ('System Admin', 'admin@local.test',
        -- bcrypt hash for Admin@123
        '$2y$10$9gV0tG6QNZwJ.1wI3c8Ibe4G2B0CwQ0SxV0C4Y0b9l4F5iU8m5iHO',
        'admin')
ON DUPLICATE KEY UPDATE email=email;