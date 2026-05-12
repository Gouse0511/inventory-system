<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, POST, GET");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager']);

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    $data = json_decode(file_get_contents("php://input"));
    $id = isset($data->id) ? $data->id : null;
}

if ($id) {
    try {
        // Option to soft delete or hard delete. Requirements: "Delete"
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Category deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete category']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        // Usually fails if there are products associated due to foreign key constraints
        echo json_encode(['status' => 'error', 'message' => 'Cannot delete category (maybe products are associated)']);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID is required']);
}
?>
