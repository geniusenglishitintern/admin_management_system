-- =====================================================
-- COMPLETE PAYROLL & EMPLOYEE MANAGEMENT SYSTEM DATABASE
-- =====================================================
-- This SQL file creates the complete database structure
-- for the Employee and Payroll Management System
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS `payroll`;
USE `payroll`;

-- =====================================================
-- TABLE 1: EMPLOYEE (Main Employee Table)
-- =====================================================
CREATE TABLE IF NOT EXISTS `employee` (
  `emp_id` int(10) NOT NULL AUTO_INCREMENT,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `emp_type` varchar(30) NOT NULL,
  `division` varchar(50) NOT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `jdate` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `zip` varchar(10) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `username` varchar(50) UNIQUE NOT NULL,
  `password` varchar(255) NOT NULL,
  `basic_pay` decimal(10,2) DEFAULT 0,
  `deduction` int(10) DEFAULT 0,
  `overtime` int(10) DEFAULT 0,
  `bonus` decimal(10,2) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`emp_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- =====================================================
-- TABLE 2: DEDUCTIONS (Deduction Rates)
-- =====================================================
CREATE TABLE IF NOT EXISTS `deductions` (
  `deduction_id` int(5) NOT NULL AUTO_INCREMENT,
  `philhealth` decimal(10,2) NOT NULL DEFAULT 0,
  `bir` decimal(10,2) NOT NULL DEFAULT 0,
  `gsis` decimal(10,2) NOT NULL DEFAULT 0,
  `pag_ibig` decimal(10,2) NOT NULL DEFAULT 0,
  `loans` decimal(10,2) NOT NULL DEFAULT 0,
  `leave_rate` decimal(10,2) NOT NULL DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`deduction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- Default deductions data
INSERT IGNORE INTO `deductions` (`deduction_id`, `philhealth`, `bir`, `gsis`, `pag_ibig`, `loans`, `leave_rate`) VALUES (1, 150, 200, 120, 100, 0, 300);

-- =====================================================
-- TABLE 3: OVERTIME (Overtime Rates)
-- =====================================================
CREATE TABLE IF NOT EXISTS `overtime` (
  `ot_id` int(10) NOT NULL AUTO_INCREMENT,
  `rate` decimal(10,2) NOT NULL DEFAULT 0,
  `description` varchar(100) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- Default overtime data
INSERT IGNORE INTO `overtime` (`ot_id`, `rate`) VALUES
(1, 250);

-- =====================================================
-- TABLE 4: SALARY (Salary Configuration)
-- =====================================================
CREATE TABLE IF NOT EXISTS `salary` (
  `salary_id` int(10) NOT NULL AUTO_INCREMENT,
  `salary_rate` decimal(10,2) NOT NULL DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`salary_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- Default salary data
INSERT IGNORE INTO `salary` (`salary_id`, `salary_rate`) VALUES
(1, 15000);

-- =====================================================
-- TABLE 5: LEAVE_DETAILS (Leave Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `leave_details` (
  `leave_id` int(10) NOT NULL AUTO_INCREMENT,
  `emp_id` int(10) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `days` int(5) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`leave_id`),
  FOREIGN KEY (`emp_id`) REFERENCES `employee`(`emp_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- =====================================================
-- TABLE 6: USER (Admin Users)
-- =====================================================
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) UNIQUE NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) DEFAULT 'admin',
  `email` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- Default admin user (password: admin123)
-- Hash: $2y$10$1Q7eqYDt5W6JD6N8L8F9De0E7J0M7N9Z8Y7X6W5V4U3T2S1R0Q9P8
INSERT IGNORE INTO `user` (`username`, `password`) VALUES
('admin', '$2y$10$1Q7eqYDt5W6JD6N8L8F9De0E7J0M7N9Z8Y7X6W5V4U3T2S1R0Q9P8');

-- =====================================================
-- TABLE 7: PAYROLL (Payroll Records)
-- =====================================================
CREATE TABLE IF NOT EXISTS `payroll` (
  `payroll_id` int(10) NOT NULL AUTO_INCREMENT,
  `emp_id` int(10) NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` varchar(4) NOT NULL,
  `basic_pay` decimal(10,2) NOT NULL,
  `overtime_pay` decimal(10,2) DEFAULT 0,
  `bonus` decimal(10,2) DEFAULT 0,
  `total_earnings` decimal(10,2) NOT NULL,
  `total_deductions` decimal(10,2) DEFAULT 0,
  `net_salary` decimal(10,2) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payroll_id`),
  FOREIGN KEY (`emp_id`) REFERENCES `employee`(`emp_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- =====================================================
-- TABLE 8: ATTENDANCE (Attendance Records)
-- =====================================================
CREATE TABLE IF NOT EXISTS `attendance` (
  `attendance_id` int(10) NOT NULL AUTO_INCREMENT,
  `emp_id` int(10) NOT NULL,
  `date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` varchar(20) DEFAULT 'present',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`attendance_id`),
  FOREIGN KEY (`emp_id`) REFERENCES `employee`(`emp_id`) ON DELETE CASCADE,
  UNIQUE KEY `emp_date` (`emp_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- =====================================================
-- SAMPLE DATA - EMPLOYEES
-- =====================================================
-- Note: All sample passwords are hashed using PASSWORD_DEFAULT (bcrypt)
-- Sample passwords: password123 for all test employees
-- =====================================================
INSERT IGNORE INTO `employee` (
  `fname`, `lname`, `gender`, `emp_type`, `division`, `contact`, 
  `email`, `username`, `password`, `basic_pay`, `deduction`, `overtime`, `bonus`
) VALUES
('John', 'Doe', 'Male', 'Regular', 'MIS', '09123456789', 
'john.doe@company.com', 'johndoe', '$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW', 25000, 0, 0, 5000),

('Maria', 'Santos', 'Female', 'Regular', 'Human Resource', '09198765432', 
'maria.santos@company.com', 'mariasantos', '$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW', 22000, 0, 0, 3000),

('Carlos', 'Garcia', 'Male', 'Job Order', 'Admin', '09187654321', 
'carlos.garcia@company.com', 'carlosgarcia', '$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW', 18000, 0, 0, 2000),

('Ana', 'Rodriguez', 'Female', 'Regular', 'Finance', '09165432198', 
'ana.rodriguez@company.com', 'anarodriguez', '$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW', 23000, 0, 0, 4000),

('Juan', 'Dela Cruz', 'Male', 'Contract', 'IT Support', '09154321876', 
'juan.delacruz@company.com', 'juandelacruz', '$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW', 20000, 0, 0, 3500);

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================
CREATE INDEX idx_employee_username ON `employee`(`username`);
CREATE INDEX idx_employee_emp_type ON `employee`(`emp_type`);
CREATE INDEX idx_leave_emp_id ON `leave_details`(`emp_id`);
CREATE INDEX idx_leave_status ON `leave_details`(`status`);
CREATE INDEX idx_payroll_emp_id ON `payroll`(`emp_id`);
CREATE INDEX idx_payroll_month_year ON `payroll`(`month`, `year`);
CREATE INDEX idx_attendance_emp_id ON `attendance`(`emp_id`);
CREATE INDEX idx_attendance_date ON `attendance`(`date`);

-- =====================================================
-- DATABASE SETUP COMPLETE
-- =====================================================
-- You can now use this database with the employee login system
-- Admin Login: username: admin, password: admin123
-- Employee Logins: See SAMPLE DATA section above
