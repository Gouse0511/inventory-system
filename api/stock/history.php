<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

try {
    $product_id = isset($_GET['product_id']) ? $_GET['product_id'] : null;
    
    $query = "SELECT m.*, p.name as product_name, p.sku, u.name as user_name 
              FROM stock_movements m
              LEFT JOIN products p ON m.product_id = p.id
              LEFT JOIN users u ON m.performed_by = u.id";
              
    if ($product_id) {
        $query .= " WHERE m.product_id = :product_id";
    }
    
    $query .= " ORDER BY m.created_at DESC";
    
    $stmt = $pdo->prepare($query);
    if ($product_id) {
        $stmt->bindParam(':product_id', $product_id);
    }
    $stmt->execute();
    
    $movements = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $movements]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
