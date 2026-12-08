<?php
require_once 'config.php';

// Get the token from the Headers
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';
$token = str_replace('Bearer ', '', $authHeader);

if (empty($token)) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "No token provided. Please log in."]);
    exit;
}

// Decode token (Format: id:role:time)
$decoded = base64_decode($token);
$parts = explode(':', $decoded);

if (count($parts) < 2) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Invalid token."]);
    exit;
}

$user_id = $parts[0];
$role = $parts[1];
$action = $_GET['action'] ?? 'list';

// GET APPOINTMENTS
if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($role === 'doctor') {
        $stmt = $pdo->query("SELECT * FROM appointments ORDER BY date DESC, time DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC");
        $stmt->execute([$user_id]);
    }
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "appointments" => $appointments]);
}
?>