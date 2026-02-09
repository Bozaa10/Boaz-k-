<?php
// public/access_control.php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if (empty($_SESSION['role']) || $_SESSION['role'] !== $role) {
        // simple forbidden response
        http_response_code(403);
        echo "<h3>403 - Forbidden</h3><p>You don't have permission to access this page.</p>";
        exit;
    }
}
