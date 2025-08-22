<?php
$host = "localhost";
$user = "root";
$password = "root"; // Or "" if you're using XAMPP
$dbname = "finance_tracker";
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
