-- Alter employee table to add missing columns
ALTER TABLE `employee` ADD `contact` VARCHAR(20) NULL AFTER `division`;
ALTER TABLE `employee` ADD `email` VARCHAR(50) NULL AFTER `contact`;
ALTER TABLE `employee` ADD `dob` DATE NULL AFTER `email`;
ALTER TABLE `employee` ADD `join_date` DATE NULL AFTER `dob`;
ALTER TABLE `employee` ADD `address` VARCHAR(100) NULL AFTER `join_date`;
ALTER TABLE `employee` ADD `city` VARCHAR(50) NULL AFTER `address`;
ALTER TABLE `employee` ADD `zip_code` VARCHAR(10) NULL AFTER `city`;
ALTER TABLE `employee` ADD `country` VARCHAR(50) NULL AFTER `zip_code`;
ALTER TABLE `employee` ADD `basic_pay` INT(10) NOT NULL DEFAULT 0 AFTER `bonus`;
ALTER TABLE `employee` ADD `username` VARCHAR(50) NULL AFTER `basic_pay`;
ALTER TABLE `employee` ADD `password` VARCHAR(255) NULL AFTER `username`;



CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    leave_type VARCHAR(50) NOT NULL,
    from_date DATE NOT NULL,
    to_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'Pending'
);
-- CREATE TABLE leave_types (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     type_name VARCHAR(50) NOT NULL,
--     description VARCHAR(255)
-- );