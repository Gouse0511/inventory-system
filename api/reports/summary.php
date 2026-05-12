<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

try {
    $summary = [];
    
    // Total Products
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'active'");
    $summary['total_products'] = $stmt->fetchColumn();
    
    // Total Stock Value
    $stmt = $pdo->query("SELECT SUM(current_stock * cost_price) FROM products WHERE status = 'active'");
    $summary['total_stock_value'] = $stmt->fetchColumn() ?? 0;
    
    // Low Stock Count
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE current_stock <= min_stock_level AND status = 'active'");
    $summary['low_stock_count'] = $stmt->fetchColumn();
    
    echo json_encode(['status' => 'success', 'data' => $summary]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
