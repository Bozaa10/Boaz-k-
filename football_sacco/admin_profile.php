<?php
require_once 'admin_header.php'; 
require_once 'db.php';

$message = '';
$password_msg = '';

/* -------------------------
   UPDATE PROFILE (Name/Email/Phone)
--------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $name  = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $stmt = $pdo->prepare("
        UPDATE users 
        SET full_name = ?, email = ?, phone = ?
        WHERE id = ?
    ");
    $stmt->execute([$name, $email, $phone, $admin['id']]);

    $_SESSION['user']['full_name'] = $name;
    $_SESSION['user']['email']     = $email;
    $_SESSION['user']['phone']     = $phone;

    $message = 'Profile updated successfully.';
}

/* -------------------------
   UPDATE PASSWORD
--------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {

    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm  = $_POST['confirm_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$admin['id']]);
    $row = $stmt->fetch();

    if (!password_verify($old_pass, $row['password'])) {
        $password_msg = "❌ Old password is incorrect.";
    } elseif ($new_pass !== $confirm) {
        $password_msg = "❌ New passwords do not match.";
    } elseif (strlen($new_pass) < 6) {
        $password_msg = "❌ Password must be at least 6 characters.";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $admin['id']]);
        $password_msg = "✅ Password updated successfully.";
    }
}
?>

<div class="container-fluid py-3">

    <!-- PROFILE UPDATE CARD -->
    <div class="card mb-4 w-100 shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Admin Profile</h4>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">

                <input type="hidden" name="update_profile">

                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input name="full_name" class="form-control"
                           value="<?= htmlspecialchars($admin['full_name']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control"
                           value="<?= htmlspecialchars($admin['email']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input name="phone" class="form-control"
                           value="<?= htmlspecialchars($admin['phone'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100 btn-lg">Update Profile</button>
                </div>

            </form>
        </div>
    </div>

    <!-- PASSWORD UPDATE CARD -->
    <div class="card mb-5 w-100 shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Change Password</h4>

            <?php if ($password_msg): ?>
                <div class="alert alert-info"><?= htmlspecialchars($password_msg) ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">

                <input type="hidden" name="update_password">

                <div class="col-md-6">
                    <label class="form-label">Old Password</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>

                <div class="col-12">
                    <button class="btn btn-warning w-100 btn-lg">Update Password</button>
                </div>

            </form>
        </div>
    </div>

</div>

<?php require_once 'admin_footer.php'; ?>
