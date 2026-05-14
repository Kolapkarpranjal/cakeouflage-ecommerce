<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cakeouflage"; // 👈 your real DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
?>