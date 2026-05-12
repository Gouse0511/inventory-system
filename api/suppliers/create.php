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

if (!empty($data->name)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO suppliers (name, email, phone, address, contact_person, status) VALUES (:name, :email, :phone, :address, :contact_person, :status)");
        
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
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Supplier created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create supplier']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Supplier name is required']);
}
?>
