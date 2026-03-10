# Employee & Payroll Management System - Database Setup Guide

## Overview
This guide explains how to set up the complete database for the Employee and Payroll Management System. The system uses **MySQL/MariaDB** and is configured to work with **XAMPP**.

---

## Prerequisites
- XAMPP installed and running
- MySQL/MariaDB Server running
- phpMyAdmin accessible (usually at `http://localhost/phpmyadmin`)

---

## Quick Setup (3 Steps)

### Step 1: Open phpMyAdmin
1. Start XAMPP Control Panel
2. Click **Start** next to Apache and MySQL
3. Go to `http://localhost/phpmyadmin` in your browser

### Step 2: Import the Database
1. Click on **Import** tab at the top
2. Click **Choose File** and select: `complete_payroll_setup.sql`
3. Click **Import** button
4. Wait for success message

### Step 3: Start Using the System
- The database `payroll` is now created with all tables
- Use the credentials below to login

---

## Database Configuration

### Connection Details (in `db.php`)
```php
Host: localhost
Username: root
Password: (empty)
Database: payroll
```

**Note:** If you have a password for your MySQL root user, update `db.php`:
```php
$pass = "your_password_here";
```

---

## Default Login Credentials

### Admin Login (login.php)
```
Username: admin
Password: admin123
```

### Employee Login (employee_login.php)
**Employee 1:**
```
Username: johndoe
Password: password123
```

**Employee 2:**
```
Username: mariasantos
Password: password123
```

**Employee 3:**
```
Username: carlosgarcia
Password: password123
```

---

## Database Structure

### 1. **employee** Table
Main employee information table used by `employee_login.php`

**Key Columns:**
- `emp_id` - Unique employee ID
- `fname`, `lname` - First and last name
- `username` - Login username (UNIQUE)
- `password` - Login password
- `email`, `contact` - Contact information
- `basic_pay` - Base salary
- `emp_type` - Employee type (Regular, Job Order, Casual)
- `division` - Department/Division
- `dob`, `jdate` - Date of birth and join date
- `address`, `city`, `zip`, `country` - Address details

### 2. **deductions** Table
Deduction rates for salary calculation
- `philhealth` - PhilHealth contribution
- `bir` - Bureau of Internal Revenue
- `gsis` - Government Service Insurance System
- `pag_ibig` - Pag-IBIG Fund
- `loans` - Loan deductions
- `leave_rate` - Deduction per leave day

### 3. **overtime** Table
Overtime rates configuration
- `rate` - Rate per hour of overtime

### 4. **salary** Table
Basic salary configuration
- `basic_salary` - Default base salary
- `allowance` - Default allowance

### 5. **leave_details** Table
Employee leave requests and approvals
- `emp_id` - Employee reference
- `leave_type` - Type of leave
- `days` - Number of days
- `status` - pending, approved, rejected

### 6. **payroll** Table
Monthly payroll records
- Tracks earnings, deductions, and net salary

### 7. **user** Table
Admin users for system management

### 8. **attendance** Table
Employee attendance records

---

## How employee_login.php Uses the Database

The `employee_login.php` file connects to the database like this:

```php
// Include database connection
require_once "db.php";

// Prepare SQL query
$stmt = $connection->prepare(
    "SELECT emp_id, username, password FROM employee WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Verify credentials
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password']) || $password === $row['password']) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['emp_id'] = $row['emp_id'];
        header("Location: index1.php");
    }
}
```

---

## Adding New Employees

To add a new employee to the system:

### Option 1: Using phpMyAdmin
1. Go to phpMyAdmin → Select `payroll` database
2. Click on `employee` table
3. Click **Insert** tab
4. Fill in all employee details
5. Click **Go**

### Option 2: Using SQL Query
```sql
INSERT INTO `employee` (
  `fname`, `lname`, `gender`, `emp_type`, `division`, `contact`, 
  `email`, `dob`, `jdate`, `address`, `city`, `zip`, `country`, 
  `username`, `password`, `basic_pay`
) VALUES
('First', 'Last', 'Male', 'Regular', 'MIS', '09123456789', 
'email@company.com', '1990-01-01', '2023-01-01', 'Address', 
'City', '1000', 'Philippines', 'username', 'password123', 25000);
```

---

## Security Notes

### ⚠️ Important: Password Hashing
The current system stores plain text passwords. For production, implement password hashing:

```php
// When creating a new password:
$hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);

// When verifying:
if (password_verify($entered_password, $hashed_password)) {
    // Password is correct
}
```

Update `employee_login.php` to use `password_hash()` for new employees.

---

## Troubleshooting

### "Database Connection Failed"
- Check if MySQL is running
- Verify credentials in `db.php`
- Ensure database `payroll` exists

### "Invalid Username or Password"
- Check spelling of username/password
- Verify employee record exists in database
- Check employee `status` field if added

### "Table doesn't exist"
- Re-import the `complete_payroll_setup.sql` file
- Ensure you're using the correct database

---

## File Locations

```
htdocs/Employee-and-Payroll-Management-master/
├── db.php                          (Database connection)
├── employee_login.php              (Login page - uses employee table)
├── employee_dashboard.php          (Dashboard - after login)
├── complete_payroll_setup.sql      (Complete database setup)
└── DATABASE_SETUP_GUIDE.md         (This file)
```

---

## Database Backup & Restore

### Backup (Export)
1. Go to phpMyAdmin
2. Select `payroll` database
3. Click **Export**
4. Click **Go** (saves as `.sql` file)

### Restore
1. Drop the existing `payroll` database (or create new)
2. Import the backup `.sql` file

---

## Support Files

- `sql/payroll.sql` - Original database structure
- `updated_payroll.sql` - Updated schema with roles
- `complete_payroll_setup.sql` - **Use this for fresh installation**

---

## Next Steps

1. ✅ Import `complete_payroll_setup.sql`
2. ✅ Verify database in phpMyAdmin
3. ✅ Test login with provided credentials
4. ✅ Access http://localhost/Employee-and-Payroll-Management-master/employee_login.php
5. ✅ Explore employee dashboard after login

---

*Last Updated: January 2026*



ALTER TABLE employee
ADD COLUMN zip VARCHAR(20) AFTER city;



ALTER TABLE employee 
ADD profile_pic VARCHAR(255) NULL;



ALTER TABLE deductions
ADD leave_rate DECIMAL(10,2) NOT NULL DEFAULT 0;




CREATE TABLE leave_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    days INT NOT NULL,
    reason TEXT NOT NULL,
    type VARCHAR(50) NOT NULL,
    address VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



ALTER TABLE LEAVE_DETAILS 
ADD start_date VARCHAR(255) NULL,
ADD end_date VARCHAR(255) NULL,
ADD from_date VARCHAR(255) NULL,
ADD to_date VARCHAR(255) NULL;