<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, POST");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager']);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->status)) {
    try {
        $pdo->beginTransaction();
        
        // Check current status
        $stmt = $pdo->prepare("SELECT status, po_number FROM purchase_orders WHERE id = :id");
        $stmt->bindParam(':id', $data->id);
        $stmt->execute();
        $order = $stmt->fetch();
        
        if (!$order) {
            throw new Exception("Order not found");
        }
        
        if ($order['status'] === 'received' || $order['status'] === 'cancelled') {
            throw new Exception("Cannot change status of a received or cancelled order");
        }
        
        $new_status = $data->status;
        
        $query = "UPDATE purchase_orders SET status = :status";
        if ($new_status === 'received') {
            $query .= ", received_date = CURDATE()";
        }
        $query .= " WHERE id = :id";
        
        $updateStmt = $pdo->prepare($query);
        $updateStmt->bindParam(':status', $new_status);
        $updateStmt->bindParam(':id', $data->id);
        $updateStmt->execute();
        
        // If received, auto add to stock
        if ($new_status === 'received') {
            $user_id = $_SESSION['user_id'];
            $itemsStmt = $pdo->prepare("SELECT * FROM purchase_order_items WHERE po_id = :id");
            $itemsStmt->bindParam(':id', $data->id);
            $itemsStmt->execute();
            $items = $itemsStmt->fetchAll();
            
            $stockMoveStmt = $pdo->prepare("INSERT INTO stock_movements (product_id, type, quantity, reference, note, performed_by) VALUES (:prod, 'in', :qty, :ref, 'PO Received', :user)");
            $productUpdateStmt = $pdo->prepare("UPDATE products SET current_stock = current_stock + :qty WHERE id = :prod");
            
            foreach ($items as $item) {
                // Mark received quantity internally if needed
                $rcvUpdate = $pdo->prepare("UPDATE purchase_order_items SET quantity_received = quantity_ordered WHERE id = :item_id");
                $rcvUpdate->bindParam(':item_id', $item['id']);
                $rcvUpdate->execute();
                
                // Add stock movement
                $po_ref = $order['po_number'];
                $stockMoveStmt->bindParam(':prod', $item['product_id']);
                $stockMoveStmt->bindParam(':qty', $item['quantity_ordered']);
                $stockMoveStmt->bindParam(':ref', $po_ref);
                $stockMoveStmt->bindParam(':user', $user_id);
                $stockMoveStmt->execute();
                
                // Update product stock
                $productUpdateStmt->bindParam(':prod', $item['product_id']);
                $productUpdateStmt->bindParam(':qty', $item['quantity_ordered']);
                $productUpdateStmt->execute();
            }
        }
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Order status updated successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order ID and status are required']);
}
?>
