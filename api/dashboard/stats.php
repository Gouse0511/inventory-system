<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth();

try {
    $stats = [];
    
    // KPI Cards
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'active'");
    $stats['total_products'] = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT SUM(current_stock * cost_price) FROM products WHERE status = 'active'");
    $stats['total_value'] = $stmt->fetchColumn() ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE current_stock <= min_stock_level AND status = 'active'");
    $stats['low_stock_alerts'] = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE status = 'pending'");
    $stats['pending_orders'] = $stmt->fetchColumn();
    
    // Recent movements
    $stmt = $pdo->query("SELECT m.*, p.name as product_name 
                         FROM stock_movements m 
                         JOIN products p ON m.product_id = p.id 
                         ORDER BY m.created_at DESC LIMIT 5");
    $stats['recent_movements'] = $stmt->fetchAll();
    
    // Top products by stock quantity
    $stmt = $pdo->query("SELECT name, current_stock FROM products WHERE status = 'active' ORDER BY current_stock DESC LIMIT 5");
    $stats['top_products'] = $stmt->fetchAll();
    
    // Stock movements over 30 days (for chart)
    $stmt = $pdo->query("
        SELECT DATE(created_at) as date, 
               SUM(CASE WHEN type IN ('in', 'return') THEN quantity ELSE 0 END) as total_in,
               SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as total_out
        FROM stock_movements 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ");
    $stats['movements_30_days'] = $stmt->fetchAll();
    
    echo json_encode(['status' => 'success', 'data' => $stats]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
