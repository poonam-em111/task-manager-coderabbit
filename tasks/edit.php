<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$taskId = (int) ($_GET['id'] ?? 0);
$error = '';

if ($taskId <= 0) {
    header('Location: /task-manager-coderabbit/tasks/list.php');
    exit;
}

try {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('SELECT id, title, description, status, due_date FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmt->execute(['id' => $taskId, 'user_id' => $_SESSION['user_id']]);
    $task = $stmt->fetch();
    if (!$task) {
        header('Location: /task-manager-coderabbit/tasks/list.php');
        exit;
    }
} catch (Throwable $e) {
    $task = null;
    $error = 'Could not load task.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $task) {
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $status = (string) ($_POST['status'] ?? 'pending');
    $dueDate = trim((string) ($_POST['due_date'] ?? ''));

    if ($title === '') {
        $error = 'Title is required.';
    } elseif (mb_strlen($title) > 150) {
        $error = 'Title must be 150 characters or less.';
    } elseif (!in_array($status, ['pending', 'in_progress', 'completed'], true)) {
        $error = 'Invalid status selected.';
    } elseif ($dueDate !== '' && DateTime::createFromFormat('Y-m-d', $dueDate) === false) {
        $error = 'Due date must be in YYYY-MM-DD format.';
    } else {
        try {
            $updateStmt = $pdo->prepare('UPDATE tasks SET title = :title, description = :description, status = :status, due_date = :due_date WHERE id = :id AND user_id = :user_id');
            $updateStmt->execute([
                'title' => $title,
                'description' => $description !== '' ? $description : null,
                'status' => $status,
                'due_date' => $dueDate !== '' ? $dueDate : null,
                'id' => $taskId,
                'user_id' => $_SESSION['user_id'],
            ]);
            header('Location: /task-manager-coderabbit/tasks/list.php');
            exit;
        } catch (Throwable $e) {
            $error = 'Could not update task.';
        }
    }

    $task['title'] = $title;
    $task['description'] = $description;
    $task['status'] = $status;
    $task['due_date'] = $dueDate;
}

include __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Edit Task</h1>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<?php if ($task): ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" class="form-control" required value="<?php echo htmlspecialchars((string) $task['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars((string) $task['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="completed" <?php echo $task['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" id="due_date" name="due_date" class="form-control" value="<?php echo htmlspecialchars((string) $task['due_date'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Update Task</button>
            <a href="/task-manager-coderabbit/tasks/list.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
