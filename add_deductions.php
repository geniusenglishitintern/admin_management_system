<?php
require_once("db.php");

// Validate deduction ID
if (!isset($_POST['deduction_id']) || empty($_POST['deduction_id'])) {
    die("Invalid deduction ID");
}

$deduction_id = (int) $_POST['deduction_id'];

// Collect & validate inputs
$bir        = $_POST['bir'] ?? 0;
$gsis       = $_POST['gsis'] ?? 0;
$pag_ibig   = $_POST['pag_ibig'] ?? 0;
$loans      = $_POST['loans'] ?? 0;
$philhealth = $_POST['philhealth'] ?? 0;
$leave_rate = $_POST['leave_rate'] ?? 0;

// Prepare SQL (SECURE)
$stmt = $connection->prepare(
    "UPDATE deductions 
     SET bir = ?, 
         gsis = ?, 
         pag_ibig = ?, 
         loans = ?, 
         philhealth = ?, 
         leave_rate = ?
     WHERE deduction_id = ?"
);

// Bind parameters (all numbers)
$stmt->bind_param(
    "ddddddi",
    $bir,
    $gsis,
    $pag_ibig,
    $loans,
    $philhealth,
    $leave_rate,
    $deduction_id
);

// Execute query
if ($stmt->execute()) {
    echo "<script>
            alert('Deductions successfully updated!');
            window.location.href = 'home_deductions.php';
          </script>";
} else {
    echo "Update failed.";
}

// Close statement
$stmt->close();
?>
