<?php
// admin_login.php
require_once "api/db.php";
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!$email || !$pass) $error = 'Email and password required.';
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($pass, $user['password'])) {
            // for admin we can compute site totals to show quickly if desired
            $totalMembers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn();
            $totalContrib = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM contributions")->fetchColumn();
            $totalLoans = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM loans WHERE status='approved'")->fetchColumn();

            $_SESSION['user'] = [
                'user_id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
                // admin session may contain some quick stats
                'total_members' => (int)$totalMembers,
                'total_contributions' => number_format((float)$totalContrib,2,'.',''),
                'total_loans' => number_format((float)$totalLoans,2,'.',''),
            ];

            header('Location: admin_dashboard.php');
            exit;
        } else {
            $error = 'Invalid admin credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login — Football SACCO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card p-4 shadow-sm">
          <h4 class="mb-3">Admin Login</h4>
          <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3"><input class="form-control" name="email" type="email" placeholder="Admin email" required></div>
            <div class="mb-3"><input class="form-control" name="password" type="password" placeholder="Password" required></div>
            <button class="btn btn-warning w-100">Login</button>
          </form>
          <hr>
          <p class="small"><a href="index.php">← Back to Home</a></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
