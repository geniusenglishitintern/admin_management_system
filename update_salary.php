<?php
	
		require("db.php");
		
		$id 		= isset($_POST['salary_id']) ? $_POST['salary_id'] : '';
		$salary		= isset($_POST['salary_rate']) ? mysqli_real_escape_string($connection, $_POST['salary_rate']) : '';


		$sql = mysqli_query($connection, "UPDATE salary SET salary_rate='$salary' WHERE salary_id='1'");

		if($sql)
		{
			?>
		        <script>
		            alert('Salary rate successfully changed...');
		            window.location.href='home_salary.php';
		        </script>
		    <?php 
		}
		else {
			echo "Not Successful! " . mysqli_error($connection); 
		}
 ?>