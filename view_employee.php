<?php
include("db.php");
include("auth.php");


$id = isset($_REQUEST['emp_id']) ? intval($_REQUEST['emp_id']) : 0;


$employee = null;
if ($id > 0) {
    $stmt = mysqli_prepare($connection, "SELECT * FROM employee WHERE emp_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $employee = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$employee) {
    echo "<script>alert('Employee not found.'); window.location.href='home_employee.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Employee</title>
    <link href="assets/must.png" rel="shortcut icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/justified-nav.css" rel="stylesheet">
    <link href="assets/css/search.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <div class="masthead">
        <h3>
            <b><a href="index.php">Employee Management System</a></b>
            <a data-toggle="modal" href="#colins" class="pull-right"><b>Admin</b></a>
        </h3>
        <nav>
            <ul class="nav nav-justified">
                <li class="active"><a href="#">Employee</a></li>
                <li><a href="home_deductions.php">Deduction/s</a></li>
                <li><a href="home_salary.php">Income</a></li>
                <li><a href="admin_leave.php">Leave/s</a></li>
            </ul>
        </nav>
    </div>

    <br><br>

    <form class="form-horizontal" action="update_employee.php" method="post">
        <input type="hidden" name="id" value="<?php echo $employee['emp_id']; ?>">

        <div class="form-group">
            <label class="col-sm-5 control-label"></label>
            <div class="col-sm-4">
                <h2><?php echo htmlspecialchars($employee['lname'] . ", " . $employee['fname']); ?></h2>
            </div>
        </div>

        <div class="form-group">
            <label class="col-sm-5 control-label">Employee Type :</label>
            <div class="col-sm-4">
                <select name="emp_type" class="form-control" required>
                    <option value="<?php echo htmlspecialchars($employee['emp_type']); ?>"><?php echo htmlspecialchars($employee['emp_type']); ?></option>
                    <option value="Job Order">Job Order</option>
                    <option value="Regular">Regular</option>
                    <option value="Casual">Casual</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="col-sm-5 control-label">Department :</label>
            <div class="col-sm-4">
                <select name="division" class="form-control" required>
                    <option value="<?php echo htmlspecialchars($employee['division']); ?>"><?php echo htmlspecialchars($employee['division']); ?></option>
                    <option value="Admin">Admin</option>
                    <option value="Human Resource">Human Resource</option>
                    <option value="Accounting">Accounting</option>
                    <option value="Engineering">Engineering</option>
                    <option value="MIS">MIS</option>
                    <option value="Supply">Supply</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Control">Control</option>
                </select>
            </div>
        </div>

        <br>

        <div class="form-group">
            <label class="col-sm-5 control-label"></label>
            <div class="col-sm-4">
                <input type="submit" value="Update" class="btn btn-danger">
                <a href="home_employee.php" class="btn btn-primary">Cancel</a>
            </div>
        </div>
    </form>


    <div class="modal fade" id="colins">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>You are logged in as <b><?php echo $_SESSION['username']; ?></b></h4>
                </div>
                <div class="modal-body">
                    <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
