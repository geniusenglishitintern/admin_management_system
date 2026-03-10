<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['emp_id'])) {
    header("Location: employee_login.php");
    exit();
}

// Get employee name
$emp_name = $_SESSION['emp_name'] ?? 'Employee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Dashboard</title>
<link href="assets/must.png" rel="shortcut icon">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="style/employee_dashboard.css">
</head>
<body>

<!-- Sidebar menu -->
<div class="sidebar">
    <a href="employee_home.php" class="btn">My Account</a>
    <a href="employee_salary.php" class="btn">My Income</a>
    <a href="add_leave.php" class="btn">Leave/s</a>
     <a href="employee_logout.php" class="btn">Logout</a>
</div>

<!-- Main content -->
<div class="content">
    <h2>Welcome to the New Genius English Academy Corp.</h2>
    <hr>
    <p>Select an option from the menu on the left to get started.</p>
</div>

</body>
</html>
