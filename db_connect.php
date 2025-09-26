<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";
$port = 3307; // since you changed MySQL port

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
