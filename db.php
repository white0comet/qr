<?php
$host = "192.168.1.234";
$user = "root";
$pass = "";
$dbname = "db_qr";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
