<?php
require_once 'config.php';

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/my_errors.log');

$action = $_GET['action'] ?? '';

// Helper to read JSON inputs if frontend sends JSON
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
    // Clear the cookie
    setcookie(session_name(), '', time() - 3600, '/');
    echo json_encode(["status" => "success", "message" => "Logged out."]);
}

// 4. CHECK SESSION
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