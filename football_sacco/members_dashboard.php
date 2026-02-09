<?php
// members_dashboard.php - CORRECTED
session_start();
require_once "api/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Fetch the member's full record from the 'users' table
$stmt = $pdo->prepare("SELECT name, savings, loan_borrowed FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

// Fallback in case user data is missing
$savings_balance = $user_data['savings'] ?? 0;
$loan_balance_due = $user_data['loan_borrowed'] ?? 0;
$user_name = $user_data['name'] ?? $_SESSION['name'];


// 2. Fetch Total Contributions (if you prefer recalculating over using $user_data['savings'])
$totalContributions = $pdo->query("SELECT SUM(amount) FROM contributions WHERE user_id=$user_id")->fetchColumn() ?: 0;

// 3. Fetch Latest Loan Status
$loans = $pdo->query("SELECT * FROM loans WHERE user_id=$user_id ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<title>Member Dashboard - Football SACCO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>

<body>
<div class="d-flex">

    <div class="sidebar col-2">
        <h4 class="text-center mb-4">⚽ Football SACCO</h4>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="contributions.php">My Contributions</a>
        <a href="my_loans.php">My Loans</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="mt-4 text-warning">Logout</a>
    </div>

    <div class="col-10">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h4>Hello, <?= htmlspecialchars($user_name) ?></h4>
            <a class="btn btn-danger" href="logout.php">Logout</a>
        </div>

        <div class="container mt-4">

            <h3>🏅 My SACCO Overview</h3>

            <div class="row g-4 mt-3">

                <div class="col-md-4">
                    <div class="info-card gradient-green">
                        <h5>Your Savings Balance</h5>
                        <h2>KES <?= number_format($savings_balance, 2) ?></h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card gradient-red"> <h5>Loan Balance Due</h5>
                        <h2>KES <?= number_format($loan_balance_due, 2) ?></h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card gradient-blue">
                        <h5>Latest Loan Status</h5>
                        <h2><?= $loans ? strtoupper($loans['status']) : "NO LOAN" ?></h2>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <div class="info-card gradient-purple">
                        <h5>Total Contributions Sum</h5>
                        <h2>KES <?= number_format($totalContributions, 2) ?></h2>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
</body>
</html>