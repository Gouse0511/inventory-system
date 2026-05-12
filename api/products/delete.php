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
        // Soft Delete
        $stmt = $pdo->prepare("UPDATE products SET status = 'inactive' WHERE id = :id");
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Product soft-deleted securely']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete product']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
}
?>
