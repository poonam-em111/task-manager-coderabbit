<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
requireLogin();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <h2 class="h4 mb-3">Dashboard</h2>
        <p class="mb-3">You are signed in and ready to manage tasks.</p>
        <a class="btn btn-primary" href="/task-manager-coderabbit/tasks/list.php">Go to Tasks</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
