<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: /task-manager-coderabbit/dashboard.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<div class="p-4 bg-light rounded-3">
    <h1 class="display-6">Welcome to Task Manager</h1>
    <p class="lead">Manage your tasks with a secure PHP + MySQL workflow.</p>
    <a class="btn btn-primary" href="/task-manager-coderabbit/auth/login.php">Login to Continue</a>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
