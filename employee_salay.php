<?php
// Include authentication and database connection
include("auth.php");
include("db.php");

// Fetch overtime rate (assumes only one row)
$rate_result = mysqli_query($connection, "SELECT rate FROM overtime LIMIT 1");
$rate_row = mysqli_fetch_assoc($rate_result);
$rate = $rate_row['rate'] ?? 0;

// Fetch salary rate (assumes only one row)
$salary_result = mysqli_query($connection, "SELECT salary_rate FROM salary LIMIT 1");
$salary_row = mysqli_fetch_assoc($salary_result);
$salary_rate = $salary_row['salary_rate'] ?? 0;

// Fetch all employees
$employee_result = mysqli_query($connection, "SELECT * FROM employee");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Payroll</title>

    <link href="assets/must.png" rel="shortcut icon">
    <link href="assets/css/justified-nav.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/search.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/dataTables.min.css">

    <script>
        var ScrollMsg = "Employee Management System - ";
        var CharacterPosition = 0;
        function StartScrolling() {
            document.title = ScrollMsg.substring(CharacterPosition, ScrollMsg.length) +
                             ScrollMsg.substring(0, CharacterPosition);
            CharacterPosition++;
            if(CharacterPosition > ScrollMsg.length) CharacterPosition = 0;
            setTimeout(StartScrolling, 150);
        }
        StartScrolling();
    </script>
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
                <li><a href="home_employee.php">Employee</a></li>
                <li><a href="home_deductions.php">Deduction/s</a></li>
                <li class="active"><a href="#">Income</a></li>
            </ul>
        </nav>
    </div>

    <br>
    <div class="well bs-component">
        <fieldset>
            <p align="center"><big><b>Account</b></big></p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-condensed" id="myTable">
                    <thead>
                        <tr class="info">
                            <th align="center">Name</th>
                            <th align="center">Deduction</th>
                            <th align="center">Overtime</th>
                            <th align="center">Bonus</th>
                            <th align="center">Net Pay</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($employee_result)) {
                            $lname     = $row['lname'];
                            $fname     = $row['fname'];
                            $deduction = $row['deduction'];
                            $overtime  = $row['overtime'];
                            $bonus     = $row['bonus'];

                            $over     = $overtime * $rate;
                            $income   = $over + $bonus + $salary_rate;
                            $netpay   = $income - $deduction;
                        ?>
                        <tr>
                            <td align="center"><?php echo $lname ?>, <?php echo $fname ?></td>
                            <td align="center"><big><b><?php echo $deduction ?></b></big>.00</td>
                            <td align="center"><big><b><?php echo $overtime ?></b></big> hrs</td>
                            <td align="center"><big><b><?php echo $bonus ?></b></big>.00</td>
                            <td align="center"><big><b><?php echo $netpay ?></b></big>.00</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr class="info">
                            <th align="center">Name</th>
                            <th align="center">Deduction</th>
                            <th align="center">Overtime</th>
                            <th align="center">Bonus</th>
                            <th align="center">Net Pay</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </fieldset>
    </div>

    <!-- Modal: Overtime -->
    <div class="modal fade" id="overtime" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header" style="padding:20px 50px;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h3 align="center">Enter Overtime Rate per Hour</h3>
                </div>
                <div class="modal-body" style="padding:40px 50px;">
                    <form class="form-horizontal" action="update_overtime.php" method="post">
                        <div class="form-group">
                            <input type="text" name="rate" class="form-control" value="<?php echo $rate; ?>" required>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="submit" class="btn btn-success" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Salary -->
    <div class="modal fade" id="salary" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header" style="padding:20px 50px;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h3 align="center">Enter Salary Rate</h3>
                </div>
                <div class="modal-body" style="padding:40px 50px;">
                    <form class="form-horizontal" action="update_salary.php" method="post">
                        <div class="form-group">
                            <input type="text" name="salary_rate" class="form-control" value="<?php echo $salary_rate; ?>" required>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="submit" class="btn btn-success" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Admin Info -->
    <div class="modal fade" id="colins" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header" style="padding:20px 50px;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h3 align="center">Logged in as <b><?php echo $_SESSION['username']; ?></b></h3>
                </div>
                <div class="modal-body" style="padding:40px 50px;">
                    <div align="center">
                        <a href="logout.php" class="btn btn-block btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#myTable').DataTable();
});
</script>

</body>
</html>
