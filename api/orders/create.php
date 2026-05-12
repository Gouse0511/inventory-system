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

if (!empty($data->supplier_id) && !empty($data->items) && is_array($data->items)) {
    try {
        $pdo->beginTransaction();
        
        // Generate PO Number
        $yearMonth = date('Ym');
        $stmt = $pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE po_number LIKE 'PO-$yearMonth-%'");
        $count = $stmt->fetchColumn() + 1;
        $po_number = sprintf("PO-%s-%04d", $yearMonth, $count);
        
        $total_amount = $data->total_amount ?? 0;
        
        $query = "INSERT INTO purchase_orders (po_number, supplier_id, status, total_amount, ordered_by, order_date, expected_date, notes) 
                  VALUES (:po_number, :supplier_id, 'pending', :total_amount, :ordered_by, CURDATE(), :expected_date, :notes)";
                  
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':po_number', $po_number);
        $stmt->bindParam(':supplier_id', $data->supplier_id);
        $stmt->bindParam(':total_amount', $total_amount);
        $user_id = $_SESSION['user_id'];
        $stmt->bindParam(':ordered_by', $user_id);
        $exp_date = $data->expected_date ?? null;
        $stmt->bindParam(':expected_date', $exp_date);
        $notes = $data->notes ?? '';
        $stmt->bindParam(':notes', $notes);
        
        $stmt->execute();
        $po_id = $pdo->lastInsertId();
        
        // Insert Items
        $itemQuery = "INSERT INTO purchase_order_items (po_id, product_id, quantity_ordered, unit_cost) 
                      VALUES (:po_id, :product_id, :qty, :cost)";
        $itemStmt = $pdo->prepare($itemQuery);
        
        foreach ($data->items as $item) {
            $itemStmt->bindParam(':po_id', $po_id);
            $itemStmt->bindParam(':product_id', $item->product_id);
            $itemStmt->bindParam(':qty', $item->quantity_ordered);
            $itemStmt->bindParam(':cost', $item->unit_cost);
            $itemStmt->execute();
        }
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Purchase Order created successfully', 'data' => ['po_number' => $po_number]]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Supplier ID and items array are required']);
}
?>
