<?php
// login.php
require_once "api/db.php";
session_start();

// NOTE: Assumes PHPMailer classes are correctly autoloaded or included if used later.
// use PHPMailer\PHPMailer\PHPMailer; 
// use PHPMailer\PHPMailer\Exception; 

// Messages from forgot_password redirect
$forgot_success = $_SESSION['forgot_success'] ?? '';
$forgot_error   = $_SESSION['forgot_error'] ?? '';
unset($_SESSION['forgot_success'], $_SESSION['forgot_error']);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        $error = 'Email and password required.';
    } else {
       $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            $uId = $user['id'];
            $s = 0;
            $loanBalance = 0;

            // Compute savings (with error handling for PDO)
            try {
                $sStmt = $pdo->prepare("SELECT IFNULL(SUM(amount),0) AS total FROM contributions WHERE user_id = ?");
                $sStmt->execute([$uId]);
                $s = $sStmt->fetchColumn();
            } catch (PDOException $e) {
                // Log or handle error, but set default to 0
                error_log("Savings calculation failed: " . $e->getMessage());
            }

            // Compute loan borrowed summary (with error handling for PDO)
            try {
                $lStmt = $pdo->prepare("SELECT IFNULL(SUM(balance),0) AS loan_balance FROM loans WHERE user_id = ?");
                $lStmt->execute([$uId]);
                $loanBalance = $lStmt->fetchColumn();
            } catch (PDOException $e) {
                // Log or handle error, but set default to 0
                error_log("Loan balance calculation failed: " . $e->getMessage());
            }
            
            // --- Store profile in session (COMPATIBILITY FIX) ---
            
            // 1. Individual Keys (Required by profile.php and members_dashboard.php)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role']; // Explicitly set 'role'
            $_SESSION['member'] = $user['role']; 
            $_SESSION['savings'] = $s;
            $_SESSION['loan_borrowed'] = $loanBalance;

            // 2. 'user' Array Key (Required by dashboard.php)
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'savings' => $s,
                'loan_borrowed' => $loanBalance
            ];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Member Login — Football SACCO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card p-4 shadow-sm">
          <h4 class="mb-3">Member Login</h4>

          <?php if ($forgot_success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($forgot_success) ?></div>
          <?php endif; ?>
          <?php if ($forgot_error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($forgot_error) ?></div>
          <?php endif; ?>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="post">
            <input type="hidden" name="login" value="1">
            <div class="mb-3">
              <input class="form-control" name="email" type="email" placeholder="Email" required>
            </div>
            <div class="mb-3">
              <input class="form-control" name="password" type="password" placeholder="Password" required>
            </div>
            <button class="btn btn-success w-100 mb-2">Login</button>
          </form>

          <div class="text-center mb-2">
            <a href="forgot_password.php" class="small text-decoration-none">Forgot Password?</a>
          </div>

          <hr>
          <p class="small">Not registered? <a href="register.php">Register</a></p>
          <p class="small"><a href="index.php">← Back to Home</a></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>