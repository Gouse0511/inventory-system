<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, POST");

require_once '../../config/db.php';
require_once '../../includes/auth_middleware.php';

checkAuth(['admin', 'manager']);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->name)) {
    try {
        $stmt = $pdo->prepare("UPDATE suppliers SET name = :name, email = :email, phone = :phone, address = :address, contact_person = :contact_person, status = :status WHERE id = :id");
        
        $stmt->bindParam(':name', $data->name);
        $email = $data->email ?? null;
        $stmt->bindParam(':email', $email);
        $phone = $data->phone ?? null;
        $stmt->bindParam(':phone', $phone);
        $address = $data->address ?? null;
        $stmt->bindParam(':address', $address);
        $contact = $data->contact_person ?? null;
        $stmt->bindParam(':contact_person', $contact);
        $status = $data->status ?? 'active';
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $data->id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Supplier updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update supplier']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Supplier ID and Name are required']);
}
?>
