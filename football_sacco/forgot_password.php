<?php
// forgot_password.php
require_once __DIR__ . '/api/db.php';
session_start();

// Load PHPMailer manually
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!$email) {
        $_SESSION['forgot_error'] = "Email is required.";
        header("Location: login.php");
        exit;
    }

    // Check user existence
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {

        // Generate secure token
        $token = bin2hex(random_bytes(16));

        // Save token
        $insert = $pdo->prepare(
            "INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, NOW())"
        );
        $insert->execute([$email, $token]);

        // Reset link
        $resetLink = "http://localhost/football_sacco/reset_password.php?token=" . urlencode($token);

        // Email body
        $body = "Hello {$user['name']},\n\n";
        $body .= "Use the link below to reset your password:\n$resetLink\n\n";
        $body .= "If you did not request this, ignore this email.";

        // Send email
        $mail = new PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            // ⚠ UPDATE THESE TWO LINES
            $mail->Username = 'your-email@gmail.com';     // your Gmail
            $mail->Password = 'your-app-password';        // your Gmail app password

            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('no-reply@football_sacco.com', 'Football SACCO');
            $mail->addAddress($email, $user['name']);

            $mail->Subject = 'Password Reset Request';
            $mail->Body = $body;
            $mail->isHTML(false);

            $mail->send();

            $_SESSION['forgot_success'] = "✔ Check your inbox for the reset link.";

        } catch (Exception $e) {
            $_SESSION['forgot_error'] = "Mail Error: " . $mail->ErrorInfo;
        }

    } else {
        $_SESSION['forgot_error'] = "Email not found.";
    }

    header("Location: login.php");
    exit;
}

// Redirect if accessed without POST
header("Location: login.php");
exit;
