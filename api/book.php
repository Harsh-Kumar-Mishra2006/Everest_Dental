<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $service = $_POST['service'] ?? '';
    $message = $_POST['message'] ?? '';
    
    $user_id = null;
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    
    if (!empty($authHeader)) {
        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = base64_decode($token);
        $parts = explode(':', $decoded);
        if (count($parts) >= 2) {
            $user_id = (int)$parts[0];
        }
    }

    if(empty($name) || empty($email) || empty($phone) || empty($date) || empty($time) || empty($service)) {
        echo json_encode(["status" => "error", "message" => "Missing fields"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, name, email, phone, date, time, service, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$user_id, $name, $email, $phone, $date, $time, $service, $message])) {
        echo json_encode(["status" => "success", "message" => "Appointment booked"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error"]);
    }
}
?>