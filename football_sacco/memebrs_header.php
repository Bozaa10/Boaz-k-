<?php
// member_header.php - Provides layout and necessary member data

// Start session only once
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once "api/db.php"; // Ensure this path is correct

// 1. Authentication Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}

// $currentPage variable should be set in the calling file (e.g., 'dashboard', 'profile', 'contributions')
$currentPage = $currentPage ?? 'dashboard';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// 2. Fetch necessary member data for the dashboard/layout
try {
    // Data fetching logic from the original dashboard file:
    $totalContributions = $pdo->query("SELECT SUM(amount) FROM contributions WHERE user_id=$user_id")->fetchColumn() ?: 0;
    $loans = $pdo->query("SELECT * FROM loans WHERE user_id=$user_id ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Member data fetching error: " . $e->getMessage());
    $totalContributions = 0;
    $loans = null;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Member Area | Football SACCO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<style>
    /* You may want to move your layout-specific CSS from the original file into styles.css or here */
    .d-flex { display: flex; }
    .sidebar { background: #0d1b2a; color: #fff; /* ... other styles ... */ }
    .sidebar a { color: #dcdcdc; padding: 10px 15px; display: block; text-decoration: none; border-radius: 4px; }
    .sidebar a.active { background: #1b263b; }
    .topbar { background: white; padding: 15px 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>
</head>

<body>
<div class="d-flex">

    <div class="sidebar col-2">
        <h4 class="text-center mb-4">⚽ Football SACCO</h4>
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="contributions.php" class="<?= $currentPage === 'contributions' ? 'active' : '' ?>">My Contributions</a>
        <a href="my_loans.php" class="<?= $currentPage === 'loans' ? 'active' : '' ?>">My Loans</a>
        <a href="profile.php" class="<?= $currentPage === 'profile' ? 'active' : '' ?>">Profile</a>
        <a href="logout.php" class="mt-4 text-warning">Logout</a>
    </div>

    <div class="col-10">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h4>Hello, <?= htmlspecialchars($user_name) ?></h4>
            <a class="btn btn-danger" href="logout.php">Logout</a>
        </div>

        <div class="container mt-4">
            ```

## 2. Create `member_footer.php`

This simple file closes the containers and HTML tags opened by the header.

```php
<?php
// member_footer.php
?>
        </div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>