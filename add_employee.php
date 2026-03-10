<?php
require_once('db.php');

if (isset($_POST['submit'])) {

    // Required fields validation
    if (empty($_POST['lname']) || empty($_POST['fname']) || empty($_POST['username']) || empty($_POST['password'])) {
        die("Required fields are missing.");
    }

    // Collect data
    $lname     = $_POST['lname'];
    $fname     = $_POST['fname'];
    $gender    = $_POST['gender'] ?? '';
    $contact   = $_POST['contact'] ?? '';
    $email     = $_POST['email'] ?? '';
    $dob       = $_POST['dob'] ?? '';
    $jdate     = $_POST['jdate'] ?? '';
    $address   = $_POST['address'] ?? '';
    $city      = $_POST['city'] ?? '';
    $zip       = $_POST['zip'] ?? '';
    $country   = $_POST['country'] ?? '';
    $emp_type  = $_POST['emp_type'] ?? '';
    $division  = $_POST['division'] ?? '';
    $username  = $_POST['username'];
    $basic_pay = $_POST['basic_pay'] ?? 0;

    // Password hashing
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username exists
    $check = $connection->prepare("SELECT id FROM employee WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        die("Username already exists.");
    }

    // Insert employee (prepared statement)
    $stmt = $connection->prepare(
        "INSERT INTO employee 
        (lname, fname, gender, contact, email, dob, jdate, address, city, zip, country, emp_type, division, username, password, basic_pay)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssssssssssd",
        $lname, $fname, $gender, $contact, $email, $dob, $jdate,
        $address, $city, $zip, $country, $emp_type, $division,
        $username, $password, $basic_pay
    );

    if ($stmt->execute()) {
        echo "<script>
                alert('Employee has been successfully added.');
                window.location.href='employees.php';
              </script>";
    } else {
        echo "Insert failed: " . mysqli_error($connection);
    }

    $stmt->close();
}
?>
