<?php
include("auth.php");


$conn = mysqli_connect("localhost", "root", "", "payroll");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


if (isset($_POST['save'])) {

    $lname      = mysqli_real_escape_string($conn, $_POST['lname'] ?? '');
    $fname      = mysqli_real_escape_string($conn, $_POST['fname'] ?? '');
    $gender     = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $emp_type   = mysqli_real_escape_string($conn, $_POST['emp_type'] ?? '');
    $division   = mysqli_real_escape_string($conn, $_POST['division'] ?? '');
    $contact    = mysqli_real_escape_string($conn, $_POST['contact'] ?? '');
    $email      = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $dob        = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $join_date  = mysqli_real_escape_string($conn, $_POST['join_date'] ?? '');
    $address    = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $city       = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
    $zip_code   = mysqli_real_escape_string($conn, $_POST['zip_code'] ?? '');
    $country    = mysqli_real_escape_string($conn, $_POST['country'] ?? '');
    $username   = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $password   = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    $insert = "INSERT INTO employee
        (lname, fname, gender, emp_type, division, contact, email, dob, join_date, address, city, zip_code, country, deduction, overtime, bonus, basic_pay, username, password)
        VALUES
        ('$lname','$fname','$gender','$emp_type','$division','$contact','$email','$dob','$join_date','$address','$city','$zip_code','$country',0,0,0,0,'$username','$password')";

    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('Employee added successfully!');window.location='home_employee.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


if (isset($_POST['update'])) {

    $emp_id    = mysqli_real_escape_string($conn, $_POST['emp_id'] ?? '');
    $lname     = mysqli_real_escape_string($conn, $_POST['lname'] ?? '');
    $fname     = mysqli_real_escape_string($conn, $_POST['fname'] ?? '');
    $gender    = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $emp_type  = mysqli_real_escape_string($conn, $_POST['emp_type'] ?? '');
    $division  = mysqli_real_escape_string($conn, $_POST['division'] ?? '');
    $contact   = mysqli_real_escape_string($conn, $_POST['contact'] ?? '');
    $email     = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $dob       = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $join_date = mysqli_real_escape_string($conn, $_POST['join_date'] ?? '');
    $address   = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $city      = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
    $zip_code  = mysqli_real_escape_string($conn, $_POST['zip_code'] ?? '');
    $country   = mysqli_real_escape_string($conn, $_POST['country'] ?? '');
    $username  = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $pass_sql = ", password='$password'";
    } else {
        $pass_sql = "";
    }

    $update = "
        UPDATE employee SET
            lname='$lname',
            fname='$fname',
            gender='$gender',
            emp_type='$emp_type',
            division='$division',
            contact='$contact',
            email='$email',
            dob='$dob',
            join_date='$join_date',
            address='$address',
            city='$city',
            zip_code='$zip_code',
            country='$country',
            username='$username'
            $pass_sql
        WHERE emp_id='$emp_id'
    ";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Employee updated successfully');window.location='home_employee.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employee Management System</title>
<link href="assets/must.png" rel="shortcut icon">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="style/home_employee.css">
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
        <h3 class="pull-left">Employee Management</h3>
        <div class="admin pull-right">
            Welcome, Admin
        </div>
    </div>

    <button class="btn btn-success" data-toggle="modal" data-target="#addEmployee">+ Add New Employee</button>
    <br><br>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="myTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Employee Type</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM employee");
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?= $row['lname'].", ".$row['fname']; ?></td>
                    <td><?= $row['gender']; ?></td>
                    <td><?= $row['emp_type']; ?></td>
                    <td><?= $row['division']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editEmployee<?= $row['emp_id']; ?>">Edit</button>
                        <a class="btn btn-primary btn-sm" href="view_account.php?emp_id=<?= $row['emp_id']; ?>">Account</a>
                        <a class="btn btn-danger btn-sm" href="delete.php?emp_id=<?= $row['emp_id']; ?>" onclick="return confirm('Delete this employee?');">Delete</a>
                    </td>
                </tr>


                <div class="modal fade" id="editEmployee<?= $row['emp_id']; ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button class="close" data-dismiss="modal">&times;</button>
                                <h4>Edit Employee</h4>
                            </div>
                            <div class="modal-body">
                                <form method="post">
                                    <input type="hidden" name="emp_id" value="<?= $row['emp_id']; ?>">
                                    <input class="form-control" name="lname" value="<?= $row['lname']; ?>" required><br>
                                    <input class="form-control" name="fname" value="<?= $row['fname']; ?>" required><br>
                                    <select class="form-control" name="gender" required>
                                        <option value="">Gender</option>
                                        <option <?= $row['gender']=="Male"?"selected":""; ?>>Male</option>
                                        <option <?= $row['gender']=="Female"?"selected":""; ?>>Female</option>
                                    </select><br>
                                    <select class="form-control" name="emp_type" required>
                                        <option value="">Employee Type</option>
                                        <option <?= $row['emp_type']=="Job Order"?"selected":""; ?>>Job Order</option>
                                        <option <?= $row['emp_type']=="Regular"?"selected":""; ?>>Regular</option>
                                        <option <?= $row['emp_type']=="Casual"?"selected":""; ?>>Casual</option>
                                    </select><br>
                                    <select class="form-control" name="division" required>
                                        <option value="">Department</option>
                                        <option <?= $row['division']=="Admin"?"selected":""; ?>>Admin</option>
                                        <option <?= $row['division']=="Human Resource"?"selected":""; ?>>Human Resource</option>
                                        <option <?= $row['division']=="Accounting"?"selected":""; ?>>Accounting</option>
                                        <option <?= $row['division']=="Engineering"?"selected":""; ?>>Engineering</option>
                                        <option <?= $row['division']=="MIS"?"selected":""; ?>>MIS</option>
                                    </select><br>
                                    <input class="form-control" name="contact" value="<?= $row['contact']; ?>" placeholder="Contact"><br>
                                    <input class="form-control" name="email" value="<?= $row['email']; ?>" placeholder="Email"><br>
                                    <input class="form-control" type="date" name="dob" value="<?= $row['dob']; ?>"><br>
                                    <input class="form-control" type="date" name="join_date" value="<?= $row['join_date']; ?>"><br>
                                    <input class="form-control" name="address" value="<?= $row['address']; ?>" placeholder="Address"><br>
                                    <input class="form-control" name="city" value="<?= $row['city']; ?>" placeholder="City"><br>
                                    <input class="form-control" name="zip_code" value="<?= $row['zip_code']; ?>" placeholder="Zip Code"><br>
                                    <input class="form-control" name="country" value="<?= $row['country']; ?>" placeholder="Country"><br>
                                    <input class="form-control" name="username" value="<?= $row['username']; ?>" placeholder="Username"><br>
                                    <input class="form-control" type="password" name="password" placeholder="New Password"><br>
                                    <button class="btn btn-success btn-block" name="update">UPDATE</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            <?php } ?>
            </tbody>
        </table>
    </div>

</div>


<div class="modal fade" id="addEmployee">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close" data-dismiss="modal">&times;</button>
                <h4>Add Employee</h4>
            </div>
            <div class="modal-body">
                <form method="post">
                    <input class="form-control" name="lname" placeholder="Last Name" required><br>
                    <input class="form-control" name="fname" placeholder="First Name" required><br>
                    <select class="form-control" name="gender" required>
                        <option value="">Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select><br>
                    <select class="form-control" name="emp_type" required>
                        <option value="">Employee Type</option>
                        <option>Job Order</option>
                        <option>Regular</option>
                        <option>Intern</option>
                    </select><br>
                    <select class="form-control" name="division" required>
                        <option value="">Department</option>
                        <option>Admin</option>
                        <option>Human Resource</option>
                        <option>Accounting</option>
                        <option>Engineering</option>
                        <option>IT</option>
                    </select><br>
                    <input class="form-control" name="contact" placeholder="Contact Number"><br>
                    <input class="form-control" name="email" placeholder="Email Address" required><br>
                    <input class="form-control" type="date" name="dob"><br>
                    <input class="form-control" type="date" name="join_date"><br>
                    <input class="form-control" name="address" placeholder="Address"><br>
                    <input class="form-control" name="city" placeholder="City"><br>
                    <input class="form-control" name="zip_code" placeholder="Zip Code"><br>
                    <input class="form-control" name="country" placeholder="Country"><br>
                    <input class="form-control" name="username" placeholder="Username"><br>
                    <input class="form-control" type="password" name="password" placeholder="Password"><br>
                    <button class="btn btn-success btn-block" name="save">SAVE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){ $('#myTable').DataTable(); });
</script>
</body>
</html>
