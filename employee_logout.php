<?php
session_start();

// Destroy session
session_destroy();

// Redirect to login
header("Location: employee_login.php");
exit;
?>
