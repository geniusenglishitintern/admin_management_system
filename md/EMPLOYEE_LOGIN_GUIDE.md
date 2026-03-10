# Employee and Admin Login Credentials

This guide provides all the login credentials for the Employee and Payroll Management System after importing the database.

## Database Setup

Import the `complete_payroll_setup.sql` file into your MySQL database:

1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Select `complete_payroll_setup.sql` 
4. Click **Import** button

The database `payroll` will be created with all tables and sample data.

---

## Login Credentials

### Admin Login Portal
**URL:** `http://localhost/Employee-and-Payroll-Management-master/login.php`

| Username | Password     |
|----------|-------------|
| admin    | admin123    |

### Employee Login Portal
**URL:** `http://localhost/Employee-and-Payroll-Management-master/employee_login.php`

All employees use the password: **`password123`**

| First Name | Last Name    | Username         | Password     | Department        | Employee Type |
|-----------|-------------|-----------------|-------------|------------------|--------------|
| John      | Doe         | johndoe         | password123 | MIS              | Regular      |
| Maria     | Santos      | mariasantos     | password123 | Human Resource   | Regular      |
| Carlos    | Garcia      | carlosgarcia    | password123 | Admin            | Job Order    |
| Ana       | Rodriguez   | anarodriguez    | password123 | Finance          | Regular      |
| Juan      | Dela Cruz   | juandelacruz    | password123 | IT Support       | Contract     |

---

## Sample Login Tests


### Test Employee Login
1. Go to `employee_login.php`
2. Username: `johndoe` (or any employee username from the table above)
3. Password: `password123`
4. Click Sign In → Should redirect to Employee Dashboard

---

## Password Security

All passwords are stored as **bcrypt hashes** (PASSWORD_DEFAULT in PHP).

- Admin password hash: `$2y$10$1Q7eqYDt5W6JD6N8L8F9De0E7J0M7N9Z8Y7X6W5V4U3T2S1R0Q9P8`
- Employee password hash: `$2y$10$H5KKbHDKjF8mE8Rd6r3KeubKQxJTN4YzYmOW9c9nG8eH7mT9r5fPW`

The system uses `password_verify()` to securely compare plain text passwords with hashed values.

---

## Changing Passwords

### For Employees
1. Log in to Employee Portal
2. Click your username in the top right
3. Select "Change Password"
4. Enter current and new password
5. Click Update

### For Admin
Update directly in the `user` table by running:
```sql
UPDATE user SET password = PASSWORD('new_password') WHERE username = 'admin';
```

---

## Adding New Employees

### Via SQL
```sql
INSERT INTO employee (fname, lname, gender, emp_type, division, contact, email, username, password, basic_pay) 
VALUES 
('FirstName', 'LastName', 'Male', 'Regular', 'Department', '09XXXXXXXXX', 'email@company.com', 'username', PASSWORD('password123'), 20000);
```

### Via Admin Panel
1. Log in as Admin
2. Go to Employee Management
3. Click "Add New Employee"
4. Fill in all fields
5. Click Submit

---

## Troubleshooting Login Issues

### "Invalid Username or Password"
- Check spelling of username (case-sensitive)
- Verify password is exactly: `password123`
- Make sure SQL file was imported successfully

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check `db.php` has correct host, user, and database name
- Default: `host: localhost`, `user: root`, `password: (empty)`, `database: payroll`

### Session Issues
- Clear browser cookies
- Close and reopen browser
- Check that `auth.php` and `employee_auth.php` are in the root directory

---

## Default Database Configuration

**File:** `db.php`

```php
$host = "localhost";
$user = "root";      // MySQL username
$pass = "";          // MySQL password (leave empty if no password set)
$db   = "payroll";   // Database name
```

If your MySQL has a password, update `$pass` accordingly.

---

## Tables Overview

| Table | Purpose |
|-------|---------|
| `employee` | Employee information and credentials |
| `user` | Admin user credentials |
| `deductions` | Salary deduction rates (tax, benefits, etc.) |
| `overtime` | Overtime rate configuration |
| `salary` | Default salary rate |
| `leave_details` | Employee leave/vacation requests |
| `payroll` | Payroll records and salary calculations |
| `attendance` | Employee attendance tracking |

---

## Need Help?

For issues or questions, refer to:
- `DATABASE_SETUP_GUIDE.md` - Database setup instructions
- `README.md` - System overview
- Check the PHP error logs in XAMPP for detailed error messages
