<?php
require_once '../database/env.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (!empty($title) && $id > 0) {
        $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ? WHERE id = ?");
        $result = $stmt->execute([$title, $description, $id]);
        
        if ($result) {
            $response = ['success' => true, 'message' => 'Task updated successfully!'];
        } else {
            $response = ['success' => false, 'message' => 'Failed to update task!'];
        }
    } else {
        $response = ['success' => false, 'message' => 'Invalid data!'];
    }
} else {
    $response = ['success' => false, 'message' => 'Invalid request method!'];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>