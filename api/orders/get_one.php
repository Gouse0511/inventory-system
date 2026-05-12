<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    try {
        $query = "SELECT po.*, s.name as supplier_name, u.name as ordered_by_name 
                  FROM purchase_orders po
                  LEFT JOIN suppliers s ON po.supplier_id = s.id
                  LEFT JOIN users u ON po.ordered_by = u.id
                  WHERE po.id = :id";
                  
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $order = $stmt->fetch();
        
        if ($order) {
            // Get items
            $itemQuery = "SELECT poi.*, p.name as product_name, p.sku 
                          FROM purchase_order_items poi 
                          JOIN products p ON poi.product_id = p.id 
                          WHERE poi.po_id = :po_id";
            $itemStmt = $pdo->prepare($itemQuery);
            $itemStmt->bindParam(':po_id', $id);
            $itemStmt->execute();
            
            $order['items'] = $itemStmt->fetchAll();
            
            echo json_encode(['status' => 'success', 'data' => $order]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order ID is required']);
}
?>
