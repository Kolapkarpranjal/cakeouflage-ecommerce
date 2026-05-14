<?php


$pageTitle = "Dashboard";
include("layout.php");

//session_start();

// 🔒 Protect page
if (!isset($_SESSION['admin'])) {
  
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "cakeouflage");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 📊 Queries

// Orders
$orderResult = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $orderResult->fetch_assoc()['total'] ?? 0;

// Products
$productResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $productResult->fetch_assoc()['total'] ?? 0;

// Revenue
$revenueResult = $conn->query("SELECT SUM(grand_total) AS total FROM orders");
$totalRevenue = $revenueResult->fetch_assoc()['total'] ?? 0;

// Users
$userResult = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $userResult->fetch_assoc()['total'] ?? 0;

$adminName = $_SESSION['admin_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fdf7f9;
      margin: 0;
      padding: 20px;
    }

    h2 {
      font-family: 'DM Serif Display', serif;
      color: #80001F;
      margin-bottom: 30px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 14px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    .card h3 {
      font-family: 'DM Serif Display', serif;
      color: #80001F;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 28px;
      font-weight: 700;
      margin: 0;
      color: #2d1f25;
    }

    .card small {
      color: #777;
    }

    .logout {
      margin-top: 30px;
      display: inline-block;
      text-decoration: none;
      color: white;
      background: #80001F;
      padding: 10px 16px;
      border-radius: 8px;
    }
  </style>
</head>

<body>

<h2>Welcome, <?= $adminName ?></h2>

<div class="cards">

  <div class="card">
    <h3>Orders</h3>
    <p><?= $totalOrders ?></p>
    <small>Total orders</small>
  </div>

  <div class="card">
    <h3>Products</h3>
    <p><?= $totalProducts ?></p>
    <small>Available products</small>
  </div>

  <div class="card">
    <h3>Revenue</h3>
    <p>₹<?= number_format($totalRevenue) ?></p>
    <small>Total revenue</small>
  </div>

  <div class="card">
    <h3>Customers</h3>
    <p><?= $totalUsers ?></p>
    <small>Total users</small>
  </div>

</div>

<br>

<a href="logout.php" class="logout">Logout</a>

</body>
</html>