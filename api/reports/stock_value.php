<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

try {
    $query = "SELECT id, sku, name, current_stock, cost_price, selling_price, (current_stock * cost_price) as total_value 
              FROM products 
              WHERE status = 'active'
              ORDER BY total_value DESC";
              
    $stmt = $pdo->query($query);
    $valuation = $stmt->fetchAll();
    
    echo json_encode(['status' => 'success', 'data' => $valuation]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
