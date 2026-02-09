<?php
// add_member.php

// Set current page for header active link (usually 'manage_members' for context)
$currentPage = 'manage_members'; 
require_once 'admin_header.php';
require_once 'db.php'; // Ensure this path is correct for your PDO connection

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Basic Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $errorMessage = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Invalid email format.';
    } elseif ($password !== $confirm_password) {
        $errorMessage = 'Password and Confirm Password must match.';
    } elseif (strlen($password) < 6) {
        $errorMessage = 'Password must be at least 6 characters long.';
    } else {
        try {
            // 2. Check if email already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $errorMessage = 'A user with this email already exists.';
            } else {
                // 3. Prepare data for insertion
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'member';
                $created_at = date('Y-m-d H:i:s');
                
                // 4. Insert new member into the database
                // Note: The users table must have columns: name, email, phone, password, role, created_at
                $stmt = $pdo->prepare("
                    INSERT INTO users 
                    (name, email, phone, password, role, created_at, savings, loan_borrowed) 
                    VALUES (?, ?, ?, ?, ?, ?, 0.00, 0.00)
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $phone,
                    $hashed_password,
                    $role,
                    $created_at
                ]);
                
                $successMessage = "New member **" . htmlspecialchars($name) . "** successfully added!";

                // Clear input fields after success
                $name = $email = $phone = '';

            }
        } catch (PDOException $e) {
            $errorMessage = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid py-3">
    <div class="card w-100 shadow-sm">
        <div class="card-body">
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h4 class="mb-0">➕ Add New Member</h4>
                <a href="manage_members.php" class="btn btn-secondary">
                    ← Back to Members List
                </a>
            </div>

            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>
            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <input type="hidden" name="add_member" value="1">

                <div class="col-md-6">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="<?= htmlspecialchars($name ?? '') ?>" required>
                </div>
                
                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="<?= htmlspecialchars($phone ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Initial Password</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="6">
                    <small class="text-muted">Minimum 6 characters.</small>
                </div>

                <div class="col-md-6">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-person-plus-fill"></i> Add Member Account
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
<?php require_once 'admin_footer.php'; ?>