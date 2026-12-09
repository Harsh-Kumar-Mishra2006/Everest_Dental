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
    
    // Extract user_id from Token if they are logged in
    $user_id = null;
    $headers = getallheaders();
    // Vercel passes headers in lowercase, so we check both
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    
    if (!empty($authHeader)) {
        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = base64_decode($token);
        $parts = explode(':', $decoded);
        if (count($parts) >= 2) {
            $user_id = (int)$parts[0]; // Get the ID from the token
        }
    }

    if(empty($name) || empty($email) || empty($phone) || empty($date) || empty($time) || empty($service)) {
        header("Location: https://everestdental.vercel.app/index.html?error=MissingFields");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, name, email, phone, date, time, service, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$user_id, $name, $email, $phone, $date, $time, $service, $message])) {
        header("Location: https://everestdental.vercel.app/index.html?success=AppointmentBooked");
        exit;
    } else {
        header("Location: https://everestdental.vercel.app/index.html?error=DatabaseError");
        exit;
    }
}
?>