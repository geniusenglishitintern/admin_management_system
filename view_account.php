<?php
include("db.php");
include("auth.php");


$emp_id = isset($_GET['emp_id']) ? (int)$_GET['emp_id'] : 0;


$sql = mysqli_query($connection, "SELECT * FROM deductions WHERE deduction_id = 1");
$deductions = mysqli_fetch_assoc($sql);

$phil  = $deductions['philhealth'] ?? 0;
$bir   = $deductions['bir'] ?? 0;
$gsis  = $deductions['gsis'] ?? 0;
$love  = $deductions['pag_ibig'] ?? 0;
$loans = $deductions['loans'] ?? 0;

$total = $phil + $bir + $gsis + $love + $loans;


$emp_result = mysqli_query($connection, "SELECT * FROM employee WHERE emp_id = $emp_id");
$employee = mysqli_fetch_assoc($emp_result);

if (!$employee) {
    die("Employee not found.");
}


$overtime_result = mysqli_query($connection, "SELECT * FROM overtime LIMIT 1");
$overtime_row = mysqli_fetch_assoc($overtime_result);
$rate = $overtime_row['rate'] ?? 0;


$salary_result = mysqli_query($connection, "SELECT * FROM salary LIMIT 1");
$salary_row = mysqli_fetch_assoc($salary_result);
$salary = $salary_row['salary_rate'] ?? 0;


$overtime_pay = $employee['overtime'] * $rate;
$bonus        = $employee['bonus'];
$deduction    = $employee['deduction'];

$income = $salary + $overtime_pay + $bonus;
$netpay = $income - $deduction;


$total_leave = 0;

$leave_table = "leave"; 
$check = mysqli_query($connection, "SHOW TABLES LIKE '$leave_table'");
if (mysqli_num_rows($check) > 0) {

    $leave_query = mysqli_query(
        $connection,
        "SELECT SUM(days) AS total_leave 
         FROM `$leave_table` 
         WHERE status = 'approved' 
         AND emp_id = $emp_id"
    );

    if ($leave_row = mysqli_fetch_assoc($leave_query)) {
        $total_leave = $leave_row['total_leave'] ?? 0;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>View Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style/view_account.css">

</head>

<body>

<div class="container">

<h2><?php echo $employee['lname'] . ', ' . $employee['fname']; ?></h2>

<form action="update_account.php" method="post" class="form-horizontal">

<input type="hidden" name="new" value="1">
<input type="hidden" name="id" value="<?php echo $employee['emp_id']; ?>">

<div class="form-group">
    <label class="col-sm-5 control-label">Deduction/s:</label>
    <div class="col-sm-4">
        <?php echo number_format($total, 2); ?>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-5 control-label">Overtime:</label>
    <div class="col-sm-4">
        <input type="text" name="overtime" class="form-control"
               value="<?php echo $employee['overtime']; ?>" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-5 control-label">Bonus:</label>
    <div class="col-sm-4">
        <input type="text" name="bonus" class="form-control"
               value="<?php echo $employee['bonus']; ?>" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-5 control-label">Days of Leave:</label>
    <div class="col-sm-4">
        <?php echo $total_leave; ?>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-5 control-label"></label>
    <div class="col-sm-4">
        <input type="submit" class="btn btn-danger" value="Update">
        <a href="home_employee.php" class="btn btn-primary">Cancel</a>
    </div>
</div>

</form>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>

</body>
</html>
