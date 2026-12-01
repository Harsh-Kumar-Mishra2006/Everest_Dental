<?php
// 1. Allow CORS (MUST BE AT THE VERY TOP)
header("Access-Control-Allow-Origin: https://everestdental.vercel.app"); 
header("Access-Control-Allow-Credentials: true"); 
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // PUBLIC BOOKING - No login required
    $data = json_decode(file_get_contents("php://input"));

    if(empty($data->name) || empty($data->email) || empty($data->phone) || empty($data->date) || empty($data->time) || empty($data->service)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (name, email, phone, date, time, service, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$data->name, $data->email, $data->phone, $data->date, $data->time, $data->service, $data->message])) {
        echo json_encode(["status" => "success", "message" => "Appointment booked successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to book appointment."]);
    }

} elseif ($method === 'GET') {
    // DOCTOR VIEWING - No auth, just fetch all
    $stmt = $pdo->query("SELECT * FROM appointments ORDER BY date DESC, time DESC");
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "data" => $appointments]);
}
?>