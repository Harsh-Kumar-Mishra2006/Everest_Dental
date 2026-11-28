<?php
require_once 'config.php';
require_once 'helpers.php';

$action = $_GET['action'] ?? '';
$is_form_submission = !empty($_POST); // Check if data came from an HTML form

if ($action === 'signup') {
    // Read from $_POST instead of JSON
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'patient';

    if(empty($name) || empty($email) || empty($password)) {
        header("Location: ../signup.php?error=All fields are required");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        header("Location: ../signup.php?error=Email already exists");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$name, $email, $hashed_password, $role])) {
        // Success! Redirect to login page
        header("Location: ../login.php?success=Account created! Please login.");
        exit;
    } else {
        header("Location: ../signup.php?error=Failed to create account");
        exit;
    }

} elseif ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Redirect to profile page on success
        header("Location: ../profile.php");
        exit;
    } else {
        header("Location: ../login.php?error=Invalid email or password");
        exit;
    }

} elseif ($action === 'logout') {
    session_destroy();
    header("Location: ../login.php");
    exit;
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
?>