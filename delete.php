<?php
require_once '../database/env.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($result) {
        $response = ['success' => true, 'message' => 'Task deleted successfully!'];
    } else {
        $response = ['success' => false, 'message' => 'Failed to delete task!'];
    }
} else {
    $response = ['success' => false, 'message' => 'Task ID is required!'];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>