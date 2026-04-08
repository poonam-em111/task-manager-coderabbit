<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isAuthenticated = isset($_SESSION['user_id']) && is_int($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/task-manager-coderabbit/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/task-manager-coderabbit/index.php">Task Manager</a>
        <div class="d-flex gap-2">
            <?php if ($isAuthenticated): ?>
                <a class="btn btn-outline-light btn-sm" href="/task-manager-coderabbit/dashboard.php">Dashboard</a>
                <a class="btn btn-warning btn-sm" href="/task-manager-coderabbit/auth/logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm" href="/task-manager-coderabbit/auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container">
