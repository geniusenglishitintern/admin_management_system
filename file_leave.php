<?php
include("auth.php");

// Database connection
$conn = new mysqli("localhost", "root", "", "payroll");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Save Leave
if(isset($_POST['submit'])){

    $emp_id = $_POST['emp_id'];
    $leave_type = $_POST['leave_type'];
    $reason = $_POST['reason'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "INSERT INTO leave_details (emp_id, leave_type, reason, start_date, end_date, status)
            VALUES ('$emp_id','$leave_type','$reason','$start_date','$end_date','approved')";

    if($conn->query($sql)){
        header("Location: admin_leave.php");
    } else {
        echo "<script>alert('Error saving leave');</script>";
    }
}

// Fetch employees for dropdown
$employees = $conn->query("SELECT emp_id, fname, lname FROM employee");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>File Leave for Employee</title>

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style/file_leave.css">


<style>
    body {
    background:#f4f6f9;
    font-family:Segoe UI, Tahoma, sans-serif;
}
.container {
    margin-top:60px;
    max-width:600px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}
h3 {
    margin-bottom:25px;
}
</style>


</head>

<body>

<div class="container">

<h3>File Leave for Employee</h3>

<form method="POST">


<div class="form-group">
<label>Employee</label>
<select name="emp_id" class="form-control select2" required>
    <option value="">Select Employee</option>
    <?php while($emp = $employees->fetch_assoc()){ ?>
    <option value="<?= $emp['emp_id'] ?>">
        <?= $emp['fname']." ".$emp['lname'] ?>
    </option>
    <?php } ?>
</select>
</div>

<div class="form-group">
<label>Leave Type</label>
<select name="leave_type" class="form-control" required>
    <option>Sick</option>
    <option>Vacation</option>
    <option>Maternity</option>
</select>
</div>


<div class="form-group">
<label>Reason</label>
<textarea name="reason" class="form-control" required></textarea>
</div>

<div class="form-group">
<label>Start Date</label>
<input type="date" name="start_date" class="form-control" required>
</div>

<div class="form-group">
<label>End Date</label>
<input type="date" name="end_date" class="form-control" required>
</div>

<br>

<button type="submit" name="submit" class="btn btn-success">Submit Leave</button>
<a href="admin_leave.php" class="btn btn-secondary">Back</a>

</form>

</div>


<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Search employee name",
        allowClear: true
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>