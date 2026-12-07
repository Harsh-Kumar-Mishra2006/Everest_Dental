<?php
require_once 'config.php';

// Must be logged in to see appointments
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Please log in to view appointments."]);
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$action = $_GET['action'] ?? 'list';

// GET APPOINTMENTS
if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    
    if ($role === 'doctor') {
        // Doctors see EVERYTHING
        $stmt = $pdo->query("SELECT * FROM appointments ORDER BY date DESC, time DESC");
    } else {
        // Patients only see THEIR OWN appointments
        $stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC");
        $stmt->execute([$user_id]);
    }
    
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "appointments" => $appointments]);
}

// DOCTOR UPDATES STATUS
if ($action === 'update_status' && $role === 'doctor' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON input
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $status = $data['status'] ?? 'pending';
    
    // Allowed statuses
    $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
    if (!in_array($status, $allowed)) {
        echo json_encode(["status" => "error", "message" => "Invalid status."]);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        echo json_encode(["status" => "success", "message" => "Status updated."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update."]);
    }
}
?>