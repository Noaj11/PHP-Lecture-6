<?php
require_once '../database/env.php';

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="tasks-container">
    <?php if (empty($tasks)): ?>
        <div class="text-center py-5">
            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No tasks yet. Add one above!</h5>
        </div>
    <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($tasks as $task): ?>
                <div class="list-group-item task-card p-4 d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="mb-1 <?= $task['status'] === 'completed' ? 'completed' : '' ?>">
                            <?= htmlspecialchars($task['title']) ?>
                        </h6>
                        <?php if ($task['description']): ?>
                            <p class="mb-2 text-muted small"><?= htmlspecialchars($task['description']) ?></p>
                        <?php endif; ?>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('M j, Y g:i A', strtotime($task['created_at'])) ?>
                        </small>
                    </div>
                    <div class="btn-group" role="group">
                        <?php if ($task['status'] === 'pending'): ?>
                            <a href="../controller/MarkCompleted.php?id=<?= $task['id'] ?>" 
                               class="btn btn-sm btn-success" onclick="markCompleted(<?= $task['id'] ?>)">
                                <i class="fas fa-check"></i>
                            </a>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-warning" onclick="editTask(<?= $task['id'] ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="../controller/Delete.php?id=<?= $task['id'] ?>" 
                           class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function markCompleted(id) {
    fetch(`../controller/MarkCompleted.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadTasks();
                showAlert('success', data.message);
            }
        });
}

function editTask(id) {
    fetch(`edit.php?id=${id}`)
        .then(response => response.text())
        .then(html => {
            // Show edit modal or redirect
            const modal = new bootstrap.Modal(document.createElement('div'));
            document.body.insertAdjacentHTML('beforeend', html);
            modal.show();
        });
}
</script>