<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

try {
    $query = "SELECT po.*, s.name as supplier_name, u.name as ordered_by_name 
              FROM purchase_orders po
              LEFT JOIN suppliers s ON po.supplier_id = s.id
              LEFT JOIN users u ON po.ordered_by = u.id
              ORDER BY po.created_at DESC";
              
    $stmt = $pdo->query($query);
    $orders = $stmt->fetchAll();
    
    echo json_encode([
        'status' => 'success',
        'data' => $orders
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
