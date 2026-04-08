<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$tasks = [];
$error = '';
$statusFilter = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['search'] ?? ''));

$allowedStatuses = ['pending', 'in_progress', 'completed'];
$where = ['user_id = :user_id'];
$params = ['user_id' => $_SESSION['user_id']];

if (in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = 'status = :status';
    $params['status'] = $statusFilter;
} else {
    $statusFilter = '';
}

if ($search !== '') {
    $where[] = '(title LIKE :search OR description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

try {
    $pdo = getDatabaseConnection();
    $sql = 'SELECT id, title, status, due_date, created_at FROM tasks WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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

<form method="get" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label">Search</label>
            <input id="search" name="search" class="form-control" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search title or description">
        </div>
        <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="in_progress" <?php echo $statusFilter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">Filter</button>
            <a class="btn btn-outline-secondary w-100" href="/task-manager-coderabbit/tasks/list.php">Reset</a>
        </div>
    </div>
</form>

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
                    <td>
                        <span class="badge text-bg-<?php echo $task['status'] === 'completed' ? 'success' : ($task['status'] === 'in_progress' ? 'warning' : 'secondary'); ?>">
                            <?php echo htmlspecialchars((string) str_replace('_', ' ', $task['status']), ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars((string) ($task['due_date'] ?: 'N/A'), ENT_QUOTES, 'UTF-8'); ?></td>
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
