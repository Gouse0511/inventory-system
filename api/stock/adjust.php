<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager', 'staff']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->product_id) && !empty($data->type) && !empty($data->quantity)) {
    try {
        $pdo->beginTransaction();
        
        $type = $data->type; // in, out, adjustment, return
        $quantity = (int)$data->quantity;
        
        if ($quantity <= 0) {
            throw new Exception("Quantity must be greater than zero");
        }
        
        // Insert movement
        $stmt = $pdo->prepare("INSERT INTO stock_movements (product_id, type, quantity, reference, note, performed_by) VALUES (:product_id, :type, :quantity, :reference, :note, :performed_by)");
        $stmt->bindParam(':product_id', $data->product_id);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':quantity', $quantity);
        $ref = $data->reference ?? null;
        $stmt->bindParam(':reference', $ref);
        $note = $data->note ?? null;
        $stmt->bindParam(':note', $note);
        $user_id = $_SESSION['user_id'];
        $stmt->bindParam(':performed_by', $user_id);
        $stmt->execute();
        
        // Update product stock
        if ($type === 'in' || $type === 'return') {
            // Addition
            $update = $pdo->prepare("UPDATE products SET current_stock = current_stock + :qty WHERE id = :id");
        } else if ($type === 'out') {
            // Subtraction
            $update = $pdo->prepare("UPDATE products SET current_stock = current_stock - :qty WHERE id = :id");
        } else if ($type === 'adjustment') {
            // Could be positive or negative depending on current vs new, but UI will likely send quantity to add/subtract
            // Here we assume quantity is absolute for 'adjustment' or signed? The requirements say: '{ product_id, type, quantity, note }'
            // We will treat adjustment as setting an exact value or differences. If UI sends offset, we use + or -.
            // Let's assume adjustment is a 'set to' operation or offset.
            // Actually, if type = 'adjustment', it might be best if we just use + or - correctly. Let's make adjustment treat positive diffs as 'in' and negative as 'out'. 
            // Wait, if UI sends absolute number, we expect subtraction:
            $update = $pdo->prepare("UPDATE products SET current_stock = :qty WHERE id = :id");
        }
        
        if ($type !== 'adjustment') {
            $update->bindParam(':qty', $quantity);
        } else {
            $update->bindParam(':qty', $quantity); // Assuming UI sends the new total for 'adjustment'
        }
        
        $update->bindParam(':id', $data->product_id);
        $update->execute();
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Stock adjusted successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Product ID, type, and quantity are required']);
}
?>
