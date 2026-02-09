<?php
// admin_dashboard.php

// Set current page for header active link
$currentPage = 'dashboard'; 
require_once 'admin_header.php';
require_once 'db.php'; // Ensure this path correctly loads your PDO connection ($pdo)

$error_message = '';

try {
    // 1. Fetch Total Members (users with role = 'member')
    $stmt = $pdo->prepare("SELECT COUNT(id) FROM users WHERE role = 'member'");
    $stmt->execute();
    $totalMembers = $stmt->fetchColumn();

    // 2. Fetch Total Contributions (sum of all amounts in the contributions table)
    $stmt = $pdo->prepare("SELECT IFNULL(SUM(amount), 0) FROM contributions");
    $stmt->execute();
    $totalContributions = $stmt->fetchColumn();

    // 3. Fetch Active Loans (Assuming 'Active' means status is Approved and balance is greater than 0)
    $stmt = $pdo->prepare("SELECT COUNT(id) FROM loans WHERE status = 'Approved' AND balance > 0");
    $stmt->execute();
    $activeLoans = $stmt->fetchColumn();

    // 4. Fetch Pending Loan Requests (status = 'Pending')
    $stmt = $pdo->prepare("SELECT COUNT(id) FROM loans WHERE status = 'Pending'");
    $stmt->execute();
    $pendingLoans = $stmt->fetchColumn();

} catch (Exception $e) {
    $error_message = "Error fetching dashboard data: " . $e->getMessage();
    // Default to 0 on failure
    $totalMembers = $totalContributions = $activeLoans = $pendingLoans = 0;
}
?>

<h2 class="mb-4 fw-bold">📊 Admin Dashboard</h2>

<?php if (!empty($error_message)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
<?php endif; ?>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm p-3" style="border-left: 5px solid #007bff;">
            <h5>Total Members</h5>
            <p class="fs-2"><?= number_format($totalMembers) ?></p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm p-3" style="border-left: 5px solid #28a745;">
            <h5>Total Contributions</h5>
            <p class="fs-2">KES <?= number_format($totalContributions) ?></p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm p-3" style="border-left: 5px solid #ffc107;">
            <h5>Active Loans</h5>
            <p class="fs-2"><?= number_format($activeLoans) ?></p>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm p-3" style="border-left: 5px solid #dc3545;">
            <h5>Pending Loan Requests</h5>
            <p class="fs-2"><?= number_format($pendingLoans) ?></p>
        </div>
    </div>

</div>

<?php require_once 'admin_footer.php'; ?>