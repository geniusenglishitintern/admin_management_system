



<?php
include("auth.php");
include("db.php");

if(isset($_POST['emp_id'])) {
    $emp_id = intval($_POST['emp_id']);
    $basic_pay = floatval($_POST['basic_pay']);
    $overtime = floatval($_POST['overtime']);
    $bonus = floatval($_POST['bonus']);

    $query = "UPDATE employee 
              SET basic_pay='$basic_pay', overtime='$overtime', bonus='$bonus' 
              WHERE emp_id='$emp_id'";
    mysqli_query($connection, $query);

    header("Location: home_salary.php"); // redirect back to table page
    exit;
}
?>
