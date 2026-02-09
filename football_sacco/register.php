<?php
session_start();
require_once "api/db.php";

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$pass) {
        $err = "Name, email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Invalid email.";
    } elseif ($pass !== $pass2) {
        $err = "Passwords do not match.";
    } else {

        // Check if email exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $err = "Email already registered.";
        } else {

            // Insert user
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?, 'member')");
            $ins->execute([$name,$email,$phone,$hash]);

            // Fetch new user
            $get = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $get->execute([$email]);
            $user = $get->fetch(PDO::FETCH_ASSOC);

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register — Football SACCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card p-4 shadow-sm">

                <h3 class="mb-3">Register as Member</h3>

                <?php if ($err): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input class="form-control" name="name" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input class="form-control" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input class="form-control" type="password" name="confirm_password" required>
                    </div>

                    <button class="btn btn-primary w-100">Register</button>

                </form>

                <hr>
                <p class="small">Already have an account? <a href="login.php">Login</a></p>
                <p class="small"><a href="index.php">← Back to Home</a></p>

            </div>

        </div>
    </div>

</div>
</body>
</html>
