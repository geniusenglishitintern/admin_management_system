<?php
include("auth.php");
include("db.php");


$rate = 0;
$q = mysqli_query($connection, "SELECT * FROM overtime");
while ($row = mysqli_fetch_assoc($q)) {
    $rate = $row['rate'];
}


$salary = 0;
$q = mysqli_query($connection, "SELECT * FROM salary");
while ($row = mysqli_fetch_assoc($q)) {
    $salary = $row['salary_rate'];
}

$philhealth = $bir = $gsis = $love = $loans = $leave_rate = 0;
$q = mysqli_query($connection, "SELECT * FROM deductions");
while ($row = mysqli_fetch_assoc($q)) {
    $philhealth = $row['philhealth'];
    $bir        = $row['bir'];
    $gsis       = $row['gsis'];
    $love       = $row['pag_ibig'];
    $loans      = $row['loans'];
    $leave_rate = $row['leave_rate'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employee Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="shortcut icon" href="assets/must.png">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/dataTables.min.css">
<link rel="stylesheet" href="style/employee_salary.css">
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="masthead">
        <h3>
            <b>Employee Management System</b>
            <a href="employee_dashboard.php" class="btn btn-success pull-right"><b>Back</b></a>
        </h3>

        <ul class="nav nav-justified">
            <!-- <li><a href="employee_home.php">Employee</a></li>
            <li><a href="leave.php">Leave/s</a></li> -->
            <!-- <li class="active"><a>Income</a></li> -->
        </ul>
    </div>

    <!-- SALARY -->
    <div class="well">
        <h3 class="text-center">Salary Overview</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="myTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Total Deduction</th>
                        <th>Overtime</th>
                        <th>Bonus</th>
                        <th>Net Pay</th>
                    </tr>
                </thead>
                <tbody>

<?php
$emp_id = $_SESSION['emp_id'];
$q = mysqli_query($connection, "SELECT * FROM employee WHERE emp_id=$emp_id");

while ($row = mysqli_fetch_assoc($q)) {

    $lname     = $row['lname'];
    $fname     = $row['fname'];
    $basic_pay = $row['basic_pay'];
    $overtime  = $row['overtime'];
    $bonus     = $row['bonus'];

    $over   = $overtime * $rate;
    $income = $basic_pay + $over + $bonus;

    // Check if leave_details table exists
    $table_check = mysqli_query($connection, "SHOW TABLES LIKE 'leave_details'");
    if(mysqli_num_rows($table_check) > 0){
        $lq = mysqli_query($connection,
            "SELECT SUM(days) AS total_leaves 
             FROM leave_details 
             WHERE status='approved' AND emp_id=$emp_id");
        $lr = mysqli_fetch_assoc($lq);
        $leaves = (int)$lr['total_leaves'];
    } else {
        $leaves = 0; // default if table doesn't exist
    }

    $total_deduction =
        ($philhealth + $bir + $gsis + $love + $loans) * $basic_pay
        + ($leave_rate * $leaves);

    $netpay = $income - $total_deduction;
?>
<tr>
    <td><?php echo "$lname, $fname"; ?></td>
    <td><?php echo number_format($total_deduction,2); ?></td>
    <td><?php echo $overtime; ?> hrs</td>
    <td><?php echo number_format($bonus,2); ?></td>
    <td><b><?php echo number_format($netpay,2); ?></b></td>
</tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- USER MODAL -->
<div class="modal fade" id="userModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close" data-dismiss="modal">&times;</button>
                <h3 class="text-center">
                    Logged in as<br>
                    <b><?php echo $_SESSION['username']; ?></b>
                </h3>
            </div>
            <div class="modal-body text-center">
                <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/dataTables.min.js"></script>
<script>
$(function(){
    $('#myTable').DataTable();
});
</script>

</body>
</html>
