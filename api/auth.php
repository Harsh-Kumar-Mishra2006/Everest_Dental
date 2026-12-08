<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';
$is_form = isset($_POST['is_form']); // We will send a hidden field to tell PHP this is a form submit

// --- 1. SIGNUP ---
if ($action === 'signup') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $invite_code = $_POST['invite_code'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        if ($is_form) { header("Location: http://127.0.0.1:5500/signup.html?error=MissingFields"); exit; }
        echo json_encode(["status" => "error", "message" => "Name, email, and password are required."]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        if ($is_form) { header("Location: http://127.0.0.1:5500/signup.html?error=EmailExists"); exit; }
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
        if ($is_form) { header("Location: http://127.0.0.1:5500/login.html?success=AccountCreated"); exit; }
        echo json_encode(["status" => "success", "message" => "Account created! You can now log in."]);
    } else {
        if ($is_form) { header("Location: http://127.0.0.1:5500/signup.html?error=DatabaseError"); exit; }
        echo json_encode(["status" => "error", "message" => "Failed to create account."]);
    }
}

// --- 2. LOGIN ---
elseif ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Create token
        $token = base64_encode($user['id'] . ':' . $user['role'] . ':' . time());
        
        if ($is_form) {
            // Redirect with token in URL for the Form Hack
            header("Location: http://127.0.0.1:5500/profile.html?token=" . urlencode($token) . "&name=" . urlencode($user['name']) . "&role=" . urlencode($user['role']));
            exit;
        }

        echo json_encode([
            "status" => "success", 
            "message" => "Login successful",
            "token" => $token,
            "user" => ["name" => $user['name'], "role" => $user['role']]
        ]);
    } else {
        if ($is_form) { header("Location: http://127.0.0.1:5500/login.html?error=InvalidCredentials"); exit; }
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
    }
}
?>