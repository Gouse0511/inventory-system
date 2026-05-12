<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, POST");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager']);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->sku) && !empty($data->name)) {
    try {
        $query = "UPDATE products SET sku = :sku, name = :name, description = :description, category_id = :category_id, supplier_id = :supplier_id, unit = :unit, cost_price = :cost_price, selling_price = :selling_price, min_stock_level = :min_stock_level, max_stock_level = :max_stock_level, status = :status WHERE id = :id";
                  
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
        $min = $data->min_stock_level ?? 5;
        $stmt->bindParam(':min_stock_level', $min);
        $max = $data->max_stock_level ?? 500;
        $stmt->bindParam(':max_stock_level', $max);
        $status = $data->status ?? 'active';
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $data->id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Product updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update product']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID, SKU and Name are required']);
}
?>
