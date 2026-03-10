<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['emp_id']) || $_SESSION['emp_id'] === null) {
    header("Location: employee_login.php");
    exit;
}

require_once("db.php");
$emp_id = $_SESSION['emp_id'];
$stmt = $connection->prepare("SELECT emp_id FROM employee WHERE emp_id = ?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    session_destroy();
    header("Location: employee_login.php");
    exit;
}
$stmt->close();
?>
