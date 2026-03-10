-- Updated Payroll Database Schema with Roles
-- Add role column to user table
-- Roles: admin, employee, department
-- For department, sub-types: teaching, non-teaching (stored in division)

ALTER TABLE `user` ADD `role` VARCHAR(20) NOT NULL DEFAULT 'employee';

-- Insert sample users for each role
INSERT INTO `user` (`username`, `password`, `role`) VALUES
('admin_user', 'admin_pass', 'admin'),
('employee_user', 'emp_pass', 'employee'),
('dept_teaching', 'dept_pass', 'department'),
('dept_non_teaching', 'dept_pass', 'department');

-- Update employee table to include division for teaching/non-teaching
-- Assuming existing employees, add some with teaching/non-teaching
INSERT INTO `employee` (`lname`, `fname`, `gender`, `emp_type`, `division`, `deduction`, `overtime`, `bonus`) VALUES
('Teaching', 'Staff', 'Male', 'Regular', 'Teaching', 0, 0, 0),
('NonTeaching', 'Staff', 'Female', 'Regular', 'Non-Teaching', 0, 0, 0);
