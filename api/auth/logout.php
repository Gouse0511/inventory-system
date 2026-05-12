<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit();
}

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

http_response_code(200);
echo json_encode(['status' => 'success', 'message' => 'Logout successful']);
?>
