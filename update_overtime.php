<?php
	
		require("db.php");
		
		$id 		= isset($_POST['ot_id']) ? $_POST['ot_id'] : '';
		$rate		= isset($_POST['rate']) ? mysqli_real_escape_string($connection, $_POST['rate']) : '';


		$sql = mysqli_query($connection, "UPDATE overtime SET rate='$rate' WHERE ot_id='1'");

		if($sql)
		{
			?>
		        <script>
		            alert('Overtime rate successfully changed...');
		            window.location.href='home_salary.php';
		        </script>
		    <?php 
		}
		else {
			echo "Not Successful! " . mysqli_error($connection); 
		}
 ?>