<?php
session_start();
require_once "api/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $pdo->prepare("SELECT name, email, phone, role, profile_photo, password FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$successMessage = "";
$errorMessage = "";

// Handle Profile Photo Upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_photo'])) {
    if (!empty($_FILES['profile_photo']['name'])) {
        $fileName = $_FILES['profile_photo']['name'];
        $tmpName = $_FILES['profile_photo']['tmp_name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($fileExt, $allowed)) {
            $errorMessage = "Invalid file type. Allowed: jpg, jpeg, png, gif.";
        } else {
            $newName = "uploads/profile_{$user_id}.".$fileExt;
            move_uploaded_file($tmpName, $newName);

            $update = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
            $update->execute([$newName, $user_id]);

            $user['profile_photo'] = $newName;
            $successMessage = "Profile photo updated successfully!";
        }
    } else {
        $errorMessage = "Please select a photo to upload.";
    }
}

// Update Phone
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_phone'])) {
    $phone = trim($_POST['phone']);
    if (!empty($phone)) {
        $update = $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?");
        $update->execute([$phone, $user_id]);
        $successMessage = "Phone number updated successfully!";
        $user['phone'] = $phone;
    } else {
        $errorMessage = "Phone number cannot be empty.";
    }
}

// Change Password
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_password'])) {
    $currentPass = trim($_POST['current_password']);
    $newPass = trim($_POST['new_password']);
    $confirmPass = trim($_POST['confirm_password']);

    if (!password_verify($currentPass, $user['password'])) {
        $errorMessage = "Current password is incorrect.";
    } elseif (strlen($newPass) < 5) {
        $errorMessage = "New password must be at least 5 characters.";
    } elseif ($newPass !== $confirmPass) {
        $errorMessage = "New password and confirmation do not match.";
    } else {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $updatePass = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updatePass->execute([$hashed, $user_id]);
        $successMessage = "Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Profile - Football SACCO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<style>
.info-card {
    border-radius: 10px;
    color: #fff;
}
.gradient-green {background: linear-gradient(135deg,#28a745,#20c997);}
.gradient-purple {background: linear-gradient(135deg,#6f42c1,#7950f2);}
.gradient-blue {background: linear-gradient(135deg,#007bff,#0dcaf0);}
.gradient-orange {background: linear-gradient(135deg,#fd7e14,#ff922b);} /* NEW COLOR FOR PHOTO UPLOAD */
.topbar {padding: 0.5rem 1rem; background:#f8f9fa; border-bottom:1px solid #ddd; margin-bottom:1rem;}
.profile-photo {width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:10px;}
</style>
</head>
<body>

<div class="container py-3">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h4>Hello, <?= $_SESSION['name'] ?></h4>
        <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
    </div>

    <div class="mb-3">
        <a href="dashboard.php" class="btn btn-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Profile info -->
        <div class="col-12 col-md-6">
            <div class="info-card gradient-green p-3 text-center">
                <h5>Personal Information</h5>
                <img src="<?= $user['profile_photo'] ?? 'uploads/default.png' ?>" class="profile-photo" alt="Profile Photo">
                <p><strong>Name:</strong> <?= $user['name'] ?></p>
                <p><strong>Email:</strong> <?= $user['email'] ?></p>
                <p><strong>Phone:</strong> <?= $user['phone'] ?: "Not set" ?></p>
                <p><strong>Role:</strong> <?= strtoupper($user['role']) ?></p>
            </div>
        </div>

        <!-- Profile photo upload -->
        <div class="col-12 col-md-6">
            <div class="info-card gradient-orange p-3 text-center">
                <h5>Update Profile Photo</h5>
                <img id="preview" src="<?= $user['profile_photo'] ?? 'uploads/default.png' ?>" class="profile-photo" alt="Profile Preview">
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="profile_photo" class="form-control mb-2" accept="image/*" onchange="previewImage(event)">
                    <button name="update_photo" class="btn btn-light w-100">Upload Photo</button>
                </form>
            </div>
        </div>

        <!-- Update phone & password -->
       <!-- Update phone & password -->
<div class="col-12 col-md-6 offset-md-3">
    <div class="info-card gradient-purple p-3">
        <h5 class="text-center">Update Phone</h5>
        <form method="POST" class="mb-3">
            <input type="text" name="phone" class="form-control mb-2" value="<?= $user['phone'] ?>" required>
            <button name="update_phone" class="btn btn-light w-100">Update Phone</button>
        </form>

        <h5 class="text-center">Change Password</h5>
        <form method="POST">
            <input type="password" name="current_password" class="form-control mb-2" placeholder="Current Password" required>
            <input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required minlength="5">
            <input type="password" name="confirm_password" class="form-control mb-2" placeholder="Confirm New Password" required minlength="5">
            <button name="update_password" class="btn btn-light w-100">Change Password</button>
        </form>
    </div>
</div>


    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
}
</script>

</body>
</html>
