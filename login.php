<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="stylesheet" href="style/login.css">
<title>Employee Management System</title>

<script>
var ScrollMsg="Employee Management System - ";
var CharacterPosition=0;
function StartScrolling(){
    document.title=ScrollMsg.substring(CharacterPosition)+ScrollMsg.substring(0,CharacterPosition);
    CharacterPosition++;
    if(CharacterPosition>ScrollMsg.length) CharacterPosition=0;
    setTimeout(StartScrolling,150);
}
StartScrolling();
</script>

<link href="assets/must.png" rel="shortcut icon">


</head>

<body>


<div class="top-left-title">
    THE NEW GENIUS ENGLISH ACADEMY CORP.
</div>

<!-- EMPLOYEE LOGIN (TOP RIGHT)
<a href="index1.php" class="employee-top-btn">
    ← Back
</a> -->

<?php
require_once "db.php";
session_start();

if (isset($_POST['username'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $connection->prepare(
        "SELECT * FROM user WHERE username = ? AND password = ?"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult->num_rows === 1) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    }

    echo "<script>alert('Invalid Username or Password');</script>";
}
?>

<div class="login-box">
    <form method="post">
        <h1>Admin Login</h1>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" value="Sign In">

        <div class="login-footer">
            <!-- &copy; <?php echo date("Y"); ?> -->
            <span>© 2026 Genius English Academy</span>
        </div>
    </form>
</div>

</body>
</html>
