<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$tasks = [];
$error = '';

try {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('SELECT id, title, status, due_date, created_at FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC');
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $tasks = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = 'Could not load tasks right now.';
}

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My Tasks</h1>
    <a href="/task-manager-coderabbit/tasks/create.php" class="btn btn-primary">Create Task</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($tasks) === 0): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No tasks yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?php echo htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($task['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $task['due_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-end">
                        <a href="/task-manager-coderabbit/tasks/edit.php?id=<?php echo (int) $task['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="/task-manager-coderabbit/tasks/delete.php?id=<?php echo (int) $task['id']; ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
