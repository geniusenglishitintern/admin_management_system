<?php
include("employee_auth.php");
include("db.php");

$emp_id = $_SESSION['emp_id'];
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    
    $stmt = $connection->prepare("SELECT password FROM employee WHERE emp_id = ?");
    $stmt->bind_param("i", $emp_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    $stmt->close();
    
    if ($current_password !== $employee['password']) {
        $message = 'Current password is incorrect.';
        $message_type = 'danger';
    } elseif (empty($new_password) || empty($confirm_password)) {
        $message = 'Please fill all password fields.';
        $message_type = 'danger';
    } elseif (strlen($new_password) < 6) {
        $message = 'New password must be at least 6 characters long.';
        $message_type = 'danger';
    } elseif ($new_password !== $confirm_password) {
        $message = 'New password and confirmation do not match.';
        $message_type = 'danger';
    } else {

        $update_stmt = $connection->prepare("UPDATE employee SET password = ? WHERE emp_id = ?");
        $update_stmt->bind_param("si", $new_password, $emp_id);
        
        if ($update_stmt->execute()) {
            $message = 'Password changed successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error changing password.';
            $message_type = 'danger';
        }
        
        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password - Employee Portal</title>
    <link href="assets/must.png" rel="shortcut icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style/employee_change_password.css">
    
</head>

<body>

<!-- HEADER -->
<div class="masthead">
    <h3><i class="fa fa-briefcase"></i> Employee Portal - Change Password</h3>
</div>

<div class="container">
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <div class="form-box">
        <h2><i class="fa fa-lock"></i> Change Your Password</h2>
        
        <div class="password-info">
            <strong>Password Requirements:</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                <li>Minimum 6 characters</li>
                <li>Must match confirmation</li>
            </ul>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <input type="password" class="form-control" id="current_password" name="current_password" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password *</label>
                <input type="password" class="form-control" id="new_password" name="new_password" 
                       required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password *</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                       required minlength="6">
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" name="change_password" class="btn btn-save">
                    <i class="fa fa-save"></i> Change Password
                </button>
                <a href="employee_dashboard.php" class="btn btn-back">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<br><br>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

</body>
</html>
