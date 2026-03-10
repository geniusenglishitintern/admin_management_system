<?php
$host = "localhost";
$user = "root";   // your DB username
$pass = "";       // your DB password
$db   = "payroll"; // your existing database

$connection = new mysqli($host, $user, $pass, $db);

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}
?>
