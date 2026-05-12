<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(); // All logged in users can view products

try {
    $query = "SELECT p.*, c.name as category_name, s.name as supplier_name 
              FROM products p
              LEFT JOIN categories c ON p.category_id = c.id
              LEFT JOIN suppliers s ON p.supplier_id = s.id
              WHERE p.status = 'active'
              ORDER BY p.name ASC";
              
    $stmt = $pdo->query($query);
    $products = $stmt->fetchAll();
    
    echo json_encode([
        'status' => 'success',
        'data' => $products
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
