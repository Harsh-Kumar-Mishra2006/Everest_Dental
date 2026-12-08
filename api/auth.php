<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';

// Read JSON input
if (empty($_POST) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = json_decode(file_get_contents('php://input'), true);
    if (is_array($json)) {
        $_POST = array_merge($_POST, $json);
    }
}

// 1. SIGNUP
if ($action === 'signup') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $invite_code = $_POST['invite_code'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Name, email, and password are required."]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "error", "message" => "Email already exists."]);
        exit;
    }

    $role = 'patient';
    $SECRET_DOCTOR_CODE = 'DAANTH-DOC-2026'; 
    if (!empty($invite_code) && $invite_code === $SECRET_DOCTOR_CODE) {
        $role = 'doctor';
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$name, $email, $phone, $hashed_password, $role])) {
        echo json_encode(["status" => "success", "message" => "Account created! You can now log in."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create account."]);
    }
}

// 2. LOGIN
elseif ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Create a simple token (base64 encoded string)
        $token = base64_encode($user['id'] . ':' . $user['role'] . ':' . time());

        echo json_encode([
            "status" => "success", 
            "message" => "Login successful",
            "token" => $token,
            "user" => ["name" => $user['name'], "role" => $user['role']]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }
}
?>