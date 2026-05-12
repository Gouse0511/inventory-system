<?php
session_start();

function checkAuth($allowedRoles = ['admin', 'manager', 'staff']) {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized access - Please login']);
        exit();
    }

    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Forbidden - Insufficient permissions']);
        exit();
    }
}
?>
