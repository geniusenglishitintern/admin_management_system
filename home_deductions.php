<?php
include("auth.php");

$conn = mysqli_connect("localhost", "root", "", "payroll");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* FETCH DEDUCTIONS (SINGLE ROW) */
$query = mysqli_query($conn, "SELECT * FROM deductions WHERE deduction_id = 1");
$row = mysqli_fetch_assoc($query);

$philhealth = $row['philhealth'];
$bir        = $row['bir'];
$gsis       = $row['gsis'];
$pag_ibig   = $row['pag_ibig'];
$loans      = $row['loans'];

$total = $philhealth + $bir + $gsis + $pag_ibig + $loans;

/* UPDATE DEDUCTIONS */
if (isset($_POST['update'])) {
    $philhealth = $_POST['philhealth'];
    $bir        = $_POST['bir'];
    $gsis       = $_POST['gsis'];
    $pag_ibig   = $_POST['pag_ibig'];
    $loans      = $_POST['loans'];

    $update = mysqli_query($conn, "
        UPDATE deductions SET
            philhealth='$philhealth',
            bir='$bir',
            gsis='$gsis',
            pag_ibig='$pag_ibig',
            loans='$loans'
        WHERE deduction_id=1
    ");

    if ($update) {
        echo "<script>alert('Deductions updated successfully!');window.location='home_deductions.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Deduction Management</title>
<link href="assets/must.png" rel="shortcut icon">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="style/home_deductions.css">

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
        <h3 class="pull-left">Deduction Management</h3>
        <div class="admin pull-right">
            Welcome, Admin
        </div>
    </div>

    <div class="text-right">
        <button class="btn btn-success" data-toggle="modal" data-target="#updateDeduction">
            Update Deductions
        </button>
    </div>

    <br>

    <table class="table table-bordered table-hover" id="myTable">
        <thead>
            <tr>
                <th>Deduction Type</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>PhilHealth</td><td><?php echo $philhealth; ?></td></tr>
            <tr><td>BIR</td><td><?php echo $bir; ?></td></tr>
            <tr><td>GSIS</td><td><?php echo $gsis; ?></td></tr>
            <tr><td>Pag-IBIG</td><td><?php echo $pag_ibig; ?></td></tr>
            <tr><td>Loans</td><td><?php echo $loans; ?></td></tr>
            <tr class="info">
                <th>Total Deductions</th>
                <th><?php echo $total; ?></th>
            </tr>
        </tbody>
    </table>

</div>


<div class="modal fade" id="updateDeduction">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3>Update Deductions</h3>
            </div>

            <div class="modal-body">
                <form method="post">

                    <label>PhilHealth</label>
                    <small class="text-muted">(Health insurance contribution)</small>
                    <input class="form-control" type="number" step="0.01"
                           name="philhealth" value="<?php echo $philhealth; ?>" required>
                    <br>

                    <label>BIR</label>
                    <small class="text-muted">(Withholding / income tax)</small>
                    <input class="form-control" type="number" step="0.01"
                           name="bir" value="<?php echo $bir; ?>" required>
                    <br>

                    <label>GSIS</label>
                    <small class="text-muted">(Government Service Insurance)</small>
                    <input class="form-control" type="number" step="0.01"
                           name="gsis" value="<?php echo $gsis; ?>" required>
                    <br>

                    <label>Pag-IBIG</label>
                    <small class="text-muted">(Housing fund contribution)</small>
                    <input class="form-control" type="number" step="0.01"
                           name="pag_ibig" value="<?php echo $pag_ibig; ?>" required>
                    <br>

                    <label>Loans</label>
                    <small class="text-muted">(Employee loan deduction)</small>
                    <input class="form-control" type="number" step="0.01"
                           name="loans" value="<?php echo $loans; ?>" required>
                    <br>

                    <button type="submit" name="update" class="btn btn-success btn-block">
                        UPDATE DEDUCTIONS
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    $('#myTable').DataTable({
        paging: false,
        searching: false,
        info: false
    });
});
</script>

</body>
</html>
