<?php
require_once 'admin_header.php';
require_once 'db.php'; // Ensure $pdo is defined

// Fetch totals safely
$totalMembers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn() ?? 0;
$totalContrib  = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM contributions")->fetchColumn() ?? 0;
$totalLoanBal  = $pdo->query("SELECT IFNULL(SUM(balance),0) FROM loans WHERE status IN ('approved','disbursed')")->fetchColumn() ?? 0;

// Fetch monthly contributions (last 12 months)
$monthly = $pdo->query("
    SELECT DATE_FORMAT(contribution_date, '%Y-%m') AS month, SUM(amount) AS total
    FROM contributions
    GROUP BY month
    ORDER BY month DESC
    LIMIT 12
")->fetchAll();
?>

<div class="container-fluid py-3">

    <!-- Dashboard Cards -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm w-100">
                <h6 class="text-muted">Total Members</h6>
                <h3><?= (int)$totalMembers ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm w-100">
                <h6 class="text-muted">Total Contributions</h6>
                <h3>KES <?= number_format($totalContrib,2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm w-100">
                <h6 class="text-muted">Total Loan Balance</h6>
                <h3>KES <?= number_format($totalLoanBal,2) ?></h3>
            </div>
        </div>
    </div>

    <!-- Monthly Contributions Table -->
    <?php if (!empty($monthly)): ?>
        <div class="card mt-4 shadow-sm w-100">
            <div class="card-body">
                <h5 class="mb-3">Monthly Contributions (last 12 months)</h5>
                <div style="max-height: 320px; overflow:auto;">
                    <table class="table table-striped table-hover table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Month</th>
                                <th>Total (KES)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthly as $r): ?>
                                <tr>
                                    <td><?= htmlspecialchars($r['month']) ?></td>
                                    <td><?= number_format($r['total'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php require_once 'admin_footer.php'; ?>
