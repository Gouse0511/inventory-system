<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->sku) && !empty($data->name)) {
    try {
        $query = "INSERT INTO products (sku, name, description, category_id, supplier_id, unit, cost_price, selling_price, current_stock, min_stock_level, max_stock_level, status) 
                  VALUES (:sku, :name, :description, :category_id, :supplier_id, :unit, :cost_price, :selling_price, :current_stock, :min_stock_level, :max_stock_level, :status)";
                  
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sku', $data->sku);
        $stmt->bindParam(':name', $data->name);
        $desc = $data->description ?? '';
        $stmt->bindParam(':description', $desc);
        $cat = !empty($data->category_id) ? $data->category_id : null;
        $stmt->bindParam(':category_id', $cat);
        $sup = !empty($data->supplier_id) ? $data->supplier_id : null;
        $stmt->bindParam(':supplier_id', $sup);
        $unit = $data->unit ?? 'pcs';
        $stmt->bindParam(':unit', $unit);
        $cost = $data->cost_price ?? 0.00;
        $stmt->bindParam(':cost_price', $cost);
        $selling = $data->selling_price ?? 0.00;
        $stmt->bindParam(':selling_price', $selling);
        $stock = $data->current_stock ?? 0;
        $stmt->bindParam(':current_stock', $stock);
        $min = $data->min_stock_level ?? 5;
        $stmt->bindParam(':min_stock_level', $min);
        $max = $data->max_stock_level ?? 500;
        $stmt->bindParam(':max_stock_level', $max);
        $status = $data->status ?? 'active';
        $stmt->bindParam(':status', $status);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Product created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create product']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'SKU and Name are required']);
}
?>
