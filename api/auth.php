<?php
// Allow CORS
header("Access-Control-Allow-Origin: https://everestdental.vercel.app"); // Change this to your cPanel domain later
header("Access-Control-Allow-Credentials: true"); 
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();
require_once 'config.php';

$action = $_GET['action'] ?? '';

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

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "error", "message" => "Email already exists."]);
        exit;
    }

    // The Secret Code Logic
    $role = 'patient'; // Default
    $SECRET_DOCTOR_CODE = 'DAANTH-DOC-2026'; // CHANGE THIS TO YOUR SECRET CODE
    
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
}

// 3. LOGOUT
elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(["status" => "success", "message" => "Logged out."]);
}

// 4. CHECK SESSION (Used by the frontend to show/hide buttons)
elseif ($action === 'check_session') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            "status" => "success", 
            "user" => ["name" => $_SESSION['name'], "role" => $_SESSION['role']]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not logged in."]);
    }
}
?>