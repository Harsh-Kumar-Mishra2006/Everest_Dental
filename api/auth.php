<?php
require_once 'config.php';
require_once 'helpers.php';

$action = $_GET['action'] ?? '';

if ($action === 'signup') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(empty($data->name) || empty($data->email) || empty($data->password) || empty($data->role)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data->email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "error", "message" => "Email already exists."]);
        exit;
    }

    // Hash password and insert
    $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$data->name, $data->email, $hashed_password, $data->role])) {
        echo json_encode(["status" => "success", "message" => "Account created successfully. Please login."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create account."]);
    }

} elseif ($action === 'login') {
    $data = json_decode(file_get_contents("php://input"));
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$data->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($data->password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        echo json_encode([
            "status" => "success", 
            "message" => "Login successful",
            "user" => ["name" => $user['name'], "role" => $user['role']]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }

} elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(["status" => "success", "message" => "Logged out."]);
} elseif ($action === 'check_session') {
    if (isLoggedIn()) {
        echo json_encode(["status" => "success", "user" => ["name" => $_SESSION['name'], "role" => $_SESSION['role']]]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not logged in."]);
    }
}
?>