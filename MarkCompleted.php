<?php
require_once '../database/env.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE tasks SET status = 'completed' WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($result) {
        $response = ['success' => true, 'message' => 'Task marked as completed!'];
    } else {
        $response = ['success' => false, 'message' => 'Failed to update task!'];
    }
} else {
    $response = ['success' => false, 'message' => 'Task ID is required!'];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>