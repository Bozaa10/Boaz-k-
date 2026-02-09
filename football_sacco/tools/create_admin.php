<?php
require_once "../api/db.php";

$name = "Pheny";
$email = "futured547@gmail.com";
$phone = "0740164181";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$stmt = $pdo->prepare("INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?,?)");
$stmt->execute([$name,$email,$phone,$password,$role]);

echo "✅ Admin created successfully! Use:<br>Email: futured547@gmail.com<br>Password: admin123";
