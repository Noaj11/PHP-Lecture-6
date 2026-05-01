<?php
require_once '../database/env.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($task):
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm<?= $task['id'] ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($task['description']) ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Task</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.getElementById('editForm<?= $task['id'] ?>').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('../controller/UpdateTask.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadTasks();
                showAlert('success', data.message);
                bootstrap.Modal.getInstance(document.querySelector('[data-bs-dismiss="modal"]')).hide();
            } else {
                showAlert('danger', data.message);
            }
        });
    });
    </script>
</body>
</html>
<?php endif; } ?>