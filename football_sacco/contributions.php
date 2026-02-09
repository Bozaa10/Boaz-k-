<?php
session_start();
require_once "api/db.php";

// 1. AUTHENTICATION AND SETUP
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$successMessage = "";
$errorMessage = "";

// 2. HANDLE NEW CONTRIBUTION SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_contribution'])) {
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $method = trim($_POST['method']);
    $date = date('Y-m-d H:i:s'); 

    if ($amount === false || $amount <= 0) {
        $errorMessage = "Please enter a valid contribution amount.";
    } elseif (empty($method)) {
        $errorMessage = "Payment method is required.";
    } else {
        try {
            // Check your table name and columns are correct:
            $stmt = $pdo->prepare("INSERT INTO contributions (user_id, amount, method, date_contributed) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $amount, $method, $date]);
            
            $successMessage = "Contribution of KES " . number_format($amount) . " submitted successfully!";
            
            // OPTIONAL: Update session savings after successful contribution
            $_SESSION['savings'] = ($_SESSION['savings'] ?? 0) + $amount; 
            
        } catch (PDOException $e) {
            // *** TEMPORARILY DISPLAY THE EXACT DATABASE ERROR FOR DEBUGGING ***
            $errorMessage = "Database Error (Insert): " . $e->getMessage();
            // ***************************************************************
        }
    }
}

// 3. FETCH CONTRIBUTION HISTORY
try {
    $stmt = $pdo->prepare("SELECT amount, method, date_contributed FROM contributions WHERE user_id = ? ORDER BY date_contributed DESC");
    $stmt->execute([$user_id]);
    $contributions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate Total Contributions for display
    // Ensure all fetched amounts are treated as numbers
    $totalContributions = array_sum(array_map(function($c) { return (float)$c['amount']; }, $contributions));

} catch (PDOException $e) {
    $contributions = [];
    $totalContributions = 0;
    // *** TEMPORARILY DISPLAY THE EXACT DATABASE ERROR FOR DEBUGGING ***
    $errorMessage .= " Database Error (Fetch): " . $e->getMessage();
    // ***************************************************************
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Contributions - Football SACCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        body { background: #f8f9fa; }
        .info-card {
            border-radius: 10px;
            color: #fff;
            padding: 20px;
            height: 100%;
        }
        .gradient-green {background: linear-gradient(135deg,#28a745,#20c997);}
        .topbar {padding: 0.8rem 2rem; background: #fff; border-bottom: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0,0,0,0.05);}
    </style>
</head>

<body>
<div class="topbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h4>Hello, **<?= $_SESSION['name'] ?>**</h4>
        <div>
            <a href="dashboard.php" class="btn btn-secondary me-2">← Back to Dashboard</a>
            <a class="btn btn-danger" href="logout.php">Logout</a>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <h2 class="mb-4 fw-bold">💰 My Contributions</h2>

            <?php if ($successMessage): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <div class="row g-4 mb-5">
                
                <div class="col-md-4">
                    <div class="info-card gradient-green">
                        <small>Your Total Contributions</small>
                        <h1 class="fw-bold mt-2">KES <?= number_format($totalContributions) ?></h1>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card p-4 shadow-sm h-100">
                        <h5>**Submit New Contribution**</h5>
                        <form method="POST">
                            <input type="hidden" name="add_contribution" value="1">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Amount (KES)</label>
                                    <input type="number" name="amount" id="amount" class="form-control" min="100" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="method" class="form-label">Payment Method</label>
                                    <select name="method" id="method" class="form-select" required>
                                        <option value="">-- Select Method --</option>
                                        <option value="M-Pesa">M-Pesa</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mt-2">Record Contribution</button>
                        </form>
                    </div>
                </div>
            </div>

            <h4 class="mb-3">Contribution History</h4>
            <div class="card p-4 shadow-sm">
                <?php if (!empty($contributions)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Amount (KES)</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contributions as $contribution): ?>
                                    <tr>
                                        <td><?= date('Y-m-d', strtotime($contribution['date_contributed'])) ?></td>
                                        <td>**<?= number_format($contribution['amount']) ?>**</td>
                                        <td><?= htmlspecialchars($contribution['method']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No contributions recorded yet. Start contributing today!</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>