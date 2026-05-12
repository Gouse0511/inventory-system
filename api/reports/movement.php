<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

$from = isset($_GET['from']) ? $_GET['from'] : null;
$to = isset($_GET['to']) ? $_GET['to'] : null;

try {
    $query = "SELECT m.*, p.name as product_name, p.sku, u.name as user_name 
              FROM stock_movements m
              LEFT JOIN products p ON m.product_id = p.id
              LEFT JOIN users u ON m.performed_by = u.id";
              
    $conditions = [];
    $params = [];
    
    if ($from) {
        $conditions[] = "DATE(m.created_at) >= :from";
        $params[':from'] = $from;
    }
    if ($to) {
        $conditions[] = "DATE(m.created_at) <= :to";
        $params[':to'] = $to;
    }
    
    if (count($conditions) > 0) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $query .= " ORDER BY m.created_at DESC";
    
    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->execute();
    
    $movements = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $movements]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
