<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$taskId = (int) ($_GET['id'] ?? 0);

if ($taskId > 0) {
    try {
        $pdo = getDatabaseConnection();
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $taskId, 'user_id' => $_SESSION['user_id']]);
    } catch (Throwable $e) {
        // Intentionally silent to avoid exposing internals.
    }
}

header('Location: /task-manager-coderabbit/tasks/list.php');
exit;
