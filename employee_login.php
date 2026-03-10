<?php
session_start();
require_once "db.php"; // Database connection
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style/employee_login.css">
<title>Employee Login</title>

</head>

<body>

<a href="index1.php" class="back-top-link">← Back</a>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare SQL statement to prevent SQL injection
    $stmt = $connection->prepare(
        "SELECT emp_id, username, password FROM employee WHERE username = ? LIMIT 1"
    );

    if (!$stmt) {
        die("SQL Error: " . $connection->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Secure password verification
        if (password_verify($password, $row['password'])) {
            $_SESSION['employee_logged_in'] = true;
            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['username'] = $row['username'];

            header("Location: employee_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Username or Password');</script>";
        }
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }

    $stmt->close();
}
?>
<div class="top-left-title">
    THE NEW GENIUS ENGLISH ACADEMY CORP.
</div>

<div class="login-box">
    <form method="post">
        <h1>Employee Login</h1>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" value="Sign In">

        <div class="login-footer">
            © 2026 Genius English Academy
        </div>
    </form>
</div>

</body>
</html>
