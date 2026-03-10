<?php
include("auth.php");
include("db.php");


$query = mysqli_query($connection, "SELECT * FROM overtime");
while ($row = mysqli_fetch_assoc($query)) {
    $rate = $row['rate'];
}


$query = mysqli_query($connection, "SELECT * FROM salary");
while ($row = mysqli_fetch_assoc($query)) {
    $salary = $row['salary_rate'];
}


$query = mysqli_query($connection, "SELECT * FROM deductions");
while ($row = mysqli_fetch_assoc($query)) {
    $philhealth = $row['philhealth'];
    $bir        = $row['bir'];
    $gsis       = $row['gsis'];
    $love       = $row['pag_ibig'];
    $loans      = $row['loans'];
    $leave_rate = isset($row['leave_rate']) ? $row['leave_rate'] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Salary Management</title>

<link href="assets/must.png" rel="shortcut icon">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/dataTables.min.css">
<link rel="stylesheet" href="style/home_salary.css">
</head>

<body>


<div class="sidebar">
    <h3>EMS ADMIN</h3>
    <a href="home_employee.php">👤 Employees</a>
    <a href="home_deductions.php">💸 Deductions</a>
    <a href="home_salary.php">💰 Salary</a>
    <a href="admin_leave.php">🗓 Leave</a>
    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>


<div class="main">


    <div class="topbar clearfix">
        <h3 class="pull-left">Salary & Income</h3>
        <div class="admin pull-right">
            Welcome, Admin
        </div>
    </div>

    <div class="card-box">
        <div class="pull-right" style="text-align:right;">
            <span class="rate-box">Overtime Rate: <?php echo $rate; ?></span>
            <span class="rate-box">Salary Rate: <?php echo $salary; ?></span>
        </div>

        <div class="clearfix"></div><br>

        <table class="table table-bordered" id="myTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Basic Pay</th>
                    <th>Deduction</th>
                    <th>Overtime</th>
                    <th>Bonus</th>
                    <th>Net Pay</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $query = mysqli_query($connection, "SELECT * FROM employee");
            while ($row = mysqli_fetch_assoc($query)) {

                $emp_id    = $row['emp_id'];
                $basic_pay = $row['basic_pay'];
                $lname     = $row['lname'];
                $fname     = $row['fname'];
                $overtime  = $row['overtime'];
                $bonus     = $row['bonus'];

                $over   = $overtime * $rate;
                $income = $basic_pay + $over + $bonus;

                $leaveQuery = mysqli_query(
                    $connection,
                    "SELECT SUM(days) AS total_days FROM leave_details 
                     WHERE status='approved' AND emp_id=$emp_id"
                );

                $leaveRow    = mysqli_fetch_assoc($leaveQuery);
                $totalLeaves = (int)$leaveRow['total_days'];

                $total_deduction =
                    (($philhealth + $bir + $gsis + $love + $loans) * $basic_pay)
                    + ($leave_rate * $totalLeaves);

                $netpay = $income - $total_deduction;
            ?>

            <tr>
                <td><?php echo $lname . ", " . $fname; ?></td>
                <td><?php echo number_format($basic_pay, 2); ?></td>
                <td><?php echo number_format($total_deduction, 2); ?></td>
                <td><?php echo $overtime; ?> hrs</td>
                <td><?php echo number_format($bonus, 2); ?></td>
                <td class="net-pay"><?php echo number_format($netpay, 2); ?></td>
                <td>
                    <button class="btn btn-warning btn-sm edit-btn"
                        data-emp_id="<?php echo $emp_id; ?>"
                        data-basic_pay="<?php echo $basic_pay; ?>"
                        data-overtime="<?php echo $overtime; ?>"
                        data-bonus="<?php echo $bonus; ?>">
                        Edit
                    </button>
                </td>
            </tr>

            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
<div class="modal-dialog">
<form method="post" action="update_employee.php">
<div class="modal-content">

<div class="modal-header">
<h4 class="modal-title">Edit Employee</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">
<input type="hidden" name="emp_id" id="emp_id">

<div class="form-group">
<label>Basic Pay</label>
<input type="number" step="0.01" name="basic_pay" id="basic_pay" class="form-control" required>
</div>

<div class="form-group">
<label>Overtime Hours</label>
<input type="number" step="0.01" name="overtime" id="overtime" class="form-control" required>
</div>

<div class="form-group">
<label>Bonus</label>
<input type="number" step="0.01" name="bonus" id="bonus" class="form-control">
</div>
</div>

<div class="modal-footer">
<button type="submit" class="btn btn-success">Save</button>
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>

</div>
</form>
</div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/dataTables.min.js"></script>

<script>
$(document).ready(function(){
    $('#myTable').DataTable();

    $('.edit-btn').click(function(){
        $('#emp_id').val($(this).data('emp_id'));
        $('#basic_pay').val($(this).data('basic_pay'));
        $('#overtime').val($(this).data('overtime'));
        $('#bonus').val($(this).data('bonus'));
        $('#editModal').modal('show');
    });
});
</script>

</body>
</html>
