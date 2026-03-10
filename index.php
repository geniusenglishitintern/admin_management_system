<?php
include("auth.php");
include("add_employee.php");
include("db.php");

/* TOTAL DEDUCTIONS */
$total = 0;
$query = mysqli_query($connection, "SELECT * FROM deductions");
while ($row = mysqli_fetch_assoc($query)) {
    $total += $row['philhealth']
            + $row['gsis']
            + $row['pag_ibig']
            + $row['loans'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Dashboard | Employee Management System</title>

<link rel="shortcut icon" href="assets/must.png">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="style/index.css">
</head>

<body>


<div class="sidebar">
    <h3>EMS ADMIN</h3>
    <a href="home_employee.php">👤 Employees</a>
    <a href="home_deductions.php">💸 Deductions</a>
    <a href="home_salary.php">💰 Income</a>
    <a href="admin_leave.php">🗓 Leave</a>
    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>

<div class="main">

  
    <div class="topbar clearfix">
        <h3 class="pull-left">Dashboard</h3>
        <div class="admin pull-right">
            Welcome, Admin
        </div>
    </div>


    <div class="row">

        <div class="col-md-4">
            <div class="card-box">
                <h4>Total Deductions</h4>
                <h2>₱ <?php echo number_format($total, 2); ?></h2>
                <a href="home_deductions.php" class="btn btn-warning btn-sm">
                    View Details
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <h4>Employees</h4>
                <h2>Manage</h2>
                <a href="home_employee.php" class="btn btn-primary btn-sm">
                    Go to Employees
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <h4>Salary & Income</h4>
                <h2>Overview</h2>
                <a href="home_salary.php" class="btn btn-success btn-sm">
                    View Salary
                </a>
            </div>
        </div>

    </div>


    <div class="footer">
        &copy; <?php echo date("Y"); ?> <b>Genius English Academy</b>
    </div>

</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

</body>
</html>
