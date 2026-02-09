<?php
// dividends.php

// 1. Setup and Include Header
$currentPage = 'dividends'; 
require_once 'admin_header.php'; // Includes authentication, sidebar, and opens <main class="content w-100">
require_once "api/db.php"; 

// --- CONFIGURATION ---
// Set the dividend rates
const ANNUAL_RATE = 0.10; // 10% annual dividend example
const MONTHLY_RATE = 0.005; // 0.5% monthly dividend example 
// ---------------------

// 2. Handle Dynamic Period Selection
$period = $_GET['period'] ?? 'annual';

// Set target year/month for calculation (defaults to current)
$current_year = date('Y');
$current_month = date('m');

$target_year = (int)($_GET['year'] ?? $current_year);
$target_month = (int)($_GET['month'] ?? $current_month);

$where_clause = "";
$params = [];
$rate = 0;

if ($period === 'monthly') {
    $rate = MONTHLY_RATE;
    $rate_text = (MONTHLY_RATE * 100) . '%';
    $period_title = 'Monthly Dividend Report (' . date('F Y', mktime(0, 0, 0, $target_month, 1, $target_year)) . ')';
    
    // SQL: Filter by specific year AND month
    $where_clause = "AND YEAR(c.date_contributed) = :target_year AND MONTH(c.date_contributed) = :target_month";
    $params = ['target_year' => $target_year, 'target_month' => $target_month];
} else { // annual
    $period = 'annual';
    $rate = ANNUAL_RATE;
    $rate_text = (ANNUAL_RATE * 100) . '%';
    $period_title = 'Annual Dividend Report (' . $target_year . ')';
    
    // SQL: Filter by specific year only
    $where_clause = "AND YEAR(c.date_contributed) = :target_year";
    $params = ['target_year' => $target_year];
}

$successMessage = "";
$errorMessage = "";
$dividendReport = [];

try {
    // 3. SQL Query to fetch total contributions per member for the selected period
    $stmt = $pdo->prepare("
        SELECT 
            u.id AS user_id,
            u.name,
            u.email,
            IFNULL(SUM(c.amount), 0) AS total_contribution
        FROM users u
        LEFT JOIN contributions c ON u.id = c.user_id 
            " . $where_clause . "
        WHERE u.role = 'member'
        GROUP BY u.id, u.name, u.email
        ORDER BY u.name ASC
    ");
    
    $stmt->execute($params);
    $memberContributions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. Calculate Dividends
    foreach ($memberContributions as $member) {
        $contribution = (float)$member['total_contribution'];
        
        if ($contribution > 0) {
            $dividend = $contribution * $rate;
            
            $dividendReport[] = [
                'user_id' => $member['user_id'],
                'name' => $member['name'],
                'email' => $member['email'],
                'contribution' => $contribution,
                'dividend' => $dividend,
                'rate' => $rate_text
            ];
        }
    }
    
    $successMessage = "Calculation completed successfully.";

} catch (PDOException $e) {
    $errorMessage = "Database error: Could not generate report. " . $e->getMessage(); 
}
?>

<div class="bg-white rounded shadow-sm p-4">
    <h2 class="mb-4 fw-bold text-center"><?= $period_title ?></h2>

    <div class="d-flex justify-content-center mb-4 gap-2">
        <a href="dividends.php?period=annual&year=<?= $target_year ?>" class="btn btn-<?= $period === 'annual' ? 'primary' : 'outline-primary' ?>">
            <i class="fas fa-calendar-alt me-1"></i> Annual Dividends
        </a>
        <a href="dividends.php?period=monthly&year=<?= $target_year ?>&month=<?= $target_month ?>" class="btn btn-<?= $period === 'monthly' ? 'primary' : 'outline-primary' ?>">
            <i class="fas fa-calendar-day me-1"></i> Monthly Dividends
        </a>
    </div>

    <div class="d-flex justify-content-center mb-4 gap-3">
        <form method="GET" class="d-flex align-items-center gap-2">
            <input type="hidden" name="period" value="<?= $period ?>">
            <label for="year" class="form-label mb-0">Select Year:</label>
            <select name="year" id="year" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php for ($y = $current_year; $y >= $current_year - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= $y == $target_year ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            
            <?php if ($period === 'monthly'): ?>
                <label for="month" class="form-label mb-0">Select Month:</label>
                <select name="month" id="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m == $target_month ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 10)) ?></option>
                    <?php endfor; ?>
                </select>
            <?php endif; ?>
        </form>
    </div>

    <p class="text-center text-muted">Dividend Rate Applied: **<?= $rate_text ?>** of total contributions.</p>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <?php if (!empty($dividendReport)): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Member Name</th>
                        <th>Email</th>
                        <th>Total Contribution (Period)</th>
                        <th>Calculated Dividend (<?= $rate_text ?>)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dividendReport as $report): ?>
                        <tr>
                            <td><?= htmlspecialchars($report['name']) ?></td>
                            <td><?= htmlspecialchars($report['email']) ?></td>
                            <td>KES **<?= number_format($report['contribution'], 2) ?>**</td>
                            <td>KES **<?= number_format($report['dividend'], 2) ?>**</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2">TOTAL PAYOUT</th>
                        <th>KES <?= number_format(array_sum(array_column($dividendReport, 'contribution')), 2) ?></th>
                        <th>KES **<?= number_format(array_sum(array_column($dividendReport, 'dividend')), 2) ?>**</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted text-center">No contributions found for the selected period.</p>
    <?php endif; ?>

</div>

</main>
  </div>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> </body>
</html>