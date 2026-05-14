<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "cakeouflage");

if ($conn->connect_error) {
    die("Connection failed");
}

$id = $_GET['id'] ?? 0;
$id = (int)$id;

// 🔥 SOFT DELETE
$conn->query("UPDATE products SET deleted_at = NOW() WHERE id = $id");

header("Location: products.php");
exit;
?>