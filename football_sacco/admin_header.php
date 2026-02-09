<?php require_once 'admin_header.php'; ?>
<?php
// admin_header.php

// Start session only once
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Ensure admin is logged in
if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

$admin = $_SESSION['user'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Panel | Football SACCO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style>
    .sidebar { width:260px; min-height:100vh; position:fixed; left:0; top:0; padding:22px; background:linear-gradient(180deg,#0d1b2a,#112b44); color:#fff; }
    .content { margin-left:280px; padding:24px; }
    .nav-link { color: rgba(255,255,255,0.92); display:block; padding:10px 12px; border-radius:8px; text-decoration:none; }
    .nav-link:hover { background: rgba(255,255,255,0.06); color:#fff; }
    .topbar { background:#fff; padding:12px 18px; border-radius:8px; box-shadow:0 4px 18px rgba(0,0,0,0.06); }
  </style>
</head>
<body>
  <div class="d-flex">
    <aside class="sidebar">
      <h4 class="mb-3">⚽ Football SACCO</h4>
      <a href="admin_dashboard.php" class="nav-link">🏠 Dashboard</a>
      <a href="admin_profile.php" class="nav-link">👤 Profile</a>
      <a href="manage_members.php" class="nav-link">👥 Manage Members</a>
      <a href="loans_control.php" class="nav-link">📊 Loans Control</a>
      <a href="dividends.php" class="nav-link">💵 Dividends</a>
      <a href="system_reports.php" class="nav-link">📑 System Reports</a>
      <a href="logout.php" class="nav-link text-warning mt-3">🚪 Logout</a>
    </aside>

    <main class="content w-100">
      <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="mb-0">Welcome, <?= htmlspecialchars($admin['full_name']) ?></h5>
          <small class="text-muted"><?= htmlspecialchars($admin['email']) ?></small>
        </div>
        <div>
          <a class="btn btn-sm btn-outline-secondary" href="../index.php">View Site</a>
        </div>
      </div>
