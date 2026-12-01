<?php
// Allow CORS (just in case)
header("Access-Control-Allow-Origin: *"); 

require_once 'config.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $service = $_POST['service'] ?? '';
    $message = $_POST['message'] ?? '';

    if(empty($name) || empty($email) || empty($phone) || empty($date) || empty($time) || empty($service)) {
        // Redirect back with error
        header("Location: https://everestdental.vercel.app/index.html?error=MissingFields");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (name, email, phone, date, time, service, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$name, $email, $phone, $date, $time, $service, $message])) {
        // Redirect back to Vercel with success message
        header("Location: https://everestdental.vercel.app/index.html?success=AppointmentBooked");
        exit;
    } else {
        // Redirect back with error
        header("Location: https://everestdental.vercel.app/index.html?error=DatabaseError");
        exit;
    }
}
?>