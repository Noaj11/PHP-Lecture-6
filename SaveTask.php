<?php
require_once '../database/env.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
        $stmt->execute([$title, $description]);
        
        $response = [
            'success' => true,
            'message' => 'Task created successfully!',
            'task_id' => $pdo->lastInsertId()
        ];
    } else {
        $response = ['success' => false, 'message' => 'Title is required!'];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>