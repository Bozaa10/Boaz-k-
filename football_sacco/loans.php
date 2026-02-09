<?php
session_start();
require_once "api/db.php";

// 1. AUTHENTICATION AND SETUP
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_savings = $_SESSION['savings'] ?? 0; 
$successMessage = "";
$errorMessage = "";

// Simple rule: Loan limit is 5x savings (as an example)
// NOTE: This assumes $_SESSION['savings'] is being correctly updated/set on login.
$loan_limit = $user_savings * 5; 

// 2. HANDLE NEW LOAN APPLICATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_loan'])) {
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $purpose = trim($_POST['purpose']);
    $application_date = date('Y-m-d H:i:s');
    

    if ($amount === false || $amount <= 0) {
        $errorMessage = "Please enter a valid loan amount.";
    } elseif ($amount > $loan_limit) {
        $errorMessage = "Loan amount **exceeds your limit** (KES " . number_format($loan_limit) . ").";
    } elseif (empty($purpose)) {
        $errorMessage = "Loan purpose is required.";
    } else {
        try {
            // INSERT statement expects: user_id, amount, purpose, status, balance, application_date
            $stmt = $pdo->prepare("INSERT INTO loans (user_id, amount, purpose, status, balance, application_date) VALUES (?, ?, ?, 'Pending', ?, ?)");
            $stmt->execute([$user_id, $amount, $purpose, $amount, $application_date]); 
            
            $successMessage = "Loan application for KES " . number_format($amount) . " submitted successfully. Status: **Pending Approval**.";
            
        } catch (PDOException $e) {
            // *** TEMPORARY DEBUG CODE: DISPLAYS THE EXACT SQL ERROR ***
            $errorMessage = "Database Error (Insert): " . $e->getMessage();
            // *******************************************************
        }
    }
}

// 3. FETCH LOAN HISTORY AND CURRENT STATUS
try {
    // SELECT statement expects: application_date, amount, status, balance, purpose
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE user_id = ? ORDER BY application_date DESC");
    $stmt->execute([$user_id]);
    $loans = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get current loan status (latest loan application)
    $latestLoan = $loans[0] ?? null;
    $loan_status = $latestLoan ? strtoupper($latestLoan['status']) : "NO LOAN";
    $loan_balance = $_SESSION['loan_borrowed'] ?? 0; // Use session value for real-time balance
} catch (PDOException $e) {
    $loans = [];
    $loan_status = "ERROR";
    $loan_balance = 0;
    // *** TEMPORARY DEBUG CODE: DISPLAYS THE EXACT SQL ERROR ***
    $errorMessage .= " Database Error (Fetch): " . $e->getMessage();
    // *******************************************************
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Loans - Football SACCO</title>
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
        .gradient-blue {background: linear-gradient(135deg,#007bff,#0dcaf0);}
        .gradient-red {background: linear-gradient(135deg,#dc3545,#ff5959);}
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

            <h2 class="mb-4 fw-bold">📄 My Loans</h2>

            <?php if ($successMessage): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <div class="row g-4 mb-5">
                
                <div class="col-md-4">
                    <div class="info-card gradient-blue">
                        <small>Current Loan Status</small>
                        <h1 class="fw-bold mt-2"><?= $loan_status ?></h1>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card gradient-red">
                        <small>Outstanding Balance</small>
                        <h1 class="fw-bold mt-2">KES <?= number_format($loan_balance) ?></h1>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="info-card gradient-blue">
                        <small>Your Loan Limit</small>
                        <h1 class="fw-bold mt-2">KES <?= number_format($loan_limit) ?></h1>
                    </div>
                </div>
            </div>

            <div class="card p-4 shadow-sm mb-5">
                <h5>**Apply for a New Loan**</h5>
                <p class="small text-muted">Your current loan limit is KES <?= number_format($loan_limit) ?> (based on 5x your savings).</p>
                <form method="POST">
                    <input type="hidden" name="apply_loan" value="1">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Loan Amount (KES)</label>
                            <input type="number" name="amount" id="amount" class="form-control" min="1000" max="<?= $loan_limit ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="purpose" class="form-label">Purpose</label>
                            <input type="text" name="purpose" id="purpose" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Submit Loan Application</button>
                </form>
            </div>

            <h4 class="mb-3">Loan History</h4>
            <div class="card p-4 shadow-sm">
                <?php if (!empty($loans)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date Applied</th>
                                    <th>Amount (KES)</th>
                                    <th>Status</th>
                                    <th>Balance (KES)</th>
                                    <th>Purpose</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($loans as $loan): ?>
                                    <tr>
                                        <td><?= date('Y-m-d', strtotime($loan['application_date'])) ?></td>
                                        <td>**<?= number_format($loan['amount']) ?>**</td>
                                        <td><span class="badge bg-<?= $loan['status'] == 'Approved' ? 'success' : ($loan['status'] == 'Pending' ? 'warning' : 'danger') ?>"><?= htmlspecialchars(strtoupper($loan['status'])) ?></span></td>
                                        <td>**<?= number_format($loan['balance']) ?>**</td>
                                        <td><?= htmlspecialchars($loan['purpose']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No loan history found. Apply for your first loan today!</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>