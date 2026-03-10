<?php 

  include("db.php");
  include("auth.php");

  $id           = mysqli_real_escape_string($connection, $_POST['id']);
  $deduction = isset($_POST['deduction']) ? mysqli_real_escape_string($connection, $_POST['deduction']) : '';
  $overtime     = mysqli_real_escape_string($connection, $_POST['overtime']);
  $bonus        = mysqli_real_escape_string($connection, $_POST['bonus']);

  $sql = mysqli_query($connection, "UPDATE employee SET deduction='$deduction', overtime='$overtime', bonus='$bonus' WHERE emp_id='$id'");

  if ($sql)
  {
    ?>
    <script>
      alert('Account successfully updated.');
      window.location.href='home_employee.php';
    </script>
    <?php 
  }
  else
  {
    echo "Invalid";
  }
?>