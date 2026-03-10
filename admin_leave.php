<?php
include("auth.php");


$conn = new mysqli("localhost", "root", "", "payroll");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['action'], $_GET['id'])) {

    $id = (int) $_GET['id'];
    $action = $_GET['action'];
    $status = null;

    // Determine the status
    if ($action == "approve") {
        $status = "approved";
    } elseif ($action == "reject") {
        $status = "rejected";
    } elseif ($action == "pending") {
        $status = "pending";
    }

    // Update the status if valid
    if ($status) {
        $conn->query("UPDATE leave_details SET status='$status' WHERE id=$id");
        // Redirect to avoid repeated GET requests
        header("Location: admin_leave.php");
        exit();
    }
}


$result = $conn->query("
    SELECT ld.*, CONCAT(e.fname, ' ', e.lname) AS employee_name
    FROM leave_details ld
    JOIN employee e ON ld.emp_id = e.emp_id
    ORDER BY ld.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Leave Management</title>

<link href="assets/must.png" rel="shortcut icon">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/dataTables.min.css">
<link rel="stylesheet" href="style/admin_leave.css">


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

<div class="topbar">
<h3 style="display:inline;">Leave Management</h3>
<span class="admin">Welcome, Admin</span>
</div>

<div class="card-box">
<a href="file_leave.php" class="btn btn-success" style="margin-bottom:15px;">
+ File Leave for Employee
</a>


<div class="filter-box">

<label><b>Status:</b></label>
<select id="statusFilter" class="form-control" style="width:200px;display:inline-block;">
<option value="">All</option>
<option value="Pending">Pending</option>
<option value="Approved">Approved</option>
<option value="Rejected">Rejected</option>
</select>

<label style="margin-left:20px;"><b>From:</b></label>
<input type="date" id="fromDate">

<label><b>To:</b></label>
<input type="date" id="toDate">

</div>

<table class="table table-bordered" id="myTable">

<thead>
<tr>
<th>ID</th>
<th>Employee</th>
<th>Type</th>
<th>Reason</th>
<th>From</th>
<th>To</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row['id'] ?></td>
<td><?= $row['employee_name'] ?></td>
<td><?= $row['leave_type'] ?></td>
<td><?= $row['reason'] ?></td>
<td><?= $row['start_date'] ?></td>
<td><?= $row['end_date'] ?></td>
<td><strong><?= ucfirst($row['status']) ?></strong></td>

<td>

<?php if ($row['status'] == 'pend  ing') { ?>

<a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a>

<a href="?action=reject&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Reject</a>

<?php } else { ?>

<span class="btn btn-secondary btn-sm disabled">Done</span>
<?php } ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/dataTables.min.js"></script>
<script>
$(document).ready(function(){
var table = $('#myTable').DataTable();
$('#statusFilter').on('change', function () {
table.column(6).search(this.value).draw();
});
$.fn.dataTable.ext.search.push(
function(settings, data, dataIndex){
var min = $('#fromDate').val();
var max = $('#toDate').val();
var startDate = data[4];
if(!min && !max){
return true;
}
if(min && startDate < min){
return false;
}
if(max && startDate > max){
return false;
}
return true;
}
);

$('#fromDate, #toDate').on('change', function(){
table.draw();
});

});
</script>
</body>
</html>
<?php $conn->close(); ?>