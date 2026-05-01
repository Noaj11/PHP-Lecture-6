<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .task-card { transition: all 0.3s ease; }
        .task-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .completed { text-decoration: line-through; opacity: 0.6; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h2><i class="fas fa-tasks me-2"></i>Task Manager</h2>
                    </div>
                    
                    <div class="card-body p-0">
                        <!-- Add Task Form -->
                        <div class="p-4 border-bottom">
                            <form id="taskForm">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="title" placeholder="Task title..." required>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-plus me-2"></i>Add Task
                                        </button>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <textarea class="form-control" id="description" rows="2" placeholder="Description (optional)..."></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Tasks List -->
                        <?php include 'all-task.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add Task
        document.getElementById('taskForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('title', document.getElementById('title').value);
            formData.append('description', document.getElementById('description').value);
            
            fetch('../controller/SaveTask.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadTasks();
                    document.getElementById('taskForm').reset();
                    showAlert('success', data.message);
                } else {
                    showAlert('danger', data.message);
                }
            });
        });

        // Load Tasks
        function loadTasks() {
            fetch('all-task.php')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#tasks-container').innerHTML = html;
                });
        }

        // Show Alert
        function showAlert(type, message) {
            const alert = `
                <div class="alert alert-${type} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999;" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', alert);
            
            setTimeout(() => {
                document.querySelector('.alert')?.remove();
            }, 3000);
        }

        // Initial load
        loadTasks();
    </script>
</body>
</html>