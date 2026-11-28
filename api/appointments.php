<?php
require_once 'config.php';
require_once 'helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // PATIENT BOOKING AN APPOINTMENT
    requireLogin(); 
    $data = json_decode(file_get_contents("php://input"));

    // Since this is a one-doctor site, we auto-assign the first doctor in the DB
    $doc_stmt = $pdo->query("SELECT id FROM users WHERE role = 'doctor' LIMIT 1");
    $doctor = $doc_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        echo json_encode(["status" => "error", "message" => "No doctor available in the system."]);
        exit;
    }

    // We add 'phone' to the insert
$stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, date, time, service, message, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
if ($stmt->execute([$_SESSION['user_id'], $doctor['id'], $data->date, $data->time, $data->service, $data->message, $data->phone])) {
        echo json_encode(["status" => "success", "message" => "Appointment booked successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to book appointment."]);
    }

} elseif ($method === 'GET') {
    // FETCHING APPOINTMENTS
    requireLogin();

    if ($_SESSION['role'] === 'doctor') {
        // Doctor sees ALL appointments
        $stmt = $pdo->query("
            SELECT a.*, u.name as patient_name, u.email as patient_email 
            FROM appointments a 
            JOIN users u ON a.patient_id = u.id 
            ORDER BY a.date DESC, a.time DESC
        ");
    } else {
        // Patient sees ONLY their own appointments
        $stmt = $pdo->prepare("
            SELECT a.*, 'Me' as patient_name 
            FROM appointments a 
            WHERE a.patient_id = ? 
            ORDER BY a.date DESC, a.time DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
    }
    
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "data" => $appointments]);
}

// DOCTOR UPDATING APPOINTMENT STATUS
elseif ($method === 'PUT') {
    requireDoctor();
    $data = json_decode(file_get_contents("php://input"));
    
    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    if ($stmt->execute([$data->status, $data->id])) {
        echo json_encode(["status" => "success", "message" => "Status updated."]);
    }
}
?>