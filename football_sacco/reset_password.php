<?php
require_once "api/db.php";
session_start();

$token = $_GET['token'] ?? '';
$error = '';
$message = '';

if (!$token) {
    die("Invalid token.");
}

// Check if token exists
$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? LIMIT 1");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    die("Invalid or expired token.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    
    if (!$new_pass || !$confirm) $error = "All fields required.";
    elseif ($new_pass !== $confirm) $error = "Passwords do not match.";
    elseif (strlen($new_pass) < 6) $error = "Password must be at least 6 characters.";
    else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->execute([$hashed, $reset['email']]);
        
        // Delete token after use
        $pdo->prepare("DELETE FROM password_resets WHERE token = ?")->execute([$token]);
        
        $message = "✅ Password updated successfully. <a href='login.php'>Login now</a>";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reset Password — Football SACCO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Reset Password</h4>
        <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        <?php if (!$message): ?>
        <form method="post">
          <div class="mb-3"><input type="password" name="new_password" class="form-control" placeholder="New Password" required></div>
          <div class="mb-3"><input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required></div>
          <button class="btn btn-success w-100">Reset Password</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
