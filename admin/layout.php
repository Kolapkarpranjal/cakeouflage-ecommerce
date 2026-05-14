<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap');

:root {
  --admin-burgundy: #80001F;
  --admin-burgundy-dark: #5f0017;
  --admin-soft-pink: #F8D8DE;
  --admin-ink: #2d1f25;
  --admin-muted: #7a6870;
  --admin-surface: #fffdfd;
}

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(145deg, #fffafb 0%, #fdeef1 56%, #fae4ea 100%);
  color: var(--admin-ink);
}

.dashboard {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 272px;
  background: linear-gradient(180deg, #8d0a2d 0%, #740020 54%, #560017 100%);
  color: #fff;
  min-height: 100vh;
  padding: 28px 18px;
  position: fixed;
  inset: 0 auto 0 0;
  border-right: 1px solid rgba(255, 255, 255, 0.15);
  box-shadow: 14px 0 34px rgba(74, 8, 30, 0.2);
  box-sizing: border-box;
}

.logo {
  text-align: center;
  margin-bottom: 28px;
  padding-bottom: 22px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.logo img {
  width: 168px;
  max-width: 100%;
  filter: brightness(0) invert(1);
}

.sidebar__kicker {
  margin: 10px 0 0;
  font-size: 0.72rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.82);
}

.sidebar a {
  display: block;
  padding: 11px 14px;
  color: rgba(255, 255, 255, 0.92);
  text-decoration: none;
  border-radius: 12px;
  margin-bottom: 8px;
  font-size: 0.93rem;
  font-weight: 500;
  letter-spacing: 0.01em;
  transition: background 180ms ease, transform 180ms ease, color 180ms ease;
}

.sidebar a:hover {
  background: rgba(255, 255, 255, 0.14);
  transform: translateX(2px);
}

.sidebar a.is-active {
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
}

.sidebar .sidebar__logout {
  margin-top: 16px;
  border: 1px solid rgba(255, 255, 255, 0.24);
  background: rgba(0, 0, 0, 0.08);
}

.main {
  margin-left: 272px;
  padding: 30px;
  width:100%;
  box-sizing: border-box;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-bottom: 24px;
  background: rgba(255, 255, 255, 0.82);
  border: 1px solid rgba(128, 0, 31, 0.1);
  border-radius: 18px;
  padding: 16px 20px;
  backdrop-filter: blur(6px);
}

.header h1 {
  margin: 0;
  font-family: 'DM Serif Display', Georgia, serif;
  font-weight: 400;
  letter-spacing: 0.01em;
  color: var(--admin-burgundy);
  font-size: clamp(1.7rem, 2.7vw, 2.2rem);
}

.header__meta {
  margin: 2px 0 0;
  color: var(--admin-muted);
  font-size: 0.85rem;
}

.logout {
  background: var(--admin-burgundy);
  color: white;
  padding: 9px 16px;
  border-radius: 999px;
  text-decoration: none;
  font-size: 0.84rem;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  font-weight: 600;
  transition: background 180ms ease, transform 180ms ease;
}

.logout:hover {
  background: var(--admin-burgundy-dark);
  transform: translateY(-1px);
}

.card {
  background: var(--admin-surface);
  padding: 22px;
  border-radius: 18px;
  border: 1px solid rgba(128, 0, 31, 0.1);
  box-shadow: 0 14px 30px rgba(96, 18, 45, 0.08);
}

.cards {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 18px;
}

.table {
  background: var(--admin-surface);
  padding: 20px;
  border-radius: 18px;
  margin-top: 20px;
  border: 1px solid rgba(128, 0, 31, 0.1);
  box-shadow: 0 12px 26px rgba(96, 18, 45, 0.08);
}

.table h3 {
  margin: 0 0 14px;
  font-family: 'DM Serif Display', Georgia, serif;
  font-size: 1.35rem;
  font-weight: 400;
  color: var(--admin-burgundy);
}

table {
  width: 100%;
  border-collapse: collapse;
  background: transparent;
}

th,td {
  padding: 12px 10px;
  text-align: left;
}

th {
  color: var(--admin-burgundy);
  font-size: 0.78rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  font-weight: 600;
}

tr {
  border-bottom: 1px solid rgba(128, 0, 31, 0.08);
}

@media (max-width: 1080px) {
  .cards {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 860px) {
  .sidebar {
    width: 100%;
    min-height: auto;
    position: static;
    box-shadow: none;
    border-right: 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  }
  .dashboard {
    flex-direction: column;
  }
  .main {
    margin-left: 0;
    padding: 20px 16px 28px;
  }
  .header {
    flex-direction: column;
    align-items: flex-start;
  }
  .cards {
    grid-template-columns: 1fr;
  }
}
</style>
</head>

<body>

<div class="dashboard">

<!-- Sidebar -->
<div class="sidebar">
  <div class="logo">
    <img src="../client/assets/images/mainlogo.svg">
    <p class="sidebar__kicker">Admin Studio</p>
  </div>

  <a href="dashboard.php" class="<?= ($pageTitle ?? '') === 'Dashboard' ? 'is-active' : '' ?>">Dashboard</a>
  <a href="banners.php" class="<?= ($pageTitle ?? '') === 'Banners' ? 'is-active' : '' ?>">Banners</a>
   <a href="categories.php" class="<?= ($pageTitle ?? '') === 'Categories' ? 'is-active' : '' ?>">Categories</a>
  <a href="about-video.php" class="<?= ($pageTitle ?? '') === 'About Hero Video' ? 'is-active' : '' ?>">About Hero Video</a>
  <a href="products.php" class="<?= ($pageTitle ?? '') === 'Products' ? 'is-active' : '' ?>">Products</a>
  <a href="import-products.php" class="<?= ($pageTitle ?? '') === 'Import Products' ? 'is-active' : '' ?>">Import Products</a>
  <a href="orders.php" class="<?= ($pageTitle ?? '') === 'Orders' ? 'is-active' : '' ?>">Orders</a>
  <a href="crm_settings.php" class="<?= ($pageTitle ?? '') === 'CRM Settings' ? 'is-active' : '' ?>">CRM Settings</a>
  <a href="change-password.php" class="<?= ($pageTitle ?? '') === 'Change Password' ? 'is-active' : '' ?>">Change Password</a>
  <a href="logout.php" class="sidebar__logout">Logout</a>
</div>

<!-- Main -->
<div class="main">

<div class="header">
  <div>
    <h1><?php echo $pageTitle; ?></h1>
    <p class="header__meta">Cakeouflage Admin Panel</p>
  </div>
  <a href="logout.php" class="logout">Logout</a>
</div>